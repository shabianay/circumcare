<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Branch;
use App\Models\Doctor;
use App\Models\Patient;
use App\Services\WhatsAppService;
use App\Services\AuditService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function __construct(protected WhatsAppService $whatsapp) {}
    // ── Halaman Utama Dashboard User ──
    public function index(Request $request)
    {
        $user = auth()->user();

        $appointments = Appointment::with(['patient', 'doctor', 'branch', 'payment'])
            ->where('user_id', $user->id)
            ->orderByDesc('created_at')
            ->get();

        $stats = [
            'total'     => $appointments->count(),
            'upcoming'  => $appointments->whereIn('status', ['pending', 'confirmed'])
                ->where('appointment_date', '>=', today())
                ->count(),
            'done'      => $appointments->where('status', 'done')->count(),
            'cancelled' => $appointments->where('status', 'cancelled')->count(),
        ];

        $upcoming = Appointment::with(['patient', 'doctor', 'branch', 'payment'])
            ->where('user_id', $user->id)
            ->whereIn('status', ['pending', 'confirmed', 'in_progress'])
            ->where('appointment_date', '>=', today())
            ->orderBy('appointment_date')
            ->orderBy('appointment_time')
            ->get();

        $history = Appointment::with(['patient', 'doctor', 'branch', 'payment'])
            ->where('user_id', $user->id)
            ->whereIn('status', ['done', 'cancelled'])
            ->when($request->search, function ($q, $search) {
                $q->where(function ($q) use ($search) {
                    $q->where('booking_code', 'like', "%{$search}%")
                      ->orWhereHas('patient', fn($q) => $q->where('patient_name', 'like', "%{$search}%"));
                });
            })
            ->orderByDesc('appointment_date')
            ->paginate(10);

        return view('user.dashboard', compact(
            'appointments',
            'stats',
            'upcoming',
            'history'
        ));
    }

    // ── Detail Appointment User ──
    public function appointmentDetail(Appointment $appointment)
    {
        // Pastikan hanya pemilik yang bisa lihat
        if ($appointment->user_id !== auth()->id()) {
            abort(403, 'Tidak diizinkan mengakses data ini.');
        }

        $appointment->load(['patient', 'doctor', 'branch', 'payment']);
        return view('user.appointment-detail', compact('appointment'));
    }

    // ── Batal Booking ──
    public function cancelAppointment(Appointment $appointment)
    {
        if ($appointment->user_id !== auth()->id()) {
            abort(403);
        }

        if (!in_array($appointment->status, ['pending', 'confirmed'])) {
            return back()->with('error', 'Booking tidak dapat dibatalkan karena statusnya ' . $appointment->status . '.');
        }

        if ($appointment->appointment_date->isPast() && !$appointment->appointment_date->isToday()) {
            return back()->with('error', 'Tidak dapat membatalkan booking yang sudah lewat.');
        }

        $appointment->update(['status' => 'cancelled']);

        AuditService::log('cancel_appointment', $appointment, ['status' => $appointment->status], ['status' => 'cancelled']);

        try {
            $this->whatsapp->sendCancellationNotification($appointment->fresh(['patient', 'doctor', 'branch']));
        } catch (\Exception $e) {
            \Log::error('WA cancellation notification failed: ' . $e->getMessage());
        }

        return redirect()->route('user.dashboard')->with('success', 'Booking berhasil dibatalkan.');
    }

    // ── Form Reschedule ──
    public function showRescheduleForm(Appointment $appointment)
    {
        if ($appointment->user_id !== auth()->id()) {
            abort(403);
        }

        if (!in_array($appointment->status, ['pending', 'confirmed'])) {
            return back()->with('error', 'Booking tidak dapat dijadwal ulang.');
        }

        $branches  = Branch::where('is_active', true)->get();
        $doctors   = Doctor::where('is_active', true)->get();
        $methods   = \App\Models\TreatmentMethod::where('is_active', true)->orderBy('sort_order')->get();

        return view('user.reschedule', compact('appointment', 'branches', 'doctors', 'methods'));
    }

    // ── Proses Reschedule ──
    public function rescheduleAppointment(Request $request, Appointment $appointment)
    {
        if ($appointment->user_id !== auth()->id()) {
            abort(403);
        }

        $request->validate([
            'doctor_id' => 'required|exists:doctors,id',
            'date'      => 'required|date|after_or_equal:today',
            'time'      => 'required',
        ]);

        // Cek slot masih tersedia
        $alreadyBooked = Appointment::where('doctor_id', $request->doctor_id)
            ->where('appointment_date', $request->date)
            ->where('appointment_time', $request->time . ':00')
            ->whereNotIn('status', ['cancelled'])
            ->where('id', '!=', $appointment->id)
            ->exists();

        if ($alreadyBooked) {
            return back()->withInput()->with('error', 'Slot jam ' . $request->time . ' sudah penuh.');
        }

        $oldValues = [
            'doctor_id'        => $appointment->doctor_id,
            'appointment_date' => $appointment->appointment_date->format('Y-m-d'),
            'appointment_time' => $appointment->appointment_time,
        ];

        $appointment->update([
            'doctor_id'        => $request->doctor_id,
            'appointment_date' => $request->date,
            'appointment_time' => $request->time . ':00',
        ]);

        AuditService::log('reschedule', $appointment, $oldValues, [
            'doctor_id'        => $request->doctor_id,
            'appointment_date' => $request->date,
            'appointment_time' => $request->time . ':00',
        ]);

        try {
            $this->whatsapp->sendRescheduleNotification($appointment->fresh(['patient', 'doctor', 'branch']));
        } catch (\Exception $e) {
            \Log::error('WA reschedule notification failed: ' . $e->getMessage());
        }

        return redirect()->route('user.appointment.detail', $appointment)
            ->with('success', 'Jadwal berhasil diubah.');
    }

    // ── Halaman Panduan Perawatan ──
    public function careInstructions(Appointment $appointment)
    {
        if ($appointment->user_id !== auth()->id()) {
            abort(403);
        }

        $appointment->load(['patient', 'doctor', 'branch']);
        return view('user.care-instructions', compact('appointment'));
    }

    // ── Download Panduan PDF ──
    public function downloadCareInstructions(Appointment $appointment)
    {
        if ($appointment->user_id !== auth()->id()) {
            abort(403);
        }

        $appointment->load(['patient', 'doctor', 'branch']);

        $pdf = Pdf::loadView('user.care-instructions-pdf', [
            'appointment' => $appointment,
        ]);

        return $pdf->download('Panduan-Perawatan-Pasca-Sunat-' . $appointment->patient->patient_name . '.pdf');
    }

    // ── Download Rekam Medis PDF ──
    public function downloadMedicalRecord()
    {
        $user = auth()->user();
        $patients = Patient::where('user_id', $user->id)->get();

        if ($patients->isEmpty()) {
            return back()->with('error', 'Belum ada data pasien.');
        }

        $appointments = Appointment::with(['patient', 'doctor', 'branch', 'payment'])
            ->where('user_id', $user->id)
            ->orderByDesc('appointment_date')
            ->get();

        $pdf = Pdf::loadView('user.medical-record-pdf', [
            'user'         => $user,
            'patients'     => $patients,
            'appointments' => $appointments,
        ]);

        return $pdf->download('Rekam-Medis-CircumCare-' . $user->name . '.pdf');
    }

    public function profile()
    {
        return view('user.profile');
    }

    public function updateProfile(Request $request)
    {
        $request->validate([
            'name'  => 'required|string|max:100',
            'email' => 'required|email|unique:users,email,' . auth()->id(),
            'phone' => 'required|string|max:20',
        ]);

        auth()->user()->update([
            'name'  => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
        ]);

        return back()->with('success', 'Profil berhasil diperbarui.');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password'         => ['required', 'confirmed', Password::min(8)],
        ]);

        if (!Hash::check($request->current_password, auth()->user()->password)) {
            return back()->with('error', 'Password saat ini tidak sesuai.');
        }

        auth()->user()->update([
            'password' => Hash::make($request->password),
        ]);

        return back()->with('success', 'Password berhasil diubah.');
    }

    public function submitReview(Request $request, Appointment $appointment)
    {
        // Hanya boleh memberi review jika appointment selesai dan belum ada review
        if ($appointment->status !== 'done') {
            return back()->with('error', 'Hanya appointment selesai yang dapat direview.');
        }

        if ($appointment->review) {
            return back()->with('error', 'Anda sudah pernah memberi review untuk booking ini.');
        }

        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string',
        ]);

        $appointment->review()
            ->create([
                'user_id' => auth()->id(),
                'rating' => $request->rating,
                'comment' => $request->comment,
                'is_approved' => false,
            ]);

        return back()->with('success', 'Terima kasih, review Anda sudah dikirim untuk persetujuan admin.');
    }

}

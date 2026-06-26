<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Branch;
use App\Services\WhatsAppService;
use App\Services\AuditService;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    public function __construct(protected WhatsAppService $whatsapp) {}

    public function index(Request $request)
    {
        $query = Appointment::with(['patient', 'doctor', 'branch', 'payment'])
            ->orderByDesc('created_at');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('booking_code', 'like', "%$search%")
                    ->orWhereHas(
                        'patient',
                        fn($p) =>
                        $p->where('patient_name', 'like', "%$search%")
                            ->orWhere('parent_name', 'like', "%$search%")
                            ->orWhere('whatsapp', 'like', "%$search%")
                    );
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('date')) {
            $query->whereDate('appointment_date', $request->date);
        }

        if ($request->filled('branch_id')) {
            $query->where('branch_id', $request->branch_id);
        }

        if ($request->filled('doctor_id')) {
            $query->where('doctor_id', $request->doctor_id);
        }

        $appointments = $query->paginate(15)->withQueryString();
        $branches     = Branch::where('is_active', true)->get();
        $doctors      = Doctor::where('is_active', true)->get();

        return view('admin.appointments', compact('appointments', 'branches', 'doctors'));
    }

    public function show(Appointment $appointment)
    {
        $appointment->load(['patient', 'doctor', 'branch', 'payment']);
        return view('admin.appointment-detail', compact('appointment'));
    }

    public function updateStatus(Request $request, Appointment $appointment)
    {
        $request->validate([
            'status' => 'required|in:pending,confirmed,in_progress,done,cancelled',
        ]);

        $oldStatus = $appointment->status;
        $data = ['status' => $request->status];

        if ($request->status === 'done') {
            $request->validate(['medical_notes' => 'nullable|string']);
            $data['medical_notes'] = $request->medical_notes;

        }

        $appointment->update($data);

        AuditService::log('update_status', $appointment, [
            'status' => $oldStatus,
        ], [
            'status'       => $request->status,
            'medical_notes' => $request->medical_notes ?? $appointment->medical_notes,
        ]);

        if ($request->status === 'done' && $oldStatus !== 'done') {
            try {
                $this->whatsapp->sendAfterCareInstructions($appointment->fresh(['patient', 'doctor', 'branch']));
            } catch (\Exception $e) {
            }
        }

        return back()->with('success', 'Status berhasil diperbarui menjadi ' . $request->status . '.');
    }

    public function reschedule(Request $request, Appointment $appointment)
    {
        $request->validate([
            'appointment_date' => 'required|date|after_or_equal:today',
            'appointment_time' => 'required',
            'doctor_id'        => 'required|exists:doctors,id',
        ]);

        $oldData = [
            'appointment_date' => $appointment->appointment_date->format('Y-m-d'),
            'appointment_time' => $appointment->appointment_time,
            'doctor_id'        => $appointment->doctor_id,
        ];

        $appointment->update([
            'appointment_date' => $request->appointment_date,
            'appointment_time' => $request->appointment_time . ':00',
            'doctor_id'        => $request->doctor_id,
        ]);

        AuditService::log('reschedule', $appointment, $oldData, [
            'appointment_date' => $request->appointment_date,
            'appointment_time' => $request->appointment_time . ':00',
            'doctor_id'        => $request->doctor_id,
        ]);

        try {
            $this->whatsapp->sendRescheduleNotification($appointment->fresh(['patient', 'doctor', 'branch']));
        } catch (\Exception $e) {
        }

        return back()->with('success', 'Jadwal berhasil diubah.');
    }

    public function destroy(Appointment $appointment)
    {
        $appointment->update(['status' => 'cancelled']);
        return back()->with('success', 'Booking berhasil dibatalkan.');
    }

    public function exportExcel()
    {
        $appointments = Appointment::with(['patient', 'doctor', 'branch', 'payment'])
            ->orderByDesc('appointment_date')
            ->get();

        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="appointments-' . now()->format('Ymd') . '.csv"',
        ];

        $callback = function () use ($appointments) {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF));
            fputcsv($file, [
                'No. Booking',
                'Nama Anak',
                'Orang Tua',
                'WhatsApp',
                'Tanggal',
                'Jam',
                'Dokter',
                'Cabang',
                'Metode',
                'Total Harga',
                'DP',
                'Status Booking',
                'Status Bayar',
            ]);
            foreach ($appointments as $apt) {
                fputcsv($file, [
                    $apt->booking_code,
                    $apt->patient->patient_name,
                    $apt->patient->parent_name,
                    $apt->patient->whatsapp,
                    $apt->appointment_date->format('d/m/Y'),
                    substr($apt->appointment_time, 0, 5),
                    $apt->doctor->name,
                    $apt->branch->name,
                    $apt->method_label,
                    $apt->total_price,
                    $apt->dp_amount,
                    $apt->status,
                    $apt->payment?->status ?? '-',
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function sendReminder(Appointment $appointment)
    {
        try {
            $this->whatsapp->sendReminderH1($appointment->load(['patient', 'doctor', 'branch']));
            return back()->with('success', 'Reminder WhatsApp berhasil dikirim ke ' . $appointment->patient->whatsapp);
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal kirim reminder: ' . $e->getMessage());
        }
    }

    public function payRemaining(Request $request, Appointment $appointment)
    {
        $request->validate([
            'payment_method' => 'required|string|max:50',
        ]);

        $appointment->update([
            'remaining_paid'          => true,
            'remaining_paid_at'       => now(),
            'remaining_payment_method' => $request->payment_method,
        ]);

        $remaining = $appointment->total_price - $appointment->dp_amount - $appointment->discount_amount;
        \Log::info("Sisa pembayaran lunas: {$appointment->booking_code}, Rp " . number_format($remaining));

        return back()->with('success', 'Pembayaran sisa berhasil dicatat. Sisa: Rp ' . number_format($remaining, 0, ',', '.'));
    }
}

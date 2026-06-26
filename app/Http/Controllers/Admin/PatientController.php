<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use Illuminate\Http\Request;

class PatientController extends Controller
{
    public function index(Request $request)
    {
        $query = Patient::with(['appointments.doctor', 'appointments.branch', 'appointments.payment', 'user'])
            ->withCount('appointments');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('patient_name', 'like', "%{$search}%")
                    ->orWhere('parent_name', 'like', "%{$search}%")
                    ->orWhere('whatsapp', 'like', "%{$search}%");
            });
        }

        // Ambil semua pasien, lalu group by user_id + patient_name
        // Tampilkan hanya yang unik (representative terbaru per group)
        $allPatients = $query->orderByDesc('created_at')->get();

        // Group by kombinasi user_id+patient_name, ambil yang pertama (terbaru) per group
        $grouped = $allPatients->groupBy(function ($p) {
            return ($p->user_id ?? 'guest_' . $p->whatsapp) . '|' . strtolower(trim($p->patient_name));
        });

        // Buat collection representatif: ambil data pasien terbaru + total semua appointment dari group
        $patients = $grouped->map(function ($group) {
            $representative = $group->first();
            $representative->total_visits = $group->sum('appointments_count');
            $representative->grouped_ids  = $group->pluck('id')->toArray();
            return $representative;
        })->values();

        // Manual pagination
        $perPage  = 15;
        $page     = request()->get('page', 1);
        $offset   = ($page - 1) * $perPage;
        $total    = $patients->count();
        $items    = $patients->slice($offset, $perPage)->values();

        $patients = new \Illuminate\Pagination\LengthAwarePaginator(
            $items,
            $total,
            $perPage,
            $page,
            ['path' => request()->url(), 'query' => request()->query()]
        );

        return view('admin.patients', compact('patients'));
    }

    public function show(Patient $patient)
    {
        // Cari semua pasien dengan nama yang sama dari user yang sama
        $groupKey = $patient->user_id
            ? ['user_id' => $patient->user_id, 'patient_name' => $patient->patient_name]
            : ['whatsapp' => $patient->whatsapp, 'patient_name' => $patient->patient_name];

        $relatedPatients = Patient::where('patient_name', $patient->patient_name)
            ->when($patient->user_id, fn($q) => $q->where('user_id', $patient->user_id))
            ->when(!$patient->user_id, fn($q) => $q->where('whatsapp', $patient->whatsapp))
            ->pluck('id');

        // Semua appointment dari semua record pasien yang sama
        $appointments = \App\Models\Appointment::with(['doctor', 'branch', 'payment'])
            ->whereIn('patient_id', $relatedPatients)
            ->orderByDesc('appointment_date')
            ->get();

        $patient->load('user');

        return view('admin.patient-detail', compact('patient', 'appointments'));
    }

    public function update(Request $request, Patient $patient)
    {
        $request->validate([
            'patient_name'    => 'required|string|max:100',
            'birth_date'      => 'required|date',
            'parent_name'     => 'required|string|max:100',
            'whatsapp'        => 'required|string|max:20',
            'email'           => 'nullable|email',
            'address'         => 'nullable|string',
            'weight'          => 'nullable|numeric',
            'allergy_history' => 'nullable|string',
            'disease_history' => 'nullable|string',
        ]);

        $patient->update($request->only([
            'patient_name',
            'birth_date',
            'parent_name',
            'whatsapp',
            'email',
            'address',
            'weight',
            'allergy_history',
            'disease_history',
        ]));

        return back()->with('success', 'Data pasien berhasil diperbarui.');
    }

    public function destroy(Patient $patient)
    {
        $hasAppointments = $patient->appointments()->whereNotIn('status', ['cancelled'])->exists();

        if ($hasAppointments) {
            return back()->with('error', 'Tidak bisa menghapus pasien yang masih memiliki appointment aktif.');
        }

        $patient->delete();
        return redirect()->route('admin.patients.index')
            ->with('success', 'Data pasien berhasil dihapus.');
    }
}

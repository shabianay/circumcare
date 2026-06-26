<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use App\Models\Branch;
use Illuminate\Http\Request;

class DoctorController extends Controller
{
    public function index()
    {
        $doctors  = Doctor::all();
        $branches = Branch::where('is_active', true)->get();
        return view('admin.doctors', compact('doctors', 'branches'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'           => 'required|string|max:100',
            'specialization' => 'required|string|max:100',
            'daily_quota'    => 'required|integer|min:1|max:50',
            'branch_ids'     => 'required|array|min:1',
            'work_days'      => 'required|array|min:1',
            'work_start'     => 'required',
            'work_end'       => 'required|after:work_start',
        ]);

        Doctor::create([
            'name'           => $request->name,
            'specialization' => $request->specialization,
            'daily_quota'    => $request->daily_quota,
            'branch_ids'     => $request->branch_ids,
            'work_days'      => $request->work_days,
            'work_start'     => $request->work_start . ':00',
            'work_end'       => $request->work_end . ':00',
            'is_active'      => $request->boolean('is_active', true),
        ]);

        return back()->with('success', 'Dokter berhasil ditambahkan.');
    }

    public function edit(Doctor $doctor)
    {
        // Removed - edit is now handled via modal on index page
        return redirect()->route('admin.doctors.index');
    }

    public function update(Request $request, Doctor $doctor)
    {
        $request->validate([
            'name'           => 'required|string|max:100',
            'specialization' => 'required|string|max:100',
            'daily_quota'    => 'required|integer|min:1|max:50',
            'branch_ids'     => 'required|array|min:1',
            'work_days'      => 'required|array|min:1',
            'work_start'     => 'required',
            'work_end'       => 'required|after:work_start',
        ]);

        $doctor->update([
            'name'           => $request->name,
            'specialization' => $request->specialization,
            'daily_quota'    => $request->daily_quota,
            'branch_ids'     => $request->branch_ids,
            'work_days'      => $request->work_days,
            'work_start'     => $request->work_start . ':00',
            'work_end'       => $request->work_end . ':00',
            'is_active'      => $request->boolean('is_active'),
        ]);

        return back()->with('success', 'Data dokter berhasil diperbarui.');
    }

    public function destroy(Doctor $doctor)
    {
        $hasActiveAppointments = $doctor->appointments()
            ->whereNotIn('status', ['cancelled', 'done'])
            ->exists();

        if ($hasActiveAppointments) {
            return back()->with(
                'error',
                'Tidak bisa menghapus dokter yang masih memiliki appointment aktif. Nonaktifkan dokter terlebih dahulu.'
            );
        }

        $name = $doctor->name;
        $doctor->delete();

        return back()->with('success', "Dokter {$name} berhasil dihapus.");
    }

    public function toggleStatus(Doctor $doctor)
    {
        $doctor->update(['is_active' => !$doctor->is_active]);

        $status = $doctor->is_active ? 'diaktifkan' : 'dinonaktifkan';
        return back()->with('success', "Dokter {$doctor->name} berhasil {$status}.");
    }
}

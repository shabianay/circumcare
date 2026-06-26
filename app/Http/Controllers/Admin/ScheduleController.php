<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Branch;
use App\Models\DoctorOffDay;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ScheduleController extends Controller
{
    public function index(Request $request)
    {
        $month    = $request->integer('month', now()->month);
        $year     = $request->integer('year', now()->year);
        $doctors  = Doctor::where('is_active', true)->get();
        $branches = Branch::where('is_active', true)->get();

        // Hitung jumlah booking per tanggal di bulan ini
        $bookingsPerDay = Appointment::selectRaw('DATE(appointment_date) as date, COUNT(*) as total')
            ->whereMonth('appointment_date', $month)
            ->whereYear('appointment_date', $year)
            ->whereNotIn('status', ['cancelled'])
            ->when($request->filled('doctor_id'), fn($q) => $q->where('doctor_id', $request->doctor_id))
            ->when($request->filled('branch_id'), fn($q) => $q->where('branch_id', $request->branch_id))
            ->groupBy('date')
            ->pluck('total', 'date');

        $daysInMonth = Carbon::create($year, $month)->daysInMonth;
        $firstDay    = Carbon::create($year, $month, 1)->dayOfWeekIso; // 1=Mon

        $offDays = DoctorOffDay::whereMonth('off_date', $month)
            ->whereYear('off_date', $year)
            ->when($request->filled('doctor_id'), fn($q) => $q->where('doctor_id', $request->doctor_id))
            ->get()
            ->groupBy(fn($item) => $item->off_date->format('Y-m-d'));

        return view('admin.schedule', compact(
            'bookingsPerDay',
            'month',
            'year',
            'daysInMonth',
            'firstDay',
            'doctors',
            'branches',
            'offDays'
        ));
    }

    public function blockSlot(Request $request)
    {
        $request->validate([
            'doctor_id' => 'required|exists:doctors,id',
            'off_date'  => 'required|date|after_or_equal:today',
            'reason'    => 'nullable|string|max:255',
        ]);

        DoctorOffDay::updateOrCreate(
            ['doctor_id' => $request->doctor_id, 'off_date' => $request->off_date],
            ['reason' => $request->reason]
        );

        $doctor = Doctor::find($request->doctor_id);
        return back()->with('success', "Hari libur untuk {$doctor->name} pada {$request->off_date} berhasil ditambahkan.");
    }

    public function unblockSlot(Request $request)
    {
        $request->validate([
            'doctor_id' => 'required|exists:doctors,id',
            'off_date'  => 'required|date',
        ]);

        DoctorOffDay::where('doctor_id', $request->doctor_id)
            ->where('off_date', $request->off_date)
            ->delete();

        return back()->with('success', 'Hari libur berhasil dihapus.');
    }
}

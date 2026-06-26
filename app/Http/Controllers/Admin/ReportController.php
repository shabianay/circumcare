<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Branch;
use App\Models\Doctor;
use App\Models\TreatmentMethod;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $startDate = $request->filled('start_date') 
            ? \Carbon\Carbon::parse($request->start_date) 
            : now()->startOfMonth();
            
        $endDate = $request->filled('end_date') 
            ? \Carbon\Carbon::parse($request->end_date) 
            : now()->endOfMonth();

        $query = Appointment::with(['branch', 'treatmentMethod', 'payment'])
            ->whereBetween('appointment_date', [$startDate, $endDate])
            ->whereNotIn('status', ['cancelled']);

        $branchId   = $request->branch_id;
        $methodId   = $request->method_id;

        if ($branchId) $query->where('branch_id', $branchId);
        if ($methodId) $query->where('treatment_method_id', $methodId);

        $appointments = $query->get();

        // Ringkasan
        $summary = [
            'total_appointments' => $appointments->count(),
            'total_dp'           => $appointments->sum('dp_amount'),
            'total_price'        => $appointments->sum('total_price'),
            'total_remaining'    => $appointments->where('remaining_paid', true)->sum(function ($a) {
                return $a->total_price - $a->dp_amount - $a->discount_amount;
            }),
            'confirmed'          => $appointments->whereIn('status', ['confirmed', 'in_progress', 'done'])->count(),
            'pending'            => $appointments->where('status', 'pending')->count(),
        ];

        // Per cabang
        $perBranch = $appointments->groupBy('branch_id')->map(function ($items, $key) {
            $branch = $items->first()->branch;
            return [
                'name'         => $branch?->name ?? 'N/A',
                'count'        => $items->count(),
                'total_dp'     => $items->sum('dp_amount'),
                'total_price'  => $items->sum('total_price'),
            ];
        })->values();

        // Per metode
        $perMethod = $appointments->groupBy('treatment_method_id')->map(function ($items, $key) {
            $method = $items->first()->treatmentMethod;
            return [
                'name'        => $method?->name ?? $items->first()->method_label,
                'count'       => $items->count(),
                'total_dp'    => $items->sum('dp_amount'),
                'total_price' => $items->sum('total_price'),
            ];
        })->values();

        // Per bulan (12 bulan terakhir)
        $monthly = collect(range(11, 0))->map(function ($i) {
            $date = now()->subMonths($i);
            $monthAppts = Appointment::whereYear('appointment_date', $date->year)
                ->whereMonth('appointment_date', $date->month)
                ->whereNotIn('status', ['cancelled'])
                ->get();
            return [
                'label'      => $date->translatedFormat('M Y'),
                'total_dp'   => $monthAppts->sum('dp_amount'),
                'count'      => $monthAppts->count(),
            ];
        });

        $branches = Branch::where('is_active', true)->get();
        $methods  = TreatmentMethod::where('is_active', true)->orderBy('name')->get();

        return view('admin.reports', compact(
            'summary', 'perBranch', 'perMethod', 'monthly',
            'branches', 'methods', 'startDate', 'endDate'
        ));
    }

    public function exportCsv(Request $request)
    {
        $startDate = $request->filled('start_date')
            ? \Carbon\Carbon::parse($request->start_date)
            : now()->startOfMonth();
            
        $endDate = $request->filled('end_date')
            ? \Carbon\Carbon::parse($request->end_date)
            : now()->endOfMonth();

        $appointments = Appointment::with(['patient', 'doctor', 'branch', 'payment'])
            ->whereBetween('appointment_date', [$startDate, $endDate])
            ->whereNotIn('status', ['cancelled'])
            ->when($request->filled('branch_id'), fn($q) => $q->where('branch_id', $request->branch_id))
            ->when($request->filled('method_id'), fn($q) => $q->where('treatment_method_id', $request->method_id))
            ->orderByDesc('appointment_date')
            ->get();

        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="laporan-keuangan-' . now()->format('Ymd') . '.csv"',
        ];

        $callback = function () use ($appointments) {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF));
            fputcsv($file, [
                'No. Booking', 'Pasien', 'Tanggal', 'Cabang', 'Dokter',
                'Metode', 'Total Harga', 'DP Dibayar', 'Sisa Bayar', 'Status',
            ]);
            foreach ($appointments as $apt) {
                fputcsv($file, [
                    $apt->booking_code,
                    $apt->patient->patient_name ?? '-',
                    $apt->appointment_date->format('d/m/Y'),
                    $apt->branch->name ?? '-',
                    $apt->doctor->name ?? '-',
                    $apt->method_label,
                    $apt->total_price,
                    $apt->dp_amount,
                    $apt->total_price - $apt->dp_amount,
                    $apt->status,
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}

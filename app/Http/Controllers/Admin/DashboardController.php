<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Patient;
use App\Models\Doctor;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $today     = today();
        $thisMonth = now()->month;
        $thisYear  = now()->year;

        // Stats utama
        $stats = [
            'booking_bulan_ini' => Appointment::whereMonth('created_at', $thisMonth)
                ->whereYear('created_at', $thisYear)->count(),
            'jadwal_hari_ini'   => Appointment::whereDate('appointment_date', $today)
                ->whereNotIn('status', ['cancelled'])->count(),
            'total_pasien'      => Patient::count(),
            'revenue_bulan_ini' => Appointment::whereMonth('created_at', $thisMonth)
                ->whereYear('created_at', $thisYear)
                ->whereHas('payment', fn($q) => $q->where('status', 'paid'))
                ->sum('dp_amount'),
        ];

        // Jadwal hari ini
        $jadwalHariIni = Appointment::with(['patient', 'doctor', 'branch'])
            ->whereDate('appointment_date', $today)
            ->whereNotIn('status', ['cancelled'])
            ->orderBy('appointment_time')
            ->get();

        // Status hari ini
        $statusHariIni = [
            'selesai'       => Appointment::whereDate('appointment_date', $today)->where('status', 'done')->count(),
            'confirmed'     => Appointment::whereDate('appointment_date', $today)->where('status', 'confirmed')->count(),
            'pending_bayar' => Appointment::whereDate('appointment_date', $today)->where('status', 'pending')->count(),
            'dibatalkan'    => Appointment::whereDate('appointment_date', $today)->where('status', 'cancelled')->count(),
        ];
        $statusHariIni['total'] = $statusHariIni['selesai'] + $statusHariIni['confirmed'] + $statusHariIni['pending_bayar'] + $statusHariIni['dibatalkan'];

        // Chart booking per minggu bulan ini
        $chartData = [];
        $startOfMonth = Carbon::now()->startOfMonth();
        for ($week = 0; $week < 4; $week++) {
            $start = $startOfMonth->copy()->addWeeks($week);
            $end   = $start->copy()->endOfWeek();
            $chartData[] = [
                'label' => 'M' . ($week + 1),
                'value' => Appointment::whereBetween('created_at', [$start, $end])->count(),
            ];
        }

        // Chart 14 hari terakhir
        $dailyChart = collect(range(13, 0))->map(function ($i) {
            $date = now()->subDays($i);
            return [
                'label' => $date->isoFormat('DD/MM'),
                'day'   => $date->isoFormat('dd'),
                'value' => Appointment::whereDate('appointment_date', $date)
                    ->whereNotIn('status', ['cancelled'])
                    ->count(),
            ];
        });

        // Booking terbaru - Gunakan get() karena tidak ada pagination
        $recentBookings = Appointment::with(['patient', 'doctor'])
            ->orderByDesc('created_at')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'stats',
            'jadwalHariIni',
            'chartData',
            'dailyChart',
            'statusHariIni',
            'recentBookings'
        ));
    }
}

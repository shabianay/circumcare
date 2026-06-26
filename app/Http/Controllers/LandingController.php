<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Doctor;
use App\Models\Appointment;
use App\Models\Patient;
use App\Models\TreatmentMethod;
use App\Models\Article;
use App\Models\Review;

class LandingController extends Controller
{
    public function index()
    {
        $stats = [
            'total_patients' => Patient::count() ?: 5000,
            'total_doctors'  => Doctor::where('is_active', true)->count() ?: 15,
            'total_branches' => Branch::where('is_active', true)->count(),
        ];

        $branches = Branch::where('is_active', true)->get();
        $featuredDoctor = Doctor::where('is_active', true)->first();
        $totalDone = Appointment::where('status', 'done')->count();

        // Tambahkan ini
        $treatmentMethods = TreatmentMethod::where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        // Ambil 3 artikel terbaru untuk ditampilkan
        $recentArticles = Article::where('is_active', true)
            ->orderByDesc('published_at')
            ->limit(3)
            ->get();
        // Hitung total artikel aktif (untuk tombol "Baca Semua Artikel")
        $totalArticles = Article::where('is_active', true)->count();

        $testimonials = Review::with('user')
            ->where('is_approved', true)
            ->latest()
            ->limit(6)
            ->get();

        return view('landing.index', compact(
            'stats',
            'branches',
            'featuredDoctor',
            'totalDone',
            'treatmentMethods',
            'recentArticles',
            'totalArticles',
            'testimonials'
        ));
    }
}

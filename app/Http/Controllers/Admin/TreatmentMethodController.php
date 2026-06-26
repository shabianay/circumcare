<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TreatmentMethod;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TreatmentMethodController extends Controller
{
    public function index()
    {
        $methods = TreatmentMethod::orderBy('sort_order')->orderBy('name')->get();
        return view('admin.treatment-methods', compact('methods'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'             => 'required|string|max:100',
            'description'      => 'nullable|string',
            'price'            => 'required|numeric|min:0',
            'icon'             => 'nullable|string|max:10',
            'tag'              => 'nullable|string|max:50',
            'duration_minutes' => 'nullable|integer|min:1',
            'sort_order'       => 'nullable|integer|min:0',
        ], [
            'name.required'  => 'Nama metode wajib diisi.',
            'price.required' => 'Harga wajib diisi.',
            'price.numeric'  => 'Harga harus berupa angka.',
        ]);

        $code = Str::slug($request->name, '_');

        // Pastikan code unik
        $originalCode = $code;
        $counter = 1;
        while (TreatmentMethod::where('code', $code)->exists()) {
            $code = $originalCode . '_' . $counter;
            $counter++;
        }

        TreatmentMethod::create([
            'code'             => $code,
            'name'             => $request->name,
            'description'      => $request->description,
            'price'            => $request->price,
            'icon'             => $request->icon ?: '⚡',
            'tag'              => $request->tag,
            'duration_minutes' => $request->duration_minutes,
            'sort_order'       => $request->sort_order ?? 0,
            'is_active'        => $request->boolean('is_active', true),
        ]);

        return back()->with('success', 'Metode sunat berhasil ditambahkan.');
    }

    public function update(Request $request, TreatmentMethod $treatmentMethod)
    {
        $request->validate([
            'name'             => 'required|string|max:100',
            'description'      => 'nullable|string',
            'price'            => 'required|numeric|min:0',
            'icon'             => 'nullable|string|max:10',
            'tag'              => 'nullable|string|max:50',
            'duration_minutes' => 'nullable|integer|min:1',
            'sort_order'       => 'nullable|integer|min:0',
        ], [
            'name.required'  => 'Nama metode wajib diisi.',
            'price.required' => 'Harga wajib diisi.',
            'price.numeric'  => 'Harga harus berupa angka.',
        ]);

        $treatmentMethod->update([
            'name'             => $request->name,
            'description'      => $request->description,
            'price'            => $request->price,
            'icon'             => $request->icon ?: '⚡',
            'tag'              => $request->tag,
            'duration_minutes' => $request->duration_minutes,
            'sort_order'       => $request->sort_order ?? 0,
            'is_active'        => $request->boolean('is_active'),
        ]);

        return back()->with('success', 'Metode sunat berhasil diperbarui.');
    }

    public function toggleStatus(TreatmentMethod $treatmentMethod)
    {
        $treatmentMethod->update(['is_active' => !$treatmentMethod->is_active]);

        $status = $treatmentMethod->is_active ? 'diaktifkan' : 'dinonaktifkan';
        return back()->with('success', "Metode {$treatmentMethod->name} berhasil {$status}.");
    }

    public function destroy(TreatmentMethod $treatmentMethod)
    {
        $hasAppointments = $treatmentMethod->appointments()->exists();

        if ($hasAppointments) {
            return back()->with(
                'error',
                'Tidak bisa menghapus metode yang sudah memiliki riwayat appointment. Nonaktifkan saja.'
            );
        }

        $name = $treatmentMethod->name;
        $treatmentMethod->delete();

        return back()->with('success', "Metode {$name} berhasil dihapus.");
    }
}

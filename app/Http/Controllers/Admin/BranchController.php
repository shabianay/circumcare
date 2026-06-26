<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use Illuminate\Http\Request;

class BranchController extends Controller
{
    public function index()
    {
        $branches = Branch::withCount('appointments')->get();
        return view('admin.branches', compact('branches'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'       => 'required|string|max:100',
            'address'    => 'required|string',
            'city'       => 'required|string|max:100',
            'phone'      => 'nullable|string|max:20',
            'open_time'  => 'required',
            'close_time' => 'required|after:open_time',
            'open_days'  => 'required|array|min:1',
        ]);

        Branch::create([
            'name'       => $request->name,
            'slug'       => \Str::slug($request->name),
            'address'    => $request->address,
            'city'       => $request->city,
            'phone'      => $request->phone,
            'open_time'  => $request->open_time,
            'close_time' => $request->close_time,
            'open_days'  => $request->open_days,
            'is_active'  => true,
        ]);

        return back()->with('success', 'Cabang berhasil ditambahkan.');
    }

    public function update(Request $request, Branch $branch)
    {
        $request->validate([
            'name'       => 'required|string|max:100',
            'address'    => 'required|string',
            'city'       => 'required|string|max:100',
            'open_time'  => 'required',
            'close_time' => 'required|after:open_time',
        ]);

        $branch->update([
            'name'       => $request->name,
            'address'    => $request->address,
            'city'       => $request->city,
            'phone'      => $request->phone,
            'open_time'  => $request->open_time,
            'close_time' => $request->close_time,
            'is_active'  => $request->boolean('is_active'),
        ]);

        return back()->with('success', 'Cabang berhasil diperbarui.');
    }

    public function destroy(Branch $branch)
    {
        $hasActiveAppointments = $branch->appointments()
            ->whereNotIn('status', ['cancelled', 'done'])
            ->exists();

        if ($hasActiveAppointments) {
            return back()->with(
                'error',
                'Tidak bisa menghapus cabang yang masih memiliki appointment aktif. Nonaktifkan cabang terlebih dahulu.'
            );
        }

        $name = $branch->name;
        $branch->delete();

        return back()->with('success', "Cabang {$name} berhasil dihapus.");
    }

    public function toggleStatus(Branch $branch)
    {
        $branch->update(['is_active' => !$branch->is_active]);

        $status = $branch->is_active ? 'diaktifkan' : 'dinonaktifkan';
        return back()->with('success', "Cabang {$branch->name} berhasil {$status}.");
    }
}

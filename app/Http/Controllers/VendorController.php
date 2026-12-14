<?php

namespace App\Http\Controllers;

use App\Models\Vendor;
use Illuminate\Http\Request;

class VendorController extends Controller
{
    // READ: menampilkan daftar vendor
    public function index()
    {
        $vendors = Vendor::all();

        return view('vendor.index', compact('vendors'));
    }

    // Menampilkan formulir tambah vendor
    public function create()
    {
        return view('vendor.create');
    }

    // CREATE: menyimpan vendor baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_perusahaan' => 'required|string|max:255',
            'alamat' => 'required|string|max:255',
            'pic' => 'required|string|max:255',
            'kontak' => 'required|string|max:30',
            'status' => 'required|in:Aktif,Nonaktif',
        ]);

        Vendor::create($validated);

        return redirect()
            ->route('vendor.index')
            ->with('success', 'Vendor berhasil ditambahkan.');
    }

    // Menampilkan formulir edit
    public function edit(Vendor $vendor)
    {
        return view('vendor.edit', compact('vendor'));
    }

    // UPDATE: menyimpan perubahan vendor
    public function update(Request $request, Vendor $vendor)
    {
        $validated = $request->validate([
            'nama_perusahaan' => 'required|string|max:255',
            'alamat' => 'required|string|max:255',
            'pic' => 'required|string|max:255',
            'kontak' => 'required|string|max:30',
            'status' => 'required|in:Aktif,Nonaktif',
        ]);

        $vendor->update($validated);

        return redirect()
            ->route('vendor.index')
            ->with('success', 'Vendor berhasil diperbarui.');
    }

    // DELETE: menghapus vendor (khusus admin)
public function destroy(Vendor $vendor)
{
    if (auth()->user()->role !== 'admin') {
        return redirect()
            ->route('vendor.index')
            ->with('error', 'Anda tidak memiliki akses untuk menghapus vendor.');
    }

    $vendor->delete();

    return redirect()
        ->route('vendor.index')
        ->with('success', 'Vendor berhasil dihapus.');
}
}

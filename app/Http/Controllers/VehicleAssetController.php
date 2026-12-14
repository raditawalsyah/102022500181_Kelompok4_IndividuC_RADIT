<?php

namespace App\Http\Controllers;

use App\Models\VehicleAsset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class VehicleAssetController extends Controller
{
    public function index()
    {
        $vehicle_asset = VehicleAsset::query()->orderBy('Nomor_Seri')->get();

        return response()->json($vehicle_asset);
    }

    public function show(VehicleAsset $vehicle_asset)
    {
        return response()->json($vehicle_asset);
    }

    public function daftarKendaraan()
    {
        Gate::authorize('viewAny', VehicleAsset::class);
        $vehicle_asset = VehicleAsset::query()->orderBy('Nomor_Seri')->get();

        return view('vehicle_asset.daftar_kendaraan', compact('vehicle_asset'));
    }

    public function tambahBaru()
    {
        Gate::authorize('create', VehicleAsset::class);

        return view('vehicle_asset.formulirDaftarKendaraan');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'Nomor_Seri' => ['required', 'string', 'max:120', 'unique:vehicle_asset,Nomor_Seri'],
            'Jenis_Kendaraan' => ['required', 'string', 'max:120'],
            'Kondisi' => ['required', 'string', 'max:120'],
            'Tanggal_Akhir_Perawatan' => ['required', 'date'],
        ]);

        $vehicle_asset = VehicleAsset::create($validated);

        return response()->json($vehicle_asset, 201);
    }

    public function simpanBaru(Request $request)
    {
        Gate::authorize('create', VehicleAsset::class);
        $validated = $request->validate([
            'Nomor_Seri' => ['required', 'string', 'max:120', 'unique:vehicle_asset,Nomor_Seri'],
            'Jenis_Kendaraan' => ['required', 'string', 'max:120'],
            'Kondisi' => ['required', 'string', 'max:120'],
            'Tanggal_Akhir_Perawatan' => ['required', 'date'],
        ]);

        VehicleAsset::create($validated);

        return redirect()->route('vehicle_asset.daftar_kendaraan')
            ->with('success', 'Kendaraan berhasil ditambahkan.');
    }

    public function editKendaraan(VehicleAsset $vehicle_asset)
    {
        Gate::authorize('update', $vehicle_asset);

        return view('vehicle_asset.editKendaraan', compact('vehicle_asset'));
    }

    public function update(Request $request, VehicleAsset $vehicle_asset)
    {
        $validated = $request->validate([
            'Kondisi' => ['required', 'string', 'max:120'],
            'Tanggal_Akhir_Perawatan' => ['required', 'date'],
        ]);

        $vehicle_asset->update($validated);

        return response()->json($vehicle_asset);
    }

    public function destroy(VehicleAsset $vehicle_asset)
    {
        $vehicle_asset->delete();

        return response()->json(['message' => 'Data kendaraan berhasil dihapus.']);
    }
}

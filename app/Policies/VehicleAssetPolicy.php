<?php

namespace App\Policies;

use App\Models\User;
use App\Models\VehicleAsset;

class VehicleAssetPolicy
{
    // Admin dan Petugas boleh melihat daftar kendaraan
    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['admin', 'petugas']);
    }

    // Admin dan Petugas boleh menambahkan kendaraan
    public function create(User $user): bool
    {
        return in_array($user->role, ['admin', 'petugas']);
    }

    // Admin dan Petugas boleh mengubah data kendaraan
    public function update(User $user, VehicleAsset $vehicleAsset): bool
    {
        return in_array($user->role, ['admin', 'petugas']);
    }

    // Hanya Admin yang boleh menghapus kendaraan
    public function delete(User $user, VehicleAsset $vehicleAsset): bool
    {
        return $user->role === 'admin';
    }
}

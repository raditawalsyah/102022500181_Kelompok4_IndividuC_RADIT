<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VehicleAsset extends Model
{
    protected $table = 'vehicle_asset';

    protected $primaryKey = 'Nomor_Seri';
    public $incrementing = false;
    protected $keyType = 'string';

    public $timestamps = false;

    protected $fillable = [
        'Nomor_Seri',
        'Jenis_Kendaraan',
        'Kondisi',
        'Tanggal_Akhir_Perawatan',
    ];

    protected $casts = [
        'Tanggal_Akhir_Perawatan' => 'date:Y-m-d',
    ];
}

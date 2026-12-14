<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vendor extends Model
{
    protected $table = 'vendor';

    protected $fillable = [
        'nama_perusahaan',
        'alamat',
        'pic',
        'kontak',
        'status',
    ];

    public $timestamps = false;
}

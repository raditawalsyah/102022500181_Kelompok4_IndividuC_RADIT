<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vendor', function (Blueprint $table) {
            $table->id();
            $table->string('nama_perusahaan', 255);
            $table->string('alamat', 255);
            $table->string('pic', 255);
            $table->string('kontak', 30);
            $table->string('status', 20);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vendor');
    }
};

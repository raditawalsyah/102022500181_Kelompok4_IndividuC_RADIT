
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vehicle_asset', function (Blueprint $table) {
            $table->string('Nomor_Seri', 120)->primary();
            $table->string('Jenis_Kendaraan', 120);
            $table->string('Kondisi', 120);
            $table->date('Tanggal_Akhir_Perawatan');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vehicle_asset');
    }
};

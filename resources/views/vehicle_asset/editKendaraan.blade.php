<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kendaraan</title>
    <link rel="stylesheet" href="{{asset('css/style.css')}}">
</head>
<body>
    <nav class="nav2">
        <a href="{{ route('vehicle_asset.daftar_kendaraan') }}">Kembali ke Vehicle Asset</a>
        <a href="{{ route('dashboard') }}">Dashboard</a>
    </nav>
    <header class="headerForm">
        <h1 class="headingForm">Edit Data Kendaraan</h1>
    </header>
    <main class="form">
    @if (session('error'))
        <p class="message error" role="alert">{{ session('error') }}</p>
    @endif

    <form action="{{ route('vehicle_asset.update', $vehicle_asset->Nomor_Seri) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="labelForm">
            <label for="Kondisi">Kondisi:</label>
            <input type="text"
                id="Kondisi"
                name="Kondisi"
                maxlength="120"
                required
                value="{{ old('Kondisi', $vehicle_asset->Kondisi) }}">

            @error('Kondisi')
                <p class="message error">{{ $message }}</p>
            @enderror
        </div>

        <div class="labelForm">
            <label for="Tanggal_Akhir_Perawatan">
                Tanggal Akhir Perawatan:
            </label>

            <input type="date"
                id="Tanggal_Akhir_Perawatan"
                name="Tanggal_Akhir_Perawatan"
                required
                value="{{ old('Tanggal_Akhir_Perawatan', $vehicle_asset->Tanggal_Akhir_Perawatan?->format('Y-m-d')) }}">

            @error('Tanggal_Akhir_Perawatan')
                <p class="message error">{{ $message }}</p>
            @enderror
        </div>
        <button type="submit">Simpan Perubahan</button>
        <a class="button-link secondary" href="{{ route('vehicle_asset.daftar_kendaraan') }}">Batal</a>
    </form>
    </main>
</body>
</html>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulir Kendaraan Baru</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <nav class="nav2">
        <a href="{{ route('vehicle_asset.daftar_kendaraan') }}">Kembali</a>
        <a href="{{ route('dashboard') }}">Dashboard</a>
    </nav>

    <header class="headerForm">
        <h1 class="headingForm">Formulir Daftar Kendaraan Baru</h1>
    </header>

    <main class="form">
        @if (session('error'))
            <p class="message error" role="alert">{{ session('error') }}</p>
        @endif

        <form action="{{ route('vehicle_asset.simpanBaru') }}" method="POST">
            @csrf

            <div class="labelForm">
                <label for="Nomor_Seri">Nomor Seri:</label>
                <input type="text" id="Nomor_Seri" name="Nomor_Seri" maxlength="120" required
                       value="{{ old('Nomor_Seri') }}">
                @error('Nomor_Seri')
                    <p class="message error" role="alert">{{ $message }}</p>
                @enderror
            </div>

            <div class="labelForm">
                <label for="Jenis_Kendaraan">Jenis Kendaraan:</label>
                <input type="text" id="Jenis_Kendaraan" name="Jenis_Kendaraan" maxlength="120" required
                       value="{{ old('Jenis_Kendaraan') }}">
                @error('Jenis_Kendaraan')
                    <p class="message error" role="alert">{{ $message }}</p>
                @enderror
            </div>

            <div class="labelForm">
                <label for="Kondisi">Kondisi:</label>
                <input type="text" id="Kondisi" name="Kondisi" maxlength="120" required
                       value="{{ old('Kondisi') }}">
                @error('Kondisi')
                    <p class="message error" role="alert">{{ $message }}</p>
                @enderror
            </div>

            <div class="labelForm">
                <label for="Tanggal_Akhir_Perawatan">Tanggal Akhir Perawatan:</label>
                <input type="date" id="Tanggal_Akhir_Perawatan" name="Tanggal_Akhir_Perawatan" required
                       value="{{ old('Tanggal_Akhir_Perawatan') }}">
                @error('Tanggal_Akhir_Perawatan')
                    <p class="message error" role="alert">{{ $message }}</p>
                @enderror
            </div>

            <button class="buttonSubmit" type="submit">Kirim</button>
        </form>
    </main>
</body>
</html>

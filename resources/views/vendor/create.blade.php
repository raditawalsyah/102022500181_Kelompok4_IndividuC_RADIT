<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Vendor</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>
    <header>
        <h1>Sistem Inventaris</h1>
    </header>

    <main>
        <section>
            <h2>Tambah Vendor / Supplier</h2>

            @if ($errors->any())
            <ul>
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
            @endif

            <form action="{{ route('vendor.store') }}" method="POST">
                @csrf

                <div>
                    <label for="nama_perusahaan">Nama Perusahaan</label>
                    <input type="text" id="nama_perusahaan"
                        name="nama_perusahaan"
                        value="{{ old('nama_perusahaan') }}" required>
                </div>

                <div>
                    <label for="alamat">Alamat</label>
                    <input type="text" id="alamat" name="alamat"
                        value="{{ old('alamat') }}" required>
                </div>

                <div>
                    <label for="pic">Nama PIC</label>
                    <input type="text" id="pic" name="pic"
                        value="{{ old('pic') }}" required>
                </div>

                <div>
                    <label for="kontak">Kontak PIC</label>
                    <input type="number" id="kontak" name="kontak"
                        value="{{ old('kontak') }}" required>
                </div>

                <div>
                    <label for="status">Status</label>
                    <select id="status" name="status" required>
                        <option value="Aktif"
                            {{ old('status') == 'Aktif' ? 'selected' : '' }}>
                            Aktif
                        </option>
                        <option value="Nonaktif"
                            {{ old('status') == 'Nonaktif' ? 'selected' : '' }}>
                            Nonaktif
                        </option>
                    </select>
                </div>

                <button type="submit">Simpan</button>
                <a href="{{ route('vendor.index') }}" class="button">Kembali</a>
            </form>
        </section>
    </main>
</body>

</html>
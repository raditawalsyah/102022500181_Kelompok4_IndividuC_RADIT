<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Vendor - Sistem Inventaris</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>

    <header>
        <h1>Sistem Inventaris</h1>

        <div>
            <p>
                Selamat datang,
                <strong>{{ Auth::user()->name }}</strong>
            </p>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit">Logout</button>
            </form>
        </div>
    </header>

    <nav class="navbar" style="text-align:center">
        <a href="{{ route('dashboard') }}">Dashboard</a>
        <a href="{{ route('barang.index') }}">Barang</a>
        <a href="{{ route('vendor.index') }}">Vendor</a>
        <a href="{{ route('vehicle_asset.daftar_kendaraan') }}">Armada</a>
        <a href="{{ route('rak.index') }}">Gudang</a>
    </nav>


    <main>
        <section>
            <h2>Data Vendor / Supplier</h2>
            <p>Halaman untuk mengelola data vendor atau supplier.</p>

            @if (session('success'))
            <p>{{ session('success') }}</p>
            @endif

            @if (session('error'))
            <p style="color: red;">{{ session('error') }}</p>
            @endif

            @if ($errors->any())
            <ul>
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
            @endif

            <a href="{{ route('vendor.create') }}" class="button">
                + Tambah Vendor
            </a>

            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Perusahaan</th>
                        <th>Alamat</th>
                        <th>PIC</th>
                        <th>Kontak</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($vendors as $vendor)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $vendor->nama_perusahaan }}</td>
                        <td>{{ $vendor->alamat }}</td>
                        <td>{{ $vendor->pic }}</td>
                        <td>{{ $vendor->kontak }}</td>
                        <td>{{ $vendor->status }}</td>
                        <td>
                            {{-- Tombol Edit tersedia untuk Admin dan Petugas --}}
                            <a href="{{ route('vendor.edit', $vendor->id) }}">
                                Edit
                            </a>

                            {{-- Tombol Hapus hanya tersedia untuk Admin --}}
                            @if (Auth::user()->role === 'admin')
                                <form action="{{ route('vendor.destroy', $vendor->id) }}"
                                    method="POST"
                                    style="display:inline"
                                    onsubmit="return confirm('Yakin ingin menghapus vendor ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit">Hapus</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7">Belum ada data vendor.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </section>
    </main>

    <footer>
        <p>Sistem Inventaris | Modul Vendor / Supplier</p>
    </footer>
</body>

</html>
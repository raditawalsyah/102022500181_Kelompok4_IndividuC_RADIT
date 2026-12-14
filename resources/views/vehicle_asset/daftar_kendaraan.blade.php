<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Armada Operasional Gudang</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <nav class="nav2">
        <a href="{{ route('dashboard') }}">Dashboard</a>
        <a href="{{ route('vehicle_asset.daftar_kendaraan') }}">Daftar Kendaraan</a>
        <form action="{{ route('logout') }}" method="POST" style="display:inline">
            @csrf
            <button type="submit">Keluar</button>
        </form>
    </nav>

    <header class="header2">
        <h1>Vehicle Asset</h1>
    </header>

    <div class="image2">
        <img src="{{ asset('css/warehouse.jpg') }}" alt="Rak gudang">
    </div>

    <main class="section2">
        <p>Daftar kendaraan yang terdaftar di dalam Gudang yang sedang beroperasi.</p>

        @if (session('success'))
            <p class="message success" role="status">{{ session('success') }}</p>
        @endif

        @if (session('error'))
            <p class="message error" role="alert">{{ session('error') }}</p>
        @endif

        <div class="table-wrap">
            <table class="tabelKendaraan">
                <thead>
                    <tr>
                        <th>Nomor Seri</th>
                        <th>Jenis Kendaraan</th>
                        <th>Kondisi</th>
                        <th>Tanggal Akhir Perawatan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($vehicle_asset as $row)
                        <tr>
                            <td>{{ $row->Nomor_Seri }}</td>
                            <td>{{ $row->Jenis_Kendaraan }}</td>
                            <td>{{ $row->Kondisi }}</td>
                            <td>{{ $row->Tanggal_Akhir_Perawatan?->format('Y-m-d') }}</td>
                            <td>
                                <div class="row-actions">
                                    @can('update', $row)
                                        <a class="button-link small" href="{{ route('vehicle_asset.editKendaraan', $row->Nomor_Seri) }}">Edit</a>
                                    @endcan

                                    @can('delete', $row)
                                        <form action="{{ route('vehicle_asset.hapusKendaraan', $row->Nomor_Seri) }}" method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus kendaraan ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button class="button-danger small" type="submit">Hapus</button>
                                        </form>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5">Belum ada data kendaraan di database.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @can('create', App\Models\VehicleAsset::class)
            <a class="button-link" href="{{ route('vehicle_asset.tambahBaru') }}">Tambah Kendaraan</a>
        @endcan
    </main>

    <footer class="footer2">
        <p>Temukan kantor kami di lokasi berikut</p>
        <img src="{{ asset('css/mapKantor.png') }}" alt="Peta lokasi kantor">
        <ul>
            <li>Rakrian Mahesa Arby</li>
            <li>102022530024</li>
            <li>SI-49-06</li>
        </ul>
    </footer>
</body>
</html>

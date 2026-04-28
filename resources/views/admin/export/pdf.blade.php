


<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #000; padding: 6px; }
        th { background: #f0f0f0; }
    </style>
</head>
<body>
    <h2 style="text-align:center;">LAPORAN PENGADUAN</h2>
    <p>Tanggal Cetak: {{ \Carbon\Carbon::now()->format('d-m-Y H:i:s') }}</p>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Kategori</th>
                <th>Judul</th>
                <th>Isi</th>
                <th>Foto</th>
                <th>Lokasi</th>
                <th>Status</th>
                <th>Ditanggapi Oleh</th>
                <th>Tanggal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $item)
                @php
                    // ambil tanggapan terakhir
                    $lastResponse = $item->tanggapan->last();
                @endphp

                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->user->nama ?? '-' }}</td>
                    <td>{{ $item->kategori->nama_kategori ?? '-' }}</td>
                    <td>{{ $item->judul_laporan }}</td>
                    <td>{{ \Illuminate\Support\Str::limit($item->isi_laporan, 80) }}</td>

                    <td style="text-align:center;">
                        @if(!empty($item->foto))
                            @php
                                $storagePath = storage_path('app/public/' . $item->foto);
                                $imgSrc = null;
                                if (file_exists($storagePath)) {
                                    $type = pathinfo($storagePath, PATHINFO_EXTENSION);
                                    $data = base64_encode(file_get_contents($storagePath));
                                    $imgSrc = 'data:image/' . $type . ';base64,' . $data;
                                }
                            @endphp
                            @if($imgSrc)
                                <img src="{{ $imgSrc }}" width="80" alt="foto" />
                            @else
                                -
                            @endif
                        @else
                            -
                        @endif
                    </td>

                    <td>{{ $item->lokasi ?? '-' }}</td>
                    <td>{{ ucfirst($item->status) }}</td>

                    <!-- Kolom Tanggapan Oleh -->
                    <td>
                        {{ $lastResponse ? ($lastResponse->user->nama ?? '-') : '-' }}
                    </td>

                    <td>{{ \Carbon\Carbon::parse($item->tanggal_pengaduan)->format('d-m-Y') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>

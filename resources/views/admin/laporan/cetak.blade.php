<!DOCTYPE html>
<html>
<head>
    <title>Laporan Absensi</title>
    <style>
        @page {
            margin: 45mm 15mm 20mm 15mm; /* Margin atas diperbesar untuk ruang header fixed */
        }
        body { 
            font-family: 'Helvetica', 'Arial', sans-serif; 
            margin: 0;
            padding: 0;
            color: #333;
            line-height: 1.4;
        }
        header { 
            position: fixed; 
            top: -35mm; /* Posisi di dalam margin atas @page */
            left: 0; 
            right: 0; 
            height: 30mm; 
            border-bottom: 2px solid #333;
            padding-bottom: 5px;
        }
        .logo {
            float: left;
            height: 50px;
            max-width: 120px;
            object-fit: contain;
        }
        .company-info {
            float: right;
            text-align: right;
            width: 75%;
        }
        .company-name {
            font-size: 16px;
            font-weight: bold;
            color: #1a56db;
            margin-bottom: 2px;
        }
        .company-address {
            font-size: 8px;
            color: #555;
            line-height: 1.2;
        }
        h1 { 
            text-align: center; 
            font-size: 14px; 
            margin-top: 0; /* Dimulai setelah margin @page */
            margin-bottom: 20px;
            text-transform: uppercase;
        }
        table { 
            width: 100%; 
            border-collapse: collapse; 
            table-layout: fixed;
        }
        th, td { 
            border: 1px solid #999; 
            padding: 5px 3px; 
            text-align: left; 
            font-size: 9px;
            word-wrap: break-word;
        }
        th { 
            background-color: #f0f0f0; 
            font-weight: bold;
            text-align: center;
        }
        /* Pengaturan lebar kolom Portrait A4 */
        .col-no { width: 30px; }
        .col-nama { width: auto; }
        .col-divisi { width: 100px; }
        .col-tanggal { width: 90px; }
        .col-masuk { width: 60px; }
        .col-keluar { width: 60px; }

        .footer {
            position: fixed;
            bottom: -10mm;
            left: 0;
            right: 0;
            height: 10mm;
            text-align: center;
            font-size: 8px;
            color: #777;
            border-top: 1px solid #eee;
            padding-top: 5px;
        }
        .pagenum:before {
            content: counter(page);
        }
        /* Mencegah row terpotong di tengah halaman */
        tr { page-break-inside: avoid; }
        thead { display: table-header-group; } /* Mengulang header tabel di setiap halaman */
    </style>
</head>
<body>
    <header>
        <img src="{{ public_path('images/logo.jpg') }}" class="logo" alt="{{ config('app.name') }}">
        <div class="company-info">
            <div class="company-name">{{ config('company.name') }}</div>
            <div class="company-address">
                {{ config('company.address') }}<br>
                Telp: {{ config('company.phone') }} | Email: {{ config('company.email') }}
            </div>
        </div>
    </header>

    <div class="footer">
        Halaman <span class="pagenum"></span> - Dicetak pada: {{ now()->format('d/m/Y H:i') }}
    </div>

    <h1>{{ $judul }}</h1>

    <table>
        <thead>
            <tr>
                <th class="col-no">No</th>
                <th class="col-nama">Nama Karyawan</th>
                <th class="col-divisi">Divisi</th>
                <th class="col-tanggal">Tanggal</th>
                <th class="col-masuk">Jam Masuk</th>
                <th class="col-keluar">Jam Keluar</th>
            </tr>
        </thead>
        <tbody>
            @php $no = 1; @endphp
            @foreach ($absensi as $karyawan_id => $kumpulan_absensi)
                @foreach($kumpulan_absensi as $data)
                    <tr>
                        <td style="text-align: center;">{{ $no++ }}</td>
                        <td>{{ $data->user->name }}</td>
                        <td>{{ $data->user?->divisi?->nama_divisi ?? '-' }}</td>
                        <td>{{ \Carbon\Carbon::parse($data->tanggal)->isoFormat('D MMM YYYY') }}</td>
                        <td style="text-align: center;">{{ $data->jam_masuk }}</td>
                        <td style="text-align: center;">{{ $data->jam_keluar ?? '-' }}</td>
                    </tr>
                @endforeach
            @endforeach
        </tbody>
    </table>
</body>
</html>

<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Laporan Cuti Karyawan</title>
    <style>
        body { font-family: sans-serif; font-size: 11px; color: #333; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #333; padding-bottom: 10px; }
        .header h1 { margin: 0; font-size: 18px; text-transform: uppercase; }
        .header p { margin: 5px 0 0; font-size: 12px; }
        
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f4f4f4; font-weight: bold; text-transform: uppercase; font-size: 10px; }
        tr:nth-child(even) { background-color: #f9f9f9; }
        
        .footer { position: fixed; bottom: 0; left: 0; right: 0; font-size: 9px; text-align: right; color: #777; border-top: 1px solid #ddd; padding-top: 5px; }
        .badge { padding: 2px 5px; border-radius: 3px; font-size: 9px; }
        .badge-green { background-color: #d1fae5; color: #065f46; }
        
        .summary { margin-top: 20px; width: 40%; float: right; }
        .summary table { border: none; }
        .summary td { border: none; padding: 2px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Laporan Rekapitulasi Cuti Karyawan</h1>
        <p>
            Departemen: {{ $departmentName ?? 'Semua Departemen' }} | 
            Periode: {{ $periodLabel }}
        </p>
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="20%">Nama Karyawan</th>
                <th width="15%">Departemen</th>
                <th width="15%">Jenis Cuti</th>
                <th width="25%">Tanggal Cuti</th>
                <th width="10%" style="text-align: center;">Durasi</th>
                <th width="10%">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($requests as $index => $req)
                <tr>
                    <td style="text-align: center;">{{ $index + 1 }}</td>
                    <td>
                        <strong>{{ $req->user->name }}</strong>
                    </td>
                    <td>{{ $req->user->divisi->nama_divisi ?? '-' }}</td>
                    <td>{{ $req->leaveType->name }}</td>
                    <td>
                        {{ $req->start_date->format('d/m/Y') }} - {{ $req->end_date->format('d/m/Y') }}
                    </td>
                    <td style="text-align: center;">{{ $req->duration }} hari</td>
                    <td>{{ ucfirst($req->status) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align: center; padding: 20px;">Tidak ada data cuti untuk periode ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="summary">
        <table>
            <tr>
                <td><strong>Total Pengajuan:</strong></td>
                <td>{{ count($requests) }}</td>
            </tr>
            <tr>
                <td><strong>Total Hari Cuti:</strong></td>
                <td>{{ $requests->sum('duration') }} Hari</td>
            </tr>
            <tr>
                <td><strong>Dicetak Oleh:</strong></td>
                <td>{{ auth()->user()->name }}</td>
            </tr>
            <tr>
                <td><strong>Tanggal Cetak:</strong></td>
                <td>{{ now()->format('d F Y H:i') }}</td>
            </tr>
        </table>
    </div>

    <div class="footer">
        Dicetak otomatis oleh {{ config('app.name') }} | Halaman <script type="text/php">if (isset($pdf)) { echo $pdf->get_page_number() . ' / ' . $pdf->get_page_count(); }</script>
    </div>
</body>
</html>

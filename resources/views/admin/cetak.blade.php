<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Peminjaman</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
            color: #333;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
        }

        .header h2 {
            margin: 0;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        .table th, .table td {
            border: 1px solid #ccc;
            padding: 10px;
            font-size: 14px;
        }

        .table th {
            background-color: #f5f5f5;
            text-align: left;
        }

        .status {
            font-weight: bold;
        }

        .footer {
            margin-top: 40px;
            text-align: right;
        }
    </style>
</head>
<body onload="window.print()">

    <div class="header">
        <h2>LAPORAN PEMINJAMAN ALAT</h2>
        <p>Tanggal Cetak: {{ date('d M Y') }}</p>
    </div>

    <table class="table">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Peminjam</th>
                <th>Alat</th>
                <th>Tanggal Pinjam</th>
                <th>Tanggal Kembali</th>
                <th>Status</th>
                <th>Dikembalikan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($peminjamans as $index => $p)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $p->user->name }}</td>
                <td>{{ $p->alat->nama_alat }}</td>
                <td>{{ $p->tanggal_pinjam }}</td>
                <td>{{ $p->tanggal_kembali }}</td>
                <td class="status">
                    @if($p->status == 'menunggu')
                        Menunggu
                    @elseif($p->status == 'disetujui')
                        Dipinjam
                    @elseif($p->status == 'ditolak')
                        Ditolak
                    @elseif($p->status == 'kembali')
                        Selesai
                    @endif
                </td>
                <td>
                    @if($p->status == 'kembali')
                        {{ $p->tgl_dikembalikan }}
                    @else
                        -
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>{{ date('d M Y') }}</p>
        <br><br><br>
        <p>( Admin )</p>
    </div>

</body>
</html>
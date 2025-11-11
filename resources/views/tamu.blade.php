<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Tamu Hotel</title>
    <style>
        /* CSS dasar agar tabel terlihat lebih rapi */
        table {
            border-collapse: collapse;
            width: 100%;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>
    <h2>Daftar Tamu</h2>
    
    @if ($tamu->isEmpty())
        <p>Belum ada data tamu yang tercatat.</p>
    @else
        <table border="1" cellpadding="5" cellspacing="0">
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>No. Kamar</th>
                <th>Tanggal Check In</th>
                <th>Tanggal Check Out</th>
                <th>Status Pembayaran</th> 
            </tr>

            @foreach ($tamu as $tm)
            <tr>
                <td>{{ $tm->id }}</td>
                <td>{{ $tm->namatm }}</td>
                <td>{{ $tm->nokamar }}</td>
                <td>{{ $tm->tgli }}</td>
                <td>{{ $tm->tglo }}</td>
                <td>{{ $tm->status }}</td>
            </tr>
            @endforeach
        </table>
    @endif
    
    <hr>
    <p><a href="{{ route('tamu_create') }}">Tambah Data Tamu Baru</a></p>

</body>
</html>
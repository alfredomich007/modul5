<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Input Tamu</title>
</head>
<body>
    <h2>Input Data Tamu</h2>

    <form action="{{ route('tamu_store') }}" method="POST">
        @csrf
        
        <label>Nama:</label><br>
        <input type="text" name="namatm" required><br><br>

        <label>No. Kamar:</label><br>
        <input type="text" name="nokamar" required><br><br>

        <label>Tanggal Check In:</label><br>
        <input type="date" name="tgli" required><br><br>

        <label>Tanggal Check Out:</label><br>
        <input type="date" name="tglo" required><br><br>

        <label>Status Pembayaran:</label><br>
        <input type="text" name="status" required><br><br>

        <button type="submit">Simpan Data Tamu</button>
    </form>
    
    <hr>
    <p><a href="{{ route('daftar_tamu') }}">Lihat Daftar Tamu</a></p>

</body>
</html>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Input Data Tamu</title>
</head>
<body>

    <h2>Input Data Tamu</h2>
    
    <form action="{{ route('tamu_store') }}" method="POST"> 
        @csrf 
        
        <label for="nama_tamu">Nama Tamu:</label><br>
        <input type="text" id="nama_tamu" name="namatm" required><br><br>
        
        <label for="nokamar">No. Kamar:</label><br>
        <input type="text" id="nokamar" name="nokamar" required><br><br>
        
        <label for="tgli">Tanggal Check In:</label><br>
        <input type="date" id="tgli" name="tgli" required><br><br>
        
        <label for="tglo">Tanggal Check Out:</label><br>
        <input type="date" id="tglo" name="tglo" required><br><br>
        
        <label for="status">Status Pembayaran:</label><br>
        <input type="text" id="status" name="status" required><br><br>
        
        <button type="submit">Simpan Data Tamu</button>
    </form>
    
    <hr>
    <p><a href="{{ route('daftar_tamu') }}">Lihat Daftar Tamu</a></p>
</body>
</html>
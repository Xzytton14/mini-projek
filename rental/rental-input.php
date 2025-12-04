<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rental Mobil</title>
</head>
<body>
    
<!--menggunakan metode post untuk mendapatkan data dari client dan action dokumen 2 untuk mengeluarkan hasil di dokumen 2-->
    <form method="post" action="rental-tampil.php">

<!--membuat opsi input pada data penyewa-->
        <h2>Form Penyewaan</h2><hr>
        <p>
            <b><u>Data Penyewa:</u></b><br><br>
            No Sewa:<br>
            <input type="number" name="nomor" placeholder="No Sewa" ><br>
            Tanggal Sewa:<br>
            <input type="date" name="tanggal" onclick="this.select()"><br>
            Nama Customer:<br>
            <input type="text" name="nama" placeholder="Nama" onclick="this.select()"><br>
            Jenis Identitas:<br>
            <select name="identitas">
                <option value="KTP">KTP</option>
                <option value="SIM">SIM</option>
                <option></option>
            </select><br>
            Alamat:<br>
            <textarea name="alamat"></textarea><br>
            Member:
            <input type="checkbox" value="1" name="member">
        </p><hr>

<!--membuat opsi input pada data transaksi-->
        <p>
            <b><u>Data Transaksi:</u></b><br><br>
            Nama Mobil:<br>
            <select name="mobil">
                <option value="1">Alphard</option>
                <option value="2">Pajero</option>
                <option value="3">CR-V</option>
                <option value="4">X-Trail</option>
                <option value="5">Terios</option>
            </select><br>
            Jumlah:<br>
            <input type="number" name="jumlah" value="0" onclick="this.select()"><br>
            Lama Pinjam:<br>
            <input type="number" name="durasi" value="0" onclick="this.select()"> <b>hari</b><br><br>
            <input type="submit" name="hitung" value="hitung"><hr>
        </p>
    </form>

</body>
</html>
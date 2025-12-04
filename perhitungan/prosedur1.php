<html>

<head>
    <title>Form Pembelian</title>
</head>

<body>
    <form action="prosedur2.php" method="post">
        <h2>Form Pembelian</h2>
        <hr>

<!--Input Data Customer-->
        <p><b>Data Customer:</b><br></p>
        <p>
            No. Transaksi :<br>
            <input type="number" name="transaksi" placeholder="No.Transaksi" onclick="this.select()"><br>
            Tanggal :<br>
            <input type="date" name="tanggal"><br>
            Nama Customer :<br>
            <input type="text" name="nama" placeholder="Nama Customer"><br>
            Alamat :<br>
            <textarea name="alamat" rows="3"></textarea><br>
            <input type="checkbox" name="member" value="1">Member
        </p>
        <hr>

<!--Input Data Yang Dibeli-->
        <p><b>Data Transaksi:</b><br>
        <p>
            Nama Barang :<br>
            <input type="text" name="barang" placeholder="Barang"><br>
            Harga :<br>
            <input type="number" name="harga" value="0" onclick="this.select()"><br>
            Jumlah Barang:<br>
            <input type="number" name="jumlah" value="0" onclick="this.select()"><br>
        </p>
        <input type="submit" name="hitung" value="hitung">
    </form>
</body>

</html>
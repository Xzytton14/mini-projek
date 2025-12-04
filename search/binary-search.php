<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Searching</title>
</head>
<body>
    
<!--Menggunakan metode post dan action pada dokumen output-->
    <form method="post" action="binary-search-out.php">
    <h2>Binary Search</h2><hr>
    <P>
        <b>Data = [3,5,9,13,20,22,30,41]</b><br>
        Masukkan data yang dicari:<br>
        <input type="number" name="angka" value="0" onclick="this.select()"><br>
    </P>
    <input type="submit" name="cari" value="cari">
    </form>
</body>
</html>
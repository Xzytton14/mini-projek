<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Selection-Sort</title>
</head>
<body>
    <form method="post" action="selection-output.php">
    <h2 align="center">MEMBUAT SORTING DENGAN METODE SELECTION SORT<br>
        MATKUL ALPRO DENGAN PHP</h2><hr>
    <p align='center' style="font-size: larger;">Masukkan Angka Yang Akan Diurutkan</p>

    <center>
    <table>
        <tr>
            <td align="center">
    <?php
    for($i=0;$i<10;$i++){ //Menentukan jumlah baris
            //Mengubah hasil operator bilangan menjadi kolom input
            echo "<input type='number' name='matriks[$i]' min='0' onclick='this.select()' style='width:40px; margin:2px;' required>"; 
    }
    echo "<input type='submit' name='hitung' value='urutkan'>";
    ?>
            </td>
        </tr>
        </table>
    </form>
</center>

</body>
</html>
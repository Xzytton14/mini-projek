<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menghitung Matriks</title>
</head>
<body>

    <h2>Menghitung Total dan Rata-Rata Nilai Matriks</h2><hr>

<!--Menggunakan metode post dan menghitung rumus pada dokumen lain-->
    <form method="post" action="rumus.php">

<!--Membuat input menggunakan operator bilangan-->
        <table>
    <?php
    for($i=1;$i<=6;$i++){ //Menentukan jumlah kolom
        echo "<tr>"; //Mengatur output baris
        for($f=1;$f<=5;$f++){ //Menentukan jumlah baris
            echo "<td>"; //Mengatur output kolom
            //Mengubah hasil operator bilangan menjadi kolom input
            echo "<input type='number' name='matriks[$i][$f]' min='0' onclick='this.select()' style='width:50px;' required>"; 
            echo "</td>";
        }
        echo "</tr>";
    }
    ?>
        </table><br>
<!--Membuat kolom submit dangan nama hitung-->
    <input type="submit" name="hitung" value="hitung">
    </form>

</body>
</html>
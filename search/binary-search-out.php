<?php

$data = [3,5,9,13,20,22,30,41]; //menambahkan variabel matriks

if(isset($_POST['cari'])){
    $angka = $_POST['angka']; //menerima input data yang dicari
    $status = "Tidak Ditemukan"; //mendefinisikan nilai bila tidak ditemukan
    $metode = -1; 
    $keterangan = "";
    $iterasi = 1;

    $bawah = 0; 
    $atas = count($data) - 1; 
    $tengah = -1; 

    // menentukan metode pencarian
    while ($metode == -1 && $bawah <= $atas) {
        $tengah = floor(($bawah + $atas) / 2);

        if ($data[$tengah] == $angka) {
            $metode = $tengah;
            $status = "Ditemukan";
        } elseif ($data[$tengah] < $angka) {
            $bawah = $tengah + 1;
        } else {
            $atas = $tengah - 1;
        }

        $iterasi++;
    }

    // menentukan output yang akan dihasilkan
    if ($metode >= 0) {
        $keterangan = "Angka <b>$angka</b> '<b>$status</b>' dalam array.<br>
        Ditemukan pada indeks ke-<b>$metode</b>.<br>
        Proses pencarian sebanyak <b>" . ($iterasi - 1) . "</b> langkah.<br><br>";
    } else {
        $keterangan = "Angka <b>$angka</b> '<b>$status</b>' setelah <b>" . ($iterasi - 1) . "</b> langkah.<br><br>";
    }

    echo $keterangan;
    echo "<a href='binary-search.php'>Kembali ke form</a>";
}
?>

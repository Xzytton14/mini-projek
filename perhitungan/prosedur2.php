<?php

//Perintah untuk menerima input dari HTML
if (isset($_POST['hitung'])) { //Menghitung input yang diterima
    $transaksi = $_POST['transaksi']; //Menerima input transaksi
    $tanggal = $_POST['tanggal']; //Menerima input tanggal
    $nama = $_POST['nama']; //Menerima input nama customer
    $alamat = $_POST['alamat']; //Menerima input alamat
    $member = isset($_POST['member'])? 1:0; //Menerima value member
    $barang = $_POST['barang']; //Menerima input nama barang
    $harga = $_POST['harga']; //Menerima input harga barang
    $jumlah = $_POST['jumlah']; //Menerima input jumlah barang
}

//Rumus menghitung harga barang dengan jumlah
$total = $harga * $jumlah;

//Rumus IF adalah benefit jika customer member
if ($member == 1){
        if ($total >= 1000000) { //Memberi diskon 10% jika harga beli lebih dari atau sama dengan 1 juta
            $diskon = $total * 0.1;
        } elseif ($total >= 500000) { //Memberi diskon 5% jika harga beli lebih dari atau dengan 500 ribu
            $diskon = $total * 0.05;
        } elseif ($total >= 100000) { //Memberi diskon 3% jika harga beli lebih dari atau dengan 100 ribu
            $diskon = $total * 0.03;
        } else {
            $diskon=0;
        }
    } else { //Rumus ELSE adalah benefit jika customer bukan member
            if ($total >=1000000){ //Memberi diskon 1% jika harga beli lebih dari atau dengan 1 juta
                $diskon = $total * 0.02;
            } else {
                $diskon=0;
            }
    }

//Rumus menghitung diskon yang didapat dengan total harga
    $bayar = $total - $diskon;

//Mengelola data apa saja yang akan ditampilkan
function tampilperhitungan($transaksi, $tanggal, $nama, $alamat, $barang, $jumlah, $harga,  $total, $diskon, $bayar)
{

    //Mengedit bagaimana data akan ditampilkan
    echo "<h2>INFORMASI DATA PENJUALAN</h2><hr>";
    echo "<b>DATA CUSTOMER :</b><br>";
    echo "<pre style='font-size: 14px'>"; //Format untuk mengedit teks
    echo "No.Transaksi       : $transaksi<br>"; //Menampilkan data transaksi
    echo "Tanggal Pembelian  : $tanggal<br>"; //Menampilkan data tanggal transaksi
    echo "Nama Customer      : $nama<br>"; //Menampilkan data nama customer
    echo "Alamat             : $alamat<hr>"; //Menampilkan data alamat
    echo "</pre>";

    echo "<b>DATA BARANG :</b><br>";
    echo "<pre style='font-size: 14px'>"; //Format untuk mengedit teks
    echo "Nama Barang         : $barang<br>"; //Menampilkan data nama barang
    echo "Jumlah              : $jumlah<br>"; //Menampilkan data jumlah barang
    echo "Harga per barang    : Rp.$harga,00<br>"; //Menampilkan data harga barang
    echo "<b>Total Belanja       : Rp.$total,00</b><br>"; //Menampilkan data total harga awal
    echo "<b>Diskon              : Rp.$diskon,00</b><br>"; //Menampilkan data diskon yang didapat
    echo "<b>Total Bayar         : Rp.$bayar,00</b><br>"; //Menampilkan data total harga yang dibayar
    echo "<a href='prosedur1.php'>Kembali ke perhitungan</a>";
    echo "</pre>";
}

//Menampilkan data customer, barang yang dibeli dan hasil perhitungan
tampilperhitungan($transaksi, $tanggal, $nama, $alamat, $barang, $jumlah, $harga, $total, $diskon, $bayar);

?>
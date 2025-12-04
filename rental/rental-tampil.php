<?php

if(isset($_POST['hitung'])){//memproses hasil data yang diterima
            $nomor=$_POST['nomor'];//membaca input nomor sewa
            $tanggal=$_POST['tanggal'];//membaca input tanggal sewa
            $nama=$_POST['nama'];//membaca input nama customer
            $identitas=$_POST['identitas'];//membaca input jenis identitas
            $alamat=$_POST['alamat'];//membaca input alamat customer
            $member=isset($_POST['member']) ? $_POST['member'] : 0;//membaca input kategori member jika 1=member, 0=bukan member
            $mobil=$_POST['mobil'];//membaca input merk mobil
            $jumlah=$_POST['jumlah'];//membaca input jumlah mobil sewa
            $durasi=$_POST['durasi'];//membaca input durasi mobil disewa 

            //mengelompokkan nama, produsen, dan harga setiap mobil
            if($mobil==1){
                $Nmobil="Alphard";
                $produsen = "Toyota";
                $harga = 1000000;
            }elseif($mobil==2){
                $Nmobil="Pajero";
                $produsen = "Mistubishi";
                $harga = 800000;
            }elseif($mobil==3){
                $Nmobil="CR-V";
                $produsen = "Honda";
                $harga = 700000;
            }elseif($mobil==4){
                $Nmobil="X-Trail";
                $produsen = "Nissan";
                $harga = 600000;
            }else {
                $Nmobil="Terios";
                $produsen = "Daihatsu";
                $harga = 500000;
            }
            
            //mengelompokkan member dan diskon
            if($member==1){
                $tipe="Member";
                $diskon=0.1;
            }else {
                $tipe="Bukan Member";
                $diskon=0.05;
            }

            //menghitung harga awal
            function hitung_harga($harga, $jumlah, $durasi){
                return ($harga * $jumlah) * $durasi;
            }

            //menghitung harga potongan diskon
            function hitung_harga_diskon($total, $diskon){
                return $total * $diskon;
            }

            //menghitung harga bayar
            function hitung_bayar($total, $Hdiskon){
                return $total - $Hdiskon;
            }

            //mendeklarasikan setiap perhitungan
            $total=hitung_harga($harga, $jumlah, $durasi);
            $Hdiskon=hitung_harga_diskon($total, $diskon);
            $bayar=hitung_bayar($total, $Hdiskon);

        }

    echo "<h2>INFORMASI DATA PENYEWAAN</h2><hr>";
    echo "<pre style='font-size: 14px'>";
    echo "<b><u>Data Customer</u></b><br><br>";
    echo "Nomor Sewa      :$nomor<br>";
    echo "Tanggal Sewa    :$tanggal<br>";
    echo "Nama Customer   :$nama<br>";
    echo "Jenis Identitas :$identitas<br>";
    echo "Alamat          :$alamat<br>";
    echo "Status          :$tipe<hr>";
    echo "<b><u>Data Transaksi Sewa</u></b><br><br>";
    echo "Nama Mobil       :$Nmobil<br>";
    echo "Produsen         :$produsen<br>";
    echo "Jumlah           :$jumlah<br>";
    echo "Lama Pinjam      :$durasi hari<br>";
    echo "By. Sewa/Hari    :$harga<br>";
    echo "<b>Total Biaya Sewa :$total</b><br>";
    echo "<b>Diskon           :$diskon</b><br>"; 
    echo "<b>Harga Diskon     :$Hdiskon</b><br>";
    echo "<b>Total Bayar      :$bayar</b><br><br>";
    echo "<a href='rental-input.php'>Kembali ke Perhitungan</a>";

?>
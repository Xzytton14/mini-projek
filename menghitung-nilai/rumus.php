<?php

    if(isset($_POST['hitung'])){ //Menghitung dari nilai yang diinput
        $matriks=$_POST['matriks']; //menerima nilai dari setiap kolom input
        $total=0; //Mencegah hasil error pada total yang akan dihitung
        $jumlah=0; //Memberi nilai minimum agar nilai tidak eror saat penjumlahan

        foreach($matriks as $baris){ //Menghitung nilai input dari setiap satu baris
            foreach($baris as $nilai){ //Mengambil nilai dari setiap baris
                $total+=$nilai; //Mengumpulkan nilai dari seluruh baris
                $jumlah++; //Menjumlahkan seluruh nilai
            }
        }

        $rata2=$total/30; //Menghitung nilai rata-rata dari seluruh total nilai

        echo "<h2>Hasil Perhitungan</h2><hr>";
        echo "<pre>";
        echo "Nilai Total     : $total<br>"; //Output Nilai Total
        echo "Nilai Rata-Rata : $rata2<br>"; //Output Nilai Rata-Rata
        echo "<a href='input.php'>Kembali ke Perhitungan</a>";
        echo "</pre><hr>";
        echo "<h2>Susunan Angka</h2>";
        echo "<pre>";
        print_r($matriks); //Menampilkan urutan seluruh nilai input
        echo "</pre>";
        }

?>
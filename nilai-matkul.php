<!DOCTYPE html>
<html>
    <head>
        <title>Nilai Matkul</title>
    </head>

    <body>

<!--Memulai program dengan method post agar dapat diproses pada PHP-->
        <form method="post">
        <p><h1><b>Aplikasi Penilaian</b></h1></p><hr>
        <p>
<!--Memberi input bertipe text untuk user memasukkan nama (string)-->
            <table><b>Nama:</b></table>
            <input type="text" name="nama" placeholder="Masukkan nama" onclick="this.select()"><br>

<!--Memberi input bertipe radio untuk user memasukkan memilih jenis kelamin dengan value 0(F) dan 1(T)-->
            <table><b>Jenis Kelamin:</b></table>
            <input type="radio" name="jk" value="0">Laki-laki
            <input type="radio" name="jk" value="1">Perempuan<br>

<!--Memberi input bertipe tombol untuk user memilih opsi kelas dengan value berbeda setiap kelas-->
            <table><b>Kelas:</b></table>
            <select name="kelas">
                <option value="1">TI-1A</option>
                <option value="2">TI-1B</option>
                <option value="3">TI-1C</option>
                <option value="4">TI-1D</option>
            </select><br>

<!--Memberi input bertipe tombol untuk user memilih opsi mata kuliah tanpa memberi value-->
            <label><b>Nama Mata Kuliah:</b></label><br>
            <select name="matkul">
                <option value="Algoritma Pemrograman">Algoritma Pemrograman</option>
                <option value="Keterampilan Komputer">Keterampilan Komputer</option>
                <option value="Basis Data">Basis Data</option>
                <option value="Matematika Dasar">Matematika Dasar</option>
                <option value="Bahasa Indonesia">Bahasa Indonesia</option>
                <option value="Pengantar Sistem Informasi">Pengantar Sistem Informasi</option>
            </select><br>

<!--Memberi input bertipe number agar user dapat memasukkan nilai lain-lain (string) yang didapat-->
            <label><b>Nilai lain-lain:</b></label>
            <input type="number" name="lain_lain" value="0" min="0" max="100" onclick="this.select()"><br>

<!--Memberi input bertipe number agar user dapat memasukkan nilai uts (string) yang didapat-->
            <label><b>Nilai UTS:</b></label>
            <input type="number" name="uts" value="0" min="0" max="100" onclick="this.select()"><br>

<!--Memberi input bertipe number agar user dapat memasukkan nilai uas (string) yang didapat-->
            <label><b>Nilai UAS:</b></label>
            <input type="number" name="uas" value="0" min="0" max="100" onclick="this.select()"><br>
          
<!--Memberi input bertipe submit agar input dapat diproses pada PHP-->
            <input type="submit" name="proses" value="hitung"><hr>
        </p>
        </form>

<!--Menggunakan PHP sebagai alat untuk proses logika boolean, switch dan operasi hitung-->
        <?php

            if(isset($_POST['proses'])) {//Memberi perintah untuk memasukkan input dari method post pada HTML
                $nama = $_POST['nama'];//mengambil data dari input nama (string)
                $jk = $_POST['jk'];//mengambil data dari input jk (integer)
                $kelas = $_POST['kelas'];//mengambil data dari input kelas
                $matkul = $_POST['matkul'];//mengambil data dari input mata kuliah
                $lain_lain = $_POST['lain-lain'];//mengambil data dari input nilai lain-lain (integer)
                $uts = $_POST['uts'];//mengambil data dari input nilai uts (integer)
                $uas = $_POST['uas'];//mengambil data dari input nilai uas (integer)

                if($jk<1) {//mendeklarasikan jika value <1 alias 0, maka akan memanggil "mas"
                    $jenis = "Mas";
                }else {//opsi lain jika value bukan 0, maka akan memanggil "mba"
                    $jenis = "Mba";
                }

                switch($kelas) {//memberikan nama untuk setiap kelas
                case 1://mendeklarasikan jika value 1, maka bernama TI-1A
                    $Hkelas = "TI-1A";
                    break;//membatasi antar pilihan agar output menampilkan paket kelas dipilih, bukan kelas selanjutnya
                case 2://mendeklarasikan jika value 2, maka bernama TI-1B
                    $Hkelas = "TI-1B";
                    break;//membatasi antar pilihan agar output menampilkan paket kelas dipilih, bukan kelas selanjutnya
                case 3://mendeklarasikan jika value 3, maka bernama TI-1C
                    $Hkelas = "TI-1C";
                    break;//membatasi antar pilihan agar output menampilkan paket kelas dipilih, bukan kelas selanjutnya
                case 4://opsi terakhir dan memberi nama pada value 3 jika bernama TI-1D
                    $Hkelas = "TI-1D";
                }

                //rumus untuk menghitung setiap nilai dan bobot setiap nilai
                $Hlain = $lain_lain*0.4;//menghitung nilai lain-lain dengan bobot 40%
                $Huts = $uts*0.3;//menghitung nilai uts dengan bobot 30%
                $Huas = $uas*0.3;//menghitung nilai uas dengan bobot 30%
                $Tnilai = $Hlain+$Huts+$Huas;//menghitung total nilai dengan menjumlahkan seluruh nilai

                if($Tnilai>=79.9) {//mendefinisikan jika nilai >= 79.9 maka grade nya A
                    $Gnilai = "A";
                }elseif ($Tnilai>=69.9) {//mendefinisikan jika nilai >= 69.9 maka grade nya AB
                    $Gnilai = "AB";
                }elseif ($Tnilai>=59.9) {//mendefinisikan jika nilai >= 59.9 maka grade nya B
                    $Gnilai = "B";
                }elseif ($Tnilai>=49.9) {//mendefinisikan jika nilai >= 49.9 maka grade nya BC
                    $Gnilai = "BC";
                }elseif ($Tnilai>=39.9) {//mendefinisikan jika nilai >= 39.9 maka grade nya C
                    $Gnilai = "C";
                }elseif ($Tnilai>=29.9) {//mendefinisikan jika nilai >= 29.9 maka grade nya D
                    $Gnilai = "D";
                }elseif ($Tnilai>=0) {//mendefinisikan jika nilai >= 0 maka grade nya E
                    $Gnilai = "E";
                }

                if ($Tnilai>=69.9) {//mendefinisikan jika nilai >= 69.9 maka akan mendapat pesan berbeda
                    $hasil="Selamat <b>$jenis $nama</b> dari kelas <b>$Hkelas</b>, kamu mendapatkan Total Nilai:<b>$Tnilai</b> dengan Grade:<b>$Gnilai</b>, dari Mata Kuliah:<b>$matkul</b><br>".
                    "<b>Terus tingkatkan dan pertahankan semangat belajarmu!</b>";
                }elseif ($Tnilai>=49.9) {//mendefinisikan jika nilai >= 49.9 maka akan mendapat pesan berbeda
                    $hasil="<b>$jenis $nama</b> dari kelas <b>$Hkelas</b>, kamu mendapatkan Total Nilai:<b>$Tnilai</b> dengan Grade:<b>$Gnilai</b>, dari Mata Kuliah:<b>$matkul</b><br>".
                    "<b>Kemampuan belajarmu cukup baik, terus tingkatkan semangat belajarmu!</b>";
                }elseif ($Tnilai>=0) {//mendefinisikan jika nilai >= 0 maka akan mendapat pesan berbeda
                    $hasil="<b>$jenis $nama</b> dari kelas <b>$Hkelas</b>, kamu mendapatkan Total Nilai:<b>$Tnilai</b> dengan Grade:<b>$Gnilai</b>, dari Mata Kuliah:<b>$matkul</b><br>".
                    "<b>Jangan patah semangat, terus tingkatkan semangat belajarmu! Jangan pedulikan omongan orang lain!</b>";
            }
            }

            echo "$hasil";//mengeluarkan hasil output agar dapat terlihat pada halaman

        ?>

    </body>
</html>
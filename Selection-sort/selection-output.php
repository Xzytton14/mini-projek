<?php

// Menerima Data Dari Input
if(isset($_POST['hitung'])){
    $data = $_POST['matriks'];
    $temp;
    $arr = "";

// Output Matriks Sebelum Proses Sorting
    echo "<h2>Hasil Sorting</h2><hr>";
    echo "<b>Array Sebelum Proses Sorting (Selection Sort)</b><br>";
    for ($i=0;$i<count($data);$i++){
        if ($i<count($data)-1){
            $arr = $arr.$data[$i]. ", ";
        } else{
            $arr = $arr.$data[$i];
        }
    }
    echo "Data = [$arr]<hr>";

// Rumus Mengurutkan Matriks Menggunakan Selection Sorting
    for ($i=count($data)-1;$i>=0;$i--){
        $nilaimaks = 0;
        for ($a=0;$a<=$i;$a++){
            if ($data[$a]<$data[$nilaimaks]){
                $nilaimaks = $a;
            }
        }
        $temp = $data[$nilaimaks];
        $data[$nilaimaks] = $data [$i];
        $data[$i] = $temp;
    }

    $arr = ""; // Break, Agar Hasil Input Tidak Bergabung Dengan Hasil Sorting
// Output Matriks Setelah Proses Sorting
    echo "<b>Array Setelah Proses Sorting (Selection Sort)</b><br>";
    for ($i=0;$i<count($data);$i++){
        if ($i<count($data)-1){
            $arr = $arr.$data[$i].", ";
        } else{
            $arr = $arr.$data[$i];
        }
    }
    echo "Data = [$arr]<br>";
}
echo "<a href='selection-input.php'>Kembali ke Form</a>";

?>
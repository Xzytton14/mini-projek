<?php

// Menerima Data Dari Input
if(isset($_POST['hitung'])){
    $data = $_POST['matriks'];
    $temp;
    $arr = "";

// Output Matriks Sebelum Proses Sorting
    echo "<h2>Hasil Sorting</h2><hr>";
    echo "<b>Array Sebelum Proses Sorting (Bubble Sort)</b><br>";
    for ($i=0;$i<count($data);$i++){
        if ($i<count($data)-1){
            $arr = $arr.$data[$i].", ";
        } else {
            $arr = $arr.$data[$i];
        }
    }
    echo "Data = [$arr]<hr>";

// Rumus Mengurutkan Matriks Menggunakan Selection Sorting
    for ($i=0;$i<count($data);$i++){
        for ($a=count($data)-1;$a>$i;$a--){
            if ($data[$a]<$data[$a-1]){
                $temp = $data[$a];
                $data[$a] = $data[$a-1];
                $data [$a-1] = $temp; 
            }
        }
    }

    $arr=""; // Break, Agar Hasil Input Tidak Bergabung Dengan Hasil Sorting
// Output Matriks Setelah Proses Sorting
    echo "<b>Array Setelah Proses Sorting (Bubble Sort)</b><br>";
    for ($i=0;$i<count($data);$i++){
        if ($i<count($data)-1){
            $arr = $arr.$data[$i].", ";
        } else {
            $arr = $arr.$data[$i];
        }
    }
    echo "Data = [$arr]<br>";
}
echo "<a href='bubble-input.php'>Kembali ke Form</a>";

?>
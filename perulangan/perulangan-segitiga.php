<?php

    echo "<h2><b>Tampilan Bentuk Segitiga Siku-Siku Dalam Angka:</b></h2><hr>";

    //rumus segitiga siku-siku
    $nilai=8; //nilai awal
    for ($a=1;$a<=$nilai;$a++){ //menentukan nilai baris
        for ($b=1;$b<=$a;$b++){ //menentukan nilai kolom
            echo "$b"." "; //output dari rumus
        }
        echo "<br>";
    }
    echo "<hr>";

    echo "<h2><b>Tampilan Bentuk Segitiga Sama Kaki Dalam Angka:</b></h2><hr>";
    //rumus segitiga sama kaki
    $nilai=8; //nilai awal
    for ($a=1;$a<=$nilai;$a++){ //menentukan nilai baris
        for ($b=1;$b<=$a;$b++){ //menentukan nilai kolom
            echo "$b"." "; //output dari rumus setengah segitiga
        }
        echo "<br>";
    }
    for ($c=$nilai;$c>=1;$c--){ //menentukan nilai baris
        for ($d=1;$d<=$c;$d++){ //menentukan nilai kolom
            echo "$d"." "; //output dari rumus setengah segitiga dengan nilai terbalik dari setengah segitiga awal
        }
        echo "<br>";
    }
?>
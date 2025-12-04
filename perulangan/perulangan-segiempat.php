<?php

    echo "<h2><b>Tampilan Bentuk Matriks 4x5 Dalam Bentuk Angka:</b></h2><hr>";

    //rumus matriks 4x5
    for ($a=1;$a<=5;$a++){ //menentukan nilai kolom
        for($b=1;$b<=5;$b++){ //menentukan nilai baris
            echo $a." "; //output dari rumus
        }
        echo "<br>";
    }
    echo "<hr>";
    
    echo "<h2><b>Tampilan Bentuk Matriks 5x5 Dalam Bentuk Angka:</b></h2><hr>";

    //rumus matriks 5x5
    for ($x=1;$x<=5;$x++){ //menentukan nilai kolom
        for($y=1;$y<=5;$y++){ //menentukan nilai baris
            echo "$x.$y"." "; //output dari rumus
        }
        echo "<br>";
    }

?>
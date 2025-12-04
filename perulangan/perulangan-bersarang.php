<?php

    echo "<h1><b>Hasil Perulangan Bersarang FOR:</h1></b><hr>";

    //rumus perulangan bersarang
    for($i=1;$i<=5;$i++){ //menentukan jumlah kolom
        for($j=1;$j<=6;$j++) { //menentukan jumlah baris
            echo "*"." "; //menentukan output hasil
        }
        echo "<br>"; //mengeluarkan output
    }

?>
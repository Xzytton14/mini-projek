<?php

if (isset($_POST['login'])) {

    $data = file("user.txt", FILE_IGNORE_NEW_LINES);

    if (in_array($_POST['username'] . "/" . $_POST['password'], $data)) {
        header("Location: beranda.php");
        exit;
    }
    echo "Mohon Maaf, Username atau Password salah";
}
?>
<?php

    if(isset($_POST['login'])){
        $username=$_POST['username'];
        $password=$_POST['password'];

        $file=fopen("user.txt", "a");
        $data = $username. "/". $password. "\n";
        fputs($file, $data);

        fclose($file);

        header("Location: login.php");
    }

?>
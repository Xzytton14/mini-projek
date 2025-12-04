<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Main</title>
</head>

<header>
    <div>
        <p>MyStore</p>
    </div>
    <div>
        <input type="search" placeholder="Cari Stock"><input type="submit" name="cari" value="o">
    </div>
    <div>
        <a href="login.php">LogOut</a>
    </div>
</header>

<form>
    <body>
        <div>
            <input type="submit" name="database" value="Buat Database">
        </div>

        <?php

            if(isset($_POST['database'])){
                
            }

        ?>
    </body>
</form>
</html>
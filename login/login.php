<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet">
</head>
<body>
    
    <form method="post" action="Slogin.php">
    <div class="judul">
        <h2>Selamat Datang!</h2>
        <p>Masukkan Username & Password mu!</p>
    </div>
    <div>
        <input type="text" name="username" placeholder="Username"><br>
        <input type="password" name="password" placeholder="Password"><br>
        <a href="register.php">Belum punya akun?</a><br>
        <input type="submit" name="login" placeholder="Login">
    </div>
    </form>

</body>
</html>
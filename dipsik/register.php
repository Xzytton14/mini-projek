<?php
session_start();

// Redirect jika sudah login
if(isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}

// Proses register
$message = "";
if(isset($_POST['register'])) {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    
    // Cek apakah username sudah ada
    $username_exists = false;
    if(file_exists('users.txt')) {
        $users = file('users.txt', FILE_IGNORE_NEW_LINES);
        foreach($users as $user) {
            list($stored_user, $stored_pass) = explode('|', $user);
            if($username == $stored_user) {
                $username_exists = true;
                break;
            }
        }
    }
    
    if($username_exists) {
        $message = "error:Username sudah digunakan!";
    } else {
        // Simpan user ke file
        $user_data = $username . '|' . $password . "\n";
        file_put_contents('users.txt', $user_data, FILE_APPEND);
        $message = "success:Registrasi berhasil! Silakan login.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Daftar - Cafe Website</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: Arial; }
        body { 
            background: linear-gradient(135deg, #1e3c72, #2a5298);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }
        .form-box { 
            background: white; 
            color: #333; 
            padding: 40px; 
            border-radius: 15px; 
            width: 100%;
            max-width: 400px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }
        .form-box h2 { 
            text-align: center; 
            margin-bottom: 30px; 
            color: #2a5298; 
            font-size: 28px;
        }
        .input-group { 
            margin-bottom: 20px; 
        }
        .input-group label { 
            display: block; 
            margin-bottom: 8px; 
            font-weight: bold;
            color: #555;
        }
        .input-group input { 
            width: 100%; 
            padding: 12px; 
            border: 2px solid #ddd; 
            border-radius: 8px; 
            font-size: 16px;
            transition: border-color 0.3s;
        }
        .input-group input:focus {
            border-color: #2a5298;
            outline: none;
        }
        .submit-btn { 
            background: #f9a825; 
            color: white; 
            width: 100%; 
            padding: 15px; 
            border: none; 
            border-radius: 8px; 
            cursor: pointer; 
            font-size: 16px;
            font-weight: bold;
            margin-top: 10px;
            transition: background 0.3s;
        }
        .submit-btn:hover { 
            background: #f57f17; 
        }
        .switch-form { 
            text-align: center; 
            margin-top: 25px; 
            font-size: 15px;
            color: #666;
        }
        .switch-form a { 
            color: #2a5298; 
            text-decoration: none;
            font-weight: bold;
        }
        .switch-form a:hover { 
            text-decoration: underline; 
        }
        .message { 
            padding: 12px; 
            border-radius: 8px; 
            margin-bottom: 20px; 
            text-align: center;
            font-size: 14px;
        }
        .success { 
            background: #4CAF50; 
            color: white; 
        }
        .error { 
            background: #f44336; 
            color: white; 
        }
        .logo {
            text-align: center;
            color: #f9a825;
            font-size: 32px;
            font-weight: bold;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <div class="form-box">
        <div class="logo">MyStore</div>
        <h2>Daftar Akun</h2>
        
        <?php if($message): ?>
            <?php 
                list($type, $text) = explode(':', $message);
                $class = ($type == 'success') ? 'success' : 'error';
            ?>
            <div class="message <?php echo $class; ?>"><?php echo $text; ?></div>
            
            <?php if($type == 'success'): ?>
                <script>
                    setTimeout(function() {
                        window.location.href = 'login.php';
                    }, 2000);
                </script>
            <?php endif; ?>
        <?php endif; ?>

        <form method="POST">
            <div class="input-group">
                <label>Username:</label>
                <input type="text" name="username" placeholder="Buat username" required>
            </div>
            <div class="input-group">
                <label>Password:</label>
                <input type="password" name="password" placeholder="Buat password" required>
            </div>
            <button type="submit" name="register" class="submit-btn">Daftar</button>
        </form>
        
        <div class="switch-form">
            <p>Sudah punya akun? <a href="login.php">Login di sini</a></p>
        </div>
    </div>
</body>
</html>
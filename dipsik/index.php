<?php
session_start();

// Proses logout
if(isset($_GET['action']) && $_GET['action'] == 'logout') {
    session_destroy();
    header("Location: login.php");
    exit();
}

// Cek login
if(!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

// Proses tambah database
if(isset($_POST['add_database'])) {
    $db_name = trim($_POST['db_name']);
    $db_id = uniqid();
    
    $db_data = $db_id . '|' . $db_name . '|' . $_SESSION['username'] . "\n";
    file_put_contents('databases.txt', $db_data, FILE_APPEND);
    header("Location: index.php");
    exit();
}

// Ambil database user
$databases = [];
if(file_exists('databases.txt')) {
    $db_file = file('databases.txt', FILE_IGNORE_NEW_LINES);
    foreach($db_file as $line) {
        list($id, $name, $owner) = explode('|', $line);
        if($owner == $_SESSION['username']) {
            $databases[] = ['id' => $id, 'name' => $name];
        }
    }
}

// PROSES PENCARIAN DATABASE
$search_query = '';
$filtered_databases = $databases;

if(isset($_GET['search']) && !empty($_GET['search'])) {
    $search_query = trim($_GET['search']);
    $filtered_databases = array_filter($databases, function($db) use ($search_query) {
        // Cari database yang namanya mengandung kata kunci (case insensitive)
        return stripos($db['name'], $search_query) !== false;
    });
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - Cafe Website</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: Arial; }
        body { background: #1e3c72; color: white; min-height: 100vh; }
        .container { max-width: 1000px; margin: 0 auto; padding: 20px; }
        
        /* Header */
        .header { 
            background: #2a5298; 
            padding: 15px; 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            border-radius: 10px; 
            margin-bottom: 20px; 
        }
        .logo { color: #f9a825; font-size: 24px; font-weight: bold; }
        
        /* Search Bar */
        .search-container {
            flex-grow: 1;
            margin: 0 20px;
        }
        .search-form {
            display: flex;
        }
        .search-input {
            flex-grow: 1;
            padding: 10px 15px;
            border: none;
            border-radius: 5px 0 0 5px;
            font-size: 14px;
        }
        .search-button {
            background: #f9a825;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 0 5px 5px 0;
            cursor: pointer;
            font-size: 14px;
        }
        .search-button:hover {
            background: #f57f17;
        }
        
        .user-info { display: flex; align-items: center; gap: 15px; }
        .btn { 
            background: #f9a825; 
            color: white; 
            padding: 8px 15px; 
            border: none; 
            border-radius: 5px; 
            cursor: pointer; 
            text-decoration: none;
            font-size: 14px;
        }
        .btn:hover { background: #f57f17; }
        
        /* Content */
        .data-barang { 
            background: white; 
            color: #333; 
            padding: 15px; 
            border-radius: 5px; 
            margin-bottom: 20px; 
        }
        
        /* Search Info */
        .search-info {
            background: rgba(255,255,255,0.1);
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .search-result {
            font-size: 14px;
        }
        .clear-search {
            color: #f9a825;
            text-decoration: none;
            font-size: 14px;
        }
        .clear-search:hover {
            text-decoration: underline;
        }
        
        /* Databases Grid */
        .databases { 
            display: grid; 
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); 
            gap: 15px; 
            margin-bottom: 50px;
        }
        .database { 
            background: rgba(255,255,255,0.2); 
            padding: 20px; 
            border-radius: 10px; 
            text-align: center; 
            cursor: pointer;
            transition: all 0.3s;
        }
        .database:hover { 
            background: rgba(255,255,255,0.3);
            transform: translateY(-5px);
        }
        .database-icon { 
            font-size: 50px; 
            margin-bottom: 10px; 
        }
        .database-name { 
            font-weight: bold; 
            font-size: 16px;
        }
        
        /* No Data */
        .no-data { 
            text-align: center; 
            padding: 60px 20px; 
            color: #ccc; 
            font-size: 18px;
            grid-column: 1 / -1;
        }
        
        /* No Search Results */
        .no-results {
            text-align: center;
            padding: 60px 20px;
            color: #ccc;
            font-size: 16px;
            grid-column: 1 / -1;
        }
        
        /* Add Button */
        .add-btn { 
            position: fixed; 
            bottom: 30px; 
            right: 30px; 
            background: #f9a825; 
            color: white; 
            width: 60px; 
            height: 60px; 
            border-radius: 50%; 
            display: flex; 
            justify-content: center; 
            align-items: center; 
            font-size: 30px; 
            cursor: pointer;
            text-decoration: none;
        }
        .add-btn:hover { background: #f57f17; }
        
        /* Form */
        .form-box { 
            background: white; 
            color: #333; 
            padding: 30px; 
            border-radius: 10px; 
            margin: 20px auto; 
            max-width: 400px; 
        }
        .form-box h2 { 
            text-align: center; 
            margin-bottom: 20px; 
            color: #2a5298; 
        }
        .input-group { 
            margin-bottom: 15px; 
        }
        .input-group label { 
            display: block; 
            margin-bottom: 5px; 
            font-weight: bold;
        }
        .input-group input { 
            width: 100%; 
            padding: 10px; 
            border: 1px solid #ddd; 
            border-radius: 5px; 
            font-size: 16px;
        }
        .submit-btn { 
            background: #f9a825; 
            color: white; 
            width: 100%; 
            padding: 12px; 
            border: none; 
            border-radius: 5px; 
            cursor: pointer; 
            font-size: 16px;
            font-weight: bold;
        }
        .submit-btn:hover { background: #f57f17; }
        .back-link { 
            text-align: center; 
            margin-top: 15px; 
        }
        .back-link a { 
            color: #2a5298; 
            text-decoration: none;
        }
        .back-link a:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="container">
        <!-- HEADER -->
        <div class="header">
            <div class="logo">MyStore</div>
            
            <!-- SEARCH BAR - HANYA DI MENU UTAMA -->
            <?php if(!isset($_GET['add'])): ?>
            <div class="search-container">
                <form method="GET" class="search-form">
                    <input type="text" name="search" class="search-input" 
                           placeholder="Cari database..." 
                           value="<?php echo htmlspecialchars($search_query); ?>">
                    <button type="submit" class="search-button">Cari</button>
                </form>
            </div>
            <?php endif; ?>
            
            <div class="user-info">
                <span>Halo, <strong><?php echo $_SESSION['username']; ?></strong></span>
                <a href="index.php?action=logout" class="btn">Logout</a>
            </div>
        </div>

        <!-- FORM TAMBAH DATABASE -->
        <?php if(isset($_GET['add'])): ?>
            <div class="form-box">
                <h2>Tambah Database Baru</h2>
                <form method="POST">
                    <div class="input-group">
                        <label>Nama Database:</label>
                        <input type="text" name="db_name" placeholder="Contoh: Menu Makanan" required>
                    </div>
                    <button type="submit" name="add_database" class="submit-btn">Buat Database</button>
                </form>
                <div class="back-link">
                    <a href="index.php">← Kembali ke Dashboard</a>
                </div>
            </div>
        <?php else: ?>
            <!-- DASHBOARD CONTENT -->
            <div class="data-barang">
                <h2>Data Barang:</h2>
            </div>

            <!-- INFO PENCARIAN -->
            <?php if(!empty($search_query)): ?>
                <div class="search-info">
                    <div class="search-result">
                        🔍 Menampilkan hasil pencarian untuk: 
                        <strong>"<?php echo htmlspecialchars($search_query); ?>"</strong>
                        (<?php echo count($filtered_databases); ?> database ditemukan)
                    </div>
                    <a href="index.php" class="clear-search">Hapus pencarian</a>
                </div>
            <?php endif; ?>

            <div class="databases">
                <?php if(empty($databases)): ?>
                    <div class="no-data">
                        📝 Belum ada menu yang dikelompokkan nih<br>
                        <small style="color: #999;">Klik tombol + di bawah untuk membuat database baru</small>
                    </div>
                <?php elseif(empty($filtered_databases) && !empty($search_query)): ?>
                    <div class="no-results">
                        ❌ Tidak ada database yang cocok dengan "<strong><?php echo htmlspecialchars($search_query); ?></strong>"<br>
                        <small style="color: #999;">Coba kata kunci lain atau <a href="index.php" style="color: #f9a825;">hapus pencarian</a></small>
                    </div>
                <?php else: ?>
                    <?php foreach($filtered_databases as $db): ?>
                        <div class="database" onclick="location.href='database.php?id=<?php echo $db['id']; ?>'">
                            <div class="database-icon">📁</div>
                            <div class="database-name"><?php echo htmlspecialchars($db['name']); ?></div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <a href="index.php?add=true" class="add-btn">+</a>
        <?php endif; ?>
    </div>
</body>
</html>
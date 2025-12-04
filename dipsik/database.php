<?php
session_start();
if(!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$db_id = $_GET['id'] ?? '';

// Proses tambah item
if(isset($_POST['add_item'])) {
    $item_name = trim($_POST['item_name']);
    $item_price = trim($_POST['item_price']);
    $item_stock = trim($_POST['item_stock']);
    
    $item_id = uniqid();
    $item_data = $item_id . '|' . $db_id . '|' . $item_name . '|' . $item_price . '|' . $item_stock . "\n";
    file_put_contents('items.txt', $item_data, FILE_APPEND);
    header("Location: database.php?id=" . $db_id);
    exit();
}

// Proses edit item
if(isset($_POST['edit_item'])) {
    $item_id = $_POST['item_id'];
    $item_name = trim($_POST['item_name']);
    $item_price = trim($_POST['item_price']);
    $item_stock = trim($_POST['item_stock']);
    
    // Update item di file
    if(file_exists('items.txt')) {
        $items = file('items.txt', FILE_IGNORE_NEW_LINES);
        $new_items = [];
        foreach($items as $item) {
            list($id, $db, $name, $price, $stock) = explode('|', $item);
            if($id == $item_id) {
                $new_items[] = $item_id . '|' . $db_id . '|' . $item_name . '|' . $item_price . '|' . $item_stock;
            } else {
                $new_items[] = $item;
            }
        }
        file_put_contents('items.txt', implode("\n", $new_items));
    }
    header("Location: database.php?id=" . $db_id);
    exit();
}

// Proses hapus item
if(isset($_GET['delete'])) {
    $item_id = $_GET['delete'];
    
    if(file_exists('items.txt')) {
        $items = file('items.txt', FILE_IGNORE_NEW_LINES);
        $new_items = [];
        foreach($items as $item) {
            list($id, $db, $name, $price, $stock) = explode('|', $item);
            if($id != $item_id) {
                $new_items[] = $item;
            }
        }
        file_put_contents('items.txt', implode("\n", $new_items));
    }
    header("Location: database.php?id=" . $db_id);
    exit();
}

// Ambil data database
$db_name = '';
if(file_exists('databases.txt')) {
    $db_file = file('databases.txt', FILE_IGNORE_NEW_LINES);
    foreach($db_file as $line) {
        list($id, $name, $owner) = explode('|', $line);
        if($id == $db_id && $owner == $_SESSION['username']) {
            $db_name = $name;
            break;
        }
    }
}

// Ambil items
$items = [];
if(file_exists('items.txt')) {
    $items_file = file('items.txt', FILE_IGNORE_NEW_LINES);
    foreach($items_file as $line) {
        list($item_id, $item_db_id, $item_name, $item_price, $item_stock) = explode('|', $line);
        if($item_db_id == $db_id) {
            $items[] = [
                'id' => $item_id,
                'name' => $item_name,
                'price' => $item_price,
                'stock' => $item_stock
            ];
        }
    }
}

// Ambil data untuk edit
$edit_item = null;
if(isset($_GET['edit'])) {
    $edit_id = $_GET['edit'];
    foreach($items as $item) {
        if($item['id'] == $edit_id) {
            $edit_item = $item;
            break;
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title><?php echo $db_name; ?> - Cafe Website</title>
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
        
        /* Database Info */
        .database-info {
            background: white;
            color: #333;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
        }
        .database-title {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }
        
        /* Items Table */
        .items-table {
            background: white;
            color: #333;
            border-radius: 10px;
            overflow: hidden;
            margin-bottom: 50px;
        }
        .table-header, .table-row {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr;
            padding: 15px;
            border-bottom: 1px solid #eee;
        }
        .table-header {
            background: #f5f5f5;
            font-weight: bold;
        }
        .actions {
            display: flex;
            gap: 10px;
        }
        .edit-btn, .delete-btn {
            padding: 5px 10px;
            border: none;
            border-radius: 3px;
            cursor: pointer;
            font-size: 12px;
            text-decoration: none;
        }
        .edit-btn {
            background: #4CAF50;
            color: white;
        }
        .delete-btn {
            background: #f44336;
            color: white;
        }
        
        /* No Items */
        .no-items {
            text-align: center;
            padding: 40px;
            color: #666;
        }
        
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
    </style>
</head>
<body>
    <div class="container">
        <!-- HEADER - TANPA SEARCH BAR -->
        <div class="header">
            <div class="logo">MyStore</div>
            <div class="user-info">
                <span>Halo, <strong><?php echo $_SESSION['username']; ?></strong></span>
                <a href="index.php?action=logout" class="btn">Logout</a>
            </div>
        </div>

        <?php if(isset($_GET['add']) || isset($_GET['edit'])): ?>
            <!-- FORM TAMBAH/EDIT ITEM -->
            <div class="form-box">
                <h2><?php echo isset($_GET['edit']) ? 'Edit Item' : 'Tambah Item'; ?></h2>
                <form method="POST">
                    <?php if(isset($_GET['edit'])): ?>
                        <input type="hidden" name="item_id" value="<?php echo $edit_item['id']; ?>">
                    <?php endif; ?>
                    
                    <div class="input-group">
                        <label>Nama Barang:</label>
                        <input type="text" name="item_name" 
                               value="<?php echo isset($_GET['edit']) ? $edit_item['name'] : ''; ?>" 
                               required>
                    </div>
                    <div class="input-group">
                        <label>Harga:</label>
                        <input type="number" name="item_price" 
                               value="<?php echo isset($_GET['edit']) ? $edit_item['price'] : ''; ?>" 
                               required>
                    </div>
                    <div class="input-group">
                        <label>Stock:</label>
                        <input type="number" name="item_stock" 
                               value="<?php echo isset($_GET['edit']) ? $edit_item['stock'] : ''; ?>" 
                               required>
                    </div>
                    <button type="submit" name="<?php echo isset($_GET['edit']) ? 'edit_item' : 'add_item'; ?>" class="submit-btn">
                        <?php echo isset($_GET['edit']) ? 'Update Item' : 'Tambah Item'; ?>
                    </button>
                </form>
                <div class="back-link">
                    <a href="database.php?id=<?php echo $db_id; ?>">← Kembali</a>
                </div>
            </div>
        <?php else: ?>
            <!-- DATABASE CONTENT -->
            <div class="database-info">
                <div class="database-title">
                    <h1><?php echo htmlspecialchars($db_name); ?></h1>
                    <a href="index.php" class="btn">← Kembali ke Dashboard</a>
                </div>
            </div>

            <div class="items-table">
                <div class="table-header">
                    <div>Nama Barang</div>
                    <div>Harga</div>
                    <div>Stock</div>
                    <div>Aksi</div>
                </div>
                
                <?php if(empty($items)): ?>
                    <div class="no-items">
                        📝 Belum ada item dalam database ini<br>
                        <small style="color: #999;">Klik tombol + di bawah untuk menambah item</small>
                    </div>
                <?php else: ?>
                    <?php foreach($items as $item): ?>
                        <div class="table-row">
                            <div><?php echo htmlspecialchars($item['name']); ?></div>
                            <div>Rp <?php echo number_format($item['price'], 0, ',', '.'); ?></div>
                            <div><?php echo htmlspecialchars($item['stock']); ?></div>
                            <div class="actions">
                                <a href="database.php?id=<?php echo $db_id; ?>&edit=<?php echo $item['id']; ?>" class="edit-btn">Edit</a>
                                <a href="database.php?id=<?php echo $db_id; ?>&delete=<?php echo $item['id']; ?>" class="delete-btn" 
                                   onclick="return confirm('Yakin hapus item ini?')">Hapus</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <a href="database.php?id=<?php echo $db_id; ?>&add=true" class="add-btn">+</a>
        <?php endif; ?>
    </div>
</body>
</html>
<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

requireRole('staff');

$conn = getDBConnection();

// Get staff canteen
$stmt = $conn->prepare("SELECT canteen_id FROM staff WHERE user_id = ?");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$staff = $stmt->get_result()->fetch_assoc();

$error = '';
$success = '';
$menu_item = null;

// Get menu item ID
if (!isset($_GET['id'])) {
    header('Location: manage_menu.php');
    exit();
}

$menu_id = (int)$_GET['id'];

// Get menu item details
$stmt = $conn->prepare("SELECT * FROM menu_items WHERE id = ? AND canteen_id = ?");
$stmt->bind_param("ii", $menu_id, $staff['canteen_id']);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header('Location: manage_menu.php');
    exit();
}

$menu_item = $result->fetch_assoc();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $item_name = sanitizeInput($_POST['item_name']);
    $description = sanitizeInput($_POST['description']);
    $price = (float)$_POST['price'];
    $category = sanitizeInput($_POST['category']);
    $is_available = isset($_POST['is_available']) ? 1 : 0;
    
    if (empty($item_name) || empty($price) || empty($category)) {
        $error = 'Please fill in all required fields';
    } else {
        $stmt = $conn->prepare("UPDATE menu_items SET item_name = ?, description = ?, price = ?, category = ?, is_available = ? WHERE id = ? AND canteen_id = ?");
        $stmt->bind_param("ssdsiiii", $item_name, $description, $price, $category, $is_available, $menu_id, $staff['canteen_id']);
        
        if ($stmt->execute()) {
            $success = 'Menu item updated successfully!';
            // Refresh the data
            $menu_item['item_name'] = $item_name;
            $menu_item['description'] = $description;
            $menu_item['price'] = $price;
            $menu_item['category'] = $category;
            $menu_item['is_available'] = $is_available;
        } else {
            $error = 'Failed to update menu item';
        }
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Menu Item</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f7fa;
        }
        
        .navbar {
            background: white;
            padding: 15px 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .navbar h1 {
            color: #667eea;
            font-size: 24px;
        }
        
        .back-btn {
            background: #667eea;
            color: white;
            padding: 8px 20px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 14px;
        }
        
        .container {
            max-width: 800px;
            margin: 30px auto;
            padding: 0 20px;
        }
        
        .form-card {
            background: white;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .form-card h2 {
            color: #333;
            margin-bottom: 30px;
            font-size: 24px;
        }
        
        .form-group {
            margin-bottom: 25px;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 500;
        }
        
        input[type="text"],
        input[type="number"],
        select,
        textarea {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 15px;
            font-family: inherit;
        }
        
        textarea {
            min-height: 100px;
            resize: vertical;
        }
        
        input:focus,
        select:focus,
        textarea:focus {
            outline: none;
            border-color: #667eea;
        }
        
        .checkbox-group {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        input[type="checkbox"] {
            width: 20px;
            height: 20px;
            cursor: pointer;
        }
        
        .btn {
            padding: 14px 30px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
        }
        
        .alert {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        
        .alert-error {
            background: #fee;
            color: #c33;
            border: 1px solid #fcc;
        }
        
        .alert-success {
            background: #efe;
            color: #3c3;
            border: 1px solid #cfc;
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <h1>✏️ Edit Menu Item</h1>
        <a href="manage_menu.php" class="back-btn">← Back to Menu Management</a>
    </nav>
    
    <div class="container">
        <div class="form-card">
            <h2>Edit Menu Item</h2>
            
            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label for="item_name">Item Name *</label>
                    <input type="text" id="item_name" name="item_name" required 
                           value="<?php echo htmlspecialchars($menu_item['item_name']); ?>">
                </div>
                
                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea id="description" name="description"><?php echo htmlspecialchars($menu_item['description']); ?></textarea>
                </div>
                
                <div class="form-group">
                    <label for="price">Price (Rs.) *</label>
                    <input type="number" id="price" name="price" step="0.01" min="0" required 
                           value="<?php echo $menu_item['price']; ?>">
                </div>
                
                <div class="form-group">
                    <label for="category">Category *</label>
                    <select id="category" name="category" required>
                        <option value="">Select category</option>
                        <option value="Rice" <?php echo $menu_item['category'] === 'Rice' ? 'selected' : ''; ?>>Rice</option>
                        <option value="Kottu" <?php echo $menu_item['category'] === 'Kottu' ? 'selected' : ''; ?>>Kottu</option>
                        <option value="Noodles" <?php echo $menu_item['category'] === 'Noodles' ? 'selected' : ''; ?>>Noodles</option>
                        <option value="Snacks" <?php echo $menu_item['category'] === 'Snacks' ? 'selected' : ''; ?>>Snacks</option>
                        <option value="Beverages" <?php echo $menu_item['category'] === 'Beverages' ? 'selected' : ''; ?>>Beverages</option>
                        <option value="Desserts" <?php echo $menu_item['category'] === 'Desserts' ? 'selected' : ''; ?>>Desserts</option>
                        <option value="Other" <?php echo $menu_item['category'] === 'Other' ? 'selected' : ''; ?>>Other</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <div class="checkbox-group">
                        <input type="checkbox" id="is_available" name="is_available" 
                               <?php echo $menu_item['is_available'] ? 'checked' : ''; ?>>
                        <label for="is_available" style="margin: 0;">Available for display</label>
                    </div>
                </div>
                
                <button type="submit" class="btn btn-primary">Update Menu Item</button>
            </form>
        </div>
    </div>
</body>
</html>
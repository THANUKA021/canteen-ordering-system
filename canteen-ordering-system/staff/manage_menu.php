<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

requireRole('staff');

$conn = getDBConnection();

// Get staff canteen
$stmt = $conn->prepare("SELECT s.canteen_id, c.name as canteen_name FROM staff s JOIN canteens c ON s.canteen_id = c.id WHERE s.user_id = ?");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$staff = $stmt->get_result()->fetch_assoc();

$success = '';
$error = '';

// Handle Delete Menu Item
if (isset($_GET['delete_menu']) && isset($_GET['id'])) {
    $menu_id = (int)$_GET['id'];
    $stmt = $conn->prepare("DELETE FROM menu_items WHERE id = ? AND canteen_id = ?");
    $stmt->bind_param("ii", $menu_id, $staff['canteen_id']);
    if ($stmt->execute()) {
        $success = 'Menu item deleted successfully!';
    } else {
        $error = 'Failed to delete menu item';
    }
}

// Handle Delete Curry Option
if (isset($_GET['delete_curry']) && isset($_GET['id'])) {
    $curry_id = (int)$_GET['id'];
    $stmt = $conn->prepare("DELETE FROM rice_curry_options WHERE id = ? AND canteen_id = ?");
    $stmt->bind_param("ii", $curry_id, $staff['canteen_id']);
    if ($stmt->execute()) {
        $success = 'Curry option deleted successfully!';
    } else {
        $error = 'Failed to delete curry option';
    }
}

// Handle Toggle Availability - Menu Item
if (isset($_GET['toggle_menu']) && isset($_GET['id'])) {
    $menu_id = (int)$_GET['id'];
    $stmt = $conn->prepare("UPDATE menu_items SET is_available = NOT is_available WHERE id = ? AND canteen_id = ?");
    $stmt->bind_param("ii", $menu_id, $staff['canteen_id']);
    $stmt->execute();
    header('Location: manage_menu.php');
    exit();
}

// Handle Toggle Availability - Curry Option
if (isset($_GET['toggle_curry']) && isset($_GET['id'])) {
    $curry_id = (int)$_GET['id'];
    $stmt = $conn->prepare("UPDATE rice_curry_options SET is_available = NOT is_available WHERE id = ? AND canteen_id = ?");
    $stmt->bind_param("ii", $curry_id, $staff['canteen_id']);
    $stmt->execute();
    header('Location: manage_menu.php');
    exit();
}

// Get all menu items for this canteen
$stmt = $conn->prepare("SELECT * FROM menu_items WHERE canteen_id = ? ORDER BY category, item_name");
$stmt->bind_param("i", $staff['canteen_id']);
$stmt->execute();
$menu_items = $stmt->get_result();

// Get all rice & curry options for this canteen (today and future)
$stmt = $conn->prepare("SELECT * FROM rice_curry_options WHERE canteen_id = ? AND available_date >= CURDATE() ORDER BY available_date, meal_type, curry_name");
$stmt->bind_param("i", $staff['canteen_id']);
$stmt->execute();
$curry_options = $stmt->get_result();

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Menu</title>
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
        
        .nav-actions {
            display: flex;
            gap: 10px;
        }
        
        .nav-btn {
            padding: 8px 20px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            transition: all 0.3s;
        }
        
        .nav-btn-primary {
            background: #667eea;
            color: white;
        }
        
        .nav-btn-secondary {
            background: #27ae60;
            color: white;
        }
        
        .nav-btn:hover {
            opacity: 0.8;
        }
        
        .container {
            max-width: 1400px;
            margin: 30px auto;
            padding: 0 20px;
        }
        
        .header-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 30px;
        }
        
        .header-card h2 {
            font-size: 24px;
        }
        
        .alert {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        
        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .section {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }
        
        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid #667eea;
        }
        
        .section-title {
            font-size: 22px;
            color: #333;
        }
        
        .add-btn {
            background: #27ae60;
            color: white;
            padding: 10px 20px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
        }
        
        .add-btn:hover {
            background: #229954;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        th {
            background: #f8f9fa;
            padding: 12px;
            text-align: left;
            font-weight: 600;
            color: #333;
            border-bottom: 2px solid #e0e0e0;
            font-size: 14px;
        }
        
        td {
            padding: 12px;
            border-bottom: 1px solid #e0e0e0;
            color: #666;
            font-size: 14px;
        }
        
        tr:hover {
            background: #f8f9fa;
        }
        
        .badge {
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 600;
        }
        
        .badge-available {
            background: #d4edda;
            color: #155724;
        }
        
        .badge-unavailable {
            background: #f8d7da;
            color: #721c24;
        }
        
        .action-btn {
            padding: 6px 12px;
            border: none;
            border-radius: 4px;
            font-size: 12px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            margin-right: 5px;
            transition: all 0.3s;
        }
        
        .btn-edit {
            background: #3498db;
            color: white;
        }
        
        .btn-edit:hover {
            background: #2980b9;
        }
        
        .btn-toggle {
            background: #f39c12;
            color: white;
        }
        
        .btn-toggle:hover {
            background: #e67e22;
        }
        
        .btn-delete {
            background: #e74c3c;
            color: white;
        }
        
        .btn-delete:hover {
            background: #c0392b;
        }
        
        .no-data {
            text-align: center;
            padding: 40px;
            color: #999;
        }
        
        .grid-view {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }
        
        .menu-card {
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            padding: 20px;
            transition: all 0.3s;
        }
        
        .menu-card:hover {
            border-color: #667eea;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        
        .menu-card h4 {
            color: #333;
            margin-bottom: 8px;
            font-size: 18px;
        }
        
        .menu-card .description {
            color: #666;
            font-size: 13px;
            margin-bottom: 10px;
            min-height: 40px;
        }
        
        .menu-card .price {
            color: #667eea;
            font-weight: bold;
            font-size: 18px;
            margin-bottom: 10px;
        }
        
        .menu-card .category {
            display: inline-block;
            background: #e7f3ff;
            color: #0066cc;
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 11px;
            margin-bottom: 15px;
        }
        
        .menu-card .actions {
            display: flex;
            gap: 5px;
            flex-wrap: wrap;
        }
        
        .view-toggle {
            margin-bottom: 20px;
            display: flex;
            gap: 10px;
        }
        
        .toggle-btn {
            padding: 8px 16px;
            border: 2px solid #667eea;
            background: white;
            color: #667eea;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
        }
        
        .toggle-btn.active {
            background: #667eea;
            color: white;
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <h1>📋 Manage Menu & Curry Options</h1>
        <div class="nav-actions">
            <a href="dashboard.php" class="nav-btn nav-btn-primary">← Back to Dashboard</a>
        </div>
    </nav>
    
    <div class="container">
        <div class="header-card">
            <h2>Menu Management - <?php echo htmlspecialchars($staff['canteen_name']); ?></h2>
            <p>View, edit, and manage all menu items and rice & curry options</p>
        </div>
        
        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <!-- Display Menu Items Section -->
        <div class="section">
            <div class="section-header">
                <h2 class="section-title">📋 Display Menu Items (View Only for Students)</h2>
                <a href="add_menu.php" class="add-btn">+ Add New Item</a>
            </div>
            
            <?php if ($menu_items->num_rows > 0): ?>
                <div class="grid-view">
                    <?php while ($item = $menu_items->fetch_assoc()): ?>
                        <div class="menu-card">
                            <h4><?php echo htmlspecialchars($item['item_name']); ?></h4>
                            <div class="description">
                                <?php echo htmlspecialchars($item['description'] ?: 'No description'); ?>
                            </div>
                            <div class="price">Rs. <?php echo number_format($item['price'], 2); ?></div>
                            <div class="category"><?php echo htmlspecialchars($item['category']); ?></div>
                            <div style="margin-bottom: 10px;">
                                <span class="badge <?php echo $item['is_available'] ? 'badge-available' : 'badge-unavailable'; ?>">
                                    <?php echo $item['is_available'] ? 'Available' : 'Unavailable'; ?>
                                </span>
                            </div>
                            <div class="actions">
                                <a href="edit_menu.php?id=<?php echo $item['id']; ?>" class="action-btn btn-edit">✏️ Edit</a>
                                <a href="?toggle_menu=1&id=<?php echo $item['id']; ?>" 
                                   class="action-btn btn-toggle"
                                   onclick="return confirm('Toggle availability?')">
                                    <?php echo $item['is_available'] ? '🚫 Disable' : '✅ Enable'; ?>
                                </a>
                                <a href="?delete_menu=1&id=<?php echo $item['id']; ?>" 
                                   class="action-btn btn-delete"
                                   onclick="return confirm('Are you sure you want to delete this item?')">
                                    🗑️ Delete
                                </a>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            <?php else: ?>
                <div class="no-data">
                    <p>No menu items added yet. Click "Add New Item" to get started!</p>
                </div>
            <?php endif; ?>
        </div>
        
        <!-- Rice & Curry Options Section -->
        <div class="section">
            <div class="section-header">
                <h2 class="section-title">🍛 Rice & Curry Options (Orderable)</h2>
                <a href="add_rice_curry.php" class="add-btn">+ Add Curry Option</a>
            </div>
            
            <?php if ($curry_options->num_rows > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>Curry Name</th>
                            <th>Meal Type</th>
                            <th>Available Date</th>
                            <th>Status</th>
                            <th>Added On</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($curry = $curry_options->fetch_assoc()): ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($curry['curry_name']); ?></strong></td>
                                <td><?php echo ucfirst($curry['meal_type']); ?></td>
                                <td><?php echo date('M d, Y', strtotime($curry['available_date'])); ?></td>
                                <td>
                                    <span class="badge <?php echo $curry['is_available'] ? 'badge-available' : 'badge-unavailable'; ?>">
                                        <?php echo $curry['is_available'] ? 'Available' : 'Unavailable'; ?>
                                    </span>
                                </td>
                                <td><?php echo date('M d, Y', strtotime($curry['created_at'])); ?></td>
                                <td>
                                    <a href="edit_curry.php?id=<?php echo $curry['id']; ?>" 
                                       class="action-btn btn-edit">Edit</a>
                                    <a href="?toggle_curry=1&id=<?php echo $curry['id']; ?>" 
                                       class="action-btn btn-toggle"
                                       onclick="return confirm('Toggle availability?')">
                                        <?php echo $curry['is_available'] ? 'Disable' : 'Enable'; ?>
                                    </a>
                                    <a href="?delete_curry=1&id=<?php echo $curry['id']; ?>" 
                                       class="action-btn btn-delete"
                                       onclick="return confirm('Are you sure you want to delete this curry option?')">
                                        Delete
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="no-data">
                    <p>No rice & curry options added yet. Click "Add Curry Option" to get started!</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
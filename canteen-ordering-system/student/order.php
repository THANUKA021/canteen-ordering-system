<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

requireRole('student');

if (!isset($_GET['canteen_id'])) {
    header('Location: dashboard.php');
    exit();
}

$canteen_id = (int)$_GET['canteen_id'];
$conn = getDBConnection();

// Get student info
$stmt = $conn->prepare("SELECT * FROM students WHERE user_id = ?");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$student = $stmt->get_result()->fetch_assoc();

// Get canteen info
$stmt = $conn->prepare("SELECT * FROM canteens WHERE id = ? AND is_open = TRUE");
$stmt->bind_param("i", $canteen_id);
$stmt->execute();
$canteen = $stmt->get_result()->fetch_assoc();

if (!$canteen) {
    header('Location: dashboard.php');
    exit();
}

// Get display-only menu items
$stmt = $conn->prepare("SELECT * FROM menu_items WHERE canteen_id = ? AND is_available = TRUE ORDER BY category, item_name");
$stmt->bind_param("i", $canteen_id);
$stmt->execute();
$menu_items = $stmt->get_result();

// Get today's rice & curry options
$meal_type = getCurrentMealType();
$stmt = $conn->prepare("SELECT * FROM rice_curry_options WHERE canteen_id = ? AND meal_type = ? AND available_date = CURDATE() AND is_available = TRUE");
$stmt->bind_param("is", $canteen_id, $meal_type);
$stmt->execute();
$curry_options = $stmt->get_result();

$error = '';
$success = '';

// Handle order submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_order'])) {
    $selected_curries = $_POST['curries'] ?? [];
    $quantities = $_POST['quantities'] ?? [];
    
    if (empty($selected_curries)) {
        $error = 'Please select at least one curry option';
    } else {
        // Validate quantities
        $valid = true;
        foreach ($selected_curries as $curry_id) {
            if (!isset($quantities[$curry_id]) || $quantities[$curry_id] < 1) {
                $valid = false;
                break;
            }
        }
        
        if (!$valid) {
            $error = 'Please enter valid quantities for all selected curries';
        } else {
            // Generate PIN
            $today = date('Y-m-d');
            $pin = generatePIN($canteen_id, $today);
            $order_time = date('H:i:s');
            
            // Insert order
            $stmt = $conn->prepare("INSERT INTO orders (pin_number, student_id, canteen_id, meal_type, order_date, order_time, status) VALUES (?, ?, ?, ?, ?, ?, 'pending')");
            $stmt->bind_param("siisss", $pin, $student['id'], $canteen_id, $meal_type, $today, $order_time);
            
            if ($stmt->execute()) {
                $order_id = $conn->insert_id;
                
                // Insert order items
                foreach ($selected_curries as $curry_id) {
                    $quantity = (int)$quantities[$curry_id];
                    
                    // Get curry name
                    $stmt = $conn->prepare("SELECT curry_name FROM rice_curry_options WHERE id = ?");
                    $stmt->bind_param("i", $curry_id);
                    $stmt->execute();
                    $curry = $stmt->get_result()->fetch_assoc();
                    
                    $stmt = $conn->prepare("INSERT INTO order_items (order_id, curry_option_id, curry_name, quantity) VALUES (?, ?, ?, ?)");
                    $stmt->bind_param("iisi", $order_id, $curry_id, $curry['curry_name'], $quantity);
                    $stmt->execute();
                }
                
                $_SESSION['order_success'] = true;
                $_SESSION['order_pin'] = $pin;
                header('Location: order_success.php');
                exit();
            } else {
                $error = 'Failed to place order. Please try again.';
            }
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
    <title>Place Order - <?php echo e($canteen['name']); ?></title>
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
            max-width: 1000px;
            margin: 30px auto;
            padding: 0 20px;
        }
        
        .canteen-header {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }
        
        .canteen-header h2 {
            color: #333;
            font-size: 28px;
            margin-bottom: 10px;
        }
        
        .section {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 25px;
        }
        
        .section-title {
            font-size: 20px;
            color: #333;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 2px solid #667eea;
        }
        
        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 15px;
        }
        
        .menu-item {
            padding: 15px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
        }
        
        .menu-item h4 {
            color: #333;
            margin-bottom: 5px;
        }
        
        .menu-item .price {
            color: #667eea;
            font-weight: 600;
        }
        
        .curry-form {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }
        
        .curry-option {
            display: flex;
            align-items: center;
            padding: 15px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            transition: all 0.3s;
        }
        
        .curry-option:hover {
            border-color: #667eea;
            background: #f8f9ff;
        }
        
        .curry-option input[type="checkbox"] {
            width: 20px;
            height: 20px;
            margin-right: 15px;
            cursor: pointer;
        }
        
        .curry-info {
            flex: 1;
        }
        
        .curry-name {
            font-weight: 600;
            color: #333;
            font-size: 16px;
        }
        
        .quantity-input {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .quantity-input label {
            font-size: 14px;
            color: #666;
        }
        
        .quantity-input input {
            width: 80px;
            padding: 8px;
            border: 2px solid #e0e0e0;
            border-radius: 6px;
            text-align: center;
            font-size: 16px;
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
        
        .alert-info {
            background: #e7f3ff;
            color: #0066cc;
            border: 1px solid #b3d9ff;
        }
        
        .submit-btn {
            padding: 15px 40px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 18px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
        }
        
        .submit-btn:disabled {
            background: #ccc;
            cursor: not-allowed;
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <h1>🍽️ Place Your Order</h1>
        <a href="dashboard.php" class="back-btn">← Back to Dashboard</a>
    </nav>
    
    <div class="container">
        <div class="canteen-header">
            <h2><?php echo e($canteen['name']); ?></h2>
            <p>📍 <?php echo e($canteen['location']); ?></p>
        </div>
        
        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo e($error); ?></div>
        <?php endif; ?>
        
        <!-- Display Menu Items (View Only) -->
        <div class="section">
            <h3 class="section-title">📋 Menu (View Only)</h3>
            <?php if ($menu_items->num_rows > 0): ?>
                <div class="menu-grid">
                    <?php while ($item = $menu_items->fetch_assoc()): ?>
                        <div class="menu-item">
                            <h4><?php echo e($item['item_name']); ?></h4>
                            <?php if ($item['description']): ?>
                                <p style="font-size: 13px; color: #666; margin: 5px 0;">
                                    <?php echo e($item['description']); ?>
                                </p>
                            <?php endif; ?>
                            <div class="price">Rs. <?php echo number_format($item['price'], 2); ?></div>
                        </div>
                    <?php endwhile; ?>
                </div>
            <?php else: ?>
                <p style="color: #999;">No menu items available</p>
            <?php endif; ?>
        </div>
        
        <!-- Rice & Curry Ordering Section -->
        <div class="section">
            <h3 class="section-title">🍛 Rice & Curry (<?php echo ucfirst($meal_type); ?>)</h3>
            
            <?php if ($curry_options->num_rows > 0): ?>
                <div class="alert alert-info">
                    ℹ️ Select your preferred curries and specify quantities. Rice is included by default.
                </div>
                
                <form method="POST" action="" id="orderForm">
                    <div class="curry-form">
                        <?php while ($curry = $curry_options->fetch_assoc()): ?>
                            <div class="curry-option">
                                <input type="checkbox" 
                                       name="curries[]" 
                                       value="<?php echo $curry['id']; ?>" 
                                       id="curry_<?php echo $curry['id']; ?>"
                                       onchange="toggleQuantity(<?php echo $curry['id']; ?>)">
                                <div class="curry-info">
                                    <label for="curry_<?php echo $curry['id']; ?>" class="curry-name">
                                        <?php echo e($curry['curry_name']); ?>
                                    </label>
                                </div>
                                <div class="quantity-input">
                                    <label for="qty_<?php echo $curry['id']; ?>">Quantity:</label>
                                    <input type="number" 
                                           name="quantities[<?php echo $curry['id']; ?>]" 
                                           id="qty_<?php echo $curry['id']; ?>"
                                           min="1" 
                                           value="1"
                                           disabled>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    </div>
                    
                    <div style="margin-top: 30px; text-align: center;">
                        <button type="submit" name="submit_order" class="submit-btn">
                            Place Order 🛒
                        </button>
                    </div>
                </form>
            <?php else: ?>
                <div class="alert alert-error">
                    No rice & curry options available for <?php echo $meal_type; ?> today. 
                    Please check back later or contact canteen staff.
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <script>
        function toggleQuantity(curryId) {
            const checkbox = document.getElementById('curry_' + curryId);
            const quantityInput = document.getElementById('qty_' + curryId);
            
            if (checkbox.checked) {
                quantityInput.disabled = false;
                quantityInput.focus();
            } else {
                quantityInput.disabled = true;
                quantityInput.value = 1;
            }
        }
    </script>
</body>
</html>
```


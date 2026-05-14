<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

requireRole('staff');

$conn = getDBConnection();

// Get staff info with canteen
$stmt = $conn->prepare("SELECT s.*, c.name as canteen_name, c.is_open, c.id as canteen_id FROM staff s LEFT JOIN canteens c ON s.canteen_id = c.id WHERE s.user_id = ?");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$staff = $stmt->get_result()->fetch_assoc();

if (!$staff['canteen_id']) {
    die("Staff member not assigned to any canteen. Please contact admin.");
}

// Handle canteen status toggle
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['toggle_status'])) {
    $new_status = $_POST['new_status'] === '1' ? 1 : 0;
    $stmt = $conn->prepare("UPDATE canteens SET is_open = ? WHERE id = ?");
    $stmt->bind_param("ii", $new_status, $staff['canteen_id']);
    $stmt->execute();
    
    header('Location: dashboard.php');
    exit();
}

// Get today's pending orders
$stmt = $conn->prepare("
    SELECT o.*, s.student_id, s.full_name, u.email,
           GROUP_CONCAT(CONCAT(oi.curry_name, ' (', oi.quantity, ')') SEPARATOR ', ') as order_items
    FROM orders o
    JOIN students s ON o.student_id = s.id
    JOIN users u ON s.user_id = u.id
    LEFT JOIN order_items oi ON o.id = oi.order_id
    WHERE o.canteen_id = ? AND o.order_date = CURDATE() AND o.status = 'pending'
    GROUP BY o.id
    ORDER BY o.order_time ASC
");
$stmt->bind_param("i", $staff['canteen_id']);
$stmt->execute();
$pending_orders = $stmt->get_result();

// Get today's collected orders
$stmt = $conn->prepare("
    SELECT o.*, s.student_id, s.full_name,
           GROUP_CONCAT(CONCAT(oi.curry_name, ' (', oi.quantity, ')') SEPARATOR ', ') as order_items
    FROM orders o
    JOIN students s ON o.student_id = s.id
    LEFT JOIN order_items oi ON o.id = oi.order_id
    WHERE o.canteen_id = ? AND o.order_date = CURDATE() AND o.status = 'collected'
    GROUP BY o.id
    ORDER BY o.collected_at DESC
");
$stmt->bind_param("i", $staff['canteen_id']);
$stmt->execute();
$collected_orders = $stmt->get_result();

// Get today's statistics
$stmt = $conn->prepare("SELECT COUNT(*) as total FROM orders WHERE canteen_id = ? AND order_date = CURDATE()");
$stmt->bind_param("i", $staff['canteen_id']);
$stmt->execute();
$total_orders = $stmt->get_result()->fetch_assoc()['total'];

$stmt = $conn->prepare("SELECT COUNT(*) as total FROM orders WHERE canteen_id = ? AND order_date = CURDATE() AND status = 'collected'");
$stmt->bind_param("i", $staff['canteen_id']);
$stmt->execute();
$collected_count = $stmt->get_result()->fetch_assoc()['total'];

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Dashboard</title>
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
            gap: 15px;
        }
        
        .nav-btn {
            padding: 8px 20px;
            border: none;
            border-radius: 6px;
            text-decoration: none;
            font-size: 14px;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .nav-btn-primary {
            background: #667eea;
            color: white;
        }
        
        .nav-btn-primary:hover {
            background: #5568d3;
        }
        
        .nav-btn-danger {
            background: #e74c3c;
            color: white;
        }
        
        .container {
            max-width: 1400px;
            margin: 30px auto;
            padding: 0 20px;
        }
        
        .header-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            border-radius: 12px;
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .header-info h2 {
            font-size: 28px;
            margin-bottom: 10px;
        }
        
        .status-toggle {
            background: white;
            padding: 20px;
            border-radius: 8px;
            text-align: center;
        }
        
        .status-toggle p {
            color: #333;
            margin-bottom: 15px;
            font-weight: 600;
        }
        
        .toggle-btn {
            padding: 12px 30px;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .toggle-open {
            background: #27ae60;
            color: white;
        }
        
        .toggle-close {
            background: #e74c3c;
            color: white;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            text-align: center;
        }
        
        .stat-number {
            font-size: 36px;
            font-weight: bold;
            color: #667eea;
            margin-bottom: 10px;
        }
        
        .stat-label {
            color: #666;
            font-size: 14px;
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
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #667eea;
        }
        
        .order-card {
            padding: 20px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            margin-bottom: 15px;
        }
        
        .order-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }
        
        .pin-display {
            font-size: 28px;
            font-weight: bold;
            color: #667eea;
        }
        
        .order-details {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-bottom: 15px;
        }
        
        .detail-item {
            font-size: 14px;
        }
        
        .detail-label {
            color: #666;
            font-weight: 500;
        }
        
        .detail-value {
            color: #333;
            font-weight: 600;
        }
        
        .order-items {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 6px;
            margin-bottom: 15px;
        }
        
        .collect-btn {
            padding: 10px 25px;
            background: #27ae60;
            color: white;
            border: none;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .collect-btn:hover {
            background: #229954;
        }
        
        .no-orders {
            text-align: center;
            padding: 40px;
            color: #999;
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <h1>🍽️ Staff Dashboard</h1>
        <div class="nav-actions">
           <a href="manage_menu.php" class="nav-btn nav-btn-primary">Manage Menu</a>
            <a href="add_menu.php" class="nav-btn nav-btn-primary">Add Menu Items</a>
            <a href="add_rice_curry.php" class="nav-btn nav-btn-primary">Add Rice & Curry</a>
            <a href="../logout.php" class="nav-btn nav-btn-danger">Logout</a>
        </div>
    </nav>
    
    <div class="container">
        <div class="header-card">
            <div class="header-info">
                <h2><?php echo e($staff['canteen_name']); ?></h2>
                <p>Staff: <?php echo e($staff['full_name']); ?> (<?php echo e($staff['username']); ?>)</p>
            </div>
            <div class="status-toggle">
                <p>Canteen Status: <strong><?php echo $staff['is_open'] ? '🟢 Open' : '🔴 Closed'; ?></strong></p>
                <form method="POST" action="">
                    <input type="hidden" name="new_status" value="<?php echo $staff['is_open'] ? '0' : '1'; ?>">
                    <button type="submit" name="toggle_status" class="toggle-btn <?php echo $staff['is_open'] ? 'toggle-close' : 'toggle-open'; ?>">
                        <?php echo $staff['is_open'] ? 'Close Canteen' : 'Open Canteen'; ?>
                    </button>
                </form>
            </div>
        </div>
        
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-number"><?php echo $total_orders; ?></div>
                <div class="stat-label">Total Orders Today</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo $pending_orders->num_rows; ?></div>
                <div class="stat-label">Pending Orders</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo $collected_count; ?></div>
                <div class="stat-label">Collected Orders</div>
            </div>
        </div>
        
        <div class="section">
            <h2 class="section-title">⏳ Pending Orders</h2>
            <?php if ($pending_orders->num_rows > 0): ?>
                <?php while ($order = $pending_orders->fetch_assoc()): ?>
                    <div class="order-card">
                        <div class="order-header">
                            <div class="pin-display">PIN: <?php echo e($order['pin_number']); ?></div>
                            <div style="text-align: right;">
                                <div style="color: #666; font-size: 14px;">
                                    <?php echo date('h:i A', strtotime($order['order_time'])); ?>
                                </div>
                                <div style="color: #667eea; font-weight: 600;">
                                    <?php echo ucfirst($order['meal_type']); ?>
                                </div>
                            </div>
                        </div>
                        <div class="order-details">
                            <div class="detail-item">
                                <div class="detail-label">Student ID:</div>
                                <div class="detail-value"><?php echo e($order['student_id']); ?></div>
                            </div>
                            <div class="detail-item">
                                <div class="detail-label">Student Name:</div>
                                <div class="detail-value"><?php echo e($order['full_name']); ?></div>
                            </div>
                            <div class="detail-item">
                                <div class="detail-label">Email:</div>
                                <div class="detail-value"><?php echo e($order['email']); ?></div>
                            </div>
                        </div>
                        <div class="order-items">
                            <strong>Order Items:</strong><br>
                            Rice + <?php echo e($order['order_items']); ?>
                        </div>
                        <form method="POST" action="collect_order.php" style="text-align: right;">
                            <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                            <button type="submit" class="collect-btn">✓ Mark as Collected</button>
                        </form>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="no-orders">No pending orders at the moment</div>
            <?php endif; ?>
        </div>
        
        <div class="section">
            <h2 class="section-title">✅ Collected Orders</h2>
            <?php if ($collected_orders->num_rows > 0): ?>
                <?php while ($order = $collected_orders->fetch_assoc()): ?>
                    <div class="order-card" style="opacity: 0.7;">
                        <div class="order-header">
                            <div class="pin-display" style="color: #27ae60;">PIN: <?php echo e($order['pin_number']); ?></div>
                            <div style="text-align: right; color: #27ae60;">
                                ✓ Collected at <?php echo date('h:i A', strtotime($order['collected_at'])); ?>
                            </div>
                        </div>
                        <div class="order-details">
                            <div class="detail-item">
                                <div class="detail-label">Student ID:</div>
                                <div class="detail-value"><?php echo e($order['student_id']); ?></div>
                            </div>
                            <div class="detail-item">
                                <div class="detail-label">Student Name:</div>
                                <div class="detail-value"><?php echo e($order['full_name']); ?></div>
                            </div>
                        </div>
                        <div class="order-items">
                            <strong>Order Items:</strong><br>
                            Rice + <?php echo e($order['order_items']); ?>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="no-orders">No collected orders yet today</div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
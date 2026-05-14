<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

requireRole('student');

$conn = getDBConnection();

// Get student info
$stmt = $conn->prepare("SELECT s.*, u.email FROM students s JOIN users u ON s.user_id = u.id WHERE s.user_id = ?");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$student = $stmt->get_result()->fetch_assoc();

// Get all canteens
$canteens = $conn->query("SELECT * FROM canteens ORDER BY name");

// Get today's orders
$stmt = $conn->prepare("SELECT o.*, c.name as canteen_name FROM orders o JOIN canteens c ON o.canteen_id = c.id WHERE o.student_id = ? AND o.order_date = CURDATE() ORDER BY o.created_at DESC");
$stmt->bind_param("i", $student['id']);
$stmt->execute();
$today_orders = $stmt->get_result();

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard</title>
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
        
        .user-info {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        
        .logout-btn {
            background: #e74c3c;
            color: white;
            padding: 8px 20px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            text-decoration: none;
            font-size: 14px;
        }
        
        .logout-btn:hover {
            background: #c0392b;
        }
        
        .container {
            max-width: 1200px;
            margin: 30px auto;
            padding: 0 20px;
        }
        
        .welcome-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            border-radius: 12px;
            margin-bottom: 30px;
        }
        
        .welcome-card h2 {
            font-size: 28px;
            margin-bottom: 10px;
        }
        
        .section-title {
            font-size: 22px;
            color: #333;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 3px solid #667eea;
        }
        
        .canteen-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }
        
        .canteen-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            transition: transform 0.3s;
        }
        
        .canteen-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 20px rgba(0,0,0,0.15);
        }
        
        .canteen-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }
        
        .canteen-name {
            font-size: 20px;
            font-weight: 600;
            color: #333;
        }
        
        .status-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
        }
        
        .status-open {
            background: #d4edda;
            color: #155724;
        }
        
        .status-closed {
            background: #f8d7da;
            color: #721c24;
        }
        
        .canteen-location {
            color: #666;
            font-size: 14px;
            margin-bottom: 20px;
        }
        
        .order-btn {
            display: block;
            width: 100%;
            padding: 12px;
            background: #667eea;
            color: white;
            text-align: center;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            transition: background 0.3s;
        }
        
        .order-btn:hover {
            background: #5568d3;
        }
        
        .order-btn.disabled {
            background: #ccc;
            cursor: not-allowed;
            pointer-events: none;
        }
        
        .orders-section {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .order-item {
            padding: 20px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            margin-bottom: 15px;
        }
        
        .order-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }
        
        .pin-number {
            font-size: 24px;
            font-weight: bold;
            color: #667eea;
        }
        
        .order-status {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
        }
        
        .status-pending {
            background: #fff3cd;
            color: #856404;
        }
        
        .status-collected {
            background: #d4edda;
            color: #155724;
        }
        
        .status-not-collected {
            background: #f8d7da;
            color: #721c24;
        }
        
        .order-details {
            color: #666;
            font-size: 14px;
            line-height: 1.8;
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
        <h1>🍽️ University Canteen</h1>
        <div class="user-info">
            <span>Welcome, <?php echo e($student['full_name']); ?></span>
            <a href="../logout.php" class="logout-btn">Logout</a>
        </div>
    </nav>
    
    <div class="container">
        <div class="welcome-card">
            <h2>Welcome back, <?php echo e($student['full_name']); ?>! 👋</h2>
            <p>Student ID: <?php echo e($student['student_id']); ?> | Email: <?php echo e($student['email']); ?></p>
        </div>
        
        <h2 class="section-title">Available Canteens</h2>
        <div class="canteen-grid">
            <?php while ($canteen = $canteens->fetch_assoc()): ?>
                <div class="canteen-card">
                    <div class="canteen-header">
                        <div class="canteen-name"><?php echo e($canteen['name']); ?></div>
                        <span class="status-badge <?php echo $canteen['is_open'] ? 'status-open' : 'status-closed'; ?>">
                            <?php echo $canteen['is_open'] ? '🟢 Open' : '🔴 Closed'; ?>
                        </span>
                    </div>
                    <div class="canteen-location">📍 <?php echo e($canteen['location']); ?></div>
                    <a href="order.php?canteen_id=<?php echo $canteen['id']; ?>" 
                       class="order-btn <?php echo !$canteen['is_open'] ? 'disabled' : ''; ?>">
                        <?php echo $canteen['is_open'] ? 'Order Now' : 'Closed'; ?>
                    </a>
                </div>
            <?php endwhile; ?>
        </div>
        
        <h2 class="section-title">Today's Orders</h2>
        <div class="orders-section">
            <?php if ($today_orders->num_rows > 0): ?>
                <?php while ($order = $today_orders->fetch_assoc()): ?>
                    <div class="order-item">
                        <div class="order-header">
                            <div class="pin-number">PIN: <?php echo e($order['pin_number']); ?></div>
                            <span class="order-status status-<?php echo e($order['status']); ?>">
                                <?php echo strtoupper(str_replace('_', ' ', $order['status'])); ?>
                            </span>
                        </div>
                        <div class="order-details">
                            <strong>Canteen:</strong> <?php echo e($order['canteen_name']); ?><br>
                            <strong>Meal Type:</strong> <?php echo ucfirst($order['meal_type']); ?><br>
                            <strong>Order Time:</strong> <?php echo date('h:i A', strtotime($order['order_time'])); ?>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="no-orders">
                    <p>No orders placed today. Start by selecting a canteen above! 🍽️</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
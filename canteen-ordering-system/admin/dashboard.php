<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

requireRole('admin');

$conn = getDBConnection();

// Get statistics
$total_students = $conn->query("SELECT COUNT(*) as count FROM students")->fetch_assoc()['count'];
$total_staff = $conn->query("SELECT COUNT(*) as count FROM staff")->fetch_assoc()['count'];
$total_canteens = $conn->query("SELECT COUNT(*) as count FROM canteens")->fetch_assoc()['count'];
$today_orders = $conn->query("SELECT COUNT(*) as count FROM orders WHERE order_date = CURDATE()")->fetch_assoc()['count'];

// Get all canteens
$canteens = $conn->query("SELECT * FROM canteens ORDER BY name");

// Get all staff
$staff_list = $conn->query("
    SELECT s.*, u.email, c.name as canteen_name 
    FROM staff s 
    JOIN users u ON s.user_id = u.id 
    LEFT JOIN canteens c ON s.canteen_id = c.id
    ORDER BY s.full_name
");

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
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
            padding: 40px;
            border-radius: 12px;
            margin-bottom: 30px;
            text-align: center;
        }
        
        .header-card h2 {
            font-size: 32px;
            margin-bottom: 10px;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }
        
        .stat-card {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            text-align: center;
        }
        
        .stat-number {
            font-size: 48px;
            font-weight: bold;
            color: #667eea;
            margin-bottom: 10px;
        }
        
        .stat-label {
            color: #666;
            font-size: 16px;
        }
        
        .section {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }
        
        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }
        
        .section-title {
            font-size: 24px;
            color: #333;
        }
        
        .btn {
            padding: 10px 25px;
            border: none;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s;
        }
        
        .btn-primary {
            background: #667eea;
            color: white;
        }
        
        .btn-primary:hover {
            background: #5568d3;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        th {
            background: #f8f9fa;
            padding: 15px;
            text-align: left;
            font-weight: 600;
            color: #333;
            border-bottom: 2px solid #e0e0e0;
        }
        
        td {
            padding: 15px;
            border-bottom: 1px solid #e0e0e0;
            color: #666;
        }
        
        tr:hover {
            background: #f8f9fa;
        }
        
        .status-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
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
    </style>
</head>
<body>
    <nav class="navbar">
        <h1>👑 Admin Dashboard</h1>
        <div class="nav-actions">
            <a href="add_canteen.php" class="nav-btn nav-btn-primary">Add Canteen</a>
            <a href="add_staff.php" class="nav-btn nav-btn-primary">Add Staff</a>
            <a href="../logout.php" class="nav-btn nav-btn-danger">Logout</a>
        </div>
    </nav>
    
    <div class="container">
        <div class="header-card">
            <h2>University Canteen Management System</h2>
            <p>Administrator Control Panel</p>
        </div>
        
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-number"><?php echo $total_students; ?></div>
                <div class="stat-label">Total Students</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo $total_staff; ?></div>
                <div class="stat-label">Total Staff</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo $total_canteens; ?></div>
                <div class="stat-label">Total Canteens</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo $today_orders; ?></div>
                <div class="stat-label">Today's Orders</div>
            </div>
        </div>
        
        <div class="section">
            <div class="section-header">
                <h2 class="section-title">Canteens</h2>
                <a href="add_canteen.php" class="btn btn-primary">+ Add Canteen</a>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Location</th>
                        <th>Status</th>
                        <th>Created</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($canteen = $canteens->fetch_assoc()): ?>
                        <tr>
                            <td><strong><?php echo e($canteen['name']); ?></strong></td>
                            <td><?php echo e($canteen['location']); ?></td>
                            <td>
                                <span class="status-badge <?php echo $canteen['is_open'] ? 'status-open' : 'status-closed'; ?>">
                                    <?php echo $canteen['is_open'] ? 'Open' : 'Closed'; ?>
                                </span>
                            </td>
                            <td><?php echo date('M d, Y', strtotime($canteen['created_at'])); ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
        
        <div class="section">
            <div class="section-header">
                <h2 class="section-title">Staff Members</h2>
                <a href="add_staff.php" class="btn btn-primary">+ Add Staff</a>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>Username</th>
                        <th>Full Name</th>
                        <th>Email</th>
                        <th>Assigned Canteen</th>
                        <th>Phone</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($staff = $staff_list->fetch_assoc()): ?>
                        <tr>
                            <td><strong><?php echo e($staff['username']); ?></strong></td>
                            <td><?php echo e($staff['full_name']); ?></td>
                            <td><?php echo e($staff['email']); ?></td>
                            <td><?php echo $staff['canteen_name'] ? e($staff['canteen_name']) : '<em>Not assigned</em>'; ?></td>
                            <td><?php echo $staff['phone'] ?: '-'; ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
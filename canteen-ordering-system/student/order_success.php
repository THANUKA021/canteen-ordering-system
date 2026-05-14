<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

requireRole('student');

if (!isset($_SESSION['order_success']) || !isset($_SESSION['order_pin'])) {
    header('Location: dashboard.php');
    exit();
}

$pin = $_SESSION['order_pin'];
unset($_SESSION['order_success']);
unset($_SESSION['order_pin']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Placed Successfully</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        
        .success-container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
            width: 100%;
            max-width: 500px;
            padding: 50px 40px;
            text-align: center;
        }
        
        .icon {
            font-size: 80px;
            margin-bottom: 20px;
            animation: bounce 1s ease;
        }
        
        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-20px); }
        }
        
        h1 {
            color: #27ae60;
            font-size: 32px;
            margin-bottom: 20px;
        }
        
        .pin-box {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            border-radius: 12px;
            margin: 30px 0;
        }
        
        .pin-label {
            font-size: 16px;
            margin-bottom: 10px;
            opacity: 0.9;
        }
        
        .pin-number {
            font-size: 48px;
            font-weight: bold;
            letter-spacing: 8px;
        }
        
        .instructions {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
            text-align: left;
        }
        
        .instructions h3 {
            color: #333;
            margin-bottom: 15px;
            font-size: 18px;
        }
        
        .instructions ul {
            list-style: none;
            padding: 0;
        }
        
        .instructions li {
            padding: 8px 0;
            color: #666;
            font-size: 14px;
        }
        
        .instructions li:before {
            content: "✓ ";
            color: #27ae60;
            font-weight: bold;
            margin-right: 8px;
        }
        
        .btn {
            display: inline-block;
            padding: 14px 40px;
            background: #667eea;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            margin-top: 20px;
            transition: all 0.3s;
        }
        
        .btn:hover {
            background: #5568d3;
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
        }
    </style>
</head>
<body>
    <div class="success-container">
        <div class="icon">🎉</div>
        <h1>Order Placed Successfully!</h1>
        
        <div class="pin-box">
            <div class="pin-label">Your Collection PIN</div>
            <div class="pin-number"><?php echo e($pin); ?></div>
        </div>
        
        <div class="instructions">
            <h3>📌 Important Instructions:</h3>
            <ul>
                <li>Show this PIN number to canteen staff when collecting your order</li>
                <li>Bring your Student ID card for verification</li>
                <li>Payment is cash only at collection point</li>
                <li>Orders not collected by 11:59 PM will be marked as "Not Collected"</li>
            </ul>
        </div>
        
        <a href="dashboard.php" class="btn">Back to Dashboard</a>
    </div>
</body>
</html>
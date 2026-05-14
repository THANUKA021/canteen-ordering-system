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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $curry_name = sanitizeInput($_POST['curry_name']);
    $meal_type = $_POST['meal_type'];
    
    if (empty($curry_name) || empty($meal_type)) {
        $error = 'Please fill in all fields';
    } else {
        $today = date('Y-m-d');
        
        // Insert curry option
        $stmt = $conn->prepare("INSERT INTO rice_curry_options (canteen_id, curry_name, meal_type, available_date) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("isss", $staff['canteen_id'], $curry_name, $meal_type, $today);
        
        if ($stmt->execute()) {
            $success = 'Rice & Curry option added successfully!';
        } else {
            if ($conn->errno === 1062) {
                $error = 'This curry option already exists for this meal today';
            } else {
                $error = 'Failed to add curry option';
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
    <title>Add Rice & Curry Options</title>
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
        select {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 15px;
        }
        
        input:focus,
        select:focus {
            outline: none;
            border-color: #667eea;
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
        
        .info-box {
            background: #e7f3ff;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 25px;
            border-left: 4px solid #667eea;
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <h1>🍛 Add Rice & Curry Options</h1>
        <a href="dashboard.php" class="back-btn">← Back to Dashboard</a>
    </nav>
    
    <div class="container">
        <div class="form-card">
            <h2>Add New Curry Option</h2>
            
            <div class="info-box">
                ℹ️ Add rice & curry options for today's meals. Students will be able to select these options when ordering.
            </div>
            
            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label for="curry_name">Curry Name</label>
                    <input type="text" id="curry_name" name="curry_name" required 
                           placeholder="e.g., Chicken Curry, Fish Curry, Dhal Curry">
                </div>
                
                <div class="form-group">
                    <label for="meal_type">Meal Type</label>
                    <select id="meal_type" name="meal_type" required>
                        <option value="">Select meal type</option>
                        <option value="breakfast">Breakfast</option>
                        <option value="lunch">Lunch</option>
                        <option value="dinner">Dinner</option>
                    </select>
                </div>
                
                <button type="submit" class="btn btn-primary">Add Curry Option</button>
            </form>
        </div>
    </div>
</body>
</html>
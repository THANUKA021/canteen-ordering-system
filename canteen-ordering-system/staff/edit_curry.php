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
$curry_option = null;

// Get curry option ID
if (!isset($_GET['id'])) {
    header('Location: manage_menu.php');
    exit();
}

$curry_id = (int)$_GET['id'];

// Get curry option details
$stmt = $conn->prepare("SELECT * FROM rice_curry_options WHERE id = ? AND canteen_id = ?");
$stmt->bind_param("ii", $curry_id, $staff['canteen_id']);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header('Location: manage_menu.php');
    exit();
}

$curry_option = $result->fetch_assoc();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $curry_name = sanitizeInput($_POST['curry_name']);
    $meal_type = $_POST['meal_type'];
    $available_date = $_POST['available_date'];
    $is_available = isset($_POST['is_available']) ? 1 : 0;
    
    if (empty($curry_name) || empty($meal_type) || empty($available_date)) {
        $error = 'Please fill in all required fields';
    } else {
        $stmt = $conn->prepare("UPDATE rice_curry_options SET curry_name = ?, meal_type = ?, available_date = ?, is_available = ? WHERE id = ? AND canteen_id = ?");
        $stmt->bind_param("sssiii", $curry_name, $meal_type, $available_date, $is_available, $curry_id, $staff['canteen_id']);
        
        if ($stmt->execute()) {
            $success = 'Curry option updated successfully!';
            // Refresh the data
            $curry_option['curry_name'] = $curry_name;
            $curry_option['meal_type'] = $meal_type;
            $curry_option['available_date'] = $available_date;
            $curry_option['is_available'] = $is_available;
        } else {
            if ($conn->errno === 1062) {
                $error = 'This curry option already exists for this meal and date';
            } else {
                $error = 'Failed to update curry option';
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
    <title>Edit Curry Option</title>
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
        input[type="date"],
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
        <h1>✏️ Edit Curry Option</h1>
        <a href="manage_menu.php" class="back-btn">← Back to Menu Management</a>
    </nav>
    
    <div class="container">
        <div class="form-card">
            <h2>Edit Curry Option</h2>
            
            <div class="info-box">
                ℹ️ Edit the curry option details. Students will see the updated information when ordering.
            </div>
            
            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label for="curry_name">Curry Name *</label>
                    <input type="text" id="curry_name" name="curry_name" required 
                           value="<?php echo htmlspecialchars($curry_option['curry_name']); ?>">
                </div>
                
                <div class="form-group">
                    <label for="meal_type">Meal Type *</label>
                    <select id="meal_type" name="meal_type" required>
                        <option value="">Select meal type</option>
                        <option value="breakfast" <?php echo $curry_option['meal_type'] === 'breakfast' ? 'selected' : ''; ?>>Breakfast</option>
                        <option value="lunch" <?php echo $curry_option['meal_type'] === 'lunch' ? 'selected' : ''; ?>>Lunch</option>
                        <option value="dinner" <?php echo $curry_option['meal_type'] === 'dinner' ? 'selected' : ''; ?>>Dinner</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="available_date">Available Date *</label>
                    <input type="date" id="available_date" name="available_date" required 
                           value="<?php echo $curry_option['available_date']; ?>"
                           min="<?php echo date('Y-m-d'); ?>">
                </div>
                
                <div class="form-group">
                    <div class="checkbox-group">
                        <input type="checkbox" id="is_available" name="is_available" 
                               <?php echo $curry_option['is_available'] ? 'checked' : ''; ?>>
                        <label for="is_available" style="margin: 0;">Available for ordering</label>
                    </div>
                </div>
                
                <button type="submit" class="btn btn-primary">Update Curry Option</button>
            </form>
        </div>
    </div>
</body>
</html>
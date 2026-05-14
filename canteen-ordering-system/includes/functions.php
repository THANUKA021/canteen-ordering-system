<?php
require_once __DIR__ . '/../config/database.php';

// Authentication Functions
function isLoggedIn() {
    return isset($_SESSION['user_id']) && isset($_SESSION['role']);
}

function getUserRole() {
    return $_SESSION['role'] ?? null;
}

function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: ' . SITE_URL . '/login.php');
        exit();
    }
}

function requireRole($role) {
    requireLogin();
    if (getUserRole() !== $role) {
        header('Location: ' . SITE_URL . '/login.php');
        exit();
    }
}

// Email Validation
function isValidCampusEmail($email) {
    return str_ends_with(strtolower($email), CAMPUS_EMAIL_DOMAIN);
}

// PIN Generation Function
function generatePIN($canteen_id, $date) {
    $conn = getDBConnection();
    
    // Get or create PIN counter for today
    $stmt = $conn->prepare("SELECT last_pin FROM pin_counter WHERE canteen_id = ? AND date = ?");
    $stmt->bind_param("is", $canteen_id, $date);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $last_pin = $row['last_pin'];
        $new_pin = $last_pin + 1;
        
        // Update counter
        $stmt = $conn->prepare("UPDATE pin_counter SET last_pin = ? WHERE canteen_id = ? AND date = ?");
        $stmt->bind_param("iis", $new_pin, $canteen_id, $date);
        $stmt->execute();
    } else {
        // Create new counter for today
        $new_pin = 1;
        $stmt = $conn->prepare("INSERT INTO pin_counter (canteen_id, date, last_pin) VALUES (?, ?, ?)");
        $stmt->bind_param("isi", $canteen_id, $date, $new_pin);
        $stmt->execute();
    }
    
    $stmt->close();
    $conn->close();
    
    // Format PIN as 4 digits (0001 - 9999)
    return str_pad($new_pin, 4, '0', STR_PAD_LEFT);
}

// Send Verification Email
function sendVerificationEmail($email, $token, $student_name = 'Student') {
    $verification_link = SITE_URL . "/verify.php?token=" . $token;
    
    // Email subject
    $subject = "Verify Your Email - University Canteen System";
    
    // Email body (HTML)
    $message = '
    <!DOCTYPE html>
    <html>
    <head>
        <style>
            body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; background: #f5f5f5; padding: 20px; }
            .container { max-width: 600px; margin: 0 auto; background: white; border-radius: 10px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
            .header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 30px; text-align: center; }
            .content { padding: 30px; }
            .button { display: inline-block; padding: 15px 30px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white !important; text-decoration: none; border-radius: 5px; margin: 20px 0; font-weight: bold; }
            .footer { text-align: center; padding: 20px; color: #666; font-size: 12px; background: #f9f9f9; }
            .link-box { background: #f0f0f0; padding: 15px; border-left: 4px solid #667eea; margin: 20px 0; word-break: break-all; }
        </style>
    </head>
    <body>
        <div class="container">
            <div class="header">
                <h1>🍽️ University Canteen</h1>
                <p>Email Verification Required</p>
            </div>
            <div class="content">
                <h2>Hello ' . htmlspecialchars($student_name) . '!</h2>
                <p>Thank you for registering with the University Canteen Ordering System.</p>
                <p>To complete your registration and start ordering, please verify your email address:</p>
                
                <center>
                    <a href="' . $verification_link . '" class="button">✓ Verify My Email</a>
                </center>
                
                <p>Or copy and paste this link into your browser:</p>
                <div class="link-box">' . $verification_link . '</div>
                
                <p><strong>Note:</strong> This link will expire in 24 hours.</p>
                <p>If you did not create this account, please ignore this email.</p>
            </div>
            <div class="footer">
                <p>© 2024 University Canteen System. All rights reserved.</p>
                <p>This is an automated email. Please do not reply.</p>
            </div>
        </div>
    </body>
    </html>
    ';
    
    // Headers for HTML email
    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
    $headers .= "From: University Canteen <noreply@university.ac.lk>" . "\r\n";
    
    // Send email
    $sent = mail($email, $subject, $message, $headers);
    
    // Also log the link for development/testing
    error_log("=================================");
    error_log("Verification Email Sent to: " . $email);
    error_log("Verification Link: " . $verification_link);
    error_log("Email Status: " . ($sent ? 'SUCCESS' : 'FAILED'));
    error_log("=================================");
    
    return $sent;
}

// Generate Verification Token
function generateToken() {
    return bin2hex(random_bytes(32));
}

// Format Date/Time
function formatDateTime($datetime) {
    return date('Y-m-d H:i:s', strtotime($datetime));
}

function formatDate($date) {
    return date('Y-m-d', strtotime($date));
}

function formatTime($time) {
    return date('H:i:s', strtotime($time));
}

// Sanitize Input
function sanitizeInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

// Check if time is within 1 hour before meal
function canAddRiceCurryMenu($meal_type) {
    $current_time = time();
    
    // Meal time boundaries
    $meal_times = [
        'breakfast' => ['start' => '07:00', 'end' => '10:00'],
        'lunch' => ['start' => '12:00', 'end' => '15:00'],
        'dinner' => ['start' => '18:00', 'end' => '21:00']
    ];
    
    if (!isset($meal_times[$meal_type])) {
        return false;
    }
    
    $meal_start = strtotime($meal_times[$meal_type]['start']);
    $one_hour_before = $meal_start - 3600; // 1 hour before
    
    return $current_time >= $one_hour_before && $current_time < $meal_start;
}

// Get current meal type based on time
function getCurrentMealType() {
    $hour = (int)date('H');
    
    if ($hour >= 6 && $hour < 11) {
        return 'breakfast';
    } elseif ($hour >= 11 && $hour < 17) {
        return 'lunch';
    } else {
        return 'dinner';
    }
}

// Escape HTML Output
function e($string) {
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}
?>
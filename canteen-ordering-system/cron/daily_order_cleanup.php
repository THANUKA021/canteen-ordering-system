<?php
/**
 * Daily Order Cleanup Script
 * This script should run daily at 11:59 PM to mark uncollected orders
 * 
 * Setup in WAMP:
 * 1. Open Windows Task Scheduler
 * 2. Create a new task to run daily at 23:59
 * 3. Set action to run: C:\wamp64\bin\php\php8.x.x\php.exe "C:\wamp64\www\university_canteen\cron\daily_order_cleanup.php"
 * 
 * Or run manually via browser (for testing):
 * http://localhost/university_canteen/cron/daily_order_cleanup.php
 */

require_once __DIR__ . '/../config/database.php';

// Prevent direct browser access in production (optional)
// if (php_sapi_name() !== 'cli') {
//     die('This script can only be run from command line');
// }

$conn = getDBConnection();

// Get today's date
$today = date('Y-m-d');

// Update all pending orders from today to 'not_collected'
$stmt = $conn->prepare("
    UPDATE orders 
    SET status = 'not_collected' 
    WHERE order_date = ? 
    AND status = 'pending'
");
$stmt->bind_param("s", $today);
$stmt->execute();

$affected_rows = $stmt->affected_rows;

$stmt->close();
$conn->close();

// Log the result
$log_message = date('Y-m-d H:i:s') . " - Daily cleanup completed. $affected_rows orders marked as 'not_collected'\n";
file_put_contents(__DIR__ . '/cleanup.log', $log_message, FILE_APPEND);

echo $log_message;
?>
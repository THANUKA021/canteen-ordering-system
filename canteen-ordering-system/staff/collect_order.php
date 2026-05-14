<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

requireRole('staff');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['order_id'])) {
    $order_id = (int)$_POST['order_id'];
    
    $conn = getDBConnection();
    
    // Verify order belongs to staff's canteen
    $stmt = $conn->prepare("
        SELECT o.* FROM orders o 
        JOIN staff s ON o.canteen_id = s.canteen_id 
        WHERE o.id = ? AND s.user_id = ? AND o.status = 'pending'
    ");
    $stmt->bind_param("ii", $order_id, $_SESSION['user_id']);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 1) {
        // Update order status
        $stmt = $conn->prepare("UPDATE orders SET status = 'collected', collected_at = NOW() WHERE id = ?");
        $stmt->bind_param("i", $order_id);
        $stmt->execute();
    }
    
    $conn->close();
}

header('Location: dashboard.php');
exit();
?>
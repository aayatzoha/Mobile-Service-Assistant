<?php
session_start();
require_once '../includes/config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $repair_id = (int)$_POST['repair_id'];
    $rating = (int)$_POST['rating'];
    $comment = trim($_POST['comment']);
    
    // Validate repair belongs to user
    $stmt = $conn->prepare("SELECT id FROM repair_requests WHERE id = ? AND user_id = ? AND status = 'completed'");
    $stmt->execute([$repair_id, $_SESSION['user_id']]);
    if (!$stmt->fetch()) {
        redirectWith('dashboard.php', 'Invalid repair request', 'error');
    }
    
    // Check if feedback already exists
    $checkStmt = $conn->prepare("SELECT id FROM repair_feedback WHERE repair_id = ?");
    $checkStmt->execute([$repair_id]);
    if ($checkStmt->fetch()) {
        redirectWith("view_repair.php?id={$repair_id}", 'Feedback already submitted', 'error');
    }
    
    // Insert feedback
    $stmt = $conn->prepare("INSERT INTO repair_feedback (repair_id, user_id, rating, comment) VALUES (?, ?, ?, ?)");
    $stmt->execute([$repair_id, $_SESSION['user_id'], $rating, $comment]);
    
    redirectWith("view_repair.php?id={$repair_id}", 'Thank you for your feedback!', 'success');
}

// If not POST request, redirect to dashboard
header("Location: dashboard.php");
exit();
?>
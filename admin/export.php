<?php
session_start();
require_once '../includes/config.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// Fetch all repair requests
$stmt = $conn->query("SELECT r.id, u.name as customer_name, u.email, u.phone, r.brand, r.model, 
                      r.device_type, r.issue, r.status, r.created_at 
                      FROM repair_requests r 
                      LEFT JOIN users u ON r.user_id = u.id 
                      ORDER BY r.created_at DESC");
$repairs = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Set headers for CSV download
header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="repair_requests_' . date('Y-m-d') . '.csv"');

// Open output stream
$output = fopen('php://output', 'w');

// Add CSV headers
fputcsv($output, ['ID', 'Customer', 'Email', 'Phone', 'Brand', 'Model', 'Service Type', 'Issue', 'Status', 'Date']);

// Add data rows
foreach ($repairs as $repair) {
    fputcsv($output, [
        $repair['id'],
        $repair['customer_name'],
        $repair['email'],
        $repair['phone'],
        $repair['brand'],
        $repair['model'],
        $repair['device_type'],
        $repair['issue'],
        $repair['status'],
        $repair['created_at']
    ]);
}

fclose($output);
exit();
?>
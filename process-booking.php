<?php
session_start();
require_once 'config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: ../user/login.php");
    exit();
}

// Handle file uploads
$uploadedImages = [];

if (!empty($_FILES['damage_images']['name'][0])) {
    $uploadDir = '../uploads/repair_images/';
    
    // Create directory if it doesn't exist
    if (!file_exists($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }
    
    foreach ($_FILES['damage_images']['name'] as $key => $name) {
        if ($_FILES['damage_images']['error'][$key] === UPLOAD_ERR_OK) {
            $tmpName = $_FILES['damage_images']['tmp_name'][$key];
            $fileSize = $_FILES['damage_images']['size'][$key];
            $fileType = $_FILES['damage_images']['type'][$key];
            
            // Validate file type
            $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
            if (!in_array($fileType, $allowedTypes)) {
                continue; // Skip invalid file types
            }
            
            // Validate file size (max 5MB)
            if ($fileSize > 5 * 1024 * 1024) {
                continue; // Skip files larger than 5MB
            }
            
            // Generate unique filename
            $extension = pathinfo($name, PATHINFO_EXTENSION);
            $uniqueName = uniqid() . '_' . time() . '.' . $extension;
            $uploadPath = $uploadDir . $uniqueName;
            
            // Move uploaded file
            if (move_uploaded_file($tmpName, $uploadPath)) {
                $uploadedImages[] = [
                    'name' => $uniqueName,
                    'original_name' => $name,
                    'size' => $fileSize,
                    'type' => $fileType
                ];
            }
        }
    }
}

// Insert repair request into database
try {
    $stmt = $conn->prepare("INSERT INTO repair_requests 
        (user_id, brand, model, device_type, issue, address_line, city, state, 
         postal_code, country, contact_phone, preferred_time, service_type, 
         estimated_price, status, message, created_at) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending', ?, NOW())");
    
    $stmt->execute([
        $_SESSION['user_id'],
        $_POST['brand'],
        $_POST['model'],
        $_POST['service'],
        $_POST['message'] ?? '',
        $_POST['address_line'] ?? '',
        $_POST['city'] ?? '',
        $_POST['state'] ?? '',
        $_POST['postal_code'] ?? '',
        $_POST['country'] ?? 'India',
        $_POST['contact_phone'],
        $_POST['preferred_time'],
        $_POST['service_type'],
        $_POST['estimated_price'] ?? 0,
        $_POST['message'] ?? ''
    ]);
    
    $repairId = $conn->lastInsertId();
    
    // Save uploaded images to database
    if (!empty($uploadedImages)) {
        $imageStmt = $conn->prepare("INSERT INTO repair_images 
            (repair_id, image_name, original_name, file_size, mime_type, created_at) 
            VALUES (?, ?, ?, ?, ?, NOW())");
        
        foreach ($uploadedImages as $image) {
            $imageStmt->execute([
                $repairId,
                $image['name'],
                $image['original_name'],
                $image['size'],
                $image['type']
            ]);
        }
    }
    
    // Redirect to success page
    header("Location: ../user/dashboard.php?success=Repair+request+submitted+successfully");
    exit();
    
} catch (PDOException $e) {
    // Handle error
    header("Location: ../booking.php?error=" . urlencode("Error: " . $e->getMessage()));
    exit();
}
?>
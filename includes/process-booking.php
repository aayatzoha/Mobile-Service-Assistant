<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    $_SESSION['redirect_url'] = $_SERVER['HTTP_REFERER'] ?? 'booking.php';
    header("Location: ../user/login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['user_id'];
    
    // Get form data
    $brand = sanitize($_POST['brand']);
    $model = sanitize($_POST['model']);
    $device = sanitize($_POST['device']);
    $service = sanitize($_POST['service']);
    $service_type = sanitize($_POST['service_type']);
    $contact_phone = sanitize($_POST['contact_phone']);
    $preferred_time = sanitize($_POST['preferred_time']);
    $additional_notes = sanitize($_POST['message'] ?? '');
    
    // Address handling
    $address_type = $_POST['address_type'] ?? 'saved';
    
    if ($address_type === 'saved') {
        // Get saved address from users table
        $stmt = $conn->prepare("SELECT address_line, city, state, postal_code, country FROM users WHERE id = ?");
        $stmt->execute([$user_id]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        $address_line = $user['address_line'] ?? '';
        $city = $user['city'] ?? '';
        $state = $user['state'] ?? '';
        $postal_code = $user['postal_code'] ?? '';
        $country = $user['country'] ?? 'India';
    } else {
        // Use new address from form
        $address_line = sanitize($_POST['address_line']);
        $city = sanitize($_POST['city']);
        $state = sanitize($_POST['state']);
        $postal_code = sanitize($_POST['postal_code']);
        $country = sanitize($_POST['country']);
        
        // Update user's saved address
        $stmt = $conn->prepare("UPDATE users SET 
            address_line = ?, city = ?, state = ?, postal_code = ?, country = ?, updated_at = NOW() 
            WHERE id = ?");
        $stmt->execute([$address_line, $city, $state, $postal_code, $country, $user_id]);
    }
    
    // Insert repair request
    $stmt = $conn->prepare("INSERT INTO repair_requests 
        (user_id, brand, model, device_type, issue, status, 
         address_line, city, state, postal_code, country, 
         contact_phone, preferred_time, service_type, additional_notes) 
        VALUES (?, ?, ?, ?, ?, 'pending', 
                ?, ?, ?, ?, ?, 
                ?, ?, ?, ?)");
    
    try {
        $stmt->execute([
            $user_id, $brand, $model, $service, $device,
            $address_line, $city, $state, $postal_code, $country,
            $contact_phone, $preferred_time, $service_type, $additional_notes
        ]);
        
        $repair_id = $conn->lastInsertId();
        
        // Handle image uploads
        $uploaded_images = [];
        if (!empty($_FILES['damage_images']['name'][0])) {
            $upload_dir = '../uploads/repair_images/';
            
            // Create directory if it doesn't exist
            if (!file_exists($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            
            foreach ($_FILES['damage_images']['tmp_name'] as $key => $tmp_name) {
                if ($_FILES['damage_images']['error'][$key] === UPLOAD_ERR_OK) {
                    $original_name = $_FILES['damage_images']['name'][$key];
                    $extension = strtolower(pathinfo($original_name, PATHINFO_EXTENSION));
                    $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
                    
                    if (!in_array($extension, $allowed_extensions)) {
                        continue;
                    }
                    
                    if ($_FILES['damage_images']['size'][$key] > 5 * 1024 * 1024) {
                        continue;
                    }
                    
                    $filename = 'repair_' . $repair_id . '_' . time() . '_' . $key . '.' . $extension;
                    $filepath = $upload_dir . $filename;
                    
                    if (move_uploaded_file($tmp_name, $filepath)) {
                        $imgStmt = $conn->prepare("INSERT INTO repair_images (repair_id, image_name, image_path) VALUES (?, ?, ?)");
                        $imgStmt->execute([$repair_id, $filename, $filepath]);
                        $uploaded_images[] = $filename;
                    }
                }
            }
        }
        
        // Redirect to success page or dashboard
        $_SESSION['booking_success'] = true;
        $_SESSION['booking_id'] = $repair_id;
        $_SESSION['message'] = 'Booking successful! We will contact you soon.';
        $_SESSION['message_type'] = 'success';
        
        header("Location: ../user/dashboard.php?booking_id=" . $repair_id);
        exit();
        
    } catch (PDOException $e) {
        error_log("Booking Error: " . $e->getMessage());
        $_SESSION['message'] = 'Booking failed. Please try again.';
        $_SESSION['message_type'] = 'error';
        header("Location: ../booking.php?brand=" . urlencode($brand) . "&model=" . urlencode($model) . "&service=" . urlencode($service));
        exit();
    }
}

// If not POST request, redirect to home
header("Location: ../index.php");
exit();
?>
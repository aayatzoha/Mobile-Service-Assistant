<?php
session_start();
require_once 'includes/config.php';

// Get parameters from URL
$brand = isset($_GET['brand']) ? htmlspecialchars($_GET['brand']) : '';
$modelId = isset($_GET['model']) ? htmlspecialchars($_GET['model']) : '';
$service = isset($_GET['service']) ? htmlspecialchars($_GET['service']) : '';

// Get brand display name (capitalize first letter)
$brandDisplayName = ucfirst($brand);

// Special cases for brand names
$brandNameMap = [
    'ipad' => 'iPad',
    'iwatch' => 'Apple Watch',
    'macbook' => 'MacBook',
    'iqoo' => 'iQOO',
    'oneplus' => 'OnePlus',
];

if (isset($brandNameMap[$brand])) {
    $brandDisplayName = $brandNameMap[$brand];
}

// Convert model ID to display name (replace hyphens with spaces and capitalize)
$modelDisplayName = str_replace('-', ' ', $modelId);
$modelDisplayName = ucwords($modelDisplayName);

// Map service IDs to service names
$serviceNames = [
    'screen' => 'Screen Replacement',
    'battery' => 'Battery Replacement',
    'water' => 'Water Damage Repair',
    'software' => 'Software Issues',
];

$serviceName = isset($serviceNames[$service]) ? $serviceNames[$service] : 'General Repair';

// Check if user is logged in
$isLoggedIn = isset($_SESSION['user_id']);

// Get user address if logged in
$userAddress = null;
if($isLoggedIn) {
    $stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $userAddress = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Repair Service | Mobile Repair Services</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Reset and Base Styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            min-height: 100vh;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* Header & Navigation - Same as other pages */
        header {
            background: linear-gradient(135deg, #4361ee, #3a56d4);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .main-nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 2rem;
            max-width: 1200px;
            margin: 0 auto;
        }

        .logo a {
            display: flex;
            align-items: center;
            text-decoration: none;
            color: white;
            font-size: 1.5rem;
            font-weight: bold;
        }

        .logo-img {
            height: 40px;
            margin-right: 10px;
        }

        .nav-links {
            display: flex;
            list-style: none;
            align-items: center;
            gap: 1.5rem;
        }

        .nav-links a {
            color: white;
            text-decoration: none;
            padding: 0.5rem 1rem;
            border-radius: 25px;
            transition: all 0.3s ease;
            font-weight: 500;
        }

        .nav-links a:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: translateY(-2px);
        }

        .register-btn, .book-now {
            background: #f72585;
            color: white !important;
            box-shadow: 0 4px 12px rgba(247, 37, 133, 0.3);
        }

        .register-btn:hover, .book-now:hover {
            background: #e11575;
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(247, 37, 133, 0.4);
        }

        /* Dropdown Menu */
        .dropdown {
            position: relative;
        }

        .dropdown-menu {
            position: absolute;
            top: 100%;
            left: 0;
            background: white;
            border-radius: 12px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
            min-width: 200px;
            display: none;
            z-index: 1001;
            overflow: hidden;
        }

        .dropdown:hover .dropdown-menu {
            display: block;
            animation: dropdownSlide 0.3s ease;
        }

        @keyframes dropdownSlide {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .dropdown-menu a {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 1rem 1.5rem;
            color: #333 !important;
            text-decoration: none;
            border-bottom: 1px solid #eee;
            transition: all 0.3s ease;
        }

        .dropdown-menu a:hover {
            background: linear-gradient(135deg, #4361ee10, #f7258510);
            color: #4361ee !important;
            padding-left: 2rem;
        }

        /* Main Booking Section */
        .booking {
            padding: 3rem 0;
            min-height: calc(100vh - 200px);
        }

        .selection-header {
            text-align: center;
            margin-bottom: 3rem;
            animation: fadeIn 0.8s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .selection-header h1 {
            font-size: 2.5rem;
            color: transparent;
            background: linear-gradient(135deg, #4361ee, #f72585);
            -webkit-background-clip: text;
            background-clip: text;
            margin-bottom: 1rem;
            font-weight: 800;
        }

        .breadcrumb {
            font-size: 0.95rem;
            color: #666;
            margin-bottom: 2rem;
        }

        .breadcrumb a {
            color: #4361ee;
            text-decoration: none;
            transition: all 0.3s ease;
            padding: 0.25rem 0.5rem;
            border-radius: 5px;
        }

        .breadcrumb a:hover {
            color: #3a56d4;
            background: #4361ee10;
        }

        .breadcrumb span {
            color: #f72585;
            font-weight: 600;
        }

        /* Login Prompt */
        .login-prompt {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            text-align: center;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
            margin-bottom: 2rem;
        }

        .login-prompt p {
            font-size: 1.1rem;
            color: #666;
            margin-bottom: 1.5rem;
        }

        .login-prompt a {
            color: #4361ee;
            text-decoration: none;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .login-prompt a:hover {
            text-decoration: underline;
        }

        /* Booking Container */
        .booking-container {
            background: white;
            border-radius: 20px;
            padding: 2rem;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
            margin-bottom: 2rem;
        }

        .booking-container h2 {
            font-size: 1.8rem;
            color: #333;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid #f0f0f0;
        }

        .booking-details {
            background: linear-gradient(135deg, #4361ee10, #f7258510);
            border-radius: 15px;
            padding: 1.5rem;
            margin-bottom: 2rem;
        }

        .booking-details p {
            margin-bottom: 0.5rem;
            font-size: 1.1rem;
        }

        .booking-details strong {
            color: #4361ee;
            min-width: 100px;
            display: inline-block;
        }

        /* Booking Form */
        .booking-form {
            display: grid;
            gap: 1.5rem;
        }

        .form-group {
            margin-bottom: 1rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: #333;
        }

        .form-group input[type="text"],
        .form-group input[type="email"],
        .form-group input[type="tel"],
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 0.75rem 1rem;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 1rem;
            font-family: inherit;
            transition: all 0.3s ease;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #4361ee;
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.1);
        }

        .form-group textarea {
            min-height: 120px;
            resize: vertical;
        }

        /* File Upload Styling */
        .file-upload-container {
            border: 2px dashed #4361ee;
            border-radius: 15px;
            padding: 2rem;
            text-align: center;
            background: #f8f9fa;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-bottom: 1rem;
        }

        .file-upload-container:hover {
            background: #e9ecef;
            border-color: #f72585;
        }

        .file-upload-container.dragover {
            background: #4361ee10;
            border-color: #4361ee;
            transform: scale(1.02);
        }

        .upload-icon {
            font-size: 3rem;
            color: #4361ee;
            margin-bottom: 1rem;
        }

        .file-input {
            display: none;
        }

        .file-list {
            margin-top: 1rem;
        }

        .file-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: white;
            border-radius: 10px;
            padding: 0.75rem 1rem;
            margin-bottom: 0.5rem;
            border: 1px solid #e0e0e0;
        }

        .file-item-info {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .file-item-icon {
            color: #4361ee;
        }

        .remove-file {
            color: #f72585;
            background: none;
            border: none;
            cursor: pointer;
            font-size: 1.2rem;
        }

        /* Address Section */
        .address-section {
            background: #f8f9fa;
            border-radius: 15px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
        }

        .address-section h3 {
            font-size: 1.3rem;
            color: #333;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .address-options {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .address-option {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 1rem;
            background: white;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .address-option:hover {
            border-color: #4361ee;
        }

        .address-option.selected {
            border-color: #4361ee;
            background: #4361ee10;
        }

        .address-option input {
            margin-right: 10px;
        }

        .address-form {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-top: 1rem;
        }

        /* Service Options */
        .service-options {
            margin-bottom: 2rem;
        }

        .service-option {
            background: white;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            padding: 1.5rem;
            margin-bottom: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .service-option:hover {
            border-color: #4361ee;
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .service-option.selected {
            border-color: #4361ee;
            background: #4361ee10;
        }

        .service-option-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 0.5rem;
        }

        .service-option h4 {
            font-size: 1.2rem;
            color: #333;
        }

        .service-price {
            font-size: 1.3rem;
            font-weight: bold;
            color: #f72585;
        }

        .service-desc {
            color: #666;
            font-size: 0.95rem;
            margin-bottom: 0.5rem;
        }

        /* Submit Button */
        .submit-btn {
            background: linear-gradient(135deg, #4361ee, #f72585);
            color: white;
            border: none;
            padding: 1rem 2rem;
            border-radius: 50px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-top: 1rem;
            width: 100%;
        }

        .submit-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(67, 97, 238, 0.3);
        }

        .submit-btn:disabled {
            background: #ccc;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }

        /* Back Link */
        .back-link {
            text-align: center;
            margin-top: 2rem;
        }

        .back-link a {
            color: #4361ee;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-weight: 500;
        }

        .back-link a:hover {
            text-decoration: underline;
        }

        /* Progress Steps */
        .progress-steps {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 3rem;
            position: relative;
            max-width: 800px;
            margin-left: auto;
            margin-right: auto;
        }

        .progress-steps::before {
            content: '';
            position: absolute;
            top: 15px;
            left: 0;
            right: 0;
            height: 3px;
            background: #e0e0e0;
            z-index: 1;
        }

        .step {
            display: flex;
            flex-direction: column;
            align-items: center;
            position: relative;
            z-index: 2;
        }

        .step-number {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: white;
            border: 3px solid #e0e0e0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            color: #999;
            margin-bottom: 10px;
            transition: all 0.3s ease;
        }

        .step.completed .step-number {
            background: #4CAF50;
            border-color: #4CAF50;
            color: white;
        }

        .step.active .step-number {
            background: #4361ee;
            border-color: #4361ee;
            color: white;
            transform: scale(1.1);
            box-shadow: 0 4px 12px rgba(67, 97, 238, 0.3);
        }

        .step-label {
            font-size: 0.9rem;
            color: #666;
            font-weight: 500;
        }

        .step.active .step-label {
            color: #4361ee;
            font-weight: 600;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .main-nav {
                flex-direction: column;
                padding: 1rem;
            }

            .nav-links {
                flex-wrap: wrap;
                justify-content: center;
                margin-top: 1rem;
                gap: 0.5rem;
            }

            .selection-header h1 {
                font-size: 2rem;
            }

            .progress-steps {
                flex-direction: column;
                gap: 2rem;
            }

            .progress-steps::before {
                display: none;
            }

            .address-form {
                grid-template-columns: 1fr;
            }
        }

        /* Loading Animation */
        .loading {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 3px solid #f3f3f3;
            border-top: 3px solid #4361ee;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        /* Success Message */
        .success-message {
            text-align: center;
            padding: 4rem 2rem;
            background: white;
            border-radius: 20px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        }

        .success-icon {
            font-size: 4rem;
            color: #4CAF50;
            margin-bottom: 1.5rem;
        }

        .success-message h3 {
            font-size: 2rem;
            color: #333;
            margin-bottom: 1rem;
        }

        .success-message p {
            color: #666;
            margin-bottom: 2rem;
            font-size: 1.1rem;
        }

        /* WhatsApp Float */
        .whatsapp-float {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background: #25D366;
            color: white;
            padding: 15px 20px;
            border-radius: 50px;
            box-shadow: 0 6px 20px rgba(37, 211, 102, 0.4);
            display: flex;
            align-items: center;
            text-decoration: none;
            z-index: 1000;
            animation: float 3s ease-in-out infinite;
            transition: all 0.3s ease;
        }

        .whatsapp-float:hover {
            background: #1DA851;
            transform: scale(1.05);
            box-shadow: 0 8px 25px rgba(37, 211, 102, 0.5);
        }

        .whatsapp-float img {
            width: 30px;
            height: 30px;
            margin-right: 10px;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        /* Back to Top Button */
        .back-to-top {
            position: fixed;
            bottom: 100px;
            right: 30px;
            background: #4361ee;
            color: white;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            font-size: 1.2rem;
            box-shadow: 0 4px 15px rgba(67, 97, 238, 0.3);
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
            z-index: 999;
        }

        .back-to-top.visible {
            opacity: 1;
            visibility: visible;
        }

        .back-to-top:hover {
            background: #3a56d4;
            transform: translateY(-5px);
            box-shadow: 0 6px 20px rgba(67, 97, 238, 0.4);
        }

        /* Notification Toast */
        .toast {
            position: fixed;
            bottom: 100px;
            left: 50%;
            transform: translateX(-50%);
            background: #333;
            color: white;
            padding: 1rem 2rem;
            border-radius: 25px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
            z-index: 1001;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 10px;
            max-width: 90%;
        }

        .toast.show {
            opacity: 1;
            visibility: visible;
        }

        /* Service Type Selection */
        .service-type-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .service-type-card {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            border: 2px solid #e0e0e0;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .service-type-card:hover {
            border-color: #4361ee;
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
        }

        .service-type-card.selected {
            border-color: #4361ee;
            background: #4361ee10;
        }

        .service-type-icon {
            font-size: 2.5rem;
            color: #4361ee;
            margin-bottom: 1rem;
        }

        .service-type-card h4 {
            font-size: 1.2rem;
            color: #333;
            margin-bottom: 0.5rem;
        }

        .service-type-desc {
            color: #666;
            font-size: 0.9rem;
            margin-bottom: 1rem;
        }

        .service-type-price {
            font-size: 1.5rem;
            font-weight: bold;
            color: #f72585;
        }
    </style>
</head>
<body>

<header>
    <nav class="main-nav">
        <div class="logo">
            <a href="/">
                <img src="assets/logo.svg" alt="Mobile Repair" class="logo-img"
                     onerror="this.src='https://via.placeholder.com/40/ffffff/4361ee?text=ATF'">
                <span>AnyTimeFix</span>
            </a>
        </div>
        <ul class="nav-links">
            <li><a href="index.php"><i class="fas fa-home"></i> Home</a></li>
            <li><a href="index.php#services"><i class="fas fa-tools"></i> Services</a></li>
            <li><a href="index.php#brands"><i class="fas fa-mobile-alt"></i> Brands</a></li>
            <li><a href="index.php#process"><i class="fas fa-cogs"></i> Process</a></li>
            <?php if(isset($_SESSION['user_type'])): ?>
                <?php if($_SESSION['user_type'] === 'admin'): ?>
                    <li><a href="admin/dashboard.php"><i class="fas fa-cog"></i> Admin Panel</a></li>
                <?php else: ?>
                    <li><a href="user/dashboard.php"><i class="fas fa-tachometer-alt"></i> My Repairs</a></li>
                <?php endif; ?>
                <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
            <?php else: ?>
                <li class="dropdown">
                    <a href="#" class="dropdown-toggle"><i class="fas fa-sign-in-alt"></i> Login</a>
                    <div class="dropdown-menu">
                        <a href="user/login.php"><i class="fas fa-user"></i> User Login</a>
                        <a href="admin/login.php"><i class="fas fa-cog"></i> Admin Login</a>
                    </div>
                </li>
                <li><a href="user/register.php" class="register-btn"><i class="fas fa-user-plus"></i> Register</a></li>
            <?php endif; ?>
        </ul>
    </nav>
</header>

<main>
    <section class="booking">
        <div class="container">
            <!-- Progress Steps -->
            <div class="progress-steps">
                <div class="step completed">
                    <div class="step-number"><i class="fas fa-check"></i></div>
                    <div class="step-label">Select Brand</div>
                </div>
                <div class="step completed">
                    <div class="step-number"><i class="fas fa-check"></i></div>
                    <div class="step-label">Choose Model</div>
                </div>
                <div class="step completed">
                    <div class="step-number"><i class="fas fa-check"></i></div>
                    <div class="step-label">Repair Type</div>
                </div>
                <div class="step active">
                    <div class="step-number">4</div>
                    <div class="step-label">Book Service</div>
                </div>
            </div>

            <div class="selection-header">
                <h1><i class="fas fa-calendar-check"></i> Book Repair Service</h1>
                <div class="breadcrumb">
                    <a href="index.php">Home</a> &gt; 
                    <a href="brand-selection.php">Repair</a> &gt; 
                    <a href="model-selection.php?brand=<?= $brand ?>"><?= $brandDisplayName ?></a> &gt; 
                    <a href="repair-options.php?brand=<?= $brand ?>&model=<?= $modelId ?>"><?= $modelDisplayName ?></a> &gt;
                    <span>Book Service</span>
                </div>
            </div>
            
            <?php if(!$isLoggedIn): ?>
                <div class="login-prompt">
                    <p>Please <a href="user/login.php?redirect=booking.php?brand=<?= $brand ?>&model=<?= $modelId ?>&service=<?= $service ?>">login</a> or <a href="user/register.php">register</a> to book a repair service.</p>
                </div>
            <?php else: ?>
                <div class="booking-container">
                    <h2><i class="fas fa-tools"></i> Complete Your Booking</h2>
                    
                    <!-- Repair Details -->
                    <div class="booking-details">
                        <p><strong><i class="fas fa-mobile-alt"></i> Device:</strong> <?= $brandDisplayName ?> <?= $modelDisplayName ?></p>
                        <p><strong><i class="fas fa-tools"></i> Service:</strong> <?= $serviceName ?></p>
                        <p><strong><i class="fas fa-user"></i> Customer:</strong> <?= htmlspecialchars($userAddress['name']) ?></p>
                    </div>
                    
                    <!-- Enhanced Booking Form -->
                    <form action="includes/process-booking.php" method="post" class="booking-form" id="bookingForm" enctype="multipart/form-data">
                        <input type="hidden" name="brand" value="<?= $brand ?>">
                        <input type="hidden" name="model" value="<?= $modelId ?>">
                        <input type="hidden" name="service" value="<?= $service ?>">
                        <input type="hidden" name="device" value="<?= $brandDisplayName ?> <?= $modelDisplayName ?>">
                        
                        <!-- Service Type Selection -->
                        <div class="service-options">
                            <h3><i class="fas fa-cogs"></i> Select Service Type</h3>
                            <div class="service-type-grid">
                                <div class="service-type-card selected" data-type="standard">
                                    <div class="service-type-icon">
                                        <i class="fas fa-home"></i>
                                    </div>
                                    <h4>Standard Service</h4>
                                    <p class="service-type-desc">Pickup & delivery in 3-5 business days</p>
                                    <div class="service-type-price">₹1,999 - ₹15,999</div>
                                </div>
                                <div class="service-type-card" data-type="express">
                                    <div class="service-type-icon">
                                        <i class="fas fa-bolt"></i>
                                    </div>
                                    <h4>Express Service</h4>
                                    <p class="service-type-desc">Same-day pickup & delivery</p>
                                    <div class="service-type-price">₹2,499 - ₹18,999</div>
                                </div>
                                <div class="service-type-card" data-type="premium">
                                    <div class="service-type-icon">
                                        <i class="fas fa-crown"></i>
                                    </div>
                                    <h4>Premium Service</h4>
                                    <p class="service-type-desc">Priority service with extended warranty</p>
                                    <div class="service-type-price">₹2,999 - ₹22,999</div>
                                </div>
                            </div>
                            <input type="hidden" name="service_type" id="serviceType" value="standard">
                        </div>
                        
                        <!-- Damage Image Upload -->
                        <div class="form-group">
                            <label for="damageImages"><i class="fas fa-camera"></i> Upload Damage Images (Optional)</label>
                            <div class="file-upload-container" id="fileUploadContainer">
                                <div class="upload-icon">
                                    <i class="fas fa-cloud-upload-alt"></i>
                                </div>
                                <p>Drag & drop damage images here or click to browse</p>
                                <p class="text-muted">Supported: JPG, PNG, GIF (Max 5MB each)</p>
                                <input type="file" name="damage_images[]" id="damageImages" class="file-input" multiple accept="image/*">
                            </div>
                            <div class="file-list" id="fileList"></div>
                        </div>
                        
                        <!-- Address Section -->
                        <div class="address-section">
                            <h3><i class="fas fa-map-marker-alt"></i> Delivery Address</h3>
                            
                            <div class="address-options">
                                <div class="address-option selected" data-address="saved">
                                    <input type="radio" name="address_type" value="saved" id="savedAddress" checked>
                                    <label for="savedAddress">
                                        <i class="fas fa-home"></i>
                                        <div>
                                            <strong>Use Saved Address</strong>
                                            <?php if($userAddress && !empty($userAddress['address_line'])): ?>
                                                <p><?= htmlspecialchars($userAddress['address_line']) ?>, <?= htmlspecialchars($userAddress['city']) ?></p>
                                            <?php else: ?>
                                                <p>No address saved in profile</p>
                                            <?php endif; ?>
                                        </div>
                                    </label>
                                </div>
                                
                                <div class="address-option" data-address="new">
                                    <input type="radio" name="address_type" value="new" id="newAddress">
                                    <label for="newAddress">
                                        <i class="fas fa-plus-circle"></i>
                                        <div>
                                            <strong>Use New Address</strong>
                                            <p>Enter a different delivery address</p>
                                        </div>
                                    </label>
                                </div>
                            </div>
                            
                            <!-- New Address Form (Initially Hidden) -->
                            <div class="address-form" id="newAddressForm" style="display: none;">
                                <div class="form-group">
                                    <label for="address_line">Address Line</label>
                                    <input type="text" name="address_line" id="address_line" placeholder="Street address, P.O. Box, Company name">
                                </div>
                                <div class="form-group">
                                    <label for="city">City</label>
                                    <input type="text" name="city" id="city" placeholder="City">
                                </div>
                                <div class="form-group">
                                    <label for="state">State</label>
                                    <input type="text" name="state" id="state" placeholder="State / Province">
                                </div>
                                <div class="form-group">
                                    <label for="postal_code">Postal Code</label>
                                    <input type="text" name="postal_code" id="postal_code" placeholder="ZIP / Postal code">
                                </div>
                                <div class="form-group">
                                    <label for="country">Country</label>
                                    <select name="country" id="country">
                                        <option value="India">India</option>
                                        <option value="USA">United States</option>
                                        <option value="UK">United Kingdom</option>
                                        <option value="Canada">Canada</option>
                                        <option value="Australia">Australia</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Contact Information -->
                        <div class="form-group">
                            <label for="contact_phone"><i class="fas fa-phone"></i> Contact Phone</label>
                            <input type="tel" name="contact_phone" id="contact_phone" 
                                   value="<?= htmlspecialchars($userAddress['phone'] ?? '') ?>"
                                   placeholder="+91 98765 43210" required>
                        </div>
                        
                        <!-- Preferred Time Slot -->
                        <div class="form-group">
                            <label for="preferred_time"><i class="fas fa-clock"></i> Preferred Time Slot</label>
                            <select name="preferred_time" id="preferred_time" required>
                                <option value="">Select preferred time</option>
                                <option value="9am-12pm">Morning (9 AM - 12 PM)</option>
                                <option value="12pm-3pm">Afternoon (12 PM - 3 PM)</option>
                                <option value="3pm-6pm">Evening (3 PM - 6 PM)</option>
                                <option value="6pm-9pm">Late Evening (6 PM - 9 PM)</option>
                            </select>
                        </div>
                        
                        <!-- Additional Details -->
                        <div class="form-group">
                            <label for="message"><i class="fas fa-comment-dots"></i> Additional Details (Optional)</label>
                            <textarea name="message" id="message" rows="5" placeholder="Please provide any additional details about the damage, symptoms, or special instructions..."></textarea>
                        </div>
                        
                        <!-- Terms & Conditions -->
                        <div class="form-group">
                            <div style="display: flex; align-items: start; gap: 10px; margin-bottom: 1rem;">
                                <input type="checkbox" name="terms" id="terms" required style="margin-top: 5px;">
                                <label for="terms" style="font-size: 0.9rem;">
                                    I agree to the <a href="#" style="color: #4361ee;">Terms & Conditions</a> and 
                                    <a href="#" style="color: #4361ee;">Privacy Policy</a>. I understand that diagnostic fees may apply if the issue is different from described.
                                </label>
                            </div>
                        </div>
                        
                        <!-- Submit Button -->
                        <button type="submit" class="submit-btn" id="submitBtn">
                            <i class="fas fa-paper-plane"></i> Confirm Booking & Pay Now
                        </button>
                        
                        <p style="text-align: center; color: #666; font-size: 0.9rem; margin-top: 1rem;">
                            <i class="fas fa-shield-alt"></i> Secure payment. You'll only be charged after service completion.
                        </p>
                    </form>
                </div>
                
                <!-- Booking Summary -->
                <div class="booking-container" style="margin-top: 2rem;">
                    <h3><i class="fas fa-receipt"></i> Booking Summary</h3>
                    <div id="bookingSummary">
                        <p><strong>Device:</strong> <?= $brandDisplayName ?> <?= $modelDisplayName ?></p>
                        <p><strong>Service:</strong> <?= $serviceName ?></p>
                        <p><strong>Service Type:</strong> <span id="summaryServiceType">Standard Service</span></p>
                        <p><strong>Estimated Price:</strong> <span id="summaryPrice">₹1,999 - ₹15,999</span></p>
                        <p><strong>Estimated Time:</strong> <span id="summaryTime">3-5 business days</span></p>
                    </div>
                </div>
            <?php endif; ?>
            
            <div class="back-link">
                <a href="repair-options.php?brand=<?= $brand ?>&model=<?= $modelId ?>">
                    <i class="fas fa-arrow-left"></i> Back to Repair Options
                </a>
            </div>
        </div>
    </section>
</main>

<!-- WhatsApp Float -->
<a href="https://wa.me/1234567890" class="whatsapp-float" target="_blank" id="whatsappButton">
    <img src="assets/whatsapp.svg" alt="WhatsApp" 
         onerror="this.innerHTML='<i class=\"fab fa-whatsapp\"></i>'; this.style.fontSize='24px'">
    <span>Need Help?</span>
</a>

<script>
    // DOM Elements
    const fileUploadContainer = document.getElementById('fileUploadContainer');
    const damageImagesInput = document.getElementById('damageImages');
    const fileList = document.getElementById('fileList');
    const addressOptions = document.querySelectorAll('.address-option');
    const newAddressForm = document.getElementById('newAddressForm');
    const serviceTypeCards = document.querySelectorAll('.service-type-card');
    const serviceTypeInput = document.getElementById('serviceType');
    const bookingForm = document.getElementById('bookingForm');
    const submitBtn = document.getElementById('submitBtn');
    const summaryServiceType = document.getElementById('summaryServiceType');
    const summaryPrice = document.getElementById('summaryPrice');
    const summaryTime = document.getElementById('summaryTime');

    // Initialize when page loads
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize file upload
        initFileUpload();
        
        // Initialize address selection
        initAddressSelection();
        
        // Initialize service type selection
        initServiceTypeSelection();
        
        // Initialize form validation
        initFormValidation();
        
        // Show notification if coming from repair options
        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.has('service')) {
            showNotification('Service selected! Complete your booking details.', 'success');
        }
    });

    // File Upload Functionality [citation:1][citation:9]
    function initFileUpload() {
        // Click to upload
        fileUploadContainer.addEventListener('click', () => {
            damageImagesInput.click();
        });
        
        // Drag and drop
        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
            fileUploadContainer.addEventListener(eventName, preventDefaults, false);
        });
        
        function preventDefaults(e) {
            e.preventDefault();
            e.stopPropagation();
        }
        
        ['dragenter', 'dragover'].forEach(eventName => {
            fileUploadContainer.addEventListener(eventName, highlight, false);
        });
        
        ['dragleave', 'drop'].forEach(eventName => {
            fileUploadContainer.addEventListener(eventName, unhighlight, false);
        });
        
        function highlight() {
            fileUploadContainer.classList.add('dragover');
        }
        
        function unhighlight() {
            fileUploadContainer.classList.remove('dragover');
        }
        
        // Handle file drop
        fileUploadContainer.addEventListener('drop', handleDrop, false);
        
        function handleDrop(e) {
            const dt = e.dataTransfer;
            const files = dt.files;
            handleFiles(files);
        }
        
        // Handle file selection
        damageImagesInput.addEventListener('change', function() {
            handleFiles(this.files);
        });
        
        // Validate and display files
        function handleFiles(files) {
            const validFiles = [];
            
            Array.from(files).forEach(file => {
                // Validate file type
                if (!file.type.match('image.*')) {
                    showNotification('Only image files are allowed', 'error');
                    return;
                }
                
                // Validate file size (5MB max) [citation:9]
                if (file.size > 5 * 1024 * 1024) {
                    showNotification(`File ${file.name} is too large (max 5MB)`, 'error');
                    return;
                }
                
                // Validate zero-byte files [citation:9]
                if (file.size <= 0) {
                    showNotification(`File ${file.name} is empty`, 'error');
                    return;
                }
                
                validFiles.push(file);
            });
            
            // Display valid files
            validFiles.forEach(displayFile);
        }
        
        // Display file in the list
        function displayFile(file) {
            const fileItem = document.createElement('div');
            fileItem.className = 'file-item';
            
            // Get file extension
            const extension = file.name.split('.').pop().toLowerCase();
            const icon = getFileIcon(extension);
            
            fileItem.innerHTML = `
                <div class="file-item-info">
                    <i class="fas ${icon} file-item-icon"></i>
                    <div>
                        <div style="font-weight: 500;">${file.name}</div>
                        <div style="font-size: 0.8rem; color: #666;">
                            ${formatFileSize(file.size)} • ${extension.toUpperCase()}
                        </div>
                    </div>
                </div>
                <button type="button" class="remove-file" onclick="removeFile(this)">
                    <i class="fas fa-times"></i>
                </button>
            `;
            
            fileList.appendChild(fileItem);
        }
    }
    
    // Remove file from list
    window.removeFile = function(button) {
        const fileItem = button.closest('.file-item');
        fileItem.remove();
    };
    
    // Get appropriate icon for file type
    function getFileIcon(extension) {
        const icons = {
            'jpg': 'fa-file-image',
            'jpeg': 'fa-file-image',
            'png': 'fa-file-image',
            'gif': 'fa-file-image',
            'bmp': 'fa-file-image',
            'webp': 'fa-file-image'
        };
        
        return icons[extension] || 'fa-file';
    }
    
    // Format file size
    function formatFileSize(bytes) {
        if (bytes === 0) return '0 Bytes';
        const k = 1024;
        const sizes = ['Bytes', 'KB', 'MB', 'GB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
    }

    // Address Selection
    function initAddressSelection() {
        addressOptions.forEach(option => {
            option.addEventListener('click', function() {
                // Remove selected class from all options
                addressOptions.forEach(opt => opt.classList.remove('selected'));
                
                // Add selected class to clicked option
                this.classList.add('selected');
                
                // Check the radio input
                const radioInput = this.querySelector('input[type="radio"]');
                radioInput.checked = true;
                
                // Show/hide new address form
                if (radioInput.value === 'new') {
                    newAddressForm.style.display = 'grid';
                    
                    // Clear saved address fields if switching to new address
                    document.querySelectorAll('#newAddressForm input').forEach(input => {
                        if (input.type !== 'hidden') {
                            input.value = '';
                        }
                    });
                } else {
                    newAddressForm.style.display = 'none';
                }
            });
        });
    }

    // Service Type Selection
    function initServiceTypeSelection() {
        const priceMap = {
            'standard': { price: '₹1,999 - ₹15,999', time: '3-5 business days' },
            'express': { price: '₹2,499 - ₹18,999', time: 'Same day' },
            'premium': { price: '₹2,999 - ₹22,999', time: '24 hours' }
        };
        
        const serviceMap = {
            'standard': 'Standard Service',
            'express': 'Express Service',
            'premium': 'Premium Service'
        };
        
        serviceTypeCards.forEach(card => {
            card.addEventListener('click', function() {
                // Remove selected class from all cards
                serviceTypeCards.forEach(c => c.classList.remove('selected'));
                
                // Add selected class to clicked card
                this.classList.add('selected');
                
                // Update hidden input
                const serviceType = this.dataset.type;
                serviceTypeInput.value = serviceType;
                
                // Update summary
                summaryServiceType.textContent = serviceMap[serviceType];
                summaryPrice.textContent = priceMap[serviceType].price;
                summaryTime.textContent = priceMap[serviceType].time;
            });
        });
    }

    // Form Validation
    function initFormValidation() {
        bookingForm.addEventListener('submit', function(e) {
            // Prevent double submission
            if (submitBtn.disabled) {
                e.preventDefault();
                return;
            }
            
            // Validate required fields
            const requiredFields = this.querySelectorAll('[required]');
            let isValid = true;
            
            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    field.style.borderColor = '#f72585';
                    isValid = false;
                    
                    // Add event listener to clear error on input
                    field.addEventListener('input', function() {
                        this.style.borderColor = '#e0e0e0';
                    }, { once: true });
                }
            });
            
            if (!isValid) {
                e.preventDefault();
                showNotification('Please fill in all required fields', 'error');
                return;
            }
            
            // Validate phone number
            const phoneInput = document.getElementById('contact_phone');
            const phoneRegex = /^[\+]?[1-9][\d]{0,15}$/;
            if (!phoneRegex.test(phoneInput.value.replace(/[\s\-\(\)]/g, ''))) {
                e.preventDefault();
                phoneInput.style.borderColor = '#f72585';
                showNotification('Please enter a valid phone number', 'error');
                return;
            }
            
            // Validate terms agreement
            const termsCheckbox = document.getElementById('terms');
            if (!termsCheckbox.checked) {
                e.preventDefault();
                showNotification('Please agree to the terms and conditions', 'error');
                return;
            }
            
            // Show loading state
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing Booking...';
            
            // Validate files before upload
            const files = damageImagesInput.files;
            if (files.length > 0) {
                let totalSize = 0;
                Array.from(files).forEach(file => {
                    totalSize += file.size;
                    
                    // Validate individual file size
                    if (file.size > 5 * 1024 * 1024) {
                        e.preventDefault();
                        submitBtn.disabled = false;
                        submitBtn.innerHTML = '<i class="fas fa-paper-plane"></i> Confirm Booking & Pay Now';
                        showNotification(`File ${file.name} exceeds 5MB limit`, 'error');
                        return;
                    }
                });
                
                // Validate total size
                if (totalSize > 20 * 1024 * 1024) { // 20MB total limit
                    e.preventDefault();
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = '<i class="fas fa-paper-plane"></i> Confirm Booking & Pay Now';
                    showNotification('Total file size exceeds 20MB limit', 'error');
                    return;
                }
            }
            
            // If all validations pass, form will submit
        });
        
        // Add input validation for real-time feedback
        const inputs = bookingForm.querySelectorAll('input, textarea, select');
        inputs.forEach(input => {
            input.addEventListener('blur', function() {
                if (this.hasAttribute('required') && !this.value.trim()) {
                    this.style.borderColor = '#f72585';
                }
            });
            
            input.addEventListener('input', function() {
                this.style.borderColor = '#e0e0e0';
            });
        });
    }

    // Show notification
    function showNotification(message, type = 'info') {
        // Create toast element if it doesn't exist
        let toast = document.getElementById('notificationToast');
        if (!toast) {
            toast = document.createElement('div');
            toast.id = 'notificationToast';
            toast.className = 'toast';
            document.body.appendChild(toast);
        }
        
        const icons = {
            'success': 'fa-check-circle',
            'error': 'fa-exclamation-circle',
            'info': 'fa-info-circle',
            'warning': 'fa-exclamation-triangle'
        };

        const colors = {
            'success': '#4CAF50',
            'error': '#f44336',
            'info': '#4361ee',
            'warning': '#FF9800'
        };

        toast.innerHTML = `
            <i class="fas ${icons[type]}" style="color: ${colors[type]}"></i>
            <span>${message}</span>
        `;
        toast.style.background = colors[type] + '20';
        toast.style.color = colors[type];
        toast.style.border = `1px solid ${colors[type]}`;

        toast.classList.add('show');
        
        setTimeout(() => {
            toast.classList.remove('show');
        }, 3000);
    }

    // Format phone number
    function formatPhoneNumber(phone) {
        const cleaned = ('' + phone).replace(/\D/g, '');
        const match = cleaned.match(/^(\d{3})(\d{3})(\d{4})$/);
        if (match) {
            return '(' + match[1] + ') ' + match[2] + '-' + match[3];
        }
        return phone;
    }

    // Add smooth scrolling for better UX
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const targetId = this.getAttribute('href');
            if (targetId === '#') return;
            
            const targetElement = document.querySelector(targetId);
            if (targetElement) {
                targetElement.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });

    // Add keyboard shortcuts
    document.addEventListener('keydown', function(e) {
        // Ctrl/Cmd + Enter to submit form
        if ((e.ctrlKey || e.metaKey) && e.key === 'Enter') {
            e.preventDefault();
            if (!submitBtn.disabled) {
                bookingForm.dispatchEvent(new Event('submit'));
            }
        }
        
        // Escape to clear form
        if (e.key === 'Escape') {
            if (confirm('Are you sure you want to clear the form?')) {
                bookingForm.reset();
                fileList.innerHTML = '';
                showNotification('Form cleared', 'info');
            }
        }
    });

    // Add copy to clipboard for booking reference
    function copyBookingDetails() {
        const summaryText = document.getElementById('bookingSummary').innerText;
        navigator.clipboard.writeText(summaryText).then(() => {
            showNotification('Booking summary copied to clipboard', 'success');
        });
    }
</script>

</body>
</html>
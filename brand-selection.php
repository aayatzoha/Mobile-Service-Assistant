<?php
session_start();
require_once 'includes/config.php';

// Get popular brands for featured section
$popularBrands = ['apple', 'samsung', 'oneplus', 'xiaomi'];
$allBrands = [
    'apple' => ['name' => 'Apple', 'icon' => 'assets/brands/apple.svg', 'count' => 24],
    'samsung' => ['name' => 'Samsung', 'icon' => 'assets/brands/samsung.svg', 'count' => 32],
    'xiaomi' => ['name' => 'Xiaomi', 'icon' => 'assets/brands/xiaomi.svg', 'count' => 28],
    'oppo' => ['name' => 'OPPO', 'icon' => 'assets/brands/oppo.svg', 'count' => 18],
    'vivo' => ['name' => 'Vivo', 'icon' => 'assets/brands/vivo.svg', 'count' => 22],
    'oneplus' => ['name' => 'OnePlus', 'icon' => 'assets/brands/oneplus.svg', 'count' => 15],
    'google' => ['name' => 'Google', 'icon' => 'assets/brands/google.svg', 'count' => 12],
    'realme' => ['name' => 'Realme', 'icon' => 'assets/brands/realme.svg', 'count' => 16],
    'motorola' => ['name' => 'Motorola', 'icon' => 'assets/brands/motorola.svg', 'count' => 14],
    'iqoo' => ['name' => 'iQOO', 'icon' => 'assets/brands/iqoo.svg', 'count' => 8],
    'honor' => ['name' => 'Honor', 'icon' => 'assets/brands/honor.svg', 'count' => 10],
    'nothing' => ['name' => 'Nothing', 'icon' => 'assets/brands/nothing.svg', 'count' => 6],
    'poco' => ['name' => 'POCO', 'icon' => 'assets/brands/poco.svg', 'count' => 12],
    'tecno' => ['name' => 'Tecno', 'icon' => 'assets/brands/tecno.svg', 'count' => 9],
    'nokia' => ['name' => 'Nokia', 'icon' => 'assets/brands/nokia.svg', 'count' => 11]
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Repair Your Mobile Phone | Mobile Repair Services</title>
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

        /* Header & Navigation */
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

        /* Main Content */
        .brand-selection {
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
            font-size: 3rem;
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

        .breadcrumb .separator {
            margin: 0 0.5rem;
            color: #999;
        }

        /* Selection Steps */
        .selection-step {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
            border-left: 5px solid #4361ee;
            animation: slideInLeft 0.6s ease;
        }

        @keyframes slideInLeft {
            from {
                opacity: 0;
                transform: translateX(-30px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .selection-step h2 {
            font-size: 1.8rem;
            color: #333;
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .selection-step h2 i {
            color: #f72585;
        }

        .selection-step p {
            color: #666;
            font-size: 1.1rem;
        }

        /* Progress Indicator */
        .progress-steps {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 3rem;
            position: relative;
            max-width: 600px;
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

        .step.active .step-number {
            background: #4361ee;
            border-color: #4361ee;
            color: white;
            transform: scale(1.1);
            box-shadow: 0 4px 12px rgba(67, 97, 238, 0.3);
        }

        .step.completed .step-number {
            background: #4CAF50;
            border-color: #4CAF50;
            color: white;
        }

        .step.completed .step-number::after {
            content: '✓';
            font-size: 1.2rem;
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

        /* Search Box */
        .search-box {
            position: relative;
            max-width: 500px;
            margin: 0 auto 3rem;
            animation: fadeInUp 0.8s ease 0.2s both;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .search-box input {
            width: 100%;
            padding: 1rem 1.5rem 1rem 3rem;
            border: none;
            border-radius: 50px;
            background: white;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .search-box input:focus {
            outline: none;
            box-shadow: 0 6px 25px rgba(67, 97, 238, 0.2);
            transform: translateY(-2px);
        }

        .search-box input::placeholder {
            color: #999;
        }

        .search-box button {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            cursor: pointer;
            color: #4361ee;
            font-size: 1.2rem;
        }

        /* Featured Brands */
        .featured-brands {
            margin-bottom: 3rem;
        }

        .section-title {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1.5rem;
        }

        .section-title h3 {
            font-size: 1.5rem;
            color: #333;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .section-title h3 i {
            color: #f72585;
        }

        .featured-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
        }

        .featured-card {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            display: flex;
            align-items: center;
            gap: 1rem;
            text-decoration: none;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            border: 2px solid transparent;
            position: relative;
            overflow: hidden;
        }

        .featured-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 30px rgba(67, 97, 238, 0.15);
            border-color: #4361ee;
        }

        .featured-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(135deg, #4361ee, #f72585);
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .featured-card:hover::before {
            opacity: 1;
        }

        .featured-card img {
            width: 40px;
            height: 40px;
            object-fit: contain;
        }

        .featured-card span {
            font-size: 1.2rem;
            font-weight: 600;
            color: #333;
        }

        .featured-card .model-count {
            margin-left: auto;
            background: #f8f9fa;
            color: #666;
            padding: 0.25rem 0.75rem;
            border-radius: 15px;
            font-size: 0.85rem;
        }

        /* All Brands Grid */
        .brand-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
            gap: 1.5rem;
            margin-bottom: 3rem;
        }

        .brand-card {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            border: 2px solid transparent;
            position: relative;
            overflow: hidden;
            animation: brandCardFadeIn 0.5s ease forwards;
            opacity: 0;
        }

        @keyframes brandCardFadeIn {
            from {
                opacity: 0;
                transform: scale(0.9);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        .brand-card:hover {
            transform: translateY(-5px) scale(1.05);
            box-shadow: 0 12px 25px rgba(67, 97, 238, 0.15);
            border-color: #4361ee;
        }

        .brand-card img {
            width: 60px;
            height: 60px;
            object-fit: contain;
            margin-bottom: 1rem;
            transition: all 0.3s ease;
        }

        .brand-card:hover img {
            transform: scale(1.1);
        }

        .brand-card span {
            font-size: 1rem;
            font-weight: 600;
            color: #333;
            text-align: center;
            transition: color 0.3s ease;
        }

        .brand-card:hover span {
            color: #4361ee;
        }

        .model-count {
            position: absolute;
            top: 10px;
            right: 10px;
            background: #4361ee;
            color: white;
            font-size: 0.75rem;
            padding: 0.25rem 0.5rem;
            border-radius: 10px;
            font-weight: 500;
        }

        /* Contact Support */
        .contact-support {
            text-align: center;
            padding: 2rem;
            background: linear-gradient(135deg, #4361ee, #3a56d4);
            border-radius: 15px;
            box-shadow: 0 8px 25px rgba(67, 97, 238, 0.3);
            margin-top: 3rem;
            animation: fadeIn 1s ease 0.5s both;
        }

        .contact-support p {
            font-size: 1.2rem;
            color: white;
            margin-bottom: 1rem;
        }

        .contact-support a {
            color: white;
            text-decoration: none;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: rgba(255, 255, 255, 0.2);
            padding: 0.75rem 1.5rem;
            border-radius: 25px;
            transition: all 0.3s ease;
        }

        .contact-support a:hover {
            background: white;
            color: #4361ee;
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(255, 255, 255, 0.2);
        }

        /* Stats Section */
        .stats-section {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            margin: 3rem 0;
        }

        .stat-card {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            text-align: center;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        }

        .stat-card i {
            font-size: 2.5rem;
            color: #4361ee;
            margin-bottom: 1rem;
        }

        .stat-number {
            font-size: 2rem;
            font-weight: bold;
            color: #333;
            margin-bottom: 0.5rem;
        }

        .stat-label {
            color: #666;
            font-size: 0.9rem;
        }

        /* Footer */
        footer {
            background: linear-gradient(135deg, #333, #222);
            color: white;
            padding: 3rem 0;
            margin-top: 3rem;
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

            .brand-grid {
                grid-template-columns: repeat(auto-fill, minmax(120px, 1fr));
                gap: 1rem;
            }

            .featured-grid {
                grid-template-columns: 1fr;
            }

            .progress-steps {
                flex-direction: column;
                gap: 2rem;
            }

            .progress-steps::before {
                display: none;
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

        /* Quick Tips */
        .quick-tips {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            margin: 2rem 0;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .quick-tips h4 {
            color: #333;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .tips-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1rem;
        }

        .tip-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 0.5rem;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .tip-item:hover {
            background: #f8f9fa;
        }

        .tip-item i {
            color: #4CAF50;
        }

        /* Recently Viewed */
        .recently-viewed {
            margin-top: 3rem;
        }

        .recent-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 1rem;
        }

        .recent-item {
            background: white;
            border-radius: 10px;
            padding: 1rem;
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            color: #333;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }

        .recent-item:hover {
            transform: translateY(-3px);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15);
        }
    </style>
</head>
<body>

<header>
    <nav class="main-nav">
        <div class="logo">
            <a href="index.php">
                <img src="assets/logo.svg" alt="Mobile Repair" class="logo-img" 
                     onerror="this.src='https://via.placeholder.com/40/4361ee/ffffff?text=MR'">
                <span>Mobile Repair</span>
            </a>
        </div>
        <ul class="nav-links">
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
                <li><a href="index.php#booking" class="book-now"><i class="fas fa-calendar-check"></i> Book Now</a></li>
            <?php endif; ?>
        </ul>
    </nav>
</header>

<main>
    <section class="brand-selection">
        <div class="container">
            <!-- Header Section -->
            <div class="selection-header">
                <h1><i class="fas fa-mobile-alt"></i> Repair Your Mobile Phone</h1>
                <div class="breadcrumb">
                    <a href="index.php">Home</a>
                    <span class="separator">&gt;</span>
                    <span>Select Brand</span>
                </div>
            </div>

            <!-- Progress Steps -->
            <div class="progress-steps">
                <div class="step active">
                    <div class="step-number">1</div>
                    <div class="step-label">Select Brand</div>
                </div>
                <div class="step">
                    <div class="step-number">2</div>
                    <div class="step-label">Choose Model</div>
                </div>
                <div class="step">
                    <div class="step-number">3</div>
                    <div class="step-label">Repair Type</div>
                </div>
                <div class="step">
                    <div class="step-number">4</div>
                    <div class="step-label">Book Service</div>
                </div>
            </div>

            <!-- Selection Step Info -->
            <div class="selection-step">
                <h2><i class="fas fa-mobile-alt"></i> Select Your Device Brand</h2>
                <p>Choose your device manufacturer from our extensive list of supported brands.</p>
            </div>

            <!-- Search Box -->
            <div class="search-box">
                <i class="fas fa-search"></i>
                <input type="text" id="brandSearch" placeholder="Search for your brand...">
                <button type="button" id="clearSearch" style="right: 1rem; left: auto; display: none;">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <!-- Quick Stats -->
            <div class="stats-section">
                <div class="stat-card">
                    <i class="fas fa-mobile-alt"></i>
                    <div class="stat-number" id="totalBrands"><?= count($allBrands) ?></div>
                    <div class="stat-label">Supported Brands</div>
                </div>
                <div class="stat-card">
                    <i class="fas fa-tools"></i>
                    <div class="stat-number">200+</div>
                    <div class="stat-label">Device Models</div>
                </div>
                <div class="stat-card">
                    <i class="fas fa-users"></i>
                    <div class="stat-number">5000+</div>
                    <div class="stat-label">Happy Customers</div>
                </div>
                <div class="stat-card">
                    <i class="fas fa-clock"></i>
                    <div class="stat-number">24/7</div>
                    <div class="stat-label">Support Available</div>
                </div>
            </div>

            <!-- Quick Tips -->
            <div class="quick-tips">
                <h4><i class="fas fa-lightbulb"></i> Quick Tips</h4>
                <div class="tips-grid">
                    <div class="tip-item">
                        <i class="fas fa-check-circle"></i>
                        <span>We repair all popular brands</span>
                    </div>
                    <div class="tip-item">
                        <i class="fas fa-check-circle"></i>
                        <span>Genuine parts with warranty</span>
                    </div>
                    <div class="tip-item">
                        <i class="fas fa-check-circle"></i>
                        <span>Same-day service available</span>
                    </div>
                    <div class="tip-item">
                        <i class="fas fa-check-circle"></i>
                        <span>Free pickup and delivery</span>
                    </div>
                </div>
            </div>

            <!-- Featured Brands -->
            <div class="featured-brands">
                <div class="section-title">
                    <h3><i class="fas fa-star"></i> Popular Brands</h3>
                    <span class="featured-count">Most repaired brands</span>
                </div>
                <div class="featured-grid">
                    <?php foreach ($popularBrands as $brand): ?>
                        <?php if (isset($allBrands[$brand])): ?>
                            <a href="model-selection.php?brand=<?= $brand ?>" class="featured-card" 
                               data-brand="<?= $brand ?>">
                                <img src="<?= $allBrands[$brand]['icon'] ?>" alt="<?= $allBrands[$brand]['name'] ?>"
                                     onerror="this.src='https://via.placeholder.com/40/4361ee/ffffff?text=<?= substr($allBrands[$brand]['name'], 0, 1) ?>'">
                                <span><?= $allBrands[$brand]['name'] ?></span>
                                <span class="model-count"><?= $allBrands[$brand]['count'] ?> models</span>
                            </a>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- All Brands Grid -->
            <div class="section-title">
                <h3><i class="fas fa-list"></i> All Brands</h3>
                <span class="brand-count" id="visibleBrands"><?= count($allBrands) ?> brands</span>
            </div>
            <div class="brand-grid" id="brandGrid">
                <?php 
                $animationDelay = 0;
                foreach ($allBrands as $brandKey => $brandInfo): 
                    $animationDelay += 0.05;
                ?>
                    <a href="model-selection.php?brand=<?= $brandKey ?>" class="brand-card" 
                       data-brand="<?= $brandKey ?>"
                       style="animation-delay: <?= $animationDelay ?>s">
                        <img src="<?= $brandInfo['icon'] ?>" alt="<?= $brandInfo['name'] ?>"
                             onerror="this.src='https://via.placeholder.com/60/4361ee/ffffff?text=<?= substr($brandInfo['name'], 0, 2) ?>'">
                        <span><?= $brandInfo['name'] ?></span>
                        <span class="model-count"><?= $brandInfo['count'] ?></span>
                    </a>
                <?php endforeach; ?>
            </div>

            <!-- Contact Support -->
            <div class="contact-support">
                <p><i class="fas fa-question-circle"></i> Can't find your device brand?</p>
                <a href="#" onclick="openContactSupport()">
                    <i class="fas fa-headset"></i> Contact Support
                </a>
            </div>

            <!-- Recently Viewed (if available) -->
            <?php if(isset($_SESSION['user_id'])): ?>
                <div class="recently-viewed" id="recentlyViewed" style="display: none;">
                    <div class="section-title">
                        <h3><i class="fas fa-history"></i> Recently Viewed</h3>
                    </div>
                    <div class="recent-grid" id="recentGrid"></div>
                </div>
            <?php endif; ?>
        </div>
    </section>
</main>

<!-- Support Modal -->
<div id="supportModal" class="modal">
    <div class="modal-content">
        <h3><i class="fas fa-headset"></i> Contact Support</h3>
        <p>Tell us about your device:</p>
        <input type="text" id="deviceName" placeholder="Device name or model">
        <textarea id="deviceIssue" placeholder="Describe the issue..." rows="4"></textarea>
        <div class="modal-buttons">
            <button onclick="submitSupportRequest()">Submit</button>
            <button onclick="closeSupportModal()" class="cancel">Cancel</button>
        </div>
    </div>
</div>

<!-- Back to Top Button -->
<a href="#" class="back-to-top" id="backToTop">
    <i class="fas fa-chevron-up"></i>
</a>

<!-- Notification Toast -->
<div class="toast" id="notificationToast"></div>

<!-- WhatsApp Float -->
<a href="https://chat.whatsapp.com/J4F3G61kDUp7hHwK4wxt7V" class="whatsapp-float" target="_blank" id="whatsappButton">
    <img src="assets/whatsapp.svg" alt="WhatsApp" 
         onerror="this.innerHTML='<i class=\'fab fa-whatsapp\'></i>'; this.style.fontSize='24px'">
    <span>Need Help?</span>
</a>

<script>
    // DOM Elements
    const brandSearch = document.getElementById('brandSearch');
    const brandGrid = document.getElementById('brandGrid');
    const brandCards = document.querySelectorAll('.brand-card');
    const featuredCards = document.querySelectorAll('.featured-card');
    const clearSearchBtn = document.getElementById('clearSearch');
    const backToTopBtn = document.getElementById('backToTop');
    const notificationToast = document.getElementById('notificationToast');
    const visibleBrandsCounter = document.getElementById('visibleBrands');
    const totalBrandsCounter = document.getElementById('totalBrands');

    // Initialize when page loads
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize search functionality
        initSearch();
        
        // Initialize back to top button
        initBackToTop();
        
        // Initialize brand card animations
        initBrandAnimations();
        
        // Initialize keyboard shortcuts
        initKeyboardShortcuts();
        
        // Load recently viewed items if user is logged in
        <?php if(isset($_SESSION['user_id'])): ?>
            loadRecentlyViewed();
        <?php endif; ?>
        
        // Show welcome message
        setTimeout(() => {
            showNotification('Select your device brand to get started!', 'info');
        }, 1000);
    });

    // Search functionality
    function initSearch() {
        brandSearch.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase().trim();
            
            if (searchTerm) {
                clearSearchBtn.style.display = 'block';
            } else {
                clearSearchBtn.style.display = 'none';
            }
            
            let visibleCount = 0;
            
            // Search in brand cards
            brandCards.forEach(card => {
                const brandName = card.querySelector('span').textContent.toLowerCase();
                if (brandName.includes(searchTerm)) {
                    card.style.display = 'flex';
                    visibleCount++;
                } else {
                    card.style.display = 'none';
                }
            });
            
            // Search in featured cards
            featuredCards.forEach(card => {
                const brandName = card.querySelector('span').textContent.toLowerCase();
                if (brandName.includes(searchTerm)) {
                    card.style.display = 'flex';
                } else {
                    card.style.display = 'none';
                }
            });
            
            // Update visible brands counter
            visibleBrandsCounter.textContent = `${visibleCount} brands`;
            
            // Show/hide featured brands section
            const featuredSection = document.querySelector('.featured-brands');
            if (searchTerm) {
                featuredSection.style.display = 'none';
            } else {
                featuredSection.style.display = 'block';
            }
            
            // Show no results message
            if (visibleCount === 0 && searchTerm) {
                showNoResultsMessage(searchTerm);
            } else {
                removeNoResultsMessage();
            }
        });
        
        // Clear search button
        clearSearchBtn.addEventListener('click', function() {
            brandSearch.value = '';
            brandSearch.dispatchEvent(new Event('input'));
            brandSearch.focus();
        });
        
        // Clear search on ESC key
        brandSearch.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                this.value = '';
                this.dispatchEvent(new Event('input'));
            }
        });
    }

    // Brand card animations
    function initBrandAnimations() {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animate-in');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1 });
        
        brandCards.forEach(card => {
            observer.observe(card);
        });
    }

    // Back to top functionality
    function initBackToTop() {
        window.addEventListener('scroll', function() {
            if (window.pageYOffset > 300) {
                backToTopBtn.classList.add('visible');
            } else {
                backToTopBtn.classList.remove('visible');
            }
        });
        
        backToTopBtn.addEventListener('click', function(e) {
            e.preventDefault();
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }

    // Keyboard shortcuts
    function initKeyboardShortcuts() {
        document.addEventListener('keydown', function(e) {
            // Focus search box on Ctrl/Cmd + K
            if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
                e.preventDefault();
                brandSearch.focus();
            }
            
            // Clear search on Escape when search box is focused
            if (e.key === 'Escape' && document.activeElement === brandSearch) {
                brandSearch.value = '';
                brandSearch.dispatchEvent(new Event('input'));
            }
            
            // Number shortcuts 1-9 for featured brands
            if (!e.ctrlKey && !e.metaKey && e.key >= '1' && e.key <= '9') {
                const index = parseInt(e.key) - 1;
                const featuredCard = featuredCards[index];
                if (featuredCard) {
                    e.preventDefault();
                    featuredCard.click();
                }
            }
        });
    }

    // No results message
    function showNoResultsMessage(searchTerm) {
        removeNoResultsMessage();
        
        const noResults = document.createElement('div');
        noResults.id = 'noResults';
        noResults.innerHTML = `
            <div style="text-align: center; padding: 2rem; background: white; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
                <i class="fas fa-search" style="font-size: 3rem; color: #ccc; margin-bottom: 1rem;"></i>
                <h3 style="color: #666; margin-bottom: 0.5rem;">No brands found for "${searchTerm}"</h3>
                <p style="color: #888; margin-bottom: 1rem;">Try searching with different keywords or contact support.</p>
                <button onclick="openContactSupport()" style="background: #4361ee; color: white; border: none; padding: 0.75rem 1.5rem; border-radius: 25px; cursor: pointer;">
                    <i class="fas fa-headset"></i> Contact Support
                </button>
            </div>
        `;
        
        brandGrid.parentNode.insertBefore(noResults, brandGrid);
    }

    function removeNoResultsMessage() {
        const noResults = document.getElementById('noResults');
        if (noResults) {
            noResults.remove();
        }
    }

    // Contact support modal
    function openContactSupport() {
        const modal = document.getElementById('supportModal');
        if (!modal) return;
        
        modal.style.display = 'flex';
        setTimeout(() => {
            modal.classList.add('show');
        }, 10);
    }

    function closeSupportModal() {
        const modal = document.getElementById('supportModal');
        if (!modal) return;
        
        modal.classList.remove('show');
        setTimeout(() => {
            modal.style.display = 'none';
        }, 300);
    }

    function submitSupportRequest() {
        const deviceName = document.getElementById('deviceName').value.trim();
        const deviceIssue = document.getElementById('deviceIssue').value.trim();
        
        if (!deviceName) {
            showNotification('Please enter your device name', 'error');
            return;
        }
        
        if (!deviceIssue) {
            showNotification('Please describe the issue', 'error');
            return;
        }
        
        // Show loading state
        const submitBtn = document.querySelector('#supportModal button');
        const originalText = submitBtn.innerHTML;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Sending...';
        submitBtn.disabled = true;
        
        // Simulate API call
        setTimeout(() => {
            console.log('Support request submitted:', { deviceName, deviceIssue });
            
            showNotification('Support request sent! We\'ll contact you soon.', 'success');
            closeSupportModal();
            
            // Clear form
            document.getElementById('deviceName').value = '';
            document.getElementById('deviceIssue').value = '';
            
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
        }, 1500);
    }

    // Load recently viewed items
    function loadRecentlyViewed() {
        const recentlyViewed = JSON.parse(localStorage.getItem('recentlyViewed') || '[]');
        
        if (recentlyViewed.length > 0) {
            const recentGrid = document.getElementById('recentGrid');
            const recentlyViewedSection = document.getElementById('recentlyViewed');
            
            recentlyViewed.slice(0, 4).forEach(item => {
                const recentItem = document.createElement('a');
                recentItem.className = 'recent-item';
                recentItem.href = `model-selection.php?brand=${item.brand}`;
                recentItem.innerHTML = `
                    <i class="fas fa-history"></i>
                    <span>${item.brandName}</span>
                `;
                recentGrid.appendChild(recentItem);
            });
            
            recentlyViewedSection.style.display = 'block';
        }
    }

    // Save viewed brand to recently viewed
    function saveToRecentlyViewed(brandKey, brandName) {
        <?php if(isset($_SESSION['user_id'])): ?>
            let recentlyViewed = JSON.parse(localStorage.getItem('recentlyViewed') || '[]');
            
            // Remove if already exists
            recentlyViewed = recentlyViewed.filter(item => item.brand !== brandKey);
            
            // Add to beginning
            recentlyViewed.unshift({
                brand: brandKey,
                brandName: brandName,
                timestamp: new Date().toISOString()
            });
            
            // Keep only last 10 items
            recentlyViewed = recentlyViewed.slice(0, 10);
            
            localStorage.setItem('recentlyViewed', JSON.stringify(recentlyViewed));
        <?php endif; ?>
    }

    // Brand click tracking
    document.querySelectorAll('.brand-card, .featured-card').forEach(card => {
        card.addEventListener('click', function(e) {
            const brandKey = this.dataset.brand;
            const brandName = this.querySelector('span').textContent;
            
            // Save to recently viewed
            saveToRecentlyViewed(brandKey, brandName);
            
            // Track analytics (in real app, you'd send to your analytics service)
            console.log(`Brand selected: ${brandName}`);
            
            // Show loading animation
            this.classList.add('loading');
            const originalContent = this.innerHTML;
            this.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Loading...';
            
            // Allow navigation to proceed
            setTimeout(() => {
                this.innerHTML = originalContent;
                this.classList.remove('loading');
            }, 500);
        });
    });

    // Show notification
    function showNotification(message, type = 'info') {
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

        notificationToast.innerHTML = `
            <i class="fas ${icons[type]}" style="color: ${colors[type]}"></i>
            <span>${message}</span>
        `;
        notificationToast.style.background = colors[type] + '20';
        notificationToast.style.color = colors[type];
        notificationToast.style.border = `1px solid ${colors[type]}`;

        notificationToast.classList.add('show');
        
        setTimeout(() => {
            notificationToast.classList.remove('show');
        }, 3000);
    }

    // Add modal styles
    const modalStyle = document.createElement('style');
    modalStyle.textContent = `
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            align-items: center;
            justify-content: center;
            z-index: 1002;
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        
        .modal.show {
            opacity: 1;
        }
        
        .modal-content {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            width: 90%;
            max-width: 500px;
            transform: translateY(-20px);
            transition: transform 0.3s ease;
        }
        
        .modal.show .modal-content {
            transform: translateY(0);
        }
        
        .modal-content h3 {
            color: #333;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .modal-content input,
        .modal-content textarea {
            width: 100%;
            padding: 0.75rem;
            margin: 0.5rem 0 1rem;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-family: inherit;
        }
        
        .modal-content textarea {
            min-height: 100px;
            resize: vertical;
        }
        
        .modal-buttons {
            display: flex;
            gap: 10px;
            margin-top: 1rem;
        }
        
        .modal-buttons button {
            flex: 1;
            padding: 0.75rem;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .modal-buttons button:first-child {
            background: #4361ee;
            color: white;
        }
        
        .modal-buttons button:first-child:hover {
            background: #3a56d4;
        }
        
        .modal-buttons button.cancel {
            background: #f8f9fa;
            color: #666;
        }
        
        .modal-buttons button.cancel:hover {
            background: #e9ecef;
        }
    `;
    document.head.appendChild(modalStyle);
</script>

</body>
</html>
<?php
session_start();
require_once 'includes/config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AnyTimeFix: An Intelligent Mobile Service Dispatch and Tracking System</title>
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
            background: #ffffff;
            overflow-x: hidden;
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
            animation: slideDown 0.5s ease;
        }

        @keyframes slideDown {
            from {
                transform: translateY(-100%);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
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
            font-size: 1.8rem;
            font-weight: 800;
            gap: 10px;
            transition: transform 0.3s ease;
        }

        .logo a:hover {
            transform: scale(1.05);
        }

        .logo-img {
            height: 45px;
            width: 45px;
            background: white;
            border-radius: 50%;
            padding: 8px;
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
            position: relative;
        }

        .nav-links a::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            width: 0;
            height: 2px;
            background: white;
            transition: all 0.3s ease;
            transform: translateX(-50%);
        }

        .nav-links a:hover::after {
            width: 70%;
        }

        .nav-links a:hover {
            background: rgba(255, 255, 255, 0.1);
        }

        .register-btn {
            background: #f72585;
            color: white !important;
            box-shadow: 0 4px 12px rgba(247, 37, 133, 0.3);
        }

        .register-btn:hover {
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

        /* Hero Section */
        .hero {
            background: linear-gradient(135deg, rgba(67, 97, 238, 0.95), rgba(58, 86, 212, 0.95)),
                        url('assets/hero-bg.jpg');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            color: white;
            padding: 8rem 2rem;
            text-align: center;
            position: relative;
            overflow: hidden;
            animation: fadeIn 1s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }

        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320"><path fill="%23ffffff" fill-opacity="0.1" d="M0,96L48,112C96,128,192,160,288,160C384,160,480,128,576,112C672,96,768,96,864,112C960,128,1056,160,1152,160C1248,160,1344,128,1392,112L1440,96L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path></svg>');
            background-size: cover;
            animation: wave 20s linear infinite;
        }

        @keyframes wave {
            0% {
                transform: translateX(0) translateY(0);
            }
            50% {
                transform: translateX(-25%) translateY(-10px);
            }
            100% {
                transform: translateX(0) translateY(0);
            }
        }

        .hero h1 {
            font-size: 3.5rem;
            margin-bottom: 2rem;
            font-weight: 800;
            position: relative;
            z-index: 1;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
            animation: slideUp 1s ease 0.5s both;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .hero p {
            font-size: 1.2rem;
            max-width: 600px;
            margin: 0 auto 3rem;
            opacity: 0.9;
            position: relative;
            z-index: 1;
            animation: slideUp 1s ease 0.7s both;
        }

        .hero-btn {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: #f72585;
            color: white;
            padding: 1rem 2.5rem;
            border-radius: 50px;
            text-decoration: none;
            font-size: 1.1rem;
            font-weight: 600;
            transition: all 0.3s ease;
            position: relative;
            z-index: 1;
            box-shadow: 0 8px 25px rgba(247, 37, 133, 0.4);
            animation: slideUp 1s ease 0.9s both;
        }

        .hero-btn:hover {
            background: #e11575;
            transform: translateY(-5px) scale(1.05);
            box-shadow: 0 12px 30px rgba(247, 37, 133, 0.6);
        }

        /* Stats Counter */
        .stats-counter {
            display: flex;
            justify-content: space-around;
            max-width: 800px;
            margin: -2rem auto 4rem;
            background: white;
            border-radius: 20px;
            padding: 2rem;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            position: relative;
            z-index: 10;
            animation: slideUp 1s ease 1.1s both;
        }

        .stat-item {
            text-align: center;
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: 800;
            color: #4361ee;
            margin-bottom: 0.5rem;
        }

        .stat-label {
            color: #666;
            font-size: 0.9rem;
            font-weight: 500;
        }

        /* Services Section */
        .services {
            padding: 6rem 2rem;
            background: #f8f9fa;
        }

        .services h2 {
            text-align: center;
            font-size: 2.5rem;
            color: #333;
            margin-bottom: 3rem;
            position: relative;
            display: inline-block;
            left: 50%;
            transform: translateX(-50%);
        }

        .services h2::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(135deg, #4361ee, #f72585);
            border-radius: 2px;
        }

        .service-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            max-width: 1200px;
            margin: 0 auto;
        }

        .service-card {
            background: white;
            border-radius: 20px;
            padding: 2rem;
            text-align: center;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            border: 2px solid transparent;
            position: relative;
            overflow: hidden;
        }

        .service-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 35px rgba(67, 97, 238, 0.15);
            border-color: #4361ee;
        }

        .service-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(135deg, #4361ee, #f72585);
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .service-card:hover::before {
            opacity: 1;
        }

        .service-icon {
            width: 80px;
            height: 80px;
            margin: 0 auto 1.5rem;
            background: linear-gradient(135deg, #4361ee20, #f7258520);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            transition: transform 0.3s ease;
        }

        .service-card:hover .service-icon {
            transform: scale(1.1) rotate(5deg);
        }

        .service-icon img {
            width: 100%;
            height: auto;
        }

        .service-card h3 {
            font-size: 1.3rem;
            color: #333;
            margin-bottom: 1rem;
        }

        .service-card p {
            color: #666;
            margin-bottom: 1.5rem;
            line-height: 1.6;
        }

        .service-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            background: #4361ee;
            color: white;
            padding: 0.75rem 1.5rem;
            border-radius: 25px;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            width: 100%;
        }

        .service-btn:hover {
            background: #3a56d4;
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(67, 97, 238, 0.3);
        }

        /* Brands Section */
        .brands {
            padding: 6rem 2rem;
            background: white;
        }

        .brands h2 {
            text-align: center;
            font-size: 2.5rem;
            color: #333;
            margin-bottom: 3rem;
            position: relative;
            display: inline-block;
            left: 50%;
            transform: translateX(-50%);
        }

        .brands h2::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(135deg, #4361ee, #f72585);
            border-radius: 2px;
        }

        .brand-list {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(120px, 1fr));
            gap: 1.5rem;
            max-width: 1200px;
            margin: 0 auto;
        }

        .brand-item {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            color: #333;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            border: 2px solid transparent;
        }

        .brand-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(67, 97, 238, 0.15);
            border-color: #4361ee;
        }

        .brand-item img {
            width: 40px;
            height: 40px;
            margin-bottom: 1rem;
            object-fit: contain;
        }

        .brand-item span {
            font-size: 0.9rem;
            font-weight: 600;
            text-align: center;
            transition: color 0.3s ease;
        }

        .brand-item:hover span {
            color: #4361ee;
        }

        /* Process Section */
        .process {
            padding: 6rem 2rem;
            background: linear-gradient(135deg, #f8f9fa, #e9ecef);
        }

        .process h2 {
            text-align: center;
            font-size: 2.5rem;
            color: #333;
            margin-bottom: 4rem;
            position: relative;
            display: inline-block;
            left: 50%;
            transform: translateX(-50%);
        }

        .process h2::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(135deg, #4361ee, #f72585);
            border-radius: 2px;
        }

        .process-steps {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            max-width: 1200px;
            margin: 0 auto;
            position: relative;
        }

        .process-steps::before {
            content: '';
            position: absolute;
            top: 40px;
            left: 12.5%;
            right: 12.5%;
            height: 2px;
            background: linear-gradient(90deg, #4361ee, #f72585);
            z-index: 1;
        }

        @media (max-width: 768px) {
            .process-steps::before {
                display: none;
            }
        }

        .step {
            background: white;
            border-radius: 20px;
            padding: 2rem;
            text-align: center;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            position: relative;
            z-index: 2;
        }

        .step:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 35px rgba(67, 97, 238, 0.15);
        }

        .step-number {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, #4361ee, #f72585);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            font-weight: bold;
            margin: 0 auto 1.5rem;
            position: relative;
            z-index: 3;
        }

        .step-icon {
            width: 60px;
            height: 60px;
            margin: 0 auto 1.5rem;
            background: linear-gradient(135deg, #4361ee20, #f7258520);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 15px;
        }

        .step-icon img {
            width: 100%;
            height: auto;
        }

        .step h3 {
            font-size: 1.3rem;
            color: #333;
            margin-bottom: 1rem;
        }

        .step p {
            color: #666;
            line-height: 1.6;
        }

        /* Testimonials */
        .testimonials {
            padding: 6rem 2rem;
            background: white;
        }

        .testimonial-slider {
            max-width: 800px;
            margin: 0 auto;
            position: relative;
            overflow: hidden;
        }

        .testimonial-slide {
            background: #f8f9fa;
            border-radius: 20px;
            padding: 2rem;
            text-align: center;
            margin: 0 1rem;
        }

        .testimonial-text {
            font-size: 1.1rem;
            color: #666;
            margin-bottom: 1.5rem;
            font-style: italic;
        }

        .testimonial-author {
            font-weight: 600;
            color: #333;
        }

        /* FAQ Section */
        .faq {
            padding: 6rem 2rem;
            background: #f8f9fa;
        }

        .faq-item {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            margin-bottom: 1rem;
            box-shadow: 0 3px 15px rgba(0, 0, 0, 0.1);
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .faq-item:hover {
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.15);
        }

        .faq-question {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-weight: 600;
            color: #333;
        }

        .faq-answer {
            margin-top: 1rem;
            color: #666;
            line-height: 1.6;
            display: none;
        }

        .faq-item.active .faq-answer {
            display: block;
        }

        /* Quick Repair Banner */
        .quick-repair-banner {
            background: linear-gradient(135deg, #4361ee, #3a56d4);
            color: white;
            padding: 3rem 2rem;
            text-align: center;
            margin: 3rem 0;
            border-radius: 20px;
            position: relative;
            overflow: hidden;
        }

        .quick-repair-banner::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320"><path fill="%23ffffff" fill-opacity="0.1" d="M0,96L48,112C96,128,192,160,288,160C384,160,480,128,576,112C672,96,768,96,864,112C960,128,1056,160,1152,160C1248,160,1344,128,1392,112L1440,96L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path></svg>');
            background-size: cover;
            animation: wave 20s linear infinite;
        }

        .quick-repair-banner h3 {
            font-size: 2rem;
            margin-bottom: 1rem;
            position: relative;
            z-index: 1;
        }

        .quick-repair-banner p {
            font-size: 1.1rem;
            margin-bottom: 2rem;
            opacity: 0.9;
            position: relative;
            z-index: 1;
        }

        /* Feature Highlights */
        .feature-highlights {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            margin: 3rem 0;
        }

        .feature-item {
            text-align: center;
            padding: 1.5rem;
        }

        .feature-icon {
            font-size: 2.5rem;
            color: #4361ee;
            margin-bottom: 1rem;
        }

        .feature-text {
            color: #666;
            font-size: 0.9rem;
        }

        /* Footer */
        footer {
            background: linear-gradient(135deg, #333, #222);
            color: white;
            padding: 4rem 2rem;
            text-align: center;
        }

        .footer-content {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-bottom: 2rem;
        }

        .footer-section h3 {
            font-size: 1.3rem;
            margin-bottom: 1.5rem;
            color: white;
        }

        .footer-section ul {
            list-style: none;
        }

        .footer-section ul li {
            margin-bottom: 0.75rem;
        }

        .footer-section ul li a {
            color: #ccc;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .footer-section ul li a:hover {
            color: #4361ee;
        }

        .copyright {
            padding-top: 2rem;
            border-top: 1px solid #444;
            color: #999;
            font-size: 0.9rem;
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
            box-shadow: 0 8px 25px rgba(37, 211, 102, 0.4);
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
            box-shadow: 0 12px 30px rgba(37, 211, 102, 0.6);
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

            .hero h1 {
                font-size: 2.2rem;
            }

            .stats-counter {
                flex-direction: column;
                gap: 1.5rem;
                margin: -4rem auto 2rem;
                padding: 1.5rem;
            }

            .brand-list {
                grid-template-columns: repeat(auto-fill, minmax(100px, 1fr));
                gap: 1rem;
            }

            .feature-highlights {
                grid-template-columns: repeat(2, 1fr);
                gap: 1rem;
            }
        }

        @media (max-width: 480px) {
            .hero {
                padding: 6rem 1rem;
            }

            .service-grid {
                grid-template-columns: 1fr;
            }

            .feature-highlights {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

<header>
    <nav class="main-nav">
        <div class="logo">
            <a href="index.php">
                <img src="assets/logo.svg" alt="Mobile Repair" class="logo-img" 
                     onerror="this.src='https://via.placeholder.com/45/ffffff/4361ee?text=ATF'">
                <span>AnyTimeFix</span>
            </a>
        </div>
        <ul class="nav-links">
            <li><a href="#home"><i class="fas fa-home"></i> Home</a></li>
            <li><a href="#services"><i class="fas fa-tools"></i> Services</a></li>
            <li><a href="#brands"><i class="fas fa-mobile-alt"></i> Brands</a></li>
            <li><a href="#process"><i class="fas fa-cogs"></i> Process</a></li>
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
    <!-- Hero Section -->
    <section class="hero" id="home">
        <h1>An Intelligent Mobile Service Dispatch and Tracking System</h1>
        <p>Get your mobile devices repaired anytime, anywhere with our smart tracking and dispatch system. Professional service with real-time updates.</p>
        <a href="brand-selection.php" class="hero-btn">
            <i class="fas fa-search"></i> Find Your Device
        </a>
        
        
    </section>

    <!-- Quick Repair Banner -->
    <div class="container">
        <div class="quick-repair-banner">
            <h3>Need Urgent Repair?</h3>
            <p>Get same-day service for most common repairs. Our technicians are available 24/7.</p>
            <a href="brand-selection.php" class="hero-btn" style="background: #f72585;">
                <i class="fas fa-bolt"></i> Quick Repair Now
            </a>
        </div>
    </div>

    <!-- Feature Highlights -->
    <div class="container">
        <div class="feature-highlights">
            <div class="feature-item">
                <div class="feature-icon">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="feature-text">24/7 Service Available</div>
            </div>
            <div class="feature-item">
                <div class="feature-icon">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <div class="feature-text">90-Day Warranty</div>
            </div>
            <div class="feature-item">
                <div class="feature-icon">
                    <i class="fas fa-truck"></i>
                </div>
                <div class="feature-text">Free Pickup & Delivery</div>
            </div>
            <div class="feature-item">
                <div class="feature-icon">
                    <i class="fas fa-mobile-alt"></i>
                </div>
                <div class="feature-text">Genuine Parts</div>
            </div>
        </div>
    </div>

    <!-- Services Section -->
    <section class="services" id="services">
        <h2>Our Services</h2>
        <div class="service-grid">
            <div class="service-card">
                <div class="service-icon">
                    <img src="assets/screen-repair.svg" alt="Screen Repair"
                         onerror="this.src='https://via.placeholder.com/60/4361ee/ffffff?text=📱'">
                </div>
                <h3>Screen Replacement</h3>
                <p>Professional screen repair service for all major phone brands with warranty.</p>
                <a href="brand-selection.php" class="service-btn">
                    <i class="fas fa-search"></i> Select Device
                </a>
            </div>
            <div class="service-card">
                <div class="service-icon">
                    <img src="assets/battery-repair.svg" alt="Battery Replacement"
                         onerror="this.src='https://via.placeholder.com/60/4361ee/ffffff?text=🔋'">
                </div>
                <h3>Battery Replacement</h3>
                <p>Get your phone's battery replaced with genuine parts for better performance.</p>
                <a href="brand-selection.php" class="service-btn">
                    <i class="fas fa-search"></i> Select Device
                </a>
            </div>
            <div class="service-card">
                <div class="service-icon">
                    <img src="assets/water-damage.svg" alt="Water Damage Repair"
                         onerror="this.src='https://via.placeholder.com/60/4361ee/ffffff?text=💧'">
                </div>
                <h3>Water Damage Repair</h3>
                <p>Expert water damage repair service to save your device.</p>
                <a href="brand-selection.php" class="service-btn">
                    <i class="fas fa-search"></i> Select Device
                </a>
            </div>
            <div class="service-card">
                <div class="service-icon">
                    <img src="assets/software-repair.svg" alt="Software Issues"
                         onerror="this.src='https://via.placeholder.com/60/4361ee/ffffff?text=💻'">
                </div>
                <h3>Software Issues</h3>
                <p>Fix software problems, updates, and data recovery services.</p>
                <a href="brand-selection.php" class="service-btn">
                    <i class="fas fa-search"></i> Select Device
                </a>
            </div>
        </div>
    </section>

    <!-- Brands Section -->
    <section class="brands" id="brands">
        <h2>Brands We Repair</h2>
        <div class="brand-list">
            <a href="model-selection.php?brand=apple" class="brand-item">
                <img src="assets/brands/apple.svg" alt="Apple"
                     onerror="this.src='https://via.placeholder.com/40/000000/ffffff?text='">
                <span>Apple</span>
            </a>
            <a href="model-selection.php?brand=samsung" class="brand-item">
                <img src="assets/brands/samsung.svg" alt="Samsung"
                     onerror="this.src='https://via.placeholder.com/40/1428A0/ffffff?text=SS'">
                <span>Samsung</span>
            </a>
            <a href="model-selection.php?brand=xiaomi" class="brand-item">
                <img src="assets/brands/xiaomi.svg" alt="Xiaomi"
                     onerror="this.src='https://via.placeholder.com/40/FF6900/ffffff?text=XM'">
                <span>Xiaomi</span>
            </a>
            <a href="model-selection.php?brand=oppo" class="brand-item">
                <img src="assets/brands/oppo.svg" alt="OPPO"
                     onerror="this.src='https://via.placeholder.com/40/0085CA/ffffff?text=OP'">
                <span>OPPO</span>
            </a>
            <a href="model-selection.php?brand=vivo" class="brand-item">
                <img src="assets/brands/vivo.svg" alt="Vivo"
                     onerror="this.src='https://via.placeholder.com/40/5A247F/ffffff?text=V'">
                <span>Vivo</span>
            </a>
            <a href="model-selection.php?brand=oneplus" class="brand-item">
                <img src="assets/brands/oneplus.svg" alt="OnePlus"
                     onerror="this.src='https://via.placeholder.com/40/F5010C/ffffff?text=1+'">
                <span>OnePlus</span>
            </a>
            <a href="model-selection.php?brand=google" class="brand-item">
                <img src="assets/brands/google.svg" alt="Google"
                     onerror="this.src='https://via.placeholder.com/40/4285F4/ffffff?text=G'">
                <span>Google</span>
            </a>
            <a href="model-selection.php?brand=realme" class="brand-item">
                <img src="assets/brands/realme.svg" alt="Realme"
                     onerror="this.src='https://via.placeholder.com/40/FF5A30/ffffff?text=R'">
                <span>Realme</span>
            </a>
            <a href="model-selection.php?brand=iqoo" class="brand-item">
                <img src="assets/brands/iqoo.svg" alt="IQOO"
                     onerror="this.src='https://via.placeholder.com/40/000000/ffffff?text=IQ'">
                <span>IQOO</span>
            </a>
            <a href="model-selection.php?brand=honor" class="brand-item">
                <img src="assets/brands/honor.svg" alt="Honor"
                     onerror="this.src='https://via.placeholder.com/40/000000/ffffff?text=H'">
                <span>Honor</span>
            </a>
            <a href="model-selection.php?brand=nothing" class="brand-item">
                <img src="assets/brands/nothing.svg" alt="Nothing"
                     onerror="this.src='https://via.placeholder.com/40/000000/ffffff?text=N'">
                <span>Nothing</span>
            </a>
            <a href="model-selection.php?brand=poco" class="brand-item">
                <img src="assets/brands/poco.svg" alt="Poco"
                     onerror="this.src='https://via.placeholder.com/40/FDCA40/000000?text=P'">
                <span>Poco</span>
            </a>
            <a href="model-selection.php?brand=tecno" class="brand-item">
                <img src="assets/brands/tecno.svg" alt="Tecno"
                     onerror="this.src='https://via.placeholder.com/40/0066CC/ffffff?text=T'">
                <span>Tecno</span>
            </a>
            <a href="brand-selection.php" class="brand-item" style="background: linear-gradient(135deg, #4361ee, #f72585);">
                <img src="assets/logo.svg" alt="All Brands"
                     onerror="this.src='https://via.placeholder.com/40/ffffff/4361ee?text=+'">
                <span style="color: white;">All Brands</span>
            </a>
        </div>
    </section>

    <!-- Process Section -->
    <section class="process" id="process">
        <h2>Our Repair Process</h2>
        <div class="process-steps">
            <div class="step">
                <div class="step-number">1</div>
                <div class="step-icon">
                    <img src="assets/book.svg" alt="Book Appointment"
                         onerror="this.src='https://via.placeholder.com/40/4361ee/ffffff?text=📅'">
                </div>
                <h3>Book Appointment</h3>
                <p>Schedule a repair service at your convenient time and location.</p>
            </div>
            <div class="step">
                <div class="step-number">2</div>
                <div class="step-icon">
                    <img src="assets/diagnostic.svg" alt="Diagnosis"
                         onerror="this.src='https://via.placeholder.com/40/4361ee/ffffff?text=🔍'">
                </div>
                <h3>Device Diagnosis</h3>
                <p>Our expert technician will diagnose the issue with your device.</p>
            </div>
            <div class="step">
                <div class="step-number">3</div>
                <div class="step-icon">
                    <img src="assets/repair.svg" alt="Repair"
                         onerror="this.src='https://via.placeholder.com/40/4361ee/ffffff?text=🔧'">
                </div>
                <h3>Quick Repair</h3>
                <p>Professional repair service with genuine parts and warranty.</p>
            </div>
            <div class="step">
                <div class="step-number">4</div>
                <div class="step-icon">
                    <img src="assets/delivery.svg" alt="Delivery"
                         onerror="this.src='https://via.placeholder.com/40/4361ee/ffffff?text=🚚'">
                </div>
                <h3>Device Delivery</h3>
                <p>Get your repaired device back in perfect working condition.</p>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="testimonials">
        <h2>What Our Customers Say</h2>
        <div class="testimonial-slider">
            <div class="testimonial-slide">
                <div class="testimonial-text">
                    "Excellent service! My iPhone screen was replaced within 2 hours. The technician was professional and the pricing was transparent."
                </div>
                <div class="testimonial-author">- Sarah Johnson</div>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="faq">
        <h2>Frequently Asked Questions</h2>
        <div class="container">
            <div class="faq-item">
                <div class="faq-question">
                    How long does a typical repair take?
                    <i class="fas fa-chevron-down"></i>
                </div>
                <div class="faq-answer">
                    Most common repairs like screen replacement or battery replacement take 1-2 hours. More complex repairs may take 24-48 hours.
                </div>
            </div>
            <div class="faq-item">
                <div class="faq-question">
                    Do you offer warranty on repairs?
                    <i class="fas fa-chevron-down"></i>
                </div>
                <div class="faq-answer">
                    Yes, we offer a 90-day warranty on all our repairs. This covers both parts and labor.
                </div>
            </div>
            <div class="faq-item">
                <div class="faq-question">
                    Can you repair water-damaged phones?
                    <i class="fas fa-chevron-down"></i>
                </div>
                <div class="faq-answer">
                    Yes, we specialize in water damage repair. The success rate depends on the extent of damage and how quickly the device is brought to us.
                </div>
            </div>
        </div>
    </section>
</main>

<footer>
    <div class="container">
        <div class="footer-content">
            <div class="footer-section">
                <h3>AnyTimeFix</h3>
                <p>An Intelligent Mobile Service Dispatch and Tracking System</p>
            </div>
            <div class="footer-section">
                <h3>Quick Links</h3>
                <ul>
                    <li><a href="#home">Home</a></li>
                    <li><a href="#services">Services</a></li>
                    <li><a href="#brands">Brands</a></li>
                    <li><a href="#process">Process</a></li>
                    <li><a href="brand-selection.php">Book Repair</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h3>Contact Us</h3>
                <ul>
                    <li><i class="fas fa-phone"></i> 1800-123-4567</li>
                    <li><i class="fas fa-envelope"></i> support@anytimefix.com</li>
                    <li><i class="fas fa-map-marker-alt"></i> 123 Repair Street, City</li>
                </ul>
            </div>
            <div class="footer-section">
                <h3>Follow Us</h3>
                <div style="display: flex; gap: 15px; margin-top: 10px;">
                    <a href="#" style="color: white; font-size: 1.5rem;"><i class="fab fa-facebook"></i></a>
                    <a href="#" style="color: white; font-size: 1.5rem;"><i class="fab fa-twitter"></i></a>
                    <a href="#" style="color: white; font-size: 1.5rem;"><i class="fab fa-instagram"></i></a>
                    <a href="#" style="color: white; font-size: 1.5rem;"><i class="fab fa-linkedin"></i></a>
                </div>
            </div>
        </div>
        <div class="copyright">
            &copy; 2024 AnyTimeFix. All rights reserved. | An Intelligent Mobile Service Dispatch and Tracking System
        </div>
    </div>
</footer>

<!-- Back to Top Button -->
<a href="#" class="back-to-top" id="backToTop">
    <i class="fas fa-chevron-up"></i>
</a>

<!-- Notification Toast -->
<div class="toast" id="notificationToast"></div>

<!-- WhatsApp Float -->
<a href="https://chat.whatsapp.com/J4F3G61kDUp7hHwK4wxt7V" class="whatsapp-float" target="_blank" id="whatsappButton">
    <img src="assets/whatsapp.svg" alt="WhatsApp" 
         onerror="this.innerHTML='<i class=\"fab fa-whatsapp\"></i>'; this.style.fontSize='24px'">
    <span>Chat with us</span>
</a>

<script>
    // DOM Elements
    const backToTopBtn = document.getElementById('backToTop');
    const notificationToast = document.getElementById('notificationToast');
    const stats = {
        repairsCount: document.getElementById('repairsCount'),
        happyCustomers: document.getElementById('happyCustomers'),
        supportHours: document.getElementById('supportHours'),
        successRate: document.getElementById('successRate')
    };
    const faqItems = document.querySelectorAll('.faq-item');
    const navLinks = document.querySelectorAll('a[href^="#"]');

    // Initialize when page loads
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize back to top button
        initBackToTop();
        
        // Initialize stats counter animation
        initStatsCounter();
        
        // Initialize smooth scrolling for navigation links
        initSmoothScroll();
        
        // Initialize FAQ functionality
        initFAQ();
        
        // Initialize animations
        initAnimations();
        
        // Show welcome notification
        setTimeout(() => {
            showNotification('Welcome to AnyTimeFix! Get your device repaired anytime.', 'info');
        }, 1500);
        
        // Check user login status
        <?php if(isset($_SESSION['user_id'])): ?>
            setTimeout(() => {
                showNotification('Welcome back! Check your repair status in My Repairs.', 'success');
            }, 3000);
        <?php endif; ?>
    });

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

    // Stats counter animation
    function initStatsCounter() {
        const targetValues = {
            repairsCount: 5000,
            happyCustomers: 4500,
            supportHours: 8760, // 24/7 for a year
            successRate: 98
        };
        
        Object.keys(stats).forEach(key => {
            animateCounter(stats[key], targetValues[key], key === 'successRate' ? '%' : '+');
        });
    }

    function animateCounter(element, target, suffix = '') {
        const duration = 2000;
        const frameRate = 60;
        const totalFrames = duration / (1000 / frameRate);
        const increment = target / totalFrames;
        let current = 0;
        
        const timer = setInterval(() => {
            current += increment;
            if (current >= target) {
                element.textContent = target + suffix;
                clearInterval(timer);
            } else {
                element.textContent = Math.floor(current) + suffix;
            }
        }, 1000 / frameRate);
    }

    // Smooth scrolling for navigation links
    function initSmoothScroll() {
        navLinks.forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                
                const targetId = this.getAttribute('href');
                if (targetId === '#') return;
                
                const targetElement = document.querySelector(targetId);
                if (targetElement) {
                    window.scrollTo({
                        top: targetElement.offsetTop - 80,
                        behavior: 'smooth'
                    });
                    
                    // Update active nav link
                    updateActiveNavLink(targetId);
                }
            });
        });
    }

    function updateActiveNavLink(activeId) {
        navLinks.forEach(link => {
            link.classList.remove('active');
            if (link.getAttribute('href') === activeId) {
                link.classList.add('active');
            }
        });
    }

    // FAQ functionality
    function initFAQ() {
        faqItems.forEach(item => {
            const question = item.querySelector('.faq-question');
            const icon = question.querySelector('i');
            
            question.addEventListener('click', function() {
                // Close all other FAQ items
                faqItems.forEach(otherItem => {
                    if (otherItem !== item) {
                        otherItem.classList.remove('active');
                        otherItem.querySelector('i').className = 'fas fa-chevron-down';
                    }
                });
                
                // Toggle current item
                item.classList.toggle('active');
                
                // Update icon
                if (item.classList.contains('active')) {
                    icon.className = 'fas fa-chevron-up';
                } else {
                    icon.className = 'fas fa-chevron-down';
                }
            });
        });
    }

    // Initialize animations
    function initAnimations() {
        // Animate elements on scroll
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animate-in');
                }
            });
        }, { threshold: 0.1 });
        
        // Observe all service cards and steps
        document.querySelectorAll('.service-card, .step, .brand-item').forEach(el => {
            observer.observe(el);
        });
        
        // Add animation class
        const style = document.createElement('style');
        style.textContent = `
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
            
            .animate-in {
                animation: fadeInUp 0.6s ease forwards;
            }
        `;
        document.head.appendChild(style);
    }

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

    // Brand item click tracking
    document.querySelectorAll('.brand-item').forEach(item => {
        item.addEventListener('click', function() {
            const brandName = this.querySelector('span').textContent;
            console.log(`Brand selected: ${brandName}`);
            
            // You could add analytics tracking here
            // trackAnalytics('brand_click', { brand: brandName });
        });
    });

    // Service card click tracking
    document.querySelectorAll('.service-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const serviceName = this.closest('.service-card').querySelector('h3').textContent;
            console.log(`Service selected: ${serviceName}`);
            
            // Show loading animation
            this.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Loading...';
            
            setTimeout(() => {
                this.innerHTML = '<i class="fas fa-search"></i> Select Device';
            }, 500);
        });
    });

    // Update copyright year
    const yearSpan = document.querySelector('.copyright');
    if (yearSpan) {
        const currentYear = new Date().getFullYear();
        yearSpan.innerHTML = yearSpan.innerHTML.replace('2024', currentYear);
    }

    // Add hover effect to service cards
    document.querySelectorAll('.service-card').forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-10px)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
        });
    });

    // Add scroll progress indicator
    const progressBar = document.createElement('div');
    progressBar.style.position = 'fixed';
    progressBar.style.top = '0';
    progressBar.style.left = '0';
    progressBar.style.height = '3px';
    progressBar.style.background = 'linear-gradient(90deg, #4361ee, #f72585)';
    progressBar.style.zIndex = '1001';
    progressBar.style.width = '0%';
    progressBar.style.transition = 'width 0.3s ease';
    document.body.appendChild(progressBar);

    window.addEventListener('scroll', function() {
        const winScroll = document.body.scrollTop || document.documentElement.scrollTop;
        const height = document.documentElement.scrollHeight - document.documentElement.clientHeight;
        const scrolled = (winScroll / height) * 100;
        progressBar.style.width = scrolled + '%';
    });

    // Add keyboard shortcuts
    document.addEventListener('keydown', function(e) {
        // '/' key focuses on search
        if (e.key === '/' && !e.ctrlKey && !e.metaKey) {
            e.preventDefault();
            document.querySelector('a[href="brand-selection.php"]').focus();
        }
        
        // 'Escape' key closes any open dropdowns
        if (e.key === 'Escape') {
            document.querySelectorAll('.dropdown-menu').forEach(menu => {
                menu.style.display = 'none';
            });
        }
    });

    // Add loading state to hero button
    const heroBtn = document.querySelector('.hero-btn');
    if (heroBtn) {
        heroBtn.addEventListener('click', function(e) {
            // Add slight delay to show loading state
            setTimeout(() => {
                this.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Finding Devices...';
            }, 100);
        });
    }

    // Update page title with visitor count (simulated)
    let visitorCount = localStorage.getItem('visitorCount') || Math.floor(Math.random() * 1000) + 5000;
    visitorCount = parseInt(visitorCount) + 1;
    localStorage.setItem('visitorCount', visitorCount);
    
    // Update stats with visitor count
    if (stats.happyCustomers) {
        setTimeout(() => {
            stats.happyCustomers.textContent = visitorCount.toLocaleString() + '+';
        }, 2500);
    }
</script>

</body>
</html>
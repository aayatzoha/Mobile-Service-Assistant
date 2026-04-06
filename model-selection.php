<?php
session_start();
require_once 'includes/config.php';

// Get the brand from URL parameter
$brand = isset($_GET['brand']) ? htmlspecialchars($_GET['brand']) : '';

// Define models for each brand
$models = [
    'apple' => [
        ['id' => 'iphone-16-pro-max', 'name' => 'iPhone 16 Pro Max', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/apple-iphone-15-pro-max.jpg', 'popular' => true],
        ['id' => 'iphone-16-pro', 'name' => 'iPhone 16 Pro', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/apple-iphone-15-pro.jpg', 'popular' => true],
        ['id' => 'iphone-16-plus', 'name' => 'iPhone 16 Plus', 'image' => 'assets/models/apple/iphone-16.jpg'],
        ['id' => 'iphone-16', 'name' => 'iPhone 16', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/apple-iphone-15.jpg'],
        ['id' => 'iphone-15-pro-max', 'name' => 'iPhone 15 Pro Max', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/apple-iphone-15-pro-max.jpg', 'popular' => true],
        ['id' => 'iphone-15-pro', 'name' => 'iPhone 15 Pro', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/apple-iphone-15-pro.jpg'],
        ['id' => 'iphone-15-plus', 'name' => 'iPhone 15 Plus', 'image' => 'assets/models/apple/iphone-15-plus.jpg'],
        ['id' => 'iphone-15', 'name' => 'iPhone 15', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/apple-iphone-15.jpg'],
        ['id' => 'iphone-14-pro-max', 'name' => 'iPhone 14 Pro Max', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/apple-iphone-14-pro-max-.jpg'],
        ['id' => 'iphone-14-pro', 'name' => 'iPhone 14 Pro', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/apple-iphone-14-pro.jpg'],
        ['id' => 'iphone-14-plus', 'name' => 'iPhone 14 Plus', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/apple-iphone-14-plus.jpg'],
        ['id' => 'iphone-14', 'name' => 'iPhone 14', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/apple-iphone-14.jpg'],
    ],
    'samsung' => [
        ['id' => 'galaxy-s23-ultra', 'name' => 'Galaxy S23 Ultra', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/samsung-galaxy-s23-ultra-5g.jpg', 'popular' => true],
        ['id' => 'galaxy-s23-plus', 'name' => 'Galaxy S23+', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/samsung-galaxy-s23-plus-5g.jpg'],
        ['id' => 'galaxy-s23', 'name' => 'Galaxy S23', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/samsung-galaxy-s23-5g.jpg'],
        ['id' => 'galaxy-z-fold5', 'name' => 'Galaxy Z Fold5', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/samsung-galaxy-z-fold5-5g.jpg', 'popular' => true],
        ['id' => 'galaxy-z-flip5', 'name' => 'Galaxy Z Flip5', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/samsung-galaxy-z-flip5-5g.jpg'],
        ['id' => 'galaxy-a54', 'name' => 'Galaxy A54', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/samsung-galaxy-a54-5g.jpg'],
        ['id' => 'galaxy-a34', 'name' => 'Galaxy A34', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/samsung-galaxy-a34-5g.jpg'],
    ],
    'xiaomi' => [
        ['id' => 'xiaomi-13-ultra', 'name' => 'Xiaomi 13 Ultra', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/xiaomi-13-ultra.jpg', 'popular' => true],
        ['id' => 'xiaomi-13-pro', 'name' => 'Xiaomi 13 Pro', 'image' => 'assets/models/xiaomi/xiaomi-13-pro.jpg'],
        ['id' => 'xiaomi-13', 'name' => 'Xiaomi 13', 'image' => 'assets/models/xiaomi/xiaomi-13.jpg'],
        ['id' => 'xiaomi-12-pro', 'name' => 'Xiaomi 12 Pro', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/xiaomi-12-pro.jpg'],
        ['id' => 'redmi-note-12-pro', 'name' => 'Redmi Note 12 Pro', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/xiaomi-redmi-note-12-pro-5g.jpg'],
    ],
    'oppo' => [
        ['id' => 'find-x6-pro', 'name' => 'Find X6 Pro', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/oppo-find-x6-pro.jpg', 'popular' => true],
        ['id' => 'find-x6', 'name' => 'Find X6', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/oppo-find-x6.jpg'],
        ['id' => 'reno10-pro-plus', 'name' => 'Reno10 Pro+', 'image' => 'assets/models/oppo/reno10-pro-plus.jpg'],
        ['id' => 'reno10-pro', 'name' => 'Reno10 Pro', 'image' => 'assets/models/oppo/reno10-pro.jpg'],
        ['id' => 'reno10', 'name' => 'Reno10', 'image' => 'assets/models/oppo/reno10.jpg'],
        ['id' => 'f23', 'name' => 'F23', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/oppo-f23-5g.jpg'],
        ['id' => 'a78', 'name' => 'A78', 'image' => 'assets/models/oppo/a78.jpg'],
    ],
    'vivo' => [
        ['id' => 'vivo-x90-pro', 'name' => 'Vivo X90 Pro', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/vivo-x90-pro.jpg', 'popular' => true],
        ['id' => 'vivo-x90', 'name' => 'Vivo X90', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/vivo-x90.jpg'],
        ['id' => 'vivo-v27-pro', 'name' => 'Vivo V27 Pro', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/vivo-v27-pro.jpg'],
        ['id' => 'vivo-v27', 'name' => 'Vivo V27', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/vivo-v27.jpg'],
        ['id' => 'vivo-y100', 'name' => 'Vivo Y100', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/vivo-y100.jpg'],
        ['id' => 'vivo-y78', 'name' => 'Vivo Y78', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/vivo-y78.jpg'],
        ['id' => 'vivo-y36', 'name' => 'Vivo Y36', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/vivo-y36.jpg'],
    ],
    'oneplus' => [
        ['id' => 'oneplus-11', 'name' => 'OnePlus 11', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/oneplus-11.jpg', 'popular' => true],
        ['id' => 'oneplus-10-pro', 'name' => 'OnePlus 10 Pro', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/oneplus-10-pro.jpg'],
        ['id' => 'oneplus-10t', 'name' => 'OnePlus 10T', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/oneplus-10t.jpg'],
        ['id' => 'oneplus-nord-3', 'name' => 'OnePlus Nord 3', 'image' => 'assets/models/oneplus/oneplus-nord-3.jpg'],
        ['id' => 'oneplus-nord-ce-3-lite', 'name' => 'OnePlus Nord CE 3 Lite', 'image' => 'assets/models/oneplus/oneplus-nord-ce3-lite.jpg'],
        ['id' => 'oneplus-nord-n30', 'name' => 'OnePlus Nord N30', 'image' => 'assets/models/oneplus/oneplus-nord-n30-5g.jpg'],
        ['id' => 'oneplus-pad', 'name' => 'OnePlus Pad', 'image' => 'assets/models/oneplus/oneplus-pad.jpg']
    ],
    'google' => [
        ['id' => 'pixel-8-pro', 'name' => 'Pixel 8 Pro', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/google-pixel-8-pro.jpg', 'popular' => true],
        ['id' => 'pixel-8', 'name' => 'Pixel 8', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/google-pixel-8.jpg'],
        ['id' => 'pixel-7a', 'name' => 'Pixel 7a', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/google-pixel-7a.jpg'],
        ['id' => 'pixel-7-pro', 'name' => 'Pixel 7 Pro', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/google-pixel7-pro-new.jpg'],
        ['id' => 'pixel-7', 'name' => 'Pixel 7', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/google-pixel7-new.jpg'],
    ],
    'realme' => [
        ['id' => 'realme-11-pro-plus', 'name' => 'Realme 11 Pro+', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/realme-11-pro-plus.jpg', 'popular' => true],
        ['id' => 'realme-11-pro', 'name' => 'Realme 11 Pro', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/realme-11-pro.jpg'],
        ['id' => 'realme-11', 'name' => 'Realme 11', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/realme-11.jpg'],
        ['id' => 'realme-10-pro-plus', 'name' => 'Realme 10 Pro+', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/realme-10-pro-plus.jpg'],
        ['id' => 'realme-10-pro', 'name' => 'Realme 10 Pro', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/realme-10-pro.jpg'],
        ['id' => 'realme-10', 'name' => 'Realme 10', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/realme-10.jpg'],
    ],
    'motorola' => [
        ['id' => 'moto-edge-40-pro', 'name' => 'Moto Edge 40 Pro', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/motorola-edge-40-pro.jpg'],
        ['id' => 'moto-edge-40', 'name' => 'Moto Edge 40', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/motorola-edge-40.jpg'],
        ['id' => 'moto-g84', 'name' => 'Moto G84', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/motorola-moto-g84-5g.jpg'],
        ['id' => 'moto-g73', 'name' => 'Moto G73', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/motorola-moto-g73-5g.jpg'],
        ['id' => 'razr-40-ultra', 'name' => 'Razr 40 Ultra', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/motorola-razr-40-ultra.jpg', 'popular' => true],
    ],
    'iqoo' => [
        ['id' => 'iqoo-12-pro', 'name' => 'iQOO 12 Pro', 'image' => 'assets/models/iqoo/iqoo-12-pro.jpg', 'popular' => true],
        ['id' => 'iqoo-12', 'name' => 'iQOO 12', 'image' => 'assets/models/iqoo/iqoo-12.jpg'],
        ['id' => 'iqoo-11', 'name' => 'iQOO 11', 'image' => 'assets/models/iqoo/iqoo-11.jpg'],
        ['id' => 'iqoo-neo-7', 'name' => 'iQOO Neo 7', 'image' => 'assets/models/iqoo/iqoo-neo7.jpg'],
        ['id' => 'iqoo-z7', 'name' => 'iQOO Z7', 'image' => 'assets/models/iqoo/iqoo-z7.jpg'],
    ],
    'poco' => [
        ['id' => 'poco-f5-pro', 'name' => 'Poco F5 Pro', 'image' => 'assets/models/poco/xiaomi-poco-f5-pro.jpg'],
        ['id' => 'poco-f5', 'name' => 'Poco F5', 'image' => 'assets/models/poco/xiaomi-poco-f5.jpg'],
        ['id' => 'poco-x5-pro', 'name' => 'Poco X5 Pro', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/xiaomi-poco-x5-pro-5g.jpg', 'popular' => true],
        ['id' => 'poco-x5', 'name' => 'Poco X5', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/xiaomi-poco-x5-5g.jpg'],
        ['id' => 'poco-m6-pro', 'name' => 'Poco M6 Pro', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/xiaomi-poco-m6-pro.jpg'],
    ],
    'tecno' => [
        ['id' => 'tecno-phantom-v-fold', 'name' => 'Tecno Phantom V Fold', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/tecno-phantom-v-fold.jpg', 'popular' => true],
        ['id' => 'tecno-phantom-x2-pro', 'name' => 'Tecno Phantom X2 Pro', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/tecno-phantom-x2-pro.jpg'],
        ['id' => 'tecno-phantom-x2', 'name' => 'Tecno Phantom X2', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/tecno-phantom-x2.jpg'],
        ['id' => 'tecno-camon-20-premier', 'name' => 'Tecno Camon 20 Premier', 'image' => 'assets/models/tecno/tecno-camon-20-premier-5g.jpg'],
        ['id' => 'tecno-camon-20-pro', 'name' => 'Tecno Camon 20 Pro', 'image' => 'assets/models/tecno/tecno-camon-20-pro.jpg'],
    ],
    'nothing' => [
        ['id' => 'nothing-phone-2', 'name' => 'Nothing Phone (2)', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/nothing-phone2.jpg', 'popular' => true],
        ['id' => 'nothing-phone-1', 'name' => 'Nothing Phone (1)', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/nothing-phone-1.jpg'],
        ['id' => 'nothing-phone-2a', 'name' => 'Nothing Phone (2a)', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/nothing-phone-2a.jpg'],
    ],
    'nokia' => [
        ['id' => 'nokia-g42', 'name' => 'Nokia G42', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/nokia-g42-5g.jpg'],
        ['id' => 'nokia-g22', 'name' => 'Nokia G22', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/nokia-g22.jpg'],
        ['id' => 'nokia-c32', 'name' => 'Nokia C32', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/nokia-c32.jpg'],
        ['id' => 'nokia-c22', 'name' => 'Nokia C22', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/nokia-c22.jpg'],
    ],
    'honor' => [
        ['id' => 'honor-magic-5-pro', 'name' => 'Honor Magic5 Pro', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/honor-magic5-pro.jpg', 'popular' => true],
        ['id' => 'honor-magic-5', 'name' => 'Honor Magic5', 'image' => 'assets/models/honor/honor-magic5.jpg'],
        ['id' => 'honor-magic-vs', 'name' => 'Honor Magic Vs', 'image' => 'assets/models/honor/honor-magic-vs.jpg'],
        ['id' => 'honor-90', 'name' => 'Honor 90', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/honor-90.jpg'],
        ['id' => 'honor-90-lite', 'name' => 'Honor 90 Lite', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/honor-90-lite.jpg'],
    ],
];

// Get models for the selected brand
$brandModels = isset($models[$brand]) ? $models[$brand] : [];

// Get brand display name
$brandDisplayName = ucfirst($brand);
$brandNameMap = [
    'iqoo' => 'iQOO',
    'oneplus' => 'OnePlus',
    'nothing' => 'Nothing',
    'poco' => 'POCO',
    'tecno' => 'TECNO',
    'nokia' => 'Nokia',
    'honor' => 'HONOR'
];
if (isset($brandNameMap[$brand])) {
    $brandDisplayName = $brandNameMap[$brand];
}

// Get popular models for featured section
$popularModels = array_filter($brandModels, function($model) {
    return isset($model['popular']) && $model['popular'];
});

// Get other models
$otherModels = array_filter($brandModels, function($model) {
    return !isset($model['popular']) || !$model['popular'];
});
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $brandDisplayName ?> Models | Mobile Repair Services</title>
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
        .model-selection {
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
            font-size: 2.8rem;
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

        /* Brand Header */
        .brand-header {
            display: flex;
            align-items: center;
            gap: 1.5rem;
            background: white;
            border-radius: 15px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
            border-left: 5px solid #4361ee;
        }

        .brand-logo {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #4361ee20, #f7258520);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 15px;
        }

        .brand-logo img {
            width: 100%;
            height: auto;
        }

        .brand-info h2 {
            font-size: 2rem;
            color: #333;
            margin-bottom: 0.5rem;
        }

        .brand-info p {
            color: #666;
            font-size: 1.1rem;
        }

        /* Progress Steps */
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

        .search-box i {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: #4361ee;
            font-size: 1.2rem;
        }

        #clearSearch {
            position: absolute;
            right: 1rem;
            left: auto;
            background: none;
            border: none;
            color: #999;
            cursor: pointer;
            font-size: 1.2rem;
            display: none;
        }

        /* Section Titles */
        .section-title {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 2rem;
            padding-bottom: 0.5rem;
            border-bottom: 2px solid #f0f0f0;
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

        /* Model Grids */
        .model-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 1.5rem;
            margin-bottom: 3rem;
        }

        .model-card {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            text-decoration: none;
            color: #333;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            display: flex;
            flex-direction: column;
            align-items: center;
            border: 2px solid transparent;
            position: relative;
            overflow: hidden;
            animation: cardFadeIn 0.5s ease forwards;
            opacity: 0;
        }

        @keyframes cardFadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .model-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 30px rgba(67, 97, 238, 0.15);
            border-color: #4361ee;
        }

        .model-card.popular {
            border-color: #f72585;
        }

        .popular-badge {
            position: absolute;
            top: 10px;
            right: 10px;
            background: #f72585;
            color: white;
            padding: 0.25rem 0.75rem;
            border-radius: 15px;
            font-size: 0.75rem;
            font-weight: 500;
            z-index: 1;
        }

        .model-image {
            width: 120px;
            height: 160px;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
            border-radius: 10px;
            background: linear-gradient(135deg, #f8f9fa, #e9ecef);
        }

        .model-image img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            transition: all 0.3s ease;
        }

        .model-card:hover .model-image img {
            transform: scale(1.05);
        }

        .model-name {
            font-size: 1rem;
            font-weight: 600;
            text-align: center;
            color: #333;
            margin-bottom: 0.5rem;
            transition: color 0.3s ease;
        }

        .model-card:hover .model-name {
            color: #4361ee;
        }

        .model-year {
            font-size: 0.85rem;
            color: #666;
            background: #f8f9fa;
            padding: 0.25rem 0.5rem;
            border-radius: 10px;
        }

        /* No Models Message */
        .no-models {
            text-align: center;
            padding: 4rem 2rem;
            background: white;
            border-radius: 15px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
            margin-bottom: 3rem;
        }

        .no-models i {
            font-size: 4rem;
            color: #ddd;
            margin-bottom: 1.5rem;
        }

        .no-models h3 {
            color: #333;
            margin-bottom: 1rem;
            font-size: 1.8rem;
        }

        .no-models p {
            color: #666;
            margin-bottom: 2rem;
            font-size: 1.1rem;
            max-width: 500px;
            margin-left: auto;
            margin-right: auto;
        }

        .btn-primary {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: #4361ee;
            color: white;
            padding: 0.75rem 1.5rem;
            border-radius: 25px;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
        }

        .btn-primary:hover {
            background: #3a56d4;
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(67, 97, 238, 0.3);
        }

        /* Quick Stats */
        .stats-bar {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 1rem;
            margin: 2rem 0;
        }

        .stat-item {
            background: white;
            border-radius: 10px;
            padding: 1rem;
            text-align: center;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }

        .stat-item:hover {
            transform: translateY(-3px);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15);
        }

        .stat-value {
            font-size: 1.8rem;
            font-weight: bold;
            color: #4361ee;
            margin-bottom: 0.25rem;
        }

        .stat-label {
            font-size: 0.85rem;
            color: #666;
        }

        /* Contact Support */
        .contact-support {
            text-align: center;
            padding: 2rem;
            background: linear-gradient(135deg, #4361ee, #3a56d4);
            border-radius: 15px;
            box-shadow: 0 8px 25px rgba(67, 97, 238, 0.3);
            margin-top: 3rem;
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

            .brand-header {
                flex-direction: column;
                text-align: center;
            }

            .model-grid {
                grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
                gap: 1rem;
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

        /* Model Quick View Modal */
        .quick-view-modal {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 1002;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
        }

        .quick-view-modal.show {
            opacity: 1;
            visibility: visible;
        }

        .quick-view-content {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            width: 90%;
            max-width: 500px;
            max-height: 80vh;
            overflow-y: auto;
        }

        /* Filter Tabs */
        .filter-tabs {
            display: flex;
            gap: 0.5rem;
            margin-bottom: 2rem;
            flex-wrap: wrap;
        }

        .filter-tab {
            padding: 0.5rem 1rem;
            background: white;
            border: 2px solid #e0e0e0;
            border-radius: 25px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-weight: 500;
        }

        .filter-tab.active {
            background: #4361ee;
            color: white;
            border-color: #4361ee;
        }

        .filter-tab:hover:not(.active) {
            border-color: #4361ee;
            color: #4361ee;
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
            <li><a href="index.php"><i class="fas fa-home"></i> Home</a></li>
            <li><a href="brand-selection.php"><i class="fas fa-mobile-alt"></i> Brands</a></li>
            <li><a href="index.php#services"><i class="fas fa-tools"></i> Services</a></li>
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
    <section class="model-selection">
        <div class="container">
            <!-- Header Section -->
            <div class="selection-header">
                <h1><i class="fas fa-mobile-alt"></i> <?= $brandDisplayName ?> Models</h1>
                <div class="breadcrumb">
                    <a href="index.php">Home</a> &gt; 
                    <a href="brand-selection.php">Brands</a> &gt; 
                    <span><?= $brandDisplayName ?></span>
                </div>
            </div>

            <!-- Progress Steps -->
            <div class="progress-steps">
                <div class="step completed">
                    <div class="step-number"><i class="fas fa-check"></i></div>
                    <div class="step-label">Select Brand</div>
                </div>
                <div class="step active">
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

            <!-- Brand Header -->
            <div class="brand-header">
                <div class="brand-logo">
                    <img src="assets/brands/<?= $brand ?>.svg" alt="<?= $brandDisplayName ?>"
                         onerror="this.src='https://via.placeholder.com/60/4361ee/ffffff?text=<?= substr($brandDisplayName, 0, 2) ?>'">
                </div>
                <div class="brand-info">
                    <h2><?= $brandDisplayName ?> Devices</h2>
                    <p>Select your specific model to see available repair services.</p>
                </div>
            </div>

            <!-- Quick Stats -->
            <div class="stats-bar">
                <div class="stat-item">
                    <div class="stat-value"><?= count($brandModels) ?></div>
                    <div class="stat-label">Models Available</div>
                </div>
                <div class="stat-item">
                    <div class="stat-value"><?= count($popularModels) ?></div>
                    <div class="stat-label">Popular Models</div>
                </div>
                <div class="stat-item">
                    <div class="stat-value">24h</div>
                    <div class="stat-label">Quick Repair</div>
                </div>
                <div class="stat-item">
                    <div class="stat-value">90d</div>
                    <div class="stat-label">Warranty</div>
                </div>
            </div>

            <!-- Search Box -->
            <div class="search-box">
                <i class="fas fa-search"></i>
                <input type="text" id="modelSearch" placeholder="Search <?= $brandDisplayName ?> models...">
                <button type="button" id="clearSearch">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <!-- Quick Tips -->
            <div class="quick-tips">
                <h4><i class="fas fa-lightbulb"></i> Quick Tips</h4>
                <div class="tips-grid">
                    <div class="tip-item">
                        <i class="fas fa-check-circle"></i>
                        <span>All models are fully repairable</span>
                    </div>
                    <div class="tip-item">
                        <i class="fas fa-check-circle"></i>
                        <span>Same-day service for most repairs</span>
                    </div>
                    <div class="tip-item">
                        <i class="fas fa-check-circle"></i>
                        <span>Original parts with warranty</span>
                    </div>
                    <div class="tip-item">
                        <i class="fas fa-check-circle"></i>
                        <span>Free diagnostic check</span>
                    </div>
                </div>
            </div>

            <!-- Filter Tabs -->
            <div class="filter-tabs">
                <div class="filter-tab active" data-filter="all">All Models</div>
                <div class="filter-tab" data-filter="popular">Popular</div>
                <div class="filter-tab" data-filter="new">New Releases</div>
                <div class="filter-tab" data-filter="budget">Budget</div>
            </div>

            <?php if (empty($brandModels)): ?>
                <!-- No Models Found -->
                <div class="no-models">
                    <i class="fas fa-mobile-alt"></i>
                    <h3>No Models Found</h3>
                    <p>We couldn't find any models for <?= $brandDisplayName ?>. This brand might not be supported yet or there was an error loading the models.</p>
                    <a href="brand-selection.php" class="btn-primary">
                        <i class="fas fa-arrow-left"></i> Back to Brands
                    </a>
                    <div style="margin-top: 2rem;">
                        <a href="#" onclick="openSupportModal()" class="btn-primary" style="background: #f72585;">
                            <i class="fas fa-headset"></i> Contact Support
                        </a>
                    </div>
                </div>
            <?php else: ?>
                <!-- Popular Models Section -->
                <?php if (!empty($popularModels)): ?>
                    <div class="section-title">
                        <h3><i class="fas fa-fire"></i> Popular Models</h3>
                        <span class="model-count"><?= count($popularModels) ?> models</span>
                    </div>
                    <div class="model-grid" id="popularModelsGrid">
                        <?php 
                        $animationDelay = 0;
                        foreach ($popularModels as $model): 
                            $animationDelay += 0.05;
                        ?>
                            <a href="repair-options.php?brand=<?= $brand ?>&model=<?= $model['id'] ?>" 
                               class="model-card popular" 
                               data-model="<?= $model['id'] ?>"
                               data-category="popular"
                               style="animation-delay: <?= $animationDelay ?>s">
                                <div class="popular-badge">
                                    <i class="fas fa-star"></i> Popular
                                </div>
                                <div class="model-image">
                                    <img src="<?= $model['image'] ?>" alt="<?= $model['name'] ?>"
                                         onerror="this.src='https://via.placeholder.com/120x160/4361ee/ffffff?text=<?= urlencode(substr($model['name'], 0, 15)) ?>'">
                                </div>
                                <div class="model-name"><?= $model['name'] ?></div>
                                <div class="model-year">Latest Model</div>
                                <div class="quick-view" style="margin-top: 10px; font-size: 0.85rem; color: #666;">
                                    <i class="fas fa-eye"></i> Click to view repair options
                                </div>
                            </a>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <!-- All Models Section -->
                <div class="section-title">
                    <h3><i class="fas fa-list"></i> All Models</h3>
                    <span class="model-count" id="visibleModels"><?= count($brandModels) ?> models</span>
                </div>
                <div class="model-grid" id="allModelsGrid">
                    <?php 
                    $animationDelay = 0;
                    foreach ($brandModels as $model): 
                        $animationDelay += 0.05;
                        $isPopular = isset($model['popular']) && $model['popular'];
                    ?>
                        <a href="repair-options.php?brand=<?= $brand ?>&model=<?= $model['id'] ?>" 
                           class="model-card <?= $isPopular ? 'popular' : '' ?>" 
                           data-model="<?= $model['id'] ?>"
                           data-category="all"
                           style="animation-delay: <?= $animationDelay ?>s">
                            <?php if($isPopular): ?>
                                <div class="popular-badge">
                                    <i class="fas fa-star"></i> Popular
                                </div>
                            <?php endif; ?>
                            <div class="model-image">
                                <img src="<?= $model['image'] ?>" alt="<?= $model['name'] ?>"
                                     onerror="this.src='https://via.placeholder.com/120x160/4361ee/ffffff?text=<?= urlencode(substr($model['name'], 0, 15)) ?>'">
                            </div>
                            <div class="model-name"><?= $model['name'] ?></div>
                            <?php 
                            // Extract year from model name
                            preg_match('/\b(20\d{2})\b/', $model['name'], $matches);
                            $year = $matches[1] ?? 'Latest';
                            ?>
                            <div class="model-year"><?= $year ?></div>
                            <div class="quick-view" style="margin-top: 10px; font-size: 0.85rem; color: #666;">
                                <i class="fas fa-eye"></i> Click to view repair options
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <!-- Contact Support -->
            <div class="contact-support">
                <p><i class="fas fa-question-circle"></i> Can't find your model or need help?</p>
                <a href="#" onclick="openSupportModal()">
                    <i class="fas fa-headset"></i> Contact Support Team
                </a>
            </div>
        </div>
    </section>
</main>

<!-- Support Modal -->
<div id="supportModal" class="quick-view-modal">
    <div class="quick-view-content">
        <h3><i class="fas fa-headset"></i> Need Help Finding Your Model?</h3>
        <p>We can help you find the right model for your device:</p>
        <input type="text" id="supportDeviceName" placeholder="Enter your device name/model" style="width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ddd; border-radius: 5px;">
        <textarea id="supportDescription" placeholder="Describe your device or issue..." rows="4" style="width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ddd; border-radius: 5px;"></textarea>
        <div style="display: flex; gap: 10px; margin-top: 20px;">
            <button onclick="submitSupportRequest()" style="background: #4361ee; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; flex: 1;">
                <i class="fas fa-paper-plane"></i> Send Request
            </button>
            <button onclick="closeSupportModal()" style="background: #666; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; flex: 1;">
                <i class="fas fa-times"></i> Cancel
            </button>
        </div>
    </div>
</div>

<!-- Quick View Modal -->
<div id="quickViewModal" class="quick-view-modal">
    <div class="quick-view-content" id="quickViewContent">
        <!-- Content will be loaded dynamically -->
    </div>
</div>

<!-- Back to Top Button -->
<a href="#" class="back-to-top" id="backToTop">
    <i class="fas fa-chevron-up"></i>
</a>

<!-- Notification Toast -->
<div class="toast" id="notificationToast"></div>

<!-- WhatsApp Float -->
<a href="https://chat.whatsapp.com/J4F3G61kDUp7hHwK4wxt7V" target="_blank" class="whatsapp-admin">
    <i class="fab fa-whatsapp"></i> WhatsApp Group
</a>

<script>
    // DOM Elements
    const modelSearch = document.getElementById('modelSearch');
    const clearSearchBtn = document.getElementById('clearSearch');
    const backToTopBtn = document.getElementById('backToTop');
    const notificationToast = document.getElementById('notificationToast');
    const visibleModelsCounter = document.getElementById('visibleModels');
    const modelCards = document.querySelectorAll('.model-card');
    const filterTabs = document.querySelectorAll('.filter-tab');

    // Initialize when page loads
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize search functionality
        initSearch();
        
        // Initialize back to top button
        initBackToTop();
        
        // Initialize filter tabs
        initFilterTabs();
        
        // Initialize model card animations
        initModelAnimations();
        
        // Initialize keyboard shortcuts
        initKeyboardShortcuts();
        
        // Show welcome message
        setTimeout(() => {
            showNotification(`Select your <?= $brandDisplayName ?> model`, 'info');
        }, 1000);
        
        // Load recently viewed
        loadRecentlyViewed();
    });

    // Search functionality
    function initSearch() {
        modelSearch.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase().trim();
            
            if (searchTerm) {
                clearSearchBtn.style.display = 'block';
            } else {
                clearSearchBtn.style.display = 'none';
            }
            
            let visibleCount = 0;
            
            modelCards.forEach(card => {
                const modelName = card.querySelector('.model-name').textContent.toLowerCase();
                const modelYear = card.querySelector('.model-year').textContent.toLowerCase();
                
                if (modelName.includes(searchTerm) || modelYear.includes(searchTerm)) {
                    card.style.display = 'flex';
                    visibleCount++;
                } else {
                    card.style.display = 'none';
                }
            });
            
            // Update visible models counter
            if (visibleModelsCounter) {
                visibleModelsCounter.textContent = `${visibleCount} models`;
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
            modelSearch.value = '';
            modelSearch.dispatchEvent(new Event('input'));
            modelSearch.focus();
        });
        
        // Clear search on ESC key
        modelSearch.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                this.value = '';
                this.dispatchEvent(new Event('input'));
            }
        });
    }

    // Filter tabs functionality
    function initFilterTabs() {
        filterTabs.forEach(tab => {
            tab.addEventListener('click', function() {
                // Remove active class from all tabs
                filterTabs.forEach(t => t.classList.remove('active'));
                
                // Add active class to clicked tab
                this.classList.add('active');
                
                const filter = this.dataset.filter;
                
                // Filter models
                modelCards.forEach(card => {
                    const modelId = card.dataset.model;
                    const isPopular = card.classList.contains('popular');
                    
                    switch(filter) {
                        case 'all':
                            card.style.display = 'flex';
                            break;
                        case 'popular':
                            if (isPopular) {
                                card.style.display = 'flex';
                            } else {
                                card.style.display = 'none';
                            }
                            break;
                        case 'new':
                            // Simple logic for "new" - show latest models
                            const year = parseInt(card.querySelector('.model-year').textContent);
                            if (year >= 2022 || card.querySelector('.model-year').textContent === 'Latest') {
                                card.style.display = 'flex';
                            } else {
                                card.style.display = 'none';
                            }
                            break;
                        case 'budget':
                            // Simple logic for "budget" - exclude Pro/Max/Ultra models
                            const modelName = card.querySelector('.model-name').textContent.toLowerCase();
                            if (!modelName.includes('pro') && !modelName.includes('max') && !modelName.includes('ultra')) {
                                card.style.display = 'flex';
                            } else {
                                card.style.display = 'none';
                            }
                            break;
                    }
                });
                
                // Update visible count
                const visibleCount = document.querySelectorAll('.model-card[style*="display: flex"]').length;
                if (visibleModelsCounter) {
                    visibleModelsCounter.textContent = `${visibleCount} models`;
                }
            });
        });
    }

    // Model card animations
    function initModelAnimations() {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1 });
        
        modelCards.forEach(card => {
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
                modelSearch.focus();
            }
            
            // Clear search on Escape when search box is focused
            if (e.key === 'Escape' && document.activeElement === modelSearch) {
                modelSearch.value = '';
                modelSearch.dispatchEvent(new Event('input'));
            }
            
            // Number shortcuts 1-9 for popular models
            if (!e.ctrlKey && !e.metaKey && e.key >= '1' && e.key <= '9') {
                const popularCards = document.querySelectorAll('.model-card.popular');
                const index = parseInt(e.key) - 1;
                if (popularCards[index]) {
                    e.preventDefault();
                    popularCards[index].click();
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
            <div style="text-align: center; padding: 2rem; background: white; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); margin: 2rem 0;">
                <i class="fas fa-search" style="font-size: 3rem; color: #ccc; margin-bottom: 1rem;"></i>
                <h3 style="color: #666; margin-bottom: 0.5rem;">No models found for "${searchTerm}"</h3>
                <p style="color: #888; margin-bottom: 1rem;">Try searching with different keywords or contact support.</p>
                <button onclick="openSupportModal()" style="background: #4361ee; color: white; border: none; padding: 0.75rem 1.5rem; border-radius: 25px; cursor: pointer; margin-right: 10px;">
                    <i class="fas fa-headset"></i> Contact Support
                </button>
                <button onclick="clearSearch()" style="background: #f8f9fa; color: #666; border: 1px solid #ddd; padding: 0.75rem 1.5rem; border-radius: 25px; cursor: pointer;">
                    <i class="fas fa-times"></i> Clear Search
                </button>
            </div>
        `;
        
        const modelGrid = document.getElementById('allModelsGrid') || document.querySelector('.model-grid');
        modelGrid.parentNode.insertBefore(noResults, modelGrid);
    }

    function removeNoResultsMessage() {
        const noResults = document.getElementById('noResults');
        if (noResults) {
            noResults.remove();
        }
    }

    function clearSearch() {
        modelSearch.value = '';
        modelSearch.dispatchEvent(new Event('input'));
    }

    // Support modal functions
    function openSupportModal() {
        const modal = document.getElementById('supportModal');
        modal.classList.add('show');
    }

    function closeSupportModal() {
        const modal = document.getElementById('supportModal');
        modal.classList.remove('show');
    }

    function submitSupportRequest() {
        const deviceName = document.getElementById('supportDeviceName').value.trim();
        const description = document.getElementById('supportDescription').value.trim();
        
        if (!deviceName) {
            showNotification('Please enter your device name', 'error');
            return;
        }
        
        // Show loading state
        const submitBtn = document.querySelector('#supportModal button');
        const originalText = submitBtn.innerHTML;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Sending...';
        submitBtn.disabled = true;
        
        // Simulate API call
        setTimeout(() => {
            console.log('Support request:', { deviceName, description });
            
            showNotification('Support request sent! We\'ll contact you soon.', 'success');
            closeSupportModal();
            
            // Clear form
            document.getElementById('supportDeviceName').value = '';
            document.getElementById('supportDescription').value = '';
            
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
        }, 1500);
    }

    // Load recently viewed models
    function loadRecentlyViewed() {
        const recentlyViewed = JSON.parse(localStorage.getItem('recentlyViewedModels') || '[]');
        
        if (recentlyViewed.length > 0) {
            // Filter for current brand
            const brandModels = recentlyViewed.filter(item => item.brand === '<?= $brand ?>');
            
            if (brandModels.length > 0) {
                // Create recently viewed section
                const recentSection = document.createElement('div');
                recentSection.className = 'recently-viewed';
                recentSection.innerHTML = `
                    <div class="section-title">
                        <h3><i class="fas fa-history"></i> Recently Viewed</h3>
                    </div>
                    <div class="model-grid" id="recentGrid"></div>
                `;
                
                // Add to page
                const contactSupport = document.querySelector('.contact-support');
                contactSupport.parentNode.insertBefore(recentSection, contactSupport);
                
                // Add recent models
                const recentGrid = document.getElementById('recentGrid');
                brandModels.slice(0, 4).forEach(item => {
                    const recentCard = document.createElement('a');
                    recentCard.className = 'model-card';
                    recentCard.href = `repair-options.php?brand=${item.brand}&model=${item.modelId}`;
                    recentCard.innerHTML = `
                        <div class="model-image">
                            <img src="${item.image || 'https://via.placeholder.com/120x160/4361ee/ffffff?text=' + encodeURIComponent(item.modelName.substring(0, 15))}" alt="${item.modelName}">
                        </div>
                        <div class="model-name">${item.modelName}</div>
                        <div class="model-year">Recently Viewed</div>
                    `;
                    recentGrid.appendChild(recentCard);
                });
            }
        }
    }

    // Save model view to recently viewed
    function saveToRecentlyViewed(modelId, modelName, image) {
        let recentlyViewed = JSON.parse(localStorage.getItem('recentlyViewedModels') || '[]');
        
        // Remove if already exists
        recentlyViewed = recentlyViewed.filter(item => !(item.brand === '<?= $brand ?>' && item.modelId === modelId));
        
        // Add to beginning
        recentlyViewed.unshift({
            brand: '<?= $brand ?>',
            brandName: '<?= $brandDisplayName ?>',
            modelId: modelId,
            modelName: modelName,
            image: image,
            timestamp: new Date().toISOString()
        });
        
        // Keep only last 10 items
        recentlyViewed = recentlyViewed.slice(0, 10);
        
        localStorage.setItem('recentlyViewedModels', JSON.stringify(recentlyViewed));
    }

    // Model click tracking
    document.querySelectorAll('.model-card').forEach(card => {
        card.addEventListener('click', function(e) {
            const modelId = this.dataset.model;
            const modelName = this.querySelector('.model-name').textContent;
            const image = this.querySelector('img').src;
            
            // Save to recently viewed
            saveToRecentlyViewed(modelId, modelName, image);
            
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

    // Quick view modal
    function openQuickView(modelId, modelName, image) {
        const modal = document.getElementById('quickViewModal');
        const content = document.getElementById('quickViewContent');
        
        content.innerHTML = `
            <h3>${modelName}</h3>
            <img src="${image}" alt="${modelName}" style="width: 100%; height: auto; margin: 1rem 0; border-radius: 10px;">
            <p>Quick repair options for ${modelName}:</p>
            <div style="margin: 1rem 0;">
                <button onclick="selectRepairOption('screen')" style="background: #4361ee; color: white; border: none; padding: 10px; border-radius: 5px; width: 100%; margin-bottom: 10px; cursor: pointer;">
                    <i class="fas fa-mobile-screen-button"></i> Screen Replacement
                </button>
                <button onclick="selectRepairOption('battery')" style="background: #4CAF50; color: white; border: none; padding: 10px; border-radius: 5px; width: 100%; margin-bottom: 10px; cursor: pointer;">
                    <i class="fas fa-battery-full"></i> Battery Replacement
                </button>
                <button onclick="selectRepairOption('other')" style="background: #f72585; color: white; border: none; padding: 10px; border-radius: 5px; width: 100%; cursor: pointer;">
                    <i class="fas fa-tools"></i> Other Repairs
                </button>
            </div>
            <button onclick="closeQuickView()" style="background: #666; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; width: 100%;">
                Close
            </button>
        `;
        
        modal.classList.add('show');
    }

    function closeQuickView() {
        document.getElementById('quickViewModal').classList.remove('show');
    }

    function selectRepairOption(option) {
        // Redirect to repair options page
        window.location.href = `repair-options.php?brand=<?= $brand ?>&model=${getSelectedModelId()}&service=${option}`;
    }

    function getSelectedModelId() {
        // This would track the last clicked model
        return localStorage.getItem('lastSelectedModelId') || '';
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

    // Add quick view hover effect
    document.querySelectorAll('.model-card').forEach(card => {
        card.addEventListener('mouseenter', function() {
            const modelName = this.querySelector('.model-name').textContent;
            const image = this.querySelector('img').src;
            const modelId = this.dataset.model;
            
            // Store for quick view
            localStorage.setItem('lastSelectedModelId', modelId);
            localStorage.setItem('lastSelectedModelName', modelName);
            localStorage.setItem('lastSelectedModelImage', image);
        });
    });

    // Close modals on outside click
    document.addEventListener('click', function(e) {
        const supportModal = document.getElementById('supportModal');
        const quickViewModal = document.getElementById('quickViewModal');
        
        if (supportModal && e.target === supportModal) {
            closeSupportModal();
        }
        
        if (quickViewModal && e.target === quickViewModal) {
            closeQuickView();
        }
    });
</script>

</body>
</html>
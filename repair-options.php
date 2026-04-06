<?php
session_start();
require_once 'includes/config.php';

// Get the brand and model from URL parameters
$brand = isset($_GET['brand']) ? htmlspecialchars($_GET['brand']) : '';
$modelId = isset($_GET['model']) ? htmlspecialchars($_GET['model']) : '';

// Get brand display name (capitalize first letter)
$brandDisplayName = ucfirst($brand);

// Special cases for brand names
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

// Convert model ID to display name (replace hyphens with spaces and capitalize)
$modelDisplayName = str_replace('-', ' ', $modelId);
$modelDisplayName = ucwords($modelDisplayName);

// Remove brand name from model display name if it starts with the brand name
$brandLower = strtolower($brand);
if (strpos(strtolower($modelDisplayName), $brandLower) === 0) {
    // Remove the brand name from the beginning of the model display name
    $modelDisplayName = trim(substr($modelDisplayName, strlen($brandLower)));
}

// Define models for each brand (same as in model-selection.php)
$models = [
    'apple' => [
        ['id' => 'iphone-16-pro-max', 'name' => 'iPhone 16 Pro Max', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/apple-iphone-15-pro-max.jpg'],
        ['id' => 'iphone-16-pro', 'name' => 'iPhone 16 Pro', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/apple-iphone-15-pro.jpg'],
        ['id' => 'iphone-16-plus', 'name' => 'iPhone 16 Plus', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/apple-iphone-15-plus.jpg'],
        ['id' => 'iphone-16', 'name' => 'iPhone 16', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/apple-iphone-15.jpg'],
        ['id' => 'iphone-15-pro-max', 'name' => 'iPhone 15 Pro Max', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/apple-iphone-15-pro-max.jpg'],
    ],
    'samsung' => [
        ['id' => 'galaxy-s23-ultra', 'name' => 'Galaxy S23 Ultra', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/samsung-galaxy-s23-ultra-5g.jpg'],
        ['id' => 'galaxy-s23-plus', 'name' => 'Galaxy S23+', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/samsung-galaxy-s23-plus-5g.jpg'],
        ['id' => 'galaxy-s23', 'name' => 'Galaxy S23', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/samsung-galaxy-s23-5g.jpg'],
    ],
    'xiaomi' => [
        ['id' => 'xiaomi-13-ultra', 'name' => 'Xiaomi 13 Ultra', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/xiaomi-13-ultra.jpg'],
        ['id' => 'xiaomi-13-pro', 'name' => 'Xiaomi 13 Pro', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/xiaomi-13-pro.jpg'],
        ['id' => 'xiaomi-13', 'name' => 'Xiaomi 13', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/xiaomi-13.jpg'],
    ],
    'oppo' => [
        ['id' => 'find-x6-pro', 'name' => 'Find X6 Pro', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/oppo-find-x6-pro.jpg'],
        ['id' => 'find-x6', 'name' => 'Find X6', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/oppo-find-x6.jpg'],
        ['id' => 'reno10-pro-plus', 'name' => 'Reno10 Pro+', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/oppo-reno10-pro-plus-5g.jpg'],
    ],
    'vivo' => [
        ['id' => 'vivo-x90-pro', 'name' => 'Vivo X90 Pro', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/vivo-x90-pro.jpg'],
        ['id' => 'vivo-x90', 'name' => 'Vivo X90', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/vivo-x90.jpg'],
        ['id' => 'vivo-v27-pro', 'name' => 'Vivo V27 Pro', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/vivo-v27-pro.jpg'],
        ['id' => 'vivo-v27', 'name' => 'Vivo V27', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/vivo-v27.jpg'],
        ['id' => 'vivo-y100', 'name' => 'Vivo Y100', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/vivo-y100.jpg'],
        ['id' => 'vivo-y78', 'name' => 'Vivo Y78', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/vivo-y78.jpg'],
        ['id' => 'vivo-y36', 'name' => 'Vivo Y36', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/vivo-y36.jpg'],
    ],
    'oneplus' => [
        ['id' => 'oneplus-11', 'name' => 'OnePlus 11', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/oneplus-11.jpg'],
        ['id' => 'oneplus-10-pro', 'name' => 'OnePlus 10 Pro', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/oneplus-10-pro.jpg'],
        ['id' => 'oneplus-10t', 'name' => 'OnePlus 10T', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/oneplus-10t.jpg'],
        ['id' => 'oneplus-nord-3', 'name' => 'OnePlus Nord 3', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/oneplus-nord-3.jpg'],
        ['id' => 'oneplus-nord-ce-3-lite', 'name' => 'OnePlus Nord CE 3 Lite', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/oneplus-nord-ce3-lite.jpg'],
        ['id' => 'oneplus-nord-n30', 'name' => 'OnePlus Nord N30', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/oneplus-nord-n30-5g.jpg'],
        ['id' => 'oneplus-pad', 'name' => 'OnePlus Pad', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/oneplus-pad.jpg']
    ],
    'google' => [
        ['id' => 'pixel-8-pro', 'name' => 'Pixel 8 Pro', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/google-pixel-8-pro.jpg'],
        ['id' => 'pixel-8', 'name' => 'Pixel 8', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/google-pixel-8.jpg'],
        ['id' => 'pixel-7a', 'name' => 'Pixel 7a', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/google-pixel-7a.jpg'],
        ['id' => 'pixel-7-pro', 'name' => 'Pixel 7 Pro', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/google-pixel7-pro-new.jpg'],
        ['id' => 'pixel-7', 'name' => 'Pixel 7', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/google-pixel7-new.jpg'],
        ['id' => 'pixel-6a', 'name' => 'Pixel 6a', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/google-pixel-6a.jpg'],
        ['id' => 'pixel-6-pro', 'name' => 'Pixel 6 Pro', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/google-pixel-6-pro.jpg'],
        ['id' => 'pixel-6', 'name' => 'Pixel 6', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/google-pixel-6.jpg']
    ],
    'realme' => [
        ['id' => 'realme-11-pro-plus', 'name' => 'Realme 11 Pro+', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/realme-11-pro-plus.jpg'],
        ['id' => 'realme-11-pro', 'name' => 'Realme 11 Pro', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/realme-11-pro.jpg'],
        ['id' => 'realme-11', 'name' => 'Realme 11', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/realme-11.jpg'],
        ['id' => 'realme-10-pro-plus', 'name' => 'Realme 10 Pro+', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/realme-10-pro-plus.jpg'],
        ['id' => 'realme-10-pro', 'name' => 'Realme 10 Pro', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/realme-10-pro.jpg'],
        ['id' => 'realme-10', 'name' => 'Realme 10', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/realme-10.jpg'],
        ['id' => 'realme-gt-5-pro', 'name' => 'Realme GT 5 Pro', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/realme-gt5-pro.jpg'],
        ['id' => 'realme-gt-5', 'name' => 'Realme GT 5', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/realme-gt5.jpg']
    ],
    'motorola' => [
        ['id' => 'moto-edge-40-pro', 'name' => 'Moto Edge 40 Pro', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/motorola-edge-40-pro.jpg'],
        ['id' => 'moto-edge-40', 'name' => 'Moto Edge 40', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/motorola-edge-40.jpg'],
        ['id' => 'moto-g84', 'name' => 'Moto G84', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/motorola-moto-g84-5g.jpg'],
        ['id' => 'moto-g73', 'name' => 'Moto G73', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/motorola-moto-g73-5g.jpg'],
        ['id' => 'moto-g54', 'name' => 'Moto G54', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/motorola-moto-g54-5g.jpg'],
        ['id' => 'moto-g53', 'name' => 'Moto G53', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/motorola-moto-g53-5g.jpg'],
        ['id' => 'razr-40-ultra', 'name' => 'Razr 40 Ultra', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/motorola-razr-40-ultra.jpg'],
        ['id' => 'razr-40', 'name' => 'Razr 40', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/motorola-razr-40.jpg']
    ],
    'iqoo' => [
        ['id' => 'iqoo-12-pro', 'name' => 'iQOO 12 Pro', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/iqoo-12-pro.jpg'],
        ['id' => 'iqoo-12', 'name' => 'iQOO 12', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/iqoo-12.jpg'],
        ['id' => 'iqoo-11', 'name' => 'iQOO 11', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/iqoo-11.jpg'],
        ['id' => 'iqoo-neo-7', 'name' => 'iQOO Neo 7', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/iqoo-neo7.jpg'],
        ['id' => 'iqoo-z7', 'name' => 'iQOO Z7', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/iqoo-z7.jpg'],
        ['id' => 'iqoo-z7-pro', 'name' => 'iQOO Z7 Pro', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/iqoo-z7-pro.jpg'],
        ['id' => 'iqoo-z8', 'name' => 'iQOO Z8', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/iqoo-z8.jpg']
    ],
    'poco' => [
        ['id' => 'poco-f5-pro', 'name' => 'Poco F5 Pro', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/xiaomi-poco-f5-pro.jpg'],
        ['id' => 'poco-f5', 'name' => 'Poco F5', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/xiaomi-poco-f5.jpg'],
        ['id' => 'poco-x5-pro', 'name' => 'Poco X5 Pro', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/xiaomi-poco-x5-pro-5g.jpg'],
        ['id' => 'poco-x5', 'name' => 'Poco X5', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/xiaomi-poco-x5-5g.jpg'],
        ['id' => 'poco-m6-pro', 'name' => 'Poco M6 Pro', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/xiaomi-poco-m6-pro.jpg'],
        ['id' => 'poco-c65', 'name' => 'Poco C65', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/xiaomi-poco-c65.jpg']
    ],
    'tecno' => [
        ['id' => 'tecno-phantom-v-fold', 'name' => 'Tecno Phantom V Fold', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/tecno-phantom-v-fold.jpg'],
        ['id' => 'tecno-phantom-x2-pro', 'name' => 'Tecno Phantom X2 Pro', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/tecno-phantom-x2-pro.jpg'],
        ['id' => 'tecno-phantom-x2', 'name' => 'Tecno Phantom X2', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/tecno-phantom-x2.jpg'],
        ['id' => 'tecno-camon-20-premier', 'name' => 'Tecno Camon 20 Premier', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/tecno-camon-20-premier-5g.jpg'],
        ['id' => 'tecno-camon-20-pro', 'name' => 'Tecno Camon 20 Pro', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/tecno-camon-20-pro.jpg'],
        ['id' => 'tecno-camon-20', 'name' => 'Tecno Camon 20', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/tecno-camon-20.jpg']
    ],
    'nothing' => [
        ['id' => 'nothing-phone-2', 'name' => 'Nothing Phone (2)', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/nothing-phone2.jpg'],
        ['id' => 'nothing-phone-1', 'name' => 'Nothing Phone (1)', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/nothing-phone-1.jpg'],
        ['id' => 'nothing-phone-2a', 'name' => 'Nothing Phone (2a)', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/nothing-phone-2a.jpg']
    ],
    'nokia' => [
        ['id' => 'nokia-g42', 'name' => 'Nokia G42', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/nokia-g42-5g.jpg'],
        ['id' => 'nokia-g22', 'name' => 'Nokia G22', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/nokia-g22.jpg'],
        ['id' => 'nokia-c32', 'name' => 'Nokia C32', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/nokia-c32.jpg'],
        ['id' => 'nokia-c22', 'name' => 'Nokia C22', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/nokia-c22.jpg'],
        ['id' => 'nokia-c12', 'name' => 'Nokia C12', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/nokia-c12.jpg']
    ],
    'honor' => [
        ['id' => 'honor-magic-5-pro', 'name' => 'Honor Magic5 Pro', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/honor-magic5-pro.jpg'],
        ['id' => 'honor-magic-5', 'name' => 'Honor Magic5', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/honor-magic5.jpg'],
        ['id' => 'honor-magic-vs', 'name' => 'Honor Magic Vs', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/honor-magic-vs.jpg'],
        ['id' => 'honor-90', 'name' => 'Honor 90', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/honor-90.jpg'],
        ['id' => 'honor-90-lite', 'name' => 'Honor 90 Lite', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/honor-90-lite.jpg'],
        ['id' => 'honor-x9a', 'name' => 'Honor X9a', 'image' => 'https://fdn2.gsmarena.com/vv/bigpic/honor-x9a.jpg']
    ],
];

// Find the model image
$modelImage = '';
if (isset($models[$brand])) {
    foreach ($models[$brand] as $model) {
        if ($model['id'] === $modelId) {
            $modelImage = $model['image'];
            break;
        }
    }
}

// If no image found, use a default placeholder
if (empty($modelImage)) {
    $modelImage = 'assets/logo.svg'; // Default placeholder
}

// Define repair options
$repairOptions = [
    ['id' => 'screen', 'name' => 'Screen Replacement', 'price' => '₹1,999 - ₹15,999', 'image' => 'assets/screen-repair.svg'],
    ['id' => 'battery', 'name' => 'Battery Replacement', 'price' => '₹999 - ₹5,999', 'image' => 'assets/battery-repair.svg'],
    ['id' => 'water', 'name' => 'Water Damage Repair', 'price' => '₹1,499 - ₹7,999', 'image' => 'assets/water-damage.svg'],
    ['id' => 'software', 'name' => 'Software Issues', 'price' => '₹799 - ₹2,999', 'image' => 'assets/software-repair.svg'],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Repair Options for <?= $modelDisplayName ?> | Mobile Repair Services</title>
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
            background-color: #f8f9fa;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* Header & Navigation */
        header {
            background: linear-gradient(135deg, #4361ee, #3a56d4);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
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
        }

        .register-btn, .book-now {
            background: #f72585;
            color: white !important;
        }

        .register-btn:hover, .book-now:hover {
            background: #e11575;
            transform: translateY(-2px);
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
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            min-width: 180px;
            display: none;
            z-index: 1001;
        }

        .dropdown:hover .dropdown-menu {
            display: block;
        }

        .dropdown-menu a {
            display: block;
            padding: 0.75rem 1rem;
            color: #333 !important;
            text-decoration: none;
            border-bottom: 1px solid #eee;
        }

        .dropdown-menu a:hover {
            background: #f8f9fa;
            color: #4361ee !important;
        }

        /* Main Content */
        .repair-options {
            padding: 3rem 0;
            min-height: calc(100vh - 200px);
        }

        .selection-header {
            text-align: center;
            margin-bottom: 3rem;
        }

        .selection-header h1 {
            font-size: 2.5rem;
            color: #333;
            margin-bottom: 1rem;
            background: linear-gradient(135deg, #4361ee, #f72585);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .breadcrumb {
            font-size: 0.9rem;
            color: #666;
            margin-bottom: 2rem;
        }

        .breadcrumb a {
            color: #4361ee;
            text-decoration: none;
        }

        .breadcrumb a:hover {
            text-decoration: underline;
        }

        .breadcrumb span {
            color: #f72585;
            font-weight: 500;
        }

        /* Device Info */
        .device-info {
            display: flex;
            align-items: center;
            background: white;
            border-radius: 15px;
            padding: 2rem;
            margin-bottom: 3rem;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            border-left: 5px solid #4361ee;
        }

        .device-image {
            flex: 0 0 120px;
            margin-right: 2rem;
        }

        .device-image img {
            width: 100%;
            height: auto;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .device-details h2 {
            font-size: 2rem;
            color: #333;
            margin-bottom: 0.5rem;
        }

        .device-details p {
            color: #666;
            font-size: 1.1rem;
        }

        /* Repair Options Grid */
        .options-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2rem;
            margin-bottom: 3rem;
        }

        .option-card {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            border: 2px solid transparent;
            position: relative;
            overflow: hidden;
        }

        .option-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
            border-color: #4361ee;
        }

        .option-card:hover .option-btn {
            background: #f72585;
        }

        .option-icon {
            width: 80px;
            height: 80px;
            margin-bottom: 1.5rem;
            background: linear-gradient(135deg, #4361ee20, #f7258520);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 15px;
        }

        .option-icon img {
            width: 100%;
            height: auto;
        }

        .option-details {
            flex: 1;
        }

        .option-details h3 {
            font-size: 1.3rem;
            color: #333;
            margin-bottom: 0.5rem;
        }

        .option-price {
            font-size: 1.5rem;
            color: #f72585;
            font-weight: bold;
            margin-bottom: 0.5rem;
        }

        .option-desc {
            color: #666;
            font-size: 0.9rem;
            margin-bottom: 1.5rem;
        }

        .option-btn {
            background: #4361ee;
            color: white;
            border: none;
            padding: 0.75rem 2rem;
            border-radius: 25px;
            font-size: 1rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
            width: 100%;
            text-align: center;
        }

        .option-btn:hover {
            background: #3a56d4;
            transform: scale(1.05);
        }

        /* Popular Repair Badge */
        .option-card.popular {
            border-color: #f72585;
            position: relative;
        }

        .popular-badge {
            position: absolute;
            top: -10px;
            right: 20px;
            background: #f72585;
            color: white;
            padding: 5px 15px;
            border-radius: 15px;
            font-size: 0.8rem;
            font-weight: bold;
        }

        /* Contact Support */
        .contact-support {
            text-align: center;
            padding: 2rem;
            background: white;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .contact-support p {
            font-size: 1.1rem;
            color: #666;
        }

        .contact-support a {
            color: #4361ee;
            text-decoration: none;
            font-weight: 500;
        }

        .contact-support a:hover {
            text-decoration: underline;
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
            box-shadow: 0 4px 15px rgba(37, 211, 102, 0.3);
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
            box-shadow: 0 6px 20px rgba(37, 211, 102, 0.4);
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

            .nav-links a {
                padding: 0.5rem;
                font-size: 0.9rem;
            }

            .device-info {
                flex-direction: column;
                text-align: center;
            }

            .device-image {
                margin-right: 0;
                margin-bottom: 1.5rem;
            }

            .options-grid {
                grid-template-columns: 1fr;
            }

            .selection-header h1 {
                font-size: 2rem;
            }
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
            font-size: 1.5rem;
            box-shadow: 0 4px 12px rgba(67, 97, 238, 0.3);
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
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
            z-index: 1001;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
        }

        .toast.show {
            opacity: 1;
            visibility: visible;
        }

        /* Price Comparison Modal */
        .price-modal {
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

        .price-modal.show {
            opacity: 1;
            visibility: visible;
        }

        .modal-content {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            max-width: 500px;
            width: 90%;
            max-height: 80vh;
            overflow-y: auto;
        }

        /* Service Details Tooltip */
        .tooltip {
            position: relative;
        }

        .tooltip-text {
            visibility: hidden;
            width: 200px;
            background: #333;
            color: white;
            text-align: center;
            border-radius: 6px;
            padding: 10px;
            position: absolute;
            z-index: 1;
            bottom: 125%;
            left: 50%;
            transform: translateX(-50%);
            opacity: 0;
            transition: opacity 0.3s;
        }

        .tooltip:hover .tooltip-text {
            visibility: visible;
            opacity: 1;
        }

        /* Quick Facts */
        .quick-facts {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 1.5rem;
            margin: 2rem 0;
        }

        .quick-facts h3 {
            color: #4361ee;
            margin-bottom: 1rem;
        }

        .facts-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
        }

        .fact-item {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .fact-item i {
            color: #f72585;
        }
    </style>
</head>
<body>

<header>
    <nav class="main-nav">
        <div class="logo">
            <a href="index.php">
                <img src="assets/logo.svg" alt="Mobile Repair" class="logo-img">
                <span>Mobile Repair</span>
            </a>
        </div>
        <ul class="nav-links">
            <li><a href="index.php#services">Services</a></li>
            <li><a href="index.php#brands">Brands</a></li>
            <li><a href="index.php#process">Process</a></li>
            <?php if(isset($_SESSION['user_type'])): ?>
                <?php if($_SESSION['user_type'] === 'admin'): ?>
                    <li><a href="admin/dashboard.php">Admin Panel</a></li>
                <?php else: ?>
                    <li><a href="user/dashboard.php">My Repairs</a></li>
                <?php endif; ?>
                <li><a href="logout.php">Logout</a></li>
            <?php else: ?>
                <li class="dropdown">
                    <a href="#" class="dropdown-toggle">Login</a>
                    <div class="dropdown-menu">
                        <a href="user/login.php">User Login</a>
                        <a href="admin/login.php">Admin Login</a>
                    </div>
                </li>
                <li><a href="user/register.php" class="register-btn">Register</a></li>
                <li><a href="index.php#booking" class="book-now">Book Now</a></li>
            <?php endif; ?>
        </ul>
    </nav>
</header>

<main>
    <section class="repair-options">
        <div class="container">
            <div class="selection-header">
                <h1>Select Repair Type</h1>
                <div class="breadcrumb">
                    <a href="index.php">Home</a> &gt; 
                    <a href="brand-selection.php">Repair</a> &gt; 
                    <a href="model-selection.php?brand=<?= $brand ?>"><?= $brandDisplayName ?></a> &gt; 
                    <span><?= $modelDisplayName ?></span>
                </div>
            </div>
            
            <!-- Device Info -->
            <div class="device-info">
                <div class="device-image">
                    <img src="<?= $modelImage ?>" alt="<?= $modelDisplayName ?>"
                         onerror="this.src='https://via.placeholder.com/300x400/4361ee/ffffff?text=<?= urlencode($modelDisplayName) ?>'">
                </div>
                <div class="device-details">
                    <h2><?= $brandDisplayName ?> <?= $modelDisplayName ?></h2>
                    <p>Select the type of repair service you need for your device.</p>
                    <div class="quick-facts">
                        <h3><i class="fas fa-info-circle"></i> Quick Facts</h3>
                        <div class="facts-grid">
                            <div class="fact-item">
                                <i class="fas fa-shield-alt"></i>
                                <span>90-day warranty on all repairs</span>
                            </div>
                            <div class="fact-item">
                                <i class="fas fa-clock"></i>
                                <span>Same-day service available</span>
                            </div>
                            <div class="fact-item">
                                <i class="fas fa-tools"></i>
                                <span>Genuine parts used</span>
                            </div>
                            <div class="fact-item">
                                <i class="fas fa-home"></i>
                                <span>Free pickup & delivery</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Repair Options Grid -->
            <div class="options-grid">
                <?php 
                $popularServices = ['screen', 'battery']; // Mark these as popular
                foreach ($repairOptions as $index => $option): 
                    $isPopular = in_array($option['id'], $popularServices);
                ?>
                    <div class="option-card <?= $isPopular ? 'popular' : '' ?>" 
                         data-service="<?= $option['id'] ?>"
                         data-price="<?= htmlspecialchars($option['price']) ?>">
                        <?php if($isPopular): ?>
                            <div class="popular-badge">Most Popular</div>
                        <?php endif; ?>
                        
                        <div class="option-icon">
                            <img src="<?= $option['image'] ?>" alt="<?= $option['name'] ?>"
                                 onerror="this.src='https://via.placeholder.com/80/4361ee/ffffff?text=<?= substr($option['name'], 0, 1) ?>'">
                        </div>
                        <div class="option-details">
                            <h3><?= $option['name'] ?></h3>
                            <p class="option-price"><?= $option['price'] ?></p>
                            <p class="option-desc">Professional repair with genuine parts and warranty.</p>
                            
                            <!-- Service Features -->
                            <div class="service-features">
                                <?php if($option['id'] === 'screen'): ?>
                                    <p><i class="fas fa-check-circle" style="color: #4CAF50;"></i> Original quality display</p>
                                    <p><i class="fas fa-check-circle" style="color: #4CAF50;"></i> Touch sensitivity retained</p>
                                <?php elseif($option['id'] === 'battery'): ?>
                                    <p><i class="fas fa-check-circle" style="color: #4CAF50;"></i> High-capacity battery</p>
                                    <p><i class="fas fa-check-circle" style="color: #4CAF50;"></i> Waterproof sealing</p>
                                <?php elseif($option['id'] === 'water'): ?>
                                    <p><i class="fas fa-check-circle" style="color: #4CAF50;"></i> Corrosion cleaning</p>
                                    <p><i class="fas fa-check-circle" style="color: #4CAF50;"></i> Component testing</p>
                                <?php elseif($option['id'] === 'software'): ?>
                                    <p><i class="fas fa-check-circle" style="color: #4CAF50;"></i> Data backup included</p>
                                    <p><i class="fas fa-check-circle" style="color: #4CAF50;"></i> Virus removal</p>
                                <?php endif; ?>
                            </div>
                        </div>
                        <a href="booking.php?brand=<?= $brand ?>&model=<?= $modelId ?>&service=<?= $option['id'] ?>" 
                           class="option-btn">
                           <i class="fas fa-calendar-check"></i> Book Now
                        </a>
                        
                        <!-- Quick View Button -->
                        <button class="quick-view-btn" onclick="showServiceDetails('<?= $option['id'] ?>')">
                            <i class="fas fa-eye"></i> Quick View
                        </button>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <!-- Contact Support -->
            <div class="contact-support">
                <p>
                    <i class="fas fa-question-circle" style="color: #4361ee; margin-right: 10px;"></i>
                    Need a different repair service or custom solution? 
                    <a href="#" onclick="openContactModal()">Contact our support team</a>
                </p>
                <div style="margin-top: 1rem; font-size: 0.9rem; color: #888;">
                    <p><i class="fas fa-phone"></i> Call us: 1800-123-4567</p>
                    <p><i class="fas fa-envelope"></i> Email: support@mobilerepair.com</p>
                </div>
            </div>
        </div>
    </section>
</main>

<!-- Contact Modal -->
<div id="contactModal" class="price-modal">
    <div class="modal-content">
        <h3><i class="fas fa-headset"></i> Contact Support</h3>
        <p>Tell us about your specific repair needs:</p>
        <textarea id="supportMessage" placeholder="Describe your issue..." rows="4" style="width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ddd; border-radius: 5px;"></textarea>
        <div style="display: flex; gap: 10px; margin-top: 20px;">
            <button onclick="submitSupportRequest()" style="background: #4361ee; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; flex: 1;">
                <i class="fas fa-paper-plane"></i> Send Message
            </button>
            <button onclick="closeContactModal()" style="background: #666; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; flex: 1;">
                <i class="fas fa-times"></i> Cancel
            </button>
        </div>
    </div>
</div>

<!-- Price Comparison Modal -->
<div id="priceModal" class="price-modal">
    <div class="modal-content">
        <h3>Price Comparison</h3>
        <div id="priceComparisonContent"></div>
        <button onclick="closePriceModal()" style="margin-top: 20px; padding: 10px 20px; background: #4361ee; color: white; border: none; border-radius: 5px; cursor: pointer;">
            Close
        </button>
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
    // Global variables
    let selectedService = '';
    let supportRequestActive = false;

    // Initialize when page loads
    document.addEventListener('DOMContentLoaded', function() {
        // Add animations to option cards
        const optionCards = document.querySelectorAll('.option-card');
        optionCards.forEach((card, index) => {
            card.style.animationDelay = `${index * 0.1}s`;
            card.classList.add('animate-in');
        });

        // Back to Top functionality
        const backToTop = document.getElementById('backToTop');
        window.addEventListener('scroll', function() {
            if (window.pageYOffset > 300) {
                backToTop.classList.add('visible');
            } else {
                backToTop.classList.remove('visible');
            }
        });

        backToTop.addEventListener('click', function(e) {
            e.preventDefault();
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });

        // Add click effects to buttons
        const buttons = document.querySelectorAll('.option-btn, .quick-view-btn');
        buttons.forEach(btn => {
            btn.addEventListener('mousedown', function() {
                this.style.transform = 'scale(0.95)';
            });
            btn.addEventListener('mouseup', function() {
                this.style.transform = '';
            });
            btn.addEventListener('mouseleave', function() {
                this.style.transform = '';
            });
        });

        // Price hover effect
        const prices = document.querySelectorAll('.option-price');
        prices.forEach(price => {
            price.addEventListener('mouseenter', function() {
                this.style.transform = 'scale(1.1)';
            });
            price.addEventListener('mouseleave', function() {
                this.style.transform = 'scale(1)';
            });
        });

        // Load device repair history if user is logged in
        <?php if(isset($_SESSION['user_id'])): ?>
            setTimeout(() => {
                showNotification(`Welcome back! You have repairs for ${getDeviceModelName()}`, 'info');
            }, 1000);
        <?php endif; ?>
    });

    // Service details modal
    function showServiceDetails(serviceId) {
        selectedService = serviceId;
        
        const services = {
            'screen': {
                title: 'Screen Replacement',
                details: 'Complete screen replacement with original quality display. Includes touch sensitivity calibration and waterproof sealing.',
                warranty: '180 days warranty',
                time: '1-2 hours',
                parts: 'Genuine/High-quality compatible'
            },
            'battery': {
                title: 'Battery Replacement',
                details: 'Replace your old battery with a new high-capacity battery. Improves battery life and performance.',
                warranty: '90 days warranty',
                time: '45-60 minutes',
                parts: 'High-capacity battery'
            },
            'water': {
                title: 'Water Damage Repair',
                details: 'Professional water damage treatment including corrosion cleaning, component testing, and drying.',
                warranty: '30 days warranty',
                time: '24-48 hours',
                parts: 'Cleaning solutions & seals'
            },
            'software': {
                title: 'Software Issues',
                details: 'Fix software problems including OS issues, app crashes, virus removal, and data recovery.',
                warranty: '15 days warranty',
                time: '1-3 hours',
                parts: 'Software tools only'
            }
        };

        const service = services[serviceId];
        if (!service) return;

        const content = `
            <h3>${service.title}</h3>
            <p><strong>Details:</strong> ${service.details}</p>
            <div style="margin-top: 15px; padding: 10px; background: #f8f9fa; border-radius: 5px;">
                <p><i class="fas fa-shield-alt"></i> <strong>Warranty:</strong> ${service.warranty}</p>
                <p><i class="fas fa-clock"></i> <strong>Repair Time:</strong> ${service.time}</p>
                <p><i class="fas fa-cogs"></i> <strong>Parts Used:</strong> ${service.parts}</p>
            </div>
            <div style="margin-top: 20px;">
                <button onclick="bookService('${serviceId}')" style="background: #f72585; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; width: 100%;">
                    <i class="fas fa-calendar-check"></i> Book This Service
                </button>
            </div>
        `;

        document.getElementById('priceComparisonContent').innerHTML = content;
        document.getElementById('priceModal').classList.add('show');
    }

    function closePriceModal() {
        document.getElementById('priceModal').classList.remove('show');
    }

    // Contact modal functions
    function openContactModal() {
        document.getElementById('contactModal').classList.add('show');
    }

    function closeContactModal() {
        document.getElementById('contactModal').classList.remove('show');
    }

    function submitSupportRequest() {
        const message = document.getElementById('supportMessage').value.trim();
        
        if (!message) {
            showNotification('Please describe your issue', 'error');
            return;
        }

        if (supportRequestActive) return;
        supportRequestActive = true;

        // Show loading state
        const submitBtn = document.querySelector('#contactModal button');
        const originalText = submitBtn.innerHTML;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Sending...';
        submitBtn.disabled = true;

        // Simulate API call
        setTimeout(() => {
            // In a real app, you would send this to your server
            console.log('Support request:', {
                device: '<?= $brandDisplayName . ' ' . $modelDisplayName ?>',
                message: message,
                timestamp: new Date().toISOString()
            });

            showNotification('Support request sent successfully! We\'ll contact you soon.', 'success');
            closeContactModal();
            document.getElementById('supportMessage').value = '';

            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
            supportRequestActive = false;
        }, 1500);
    }

    // Book service function
    function bookService(serviceId) {
        const serviceNames = {
            'screen': 'Screen Replacement',
            'battery': 'Battery Replacement',
            'water': 'Water Damage Repair',
            'software': 'Software Issues'
        };

        const serviceName = serviceNames[serviceId] || serviceId;
        
        // Redirect to booking page
        window.location.href = `booking.php?brand=<?= $brand ?>&model=<?= $modelId ?>&service=${serviceId}`;
    }

    // Show notification function
    function showNotification(message, type = 'info') {
        const toast = document.getElementById('notificationToast');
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
            <i class="fas ${icons[type]}" style="margin-right: 10px; color: ${colors[type]}"></i>
            ${message}
        `;
        toast.style.background = colors[type] + '20';
        toast.style.color = colors[type];
        toast.style.border = `1px solid ${colors[type]}`;

        toast.classList.add('show');
        
        setTimeout(() => {
            toast.classList.remove('show');
        }, 3000);
    }

    // Get device model name
    function getDeviceModelName() {
        return '<?= $brandDisplayName . ' ' . $modelDisplayName ?>';
    }

    // Price estimation
    function estimatePrice(service) {
        const basePrices = {
            'screen': { min: 1999, max: 15999 },
            'battery': { min: 999, max: 5999 },
            'water': { min: 1499, max: 7999 },
            'software': { min: 799, max: 2999 }
        };

        // Adjust based on brand (Apple/Samsung more expensive)
        const brandMultiplier = <?= in_array($brand, ['apple', 'samsung']) ? 1.2 : 1 ?>;
        
        const price = basePrices[service];
        if (!price) return 'Contact for quote';
        
        const min = Math.round(price.min * brandMultiplier);
        const max = Math.round(price.max * brandMultiplier);
        
        return `₹${min.toLocaleString()} - ₹${max.toLocaleString()}`;
    }

    // Share repair options
    function shareRepairOptions() {
        const device = getDeviceModelName();
        const url = window.location.href;
        const text = `Check out repair options for my ${device}: ${url}`;
        
        if (navigator.share) {
            navigator.share({
                title: `Repair Options for ${device}`,
                text: text,
                url: url
            });
        } else {
            // Fallback: Copy to clipboard
            navigator.clipboard.writeText(text).then(() => {
                showNotification('Link copied to clipboard!', 'success');
            });
        }
    }

    // Save repair preference
    function savePreference(serviceId) {
        const preferences = JSON.parse(localStorage.getItem('repairPreferences') || '{}');
        preferences['<?= $brand . '-' . $modelId ?>'] = {
            service: serviceId,
            timestamp: new Date().toISOString(),
            device: getDeviceModelName()
        };
        
        localStorage.setItem('repairPreferences', JSON.stringify(preferences));
        showNotification('Preference saved!', 'success');
    }

    // Quick booking shortcut
    document.addEventListener('keydown', function(e) {
        // Alt + 1-4 to quickly select services
        if (e.altKey && e.key >= '1' && e.key <= '4') {
            const index = parseInt(e.key) - 1;
            const cards = document.querySelectorAll('.option-card');
            if (cards[index]) {
                const serviceId = cards[index].dataset.service;
                bookService(serviceId);
            }
        }
    });

    // Add animation styles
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
            animation: fadeInUp 0.5s ease forwards;
            opacity: 0;
        }
        
        .quick-view-btn {
            background: transparent;
            color: #4361ee;
            border: 1px solid #4361ee;
            padding: 8px 15px;
            border-radius: 20px;
            cursor: pointer;
            margin-top: 10px;
            transition: all 0.3s ease;
            font-size: 0.9rem;
        }
        
        .quick-view-btn:hover {
            background: #4361ee;
            color: white;
        }
        
        .service-features {
            text-align: left;
            margin: 10px 0;
            font-size: 0.85rem;
        }
        
        .service-features p {
            margin: 5px 0;
            display: flex;
            align-items: center;
            gap: 5px;
        }
    `;
    document.head.appendChild(style);

    // Initialize animations
    setTimeout(() => {
        document.querySelectorAll('.animate-in').forEach(el => {
            el.style.opacity = '1';
        });
    }, 100);
</script>

</body>
</html>
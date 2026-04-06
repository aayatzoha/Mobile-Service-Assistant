<?php
session_start();
require_once '../includes/config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// ================= Fetch user's repair requests =================
$query = "SELECT * FROM repair_requests WHERE user_id = ?";
$params = [$_SESSION['user_id']];

if (!empty($_GET['status'])) {
    $query .= " AND status = ?";
    $params[] = $_GET['status'];
}

if (!empty($_GET['search'])) {
    $search = '%' . $_GET['search'] . '%';
    $query .= " AND (brand LIKE ? OR model LIKE ?)";
    $params[] = $search;
    $params[] = $search;
}

$query .= " ORDER BY created_at DESC";
$stmt = $conn->prepare($query);
$stmt->execute($params);
$repairs = $stmt->fetchAll(PDO::FETCH_ASSOC);

// ================= Fetch user profile =================
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

// ================= Repair statistics =================
$totalRepairs = count($repairs);
$completedRepairs = 0;
$pendingRepairs = 0;
$inProgressRepairs = 0;

foreach ($repairs as $repair) {
    if ($repair['status'] === 'completed') {
        $completedRepairs++;
    } elseif ($repair['status'] === 'pending') {
        $pendingRepairs++;
    } elseif ($repair['status'] === 'in_progress') {
        $inProgressRepairs++;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Dashboard - Mobile Repair Services</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Dashboard CSS */
        :root {
            --primary: #4361ee;
            --primary-dark: #3a56d4;
            --secondary: #7209b7;
            --success: #4CAF50;
            --warning: #FF9800;
            --danger: #f44336;
            --info: #2196F3;
            --light: #f8f9fa;
            --dark: #212529;
            --gray: #6c757d;
            --border: #dee2e6;
            --shadow: 0 4px 6px rgba(0,0,0,0.1);
            --shadow-lg: 0 10px 15px rgba(0,0,0,0.1);
            --radius: 10px;
            --transition: all 0.3s ease;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            color: var(--dark);
            padding: 0;
        }

        .user-dashboard {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0;
        }

        /* Header */
        .dashboard-header {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            padding: 1rem 2rem;
            box-shadow: var(--shadow);
            border-radius: 0 0 var(--radius) var(--radius);
        }

        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }

        .header-content h1 {
            font-size: 1.8rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .dashboard-header nav {
            display: flex;
            gap: 1rem;
        }

        .dashboard-header nav a {
            color: white;
            text-decoration: none;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            transition: var(--transition);
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .dashboard-header nav a:hover {
            background: rgba(255,255,255,0.2);
        }

        .welcome-message {
            font-size: 0.9rem;
            opacity: 0.9;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        /* Stats */
        .stats-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            padding: 2rem;
            margin-top: 1rem;
        }

        .stat-card {
            background: white;
            padding: 1.5rem;
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            text-align: center;
            transition: var(--transition);
            border-top: 4px solid var(--primary);
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-lg);
        }

        .stat-icon {
            font-size: 2rem;
            margin-bottom: 1rem;
            color: var(--primary);
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: bold;
            margin: 0.5rem 0;
            color: var(--dark);
        }

        /* Dashboard Layout */
        .dashboard-content {
            padding: 2rem;
        }

        .dashboard-grid {
            display: grid;
            grid-template-columns: 1fr 2fr;
            gap: 2rem;
            margin-top: 1rem;
        }

        @media (max-width: 1024px) {
            .dashboard-grid {
                grid-template-columns: 1fr;
            }
        }

        /* Profile Card */
        .user-info {
            margin-bottom: 2rem;
        }

        .profile-card {
            background: white;
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            padding: 2rem;
        }

        .profile-header {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
        }

        .profile-avatar {
            position: relative;
            width: 120px;
            height: 120px;
            margin-bottom: 1.5rem;
        }

        .profile-avatar img {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid var(--primary);
        }

        .profile-info h2 {
            margin: 0 0 0.5rem 0;
            color: var(--dark);
        }

        .member-since {
            color: var(--gray);
            font-size: 0.9rem;
            margin-bottom: 1.5rem;
        }

        .contact-info {
            text-align: left;
            margin-bottom: 1.5rem;
        }

        .contact-info p {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin: 0.5rem 0;
            color: var(--dark);
        }

        .contact-info i {
            color: var(--primary);
            width: 20px;
        }

        .btn-edit {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            background: var(--primary);
            color: white;
            padding: 0.75rem 1.5rem;
            border-radius: 25px;
            text-decoration: none;
            border: none;
            cursor: pointer;
            transition: var(--transition);
            font-weight: 500;
            margin-top: 1rem;
        }

        .btn-edit:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
        }

        /* Repair History */
        .repair-history {
            background: white;
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            padding: 2rem;
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }

        .section-header h2 {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: var(--dark);
        }

        .btn-primary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            background: var(--primary);
            color: white;
            padding: 0.75rem 1.5rem;
            border-radius: 25px;
            text-decoration: none;
            border: none;
            cursor: pointer;
            transition: var(--transition);
            font-weight: 500;
        }

        .btn-primary:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
        }

        /* Filters */
        .filter-controls {
            background: var(--light);
            padding: 1.5rem;
            border-radius: var(--radius);
            margin-bottom: 2rem;
        }

        .filter-form {
            display: grid;
            grid-template-columns: 1fr 2fr auto auto;
            gap: 1rem;
            align-items: center;
        }

        @media (max-width: 768px) {
            .filter-form {
                grid-template-columns: 1fr;
            }
        }

        .filter-group {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            background: white;
            padding: 0.5rem 1rem;
            border-radius: 25px;
            border: 1px solid var(--border);
        }

        .filter-group i {
            color: var(--gray);
        }

        select, .filter-group input[type="text"] {
            border: none;
            background: transparent;
            padding: 0.5rem;
            width: 100%;
            outline: none;
            font-size: 0.9rem;
        }

        .filter-buttons {
            display: flex;
            gap: 0.5rem;
        }

        .btn-filter {
            background: var(--primary);
            color: white;
            border: none;
            padding: 0.5rem 1.5rem;
            border-radius: 25px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            transition: var(--transition);
        }

        .btn-filter:hover {
            background: var(--primary-dark);
        }

        .btn-reset {
            background: var(--gray);
            color: white;
            text-decoration: none;
            padding: 0.5rem 1.5rem;
            border-radius: 25px;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            transition: var(--transition);
        }

        .btn-reset:hover {
            background: #5a6268;
            color: white;
        }

        /* Repair Grid */
        .repair-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .repair-card {
            background: white;
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            padding: 1.5rem;
            border-left: 4px solid var(--primary);
            transition: var(--transition);
        }

        .repair-card:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-lg);
        }

        .repair-card.pending { border-left-color: var(--warning); }
        .repair-card.in_progress { border-left-color: var(--info); }
        .repair-card.completed { border-left-color: var(--success); }
        .repair-card.cancelled { border-left-color: var(--danger); }

        .repair-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
            padding-bottom: 0.5rem;
            border-bottom: 1px solid var(--border);
        }

        .repair-id {
            font-weight: bold;
            color: var(--gray);
        }

        .repair-status {
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 0.25rem;
        }

        .repair-status.pending {
            background: #fff3e0;
            color: var(--warning);
        }

        .repair-status.in_progress {
            background: #e3f2fd;
            color: var(--info);
        }

        .repair-status.completed {
            background: #e8f5e8;
            color: var(--success);
        }

        .repair-status.cancelled {
            background: #ffebee;
            color: var(--danger);
        }

        .repair-details h3 {
            margin: 0 0 0.5rem 0;
            color: var(--dark);
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .repair-issue {
            color: var(--gray);
            margin-bottom: 1rem;
            line-height: 1.4;
        }

        .repair-meta {
            display: flex;
            justify-content: space-between;
            font-size: 0.85rem;
            color: var(--gray);
        }

        .repair-cost {
            color: var(--primary);
            font-weight: 500;
        }

        .repair-actions {
            display: flex;
            gap: 0.5rem;
            margin-top: 1rem;
            padding-top: 1rem;
            border-top: 1px solid var(--border);
        }

        .btn-view {
            flex: 1;
            background: var(--primary);
            color: white;
            text-decoration: none;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            text-align: center;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            transition: var(--transition);
        }

        .btn-view:hover {
            background: var(--primary-dark);
            color: white;
        }

        .btn-cancel {
            background: transparent;
            color: var(--danger);
            border: 1px solid var(--danger);
            padding: 0.5rem 1rem;
            border-radius: 20px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            transition: var(--transition);
        }

        .btn-cancel:hover {
            background: var(--danger);
            color: white;
        }

        /* No Repairs */
        .no-repairs {
            grid-column: 1 / -1;
            text-align: center;
            padding: 3rem;
            color: var(--gray);
        }

        .no-repairs i {
            font-size: 3rem;
            color: var(--border);
            margin-bottom: 1rem;
        }

        .no-repairs h3 {
            color: var(--gray);
            margin-bottom: 0.5rem;
        }

        /* Summary */
        .repair-summary {
            background: var(--light);
            padding: 1rem;
            border-radius: var(--radius);
            text-align: center;
            color: var(--gray);
        }

        /* Footer */
        .dashboard-footer {
            text-align: center;
            padding: 1.5rem;
            color: var(--gray);
            border-top: 1px solid var(--border);
            background: white;
            margin-top: 2rem;
            border-radius: var(--radius) var(--radius) 0 0;
        }

        .footer-links {
            display: flex;
            justify-content: center;
            gap: 2rem;
            margin-top: 0.5rem;
        }

        .footer-links a {
            color: var(--gray);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.25rem;
        }

        .footer-links a:hover {
            color: var(--primary);
        }

        /* Modal */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 1000;
            align-items: center;
            justify-content: center;
        }

        .modal.show {
            display: flex;
        }

        .modal-content {
            background: white;
            border-radius: var(--radius);
            width: 90%;
            max-width: 500px;
            box-shadow: var(--shadow-lg);
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1.5rem;
            border-bottom: 1px solid var(--border);
        }

        .modal-close {
            font-size: 1.5rem;
            cursor: pointer;
            color: var(--gray);
        }

        .modal-body {
            padding: 1.5rem;
        }

        .modal-warning {
            color: var(--danger);
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-top: 1rem;
            padding: 0.75rem;
            background: #ffebee;
            border-radius: 5px;
        }

        .modal-footer {
            display: flex;
            justify-content: flex-end;
            gap: 1rem;
            padding: 1.5rem;
            border-top: 1px solid var(--border);
        }

        .btn-secondary {
            background: var(--gray);
            color: white;
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 25px;
            cursor: pointer;
            transition: var(--transition);
        }

        .btn-secondary:hover {
            background: #5a6268;
        }

        .btn-danger {
            background: var(--danger);
            color: white;
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 25px;
            cursor: pointer;
            transition: var(--transition);
        }

        .btn-danger:hover {
            background: #d32f2f;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .dashboard-header {
                padding: 1rem;
            }
            
            .header-content {
                flex-direction: column;
                gap: 1rem;
                text-align: center;
            }
            
            .stats-container {
                grid-template-columns: repeat(2, 1fr);
                padding: 1rem;
                gap: 1rem;
            }
            
            .dashboard-content {
                padding: 1rem;
            }
            
            .repair-grid {
                grid-template-columns: 1fr;
            }
            
            .section-header {
                flex-direction: column;
                gap: 1rem;
                text-align: center;
            }
        }

        /* Print Styles */
        @media print {
            .dashboard-header nav,
            .filter-controls,
            .repair-actions,
            .dashboard-footer,
            .btn-primary,
            .btn-edit {
                display: none !important;
            }
        }
    </style>
</head>
<body>

<div class="user-dashboard">
    <header class="dashboard-header">
        <div class="header-content">
            <h1><i class="fas fa-tachometer-alt"></i> My Dashboard</h1>
            <nav>
                <a href="../index.php"><i class="fas fa-home"></i> Home</a>
                <a href="profile.php"><i class="fas fa-user"></i> My Profile</a>
                <a href="../logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </nav>
        </div>
        <div class="welcome-message">
            <i class="far fa-calendar-alt"></i>
            <span id="currentDateTime"></span>
        </div>
    </header>

    <main class="dashboard-content">
        <!-- Stats Section -->
        <div class="stats-container">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-tools"></i>
                </div>
                <h3>Total Repairs</h3>
                <p class="stat-number" id="totalRepairs"><?= $totalRepairs ?></p>
            </div>
            <div class="stat-card">
                <div class="stat-icon" style="color: #4CAF50;">
                    <i class="fas fa-check-circle"></i>
                </div>
                <h3>Completed</h3>
                <p class="stat-number" id="completedRepairs"><?= $completedRepairs ?></p>
            </div>
            <div class="stat-card">
                <div class="stat-icon" style="color: #2196F3;">
                    <i class="fas fa-spinner"></i>
                </div>
                <h3>In Progress</h3>
                <p class="stat-number" id="inProgressRepairs"><?= $inProgressRepairs ?></p>
            </div>
            <div class="stat-card">
                <div class="stat-icon" style="color: #FF9800;">
                    <i class="fas fa-clock"></i>
                </div>
                <h3>Pending</h3>
                <p class="stat-number" id="pendingRepairs"><?= $pendingRepairs ?></p>
            </div>
        </div>

        <div class="dashboard-grid">
            <!-- User Profile -->
            <section class="user-info">
                <div class="profile-card">
                    <div class="profile-header">
                        <div class="profile-avatar">
                            <img src="../assets/avatars/<?= htmlspecialchars($user['avatar'] ?? 'default.jpg') ?>"
                                 alt="<?= htmlspecialchars($user['name']) ?>"
                                 onerror="this.src='https://ui-avatars.com/api/?name=<?= urlencode($user['name']) ?>&background=4361ee&color=fff&size=120'">
                        </div>
                        
                        <div class="profile-info">
                            <h2><?= htmlspecialchars($user['name']) ?></h2>
                            <p class="member-since">
                                <i class="far fa-calendar"></i>
                                Member since <?= date('F Y', strtotime($user['created_at'] ?? 'now')) ?>
                            </p>
                            
                            <div class="contact-info">
                                <p><i class="fas fa-envelope"></i> <?= htmlspecialchars($user['email']) ?></p>
                                <?php if (!empty($user['phone'])): ?>
                                    <p><i class="fas fa-phone"></i> <?= htmlspecialchars($user['phone']) ?></p>
                                <?php endif; ?>
                                
                                <?php if (!empty($user['address_line'])): ?>
                                    <p><i class="fas fa-map-marker-alt"></i>
                                        <?= htmlspecialchars($user['address_line']) ?>,
                                        <?= htmlspecialchars($user['city']) ?>,
                                        <?= htmlspecialchars($user['state']) ?> -
                                        <?= htmlspecialchars($user['postal_code']) ?>
                                    </p>
                                <?php else: ?>
                                    <p><i class="fas fa-map-marker-alt"></i> Address not added</p>
                                <?php endif; ?>
                            </div>
                            
                            <a href="profile.php" class="btn-edit">
                                <i class="fas fa-edit"></i> Edit Profile
                            </a>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Repair History -->
            <section class="repair-history">
                <div class="section-header">
                    <h2><i class="fas fa-history"></i> My Repair Requests</h2>
                    <a href="../index.php#booking" class="btn-primary">
                        <i class="fas fa-plus"></i> New Repair Request
                    </a>
                </div>

                <!-- Filters -->
                <div class="filter-controls">
                    <form method="GET" class="filter-form" id="filterForm">
                        <div class="filter-group">
                            <i class="fas fa-filter"></i>
                            <select name="status" id="statusFilter">
                                <option value="">All Statuses</option>
                                <?php
                                $statuses = ['pending', 'approved', 'in_progress', 'completed', 'cancelled'];
                                foreach ($statuses as $status):
                                ?>
                                    <option value="<?= $status ?>"
                                        <?= (isset($_GET['status']) && $_GET['status'] === $status) ? 'selected' : '' ?>>
                                        <?= ucfirst(str_replace('_', ' ', $status)) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="filter-group">
                            <i class="fas fa-search"></i>
                            <input type="text" name="search" id="searchInput"
                                   placeholder="Search by brand or model"
                                   value="<?= htmlspecialchars($_GET['search'] ?? '') ?>">
                        </div>
                        
                        <div class="filter-buttons">
                            <button type="submit" class="btn-filter">
                                <i class="fas fa-filter"></i> Filter
                            </button>
                            <a href="dashboard.php" class="btn-reset">
                                <i class="fas fa-redo"></i> Reset
                            </a>
                        </div>
                    </form>
                </div>

                <!-- Repair Cards -->
                <div class="repair-grid" id="repairGrid">
                    <?php if (empty($repairs)): ?>
                        <div class="no-repairs">
                            <i class="fas fa-tools"></i>
                            <h3>No repair requests found</h3>
                            <p>You haven't submitted any repair requests yet.</p>
                            <a href="../index.php#booking" class="btn-primary">
                                <i class="fas fa-plus"></i> Book Your First Repair
                            </a>
                        </div>
                    <?php else: ?>
                        <?php foreach ($repairs as $repair): ?>
                            <div class="repair-card <?= $repair['status'] ?>" 
                                 data-id="<?= $repair['id'] ?>"
                                 data-status="<?= $repair['status'] ?>">
                                <div class="repair-header">
                                    <span class="repair-id">#<?= $repair['id'] ?></span>
                                    <span class="repair-status <?= $repair['status'] ?>">
                                        <i class="fas 
                                            <?php 
                                            switch($repair['status']) {
                                                case 'completed': echo 'fa-check-circle'; break;
                                                case 'in_progress': echo 'fa-spinner'; break;
                                                case 'pending': echo 'fa-clock'; break;
                                                case 'approved': echo 'fa-thumbs-up'; break;
                                                case 'cancelled': echo 'fa-times-circle'; break;
                                                default: echo 'fa-question-circle';
                                            }
                                            ?>
                                        "></i>
                                        <?= ucfirst(str_replace('_', ' ', $repair['status'])) ?>
                                    </span>
                                </div>

                                <div class="repair-details">
                                    <h3>
                                        <i class="fas fa-mobile-alt"></i>
                                        <?= htmlspecialchars($repair['brand']) ?> 
                                        <?= htmlspecialchars($repair['model']) ?>
                                    </h3>
                                    <p class="repair-issue">
                                        <strong>Issue:</strong> 
                                        <?= htmlspecialchars($repair['issue']) ?>
                                    </p>
                                    
                                    <div class="repair-meta">
                                        <p class="repair-date">
                                            <i class="far fa-calendar"></i>
                                            <?= date('M d, Y', strtotime($repair['created_at'])) ?>
                                        </p>
                                        <?php if (!empty($repair['estimated_cost'])): ?>
                                            <p class="repair-cost">
                                                <i class="fas fa-tag"></i>
                                                $<?= number_format($repair['estimated_cost'], 2) ?>
                                            </p>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <div class="repair-actions">
                                    <a href="view_repair.php?id=<?= $repair['id'] ?>" class="btn-view">
                                        <i class="fas fa-eye"></i> View Details
                                    </a>
                                    <?php if ($repair['status'] === 'pending' || $repair['status'] === 'approved'): ?>
                                        <button class="btn-cancel" onclick="showCancelModal(<?= $repair['id'] ?>, '<?= htmlspecialchars($repair['brand']) ?> <?= htmlspecialchars($repair['model']) ?>')">
                                            <i class="fas fa-times"></i> Cancel
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
                
                <!-- Repair Summary -->
                <?php if (!empty($repairs)): ?>
                <div class="repair-summary">
                    <p>
                        Showing <strong><?= count($repairs) ?></strong> repair request(s) 
                        <?php if (!empty($_GET['status'])): ?>
                            with status: <span class="repair-status <?= $_GET['status'] ?>">
                                <?= ucfirst(str_replace('_', ' ', $_GET['status'])) ?>
                            </span>
                        <?php endif; ?>
                    </p>
                </div>
                <?php endif; ?>
            </section>
        </div>
    </main>
    
    <footer class="dashboard-footer">
        <p>Mobile Repair Services Dashboard &copy; <?= date('Y') ?></p>
        <p class="footer-links">
            <a href="#"><i class="fas fa-question-circle"></i> Help</a>
            <a href="#"><i class="fas fa-shield-alt"></i> Privacy</a>
            <a href="#"><i class="fas fa-file-contract"></i> Terms</a>
        </p>
    </footer>
</div>

<!-- Cancel Modal -->
<div id="cancelModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Cancel Repair Request</h3>
            <span class="modal-close" onclick="closeModal()">&times;</span>
        </div>
        <div class="modal-body">
            <p>Are you sure you want to cancel the repair request for:</p>
            <p id="modalDeviceName" style="font-weight: bold; margin: 1rem 0;"></p>
            <div class="modal-warning">
                <i class="fas fa-exclamation-triangle"></i>
                <span>This action cannot be undone.</span>
            </div>
        </div>
        <div class="modal-footer">
            <button class="btn-secondary" onclick="closeModal()">No, Keep It</button>
            <button id="confirmCancel" class="btn-danger">Yes, Cancel Request</button>
        </div>
    </div>
</div>

<script>
    // Global variables
    let currentRepairId = null;
    let currentRepairDevice = '';
    
    // Update date and time
    function updateDateTime() {
        const now = new Date();
        const options = { 
            weekday: 'long', 
            year: 'numeric', 
            month: 'long', 
            day: 'numeric',
            hour: '2-digit',
            minute: '2-digit'
        };
        const dateTimeStr = now.toLocaleDateString('en-US', options);
        document.getElementById('currentDateTime').textContent = dateTimeStr;
    }
    
    // Animate stats counter
    function animateCounter(element, target) {
        const duration = 1000;
        const frameRate = 60;
        const totalFrames = duration / (1000 / frameRate);
        const increment = target / totalFrames;
        let current = 0;
        
        const timer = setInterval(() => {
            current += increment;
            if (current >= target) {
                element.textContent = target;
                clearInterval(timer);
            } else {
                element.textContent = Math.floor(current);
            }
        }, 1000 / frameRate);
    }
    
    // Show cancel modal
    function showCancelModal(repairId, deviceName) {
        currentRepairId = repairId;
        currentRepairDevice = deviceName;
        
        const modal = document.getElementById('cancelModal');
        document.getElementById('modalDeviceName').textContent = deviceName;
        modal.classList.add('show');
        
        // Add event listener for confirm button
        document.getElementById('confirmCancel').onclick = confirmCancel;
    }
    
    // Close modal
    function closeModal() {
        document.getElementById('cancelModal').classList.remove('show');
        currentRepairId = null;
        currentRepairDevice = '';
    }
    
    // Confirm cancel repair
    function confirmCancel() {
        if (!currentRepairId) return;
        
        // Show loading state
        const confirmBtn = document.getElementById('confirmCancel');
        const originalText = confirmBtn.innerHTML;
        confirmBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Cancelling...';
        confirmBtn.disabled = true;
        
        // Send AJAX request to cancel repair
        fetch('cancel_repair.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `repair_id=${currentRepairId}`
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Update UI
                const repairCard = document.querySelector(`[data-id="${currentRepairId}"]`);
                if (repairCard) {
                    repairCard.dataset.status = 'cancelled';
                    repairCard.className = repairCard.className.replace(/\b\w+\b/g, '').trim() + ' cancelled';
                    
                    // Update status badge
                    const statusBadge = repairCard.querySelector('.repair-status');
                    statusBadge.className = 'repair-status cancelled';
                    statusBadge.innerHTML = '<i class="fas fa-times-circle"></i> Cancelled';
                    
                    // Remove cancel button
                    const cancelBtn = repairCard.querySelector('.btn-cancel');
                    if (cancelBtn) cancelBtn.remove();
                    
                    // Update stats
                    updateStats();
                }
                
                // Show success message
                showNotification('Repair request cancelled successfully!', 'success');
            } else {
                showNotification(data.message || 'Failed to cancel repair request', 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('Network error occurred', 'error');
        })
        .finally(() => {
            closeModal();
            confirmBtn.innerHTML = originalText;
            confirmBtn.disabled = false;
        });
    }
    
    // Update statistics after cancellation
    function updateStats() {
        const repairCards = document.querySelectorAll('.repair-card');
        let completed = 0, pending = 0, inProgress = 0;
        
        repairCards.forEach(card => {
            const status = card.dataset.status;
            if (status === 'completed') completed++;
            else if (status === 'pending') pending++;
            else if (status === 'in_progress') inProgress++;
        });
        
        // Update the stats display
        document.getElementById('completedRepairs').textContent = completed;
        document.getElementById('pendingRepairs').textContent = pending;
        document.getElementById('inProgressRepairs').textContent = inProgress;
        document.getElementById('totalRepairs').textContent = repairCards.length;
    }
    
    // Show notification
    function showNotification(message, type) {
        // Remove existing notification
        const existingNotification = document.querySelector('.notification');
        if (existingNotification) existingNotification.remove();
        
        // Create new notification
        const notification = document.createElement('div');
        notification.className = `notification ${type}`;
        notification.innerHTML = `
            <i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'}"></i>
            <span>${message}</span>
            <button onclick="this.parentElement.remove()">&times;</button>
        `;
        
        // Add styles for notification
        const style = document.createElement('style');
        style.textContent = `
            .notification {
                position: fixed;
                top: 20px;
                right: 20px;
                padding: 1rem 1.5rem;
                border-radius: 5px;
                background: white;
                box-shadow: 0 4px 12px rgba(0,0,0,0.15);
                display: flex;
                align-items: center;
                gap: 0.75rem;
                z-index: 1001;
                animation: slideIn 0.3s ease;
                border-left: 4px solid #4361ee;
            }
            .notification.success { border-left-color: #4CAF50; }
            .notification.error { border-left-color: #f44336; }
            .notification button {
                background: none;
                border: none;
                font-size: 1.2rem;
                cursor: pointer;
                color: #666;
            }
            @keyframes slideIn {
                from { transform: translateX(100%); opacity: 0; }
                to { transform: translateX(0); opacity: 1; }
            }
        `;
        document.head.appendChild(style);
        
        document.body.appendChild(notification);
        
        // Auto remove after 5 seconds
        setTimeout(() => {
            if (notification.parentElement) {
                notification.remove();
            }
        }, 5000);
    }
    
    // Filter form auto-submit
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize date/time
        updateDateTime();
        setInterval(updateDateTime, 60000);
        
        // Animate stats on page load
        setTimeout(() => {
            const stats = ['totalRepairs', 'completedRepairs', 'pendingRepairs', 'inProgressRepairs'];
            stats.forEach(statId => {
                const element = document.getElementById(statId);
                if (element) {
                    const target = parseInt(element.textContent);
                    animateCounter(element, target);
                }
            });
        }, 500);
        
        // Auto-submit status filter
        const statusFilter = document.getElementById('statusFilter');
        if (statusFilter) {
            statusFilter.addEventListener('change', function() {
                document.getElementById('filterForm').submit();
            });
        }
        
        // Debounced search
        const searchInput = document.getElementById('searchInput');
        if (searchInput) {
            let searchTimeout;
            searchInput.addEventListener('input', function() {
                clearTimeout(searchTimeout);
                searchTimeout = setTimeout(() => {
                    document.getElementById('filterForm').submit();
                }, 500);
            });
        }
        
        // Close modal on ESC key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') closeModal();
        });
        
        // Close modal on outside click
        document.getElementById('cancelModal').addEventListener('click', function(e) {
            if (e.target === this) closeModal();
        });
        
        // Add hover effects to repair cards
        const repairCards = document.querySelectorAll('.repair-card');
        repairCards.forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-3px)';
            });
            card.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
            });
        });
        
        // Add click effect to buttons
        const buttons = document.querySelectorAll('.btn-primary, .btn-edit, .btn-view, .btn-filter, .btn-reset');
        buttons.forEach(btn => {
            btn.addEventListener('mousedown', function() {
                this.style.transform = 'scale(0.98)';
            });
            btn.addEventListener('mouseup', function() {
                this.style.transform = '';
            });
            btn.addEventListener('mouseleave', function() {
                this.style.transform = '';
            });
        });
    });
    
    // Handle offline/online status
    window.addEventListener('online', function() {
        showNotification('You are back online!', 'success');
    });
    
    window.addEventListener('offline', function() {
        showNotification('You are offline. Some features may not work.', 'error');
    });
</script>

</body>
</html>
<?php
session_start();
require_once '../includes/config.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// Handle repair status updates
if (isset($_POST['update_status'])) {
    $repair_id = $_POST['repair_id'];
    $status = $_POST['status'];
    $stmt = $conn->prepare("UPDATE repair_requests SET status = ?, updated_at = NOW() WHERE id = ?");
    $stmt->execute([$status, $repair_id]);
    
    // Add note about status change
    $note = "Status changed to: " . $status;
    $noteStmt = $conn->prepare("INSERT INTO repair_notes (repair_id, note) VALUES (?, ?)");
    $noteStmt->execute([$repair_id, $note]);
}

// Handle filtering
$whereClauses = [];
$params = [];
$paramTypes = [];

if (isset($_GET['search']) && !empty($_GET['search'])) {
    $search = "%" . $_GET['search'] . "%";
    $whereClauses[] = "(u.name LIKE ? OR u.email LIKE ? OR u.phone LIKE ? OR r.brand LIKE ? OR r.model LIKE ? OR r.issue LIKE ?)";
    for ($i = 0; $i < 6; $i++) {
        $params[] = $search;
        $paramTypes[] = PDO::PARAM_STR;
    }
}

if (isset($_GET['status']) && !empty($_GET['status'])) {
    $whereClauses[] = "r.status = ?";
    $params[] = $_GET['status'];
    $paramTypes[] = PDO::PARAM_STR;
}

if (isset($_GET['date_from']) && !empty($_GET['date_from'])) {
    $whereClauses[] = "DATE(r.created_at) >= ?";
    $params[] = $_GET['date_from'];
    $paramTypes[] = PDO::PARAM_STR;
}

if (isset($_GET['date_to']) && !empty($_GET['date_to'])) {
    $whereClauses[] = "DATE(r.created_at) <= ?";
    $params[] = $_GET['date_to'];
    $paramTypes[] = PDO::PARAM_STR;
}

// Build query
$query = "SELECT r.*, u.name as user_name, u.email as user_email, u.phone as user_phone, 
                 u.avatar as user_avatar, u.city as user_city
          FROM repair_requests r 
          LEFT JOIN users u ON r.user_id = u.id";

if (!empty($whereClauses)) {
    $query .= " WHERE " . implode(" AND ", $whereClauses);
}

$query .= " ORDER BY r.created_at DESC LIMIT 100";

// Prepare and execute query
$stmt = $conn->prepare($query);

if (!empty($params)) {
    for ($i = 0; $i < count($params); $i++) {
        $stmt->bindValue($i + 1, $params[$i], $paramTypes[$i]);
    }
}

$stmt->execute();
$repairs = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Add statistics queries
$totalRepairs = $conn->query("SELECT COUNT(*) FROM repair_requests")->fetchColumn();
$pendingRepairs = $conn->query("SELECT COUNT(*) FROM repair_requests WHERE status = 'pending'")->fetchColumn();
$completedRepairs = $conn->query("SELECT COUNT(*) FROM repair_requests WHERE status = 'completed'")->fetchColumn();
$inProgressRepairs = $conn->query("SELECT COUNT(*) FROM repair_requests WHERE status = 'in_progress'")->fetchColumn();
$approvedRepairs = $conn->query("SELECT COUNT(*) FROM repair_requests WHERE status = 'approved'")->fetchColumn();
$cancelledRepairs = $conn->query("SELECT COUNT(*) FROM repair_requests WHERE status = 'cancelled'")->fetchColumn();

// Get today's repairs
$todayRepairs = $conn->query("SELECT COUNT(*) FROM repair_requests WHERE DATE(created_at) = CURDATE()")->fetchColumn();

// Get revenue statistics
$totalRevenue = $conn->query("SELECT COALESCE(SUM(actual_cost), 0) FROM repair_requests WHERE status = 'completed'")->fetchColumn();
$estimatedRevenue = $conn->query("SELECT COALESCE(SUM(estimated_cost), 0) FROM repair_requests WHERE status NOT IN ('cancelled')")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Mobile Repair Services</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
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
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, sans-serif;
            background: #f5f7fa;
            color: var(--dark);
            line-height: 1.6;
        }

        .admin-dashboard {
            min-height: 100vh;
        }

        .dashboard-header {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            padding: 1.5rem 2rem;
            box-shadow: var(--shadow);
        }

        .dashboard-header h1 {
            font-size: 2rem;
            margin-bottom: 1.5rem;
            font-weight: 600;
        }

        .dashboard-header nav {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
            align-items: center;
        }

        .dashboard-header nav a {
            color: rgba(255, 255, 255, 0.9);
            text-decoration: none;
            padding: 0.5rem 1rem;
            border-radius: 6px;
            transition: var(--transition);
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .dashboard-header nav a:hover,
        .dashboard-header nav a.active {
            background: rgba(255, 255, 255, 0.1);
            color: white;
        }

        .whatsapp-admin {
            background: #25D366 !important;
            color: white !important;
        }

        .whatsapp-admin:hover {
            background: #1DA851 !important;
        }

        .dashboard-content {
            padding: 2rem;
            max-width: 1600px;
            margin: 0 auto;
        }

        .dashboard-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 1.5rem;
            margin-bottom: 3rem;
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

        .stat-card h3 {
            font-size: 0.9rem;
            color: var(--gray);
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 0.5rem;
        }

        .stat-number {
            font-size: 2.2rem;
            font-weight: 700;
            color: var(--dark);
        }

        .stat-icon {
            font-size: 2.5rem;
            margin-bottom: 1rem;
            opacity: 0.8;
        }

        .revenue-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1.5rem;
            margin-bottom: 3rem;
        }

        .revenue-card {
            background: white;
            padding: 1.5rem;
            border-radius: var(--radius);
            box-shadow: var(--shadow);
        }

        .revenue-card h3 {
            color: var(--dark);
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .revenue-amount {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--success);
        }

        .table-controls {
            background: white;
            padding: 1.5rem;
            border-radius: var(--radius) var(--radius) 0 0;
            box-shadow: var(--shadow);
            margin-bottom: 1px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .table-controls h2 {
            color: var(--dark);
            font-size: 1.5rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .filters {
            display: flex;
            gap: 1rem;
            align-items: center;
            flex-wrap: wrap;
        }

        .filter-form {
            display: flex;
            gap: 1rem;
            align-items: center;
            flex-wrap: wrap;
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        .form-group label {
            font-size: 0.8rem;
            color: var(--gray);
            margin-bottom: 0.25rem;
        }

        .form-group input,
        .form-group select {
            padding: 0.75rem 1rem;
            border: 1px solid var(--border);
            border-radius: var(--radius);
            font-size: 0.9rem;
            min-width: 180px;
            background: white;
            color: var(--dark);
        }

        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .btn {
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: var(--radius);
            font-size: 0.9rem;
            font-weight: 500;
            cursor: pointer;
            transition: var(--transition);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-primary {
            background: var(--primary);
            color: white;
        }

        .btn-primary:hover {
            background: var(--primary-dark);
            transform: translateY(-1px);
        }

        .btn-secondary {
            background: var(--gray);
            color: white;
        }

        .btn-secondary:hover {
            background: #5a6268;
        }

        .btn-success {
            background: var(--success);
            color: white;
        }

        .btn-view {
            background: var(--info);
            color: white;
            padding: 0.5rem 1rem;
            font-size: 0.85rem;
        }

        .btn-view:hover {
            background: #3182ce;
            transform: translateY(-1px);
        }

        .btn-export {
            background: var(--success);
            color: white;
        }

        .btn-export:hover {
            background: #38a169;
            transform: translateY(-1px);
        }

        .export-controls {
            display: flex;
            justify-content: flex-end;
            margin-bottom: 1rem;
            gap: 1rem;
        }

        .table-container {
            background: white;
            border-radius: 0 0 var(--radius) var(--radius);
            box-shadow: var(--shadow);
            overflow: hidden;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 1200px;
        }

        thead {
            background: var(--light);
        }

        th {
            padding: 1rem;
            text-align: left;
            font-weight: 600;
            color: var(--dark);
            border-bottom: 2px solid var(--border);
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        td {
            padding: 1rem;
            border-bottom: 1px solid var(--border);
            color: var(--dark);
            vertical-align: top;
        }

        tbody tr {
            transition: background 0.3s ease;
        }

        tbody tr:hover {
            background: var(--light);
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid var(--primary);
        }

        .status-form {
            display: inline-block;
        }

        .status-select {
            padding: 0.5rem;
            border: 1px solid var(--border);
            border-radius: var(--radius);
            font-size: 0.85rem;
            min-width: 140px;
            cursor: pointer;
            transition: var(--transition);
            font-weight: 500;
        }

        .status-select.pending {
            border-color: var(--warning);
            background: #fffaf0;
            color: #c05621;
        }

        .status-select.approved {
            border-color: var(--info);
            background: #ebf8ff;
            color: #2b6cb0;
        }

        .status-select.in_progress {
            border-color: var(--primary);
            background: #f0f4ff;
            color: #553c9a;
        }

        .status-select.completed {
            border-color: var(--success);
            background: #f0fff4;
            color: #276749;
        }

        .status-select.cancelled {
            border-color: var(--danger);
            background: #fff5f5;
            color: #c53030;
        }

        .status-select:hover {
            border-color: #a0aec0;
        }

        .status-select:focus {
            outline: none;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        small {
            font-size: 0.8rem;
            color: var(--gray);
            display: block;
            margin-top: 2px;
        }

        .address-preview {
            max-width: 200px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .cost-badge {
            padding: 0.25rem 0.5rem;
            border-radius: 4px;
            font-size: 0.8rem;
            font-weight: 500;
        }

        .cost-estimated {
            background: #e3f2fd;
            color: #1976d2;
        }

        .cost-actual {
            background: #e8f5e8;
            color: #388e3c;
        }

        /* Responsive design */
        @media (max-width: 1200px) {
            .dashboard-content {
                padding: 1rem;
            }
            
            .dashboard-stats {
                grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            }
        }

        @media (max-width: 768px) {
            .dashboard-header {
                padding: 1rem;
            }

            .dashboard-header h1 {
                font-size: 1.5rem;
            }

            .dashboard-header nav {
                gap: 0.5rem;
            }

            .dashboard-header nav a {
                padding: 0.5rem;
                font-size: 0.9rem;
            }

            .dashboard-stats {
                grid-template-columns: repeat(2, 1fr);
                gap: 1rem;
            }

            .revenue-stats {
                grid-template-columns: 1fr;
            }

            .stat-card {
                padding: 1rem;
            }

            .stat-number {
                font-size: 1.8rem;
            }

            .table-controls {
                flex-direction: column;
                align-items: stretch;
            }

            .filter-form {
                width: 100%;
            }

            .form-group {
                flex: 1;
                min-width: unset;
            }

            .filters {
                width: 100%;
            }

            th, td {
                padding: 0.75rem 0.5rem;
                font-size: 0.85rem;
            }
        }

        @media (max-width: 480px) {
            .dashboard-stats {
                grid-template-columns: 1fr;
            }

            .filters {
                flex-direction: column;
            }

            .filter-form {
                flex-direction: column;
                align-items: stretch;
            }

            .form-group input,
            .form-group select {
                width: 100%;
            }

            .btn {
                width: 100%;
                text-align: center;
            }
        }

        /* Loading animation */
        .loading {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 3px solid rgba(102, 126, 234, 0.3);
            border-radius: 50%;
            border-top-color: var(--primary);
            animation: spin 1s ease-in-out infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        /* Toast notification */
        .toast {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 1rem 1.5rem;
            background: white;
            border-radius: var(--radius);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            transform: translateX(150%);
            transition: transform 0.3s ease;
            z-index: 1000;
            border-left: 4px solid var(--primary);
        }

        .toast.show {
            transform: translateX(0);
        }

        .toast.success {
            border-left-color: var(--success);
        }

        .toast.error {
            border-left-color: var(--danger);
        }

        /* Quick actions */
        .quick-actions {
            display: flex;
            gap: 1rem;
            margin-bottom: 2rem;
            flex-wrap: wrap;
        }

        .action-btn {
            flex: 1;
            min-width: 200px;
            padding: 1.5rem;
            background: white;
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            text-decoration: none;
            color: var(--dark);
            transition: var(--transition);
            border-left: 4px solid var(--primary);
        }

        .action-btn:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-lg);
        }

        .action-btn i {
            font-size: 2rem;
            color: var(--primary);
            margin-bottom: 1rem;
        }
    </style>
</head>
<body>
    <div class="admin-dashboard">
        <header class="dashboard-header">
            <h1><i class="fas fa-tachometer-alt"></i> Admin Dashboard</h1>
            <nav>
                <a href="dashboard.php" class="active"><i class="fas fa-dashboard"></i> Dashboard</a>
                <a href="customers.php"><i class="fas fa-users"></i> Customers</a>
                <a href="analytics.php"><i class="fas fa-chart-line"></i> Analytics</a>
                <a href="inventory.php"><i class="fas fa-boxes"></i> Inventory</a>
                <a href="https://chat.whatsapp.com/J4F3G61kDUp7hHwK4wxt7V" target="_blank" class="whatsapp-admin">
                    <i class="fab fa-whatsapp"></i> WhatsApp Group
                </a>
                <a href="../index.php"><i class="fas fa-external-link-alt"></i> View Site</a>
                <a href="../logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </nav>
        </header>
        
        <main class="dashboard-content">
            <!-- Quick Actions -->
            <div class="quick-actions">
                <a href="customers.php" class="action-btn">
                    <i class="fas fa-users"></i>
                    <h3>Manage Customers</h3>
                    <p>View and manage all registered users</p>
                </a>
                <a href="inventory.php" class="action-btn">
                    <i class="fas fa-boxes"></i>
                    <h3>Inventory</h3>
                    <p>Manage parts and track stock</p>
                </a>
                <a href="export.php" class="action-btn">
                    <i class="fas fa-file-export"></i>
                    <h3>Export Data</h3>
                    <p>Download reports in CSV format</p>
                </a>
            </div>

            <!-- Statistics -->
            <section class="dashboard-stats">
                <div class="stat-card">
                    <div class="stat-icon" style="color: var(--primary);">
                        <i class="fas fa-tools"></i>
                    </div>
                    <h3>Total Repairs</h3>
                    <p class="stat-number"><?= number_format($totalRepairs) ?></p>
                    <small><?= number_format($todayRepairs) ?> today</small>
                </div>
                <div class="stat-card">
                    <div class="stat-icon" style="color: var(--warning);">
                        <i class="fas fa-clock"></i>
                    </div>
                    <h3>Pending</h3>
                    <p class="stat-number"><?= number_format($pendingRepairs) ?></p>
                    <small>Awaiting approval</small>
                </div>
                <div class="stat-card">
                    <div class="stat-icon" style="color: var(--info);">
                        <i class="fas fa-spinner"></i>
                    </div>
                    <h3>In Progress</h3>
                    <p class="stat-number"><?= number_format($inProgressRepairs) ?></p>
                    <small>Being repaired</small>
                </div>
                <div class="stat-card">
                    <div class="stat-icon" style="color: var(--success);">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <h3>Completed</h3>
                    <p class="stat-number"><?= number_format($completedRepairs) ?></p>
                    <small>Successfully repaired</small>
                </div>
                <div class="stat-card">
                    <div class="stat-icon" style="color: var(--danger);">
                        <i class="fas fa-times-circle"></i>
                    </div>
                    <h3>Cancelled</h3>
                    <p class="stat-number"><?= number_format($cancelledRepairs) ?></p>
                    <small>Cancelled requests</small>
                </div>
            </section>

            <!-- Revenue Statistics -->
            <section class="revenue-stats">
                <div class="revenue-card">
                    <h3><i class="fas fa-money-bill-wave"></i> Total Revenue</h3>
                    <p class="revenue-amount">₹<?= number_format($totalRevenue, 2) ?></p>
                    <small>From completed repairs</small>
                </div>
                <div class="revenue-card">
                    <h3><i class="fas fa-chart-line"></i> Estimated Revenue</h3>
                    <p class="revenue-amount" style="color: var(--primary);">₹<?= number_format($estimatedRevenue, 2) ?></p>
                    <small>From active repairs</small>
                </div>
                <div class="revenue-card">
                    <h3><i class="fas fa-calculator"></i> Average Repair</h3>
                    <p class="revenue-amount" style="color: var(--secondary);">
                        ₹<?= $completedRepairs > 0 ? number_format($totalRevenue / $completedRepairs, 2) : '0.00' ?>
                    </p>
                    <small>Average per completed repair</small>
                </div>
            </section>

            <!-- Repair Requests Table -->
            <section class="repair-requests">
                <div class="export-controls">
                    <a href="export.php" class="btn btn-export">
                        <i class="fas fa-file-export"></i> Export to CSV
                    </a>
                </div>
                
                <div class="table-controls">
                    <h2><i class="fas fa-wrench"></i> Repair Requests</h2>
                    <div class="filters">
                        <form method="GET" class="filter-form">
                            <div class="form-group">
                                <label>Search</label>
                                <input type="text" name="search" placeholder="Search by name, email, device..." 
                                       value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>">
                            </div>
                            <div class="form-group">
                                <label>Status</label>
                                <select name="status">
                                    <option value="">All Statuses</option>
                                    <option value="pending" <?= (isset($_GET['status']) && $_GET['status'] == 'pending') ? 'selected' : '' ?>>Pending</option>
                                    <option value="approved" <?= (isset($_GET['status']) && $_GET['status'] == 'approved') ? 'selected' : '' ?>>Approved</option>
                                    <option value="in_progress" <?= (isset($_GET['status']) && $_GET['status'] == 'in_progress') ? 'selected' : '' ?>>In Progress</option>
                                    <option value="completed" <?= (isset($_GET['status']) && $_GET['status'] == 'completed') ? 'selected' : '' ?>>Completed</option>
                                    <option value="cancelled" <?= (isset($_GET['status']) && $_GET['status'] == 'cancelled') ? 'selected' : '' ?>>Cancelled</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>From Date</label>
                                <input type="date" name="date_from" value="<?= $_GET['date_from'] ?? '' ?>">
                            </div>
                            <div class="form-group">
                                <label>To Date</label>
                                <input type="date" name="date_to" value="<?= $_GET['date_to'] ?? '' ?>">
                            </div>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-filter"></i> Filter
                            </button>
                            <a href="dashboard.php" class="btn btn-secondary">
                                <i class="fas fa-redo"></i> Reset
                            </a>
                        </form>
                    </div>
                </div>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Customer</th>
                                <th>Contact</th>
                                <th>Device</th>
                                <th>Issue</th>
                                <th>Address</th>
                                <th>Cost</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($repairs)): ?>
                            <tr>
                                <td colspan="10" style="text-align: center; padding: 3rem; color: var(--gray);">
                                    <i class="fas fa-inbox" style="font-size: 3rem; margin-bottom: 1rem; opacity: 0.3;"></i>
                                    <br>No repair requests found.
                                </td>
                            </tr>
                            <?php else: ?>
                            <?php foreach ($repairs as $repair): ?>
                            <tr>
                                <td>#<?= $repair['id'] ?></td>
                                <td>
                                    <div class="user-info">
                                        <img src="../assets/avatars/<?= htmlspecialchars($repair['user_avatar'] ?? 'default.jpg') ?>" 
                                             class="user-avatar"
                                             alt="<?= htmlspecialchars($repair['user_name']) ?>"
                                             onerror="this.src='https://ui-avatars.com/api/?name=<?= urlencode($repair['user_name']) ?>&background=4361ee&color=fff'">
                                        <div>
                                            <strong><?= htmlspecialchars($repair['user_name']) ?></strong><br>
                                            <small><?= htmlspecialchars($repair['user_email']) ?></small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <?= htmlspecialchars($repair['user_phone']) ?><br>
                                    <small><?= htmlspecialchars($repair['contact_phone'] ?? '') ?></small>
                                </td>
                                <td>
                                    <strong><?= htmlspecialchars($repair['brand']) ?></strong><br>
                                    <small><?= htmlspecialchars($repair['model']) ?></small><br>
                                    <small style="color: var(--gray);"><?= htmlspecialchars($repair['device_type']) ?></small>
                                </td>
                                <td>
                                    <?= htmlspecialchars(substr($repair['issue'], 0, 50)) . '...' ?>
                                </td>
                                <td>
                                    <div class="address-preview" title="<?= htmlspecialchars($repair['address_line'] ?? 'No address') ?>">
                                        <?= htmlspecialchars($repair['address_line'] ?? 'No address') ?>
                                    </div>
                                    <small><?= htmlspecialchars($repair['city'] ?? '') ?></small>
                                </td>
                                <td>
                                    <?php if ($repair['estimated_cost']): ?>
                                        <span class="cost-badge cost-estimated">₹<?= number_format($repair['estimated_cost'], 0) ?></span>
                                    <?php endif; ?>
                                    <?php if ($repair['actual_cost']): ?>
                                        <br><span class="cost-badge cost-actual">₹<?= number_format($repair['actual_cost'], 0) ?></span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <form method="POST" class="status-form">
                                        <input type="hidden" name="repair_id" value="<?= $repair['id'] ?>">
                                        <select name="status" onchange="updateStatus(this)" class="status-select <?= $repair['status'] ?>">
                                            <option value="pending" <?= $repair['status'] == 'pending' ? 'selected' : '' ?>>Pending</option>
                                            <option value="approved" <?= $repair['status'] == 'approved' ? 'selected' : '' ?>>Approved</option>
                                            <option value="in_progress" <?= $repair['status'] == 'in_progress' ? 'selected' : '' ?>>In Progress</option>
                                            <option value="completed" <?= $repair['status'] == 'completed' ? 'selected' : '' ?>>Completed</option>
                                            <option value="cancelled" <?= $repair['status'] == 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
                                        </select>
                                        <input type="hidden" name="update_status" value="1">
                                    </form>
                                </td>
                                <td>
                                    <?= date('M d, Y', strtotime($repair['created_at'])) ?><br>
                                    <small><?= date('h:i A', strtotime($repair['created_at'])) ?></small>
                                </td>
                                <td>
                                    <a href="view_repair.php?id=<?= $repair['id'] ?>" class="btn btn-view">
                                        <i class="fas fa-eye"></i> View
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </section>
        </main>
    </div>

    <script>
        // Show toast notification
        function showToast(message, type = 'success') {
            const toast = document.createElement('div');
            toast.className = `toast ${type}`;
            toast.innerHTML = `
                <i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'}"></i>
                <span>${message}</span>
            `;
            document.body.appendChild(toast);
            
            setTimeout(() => toast.classList.add('show'), 100);
            setTimeout(() => {
                toast.classList.remove('show');
                setTimeout(() => toast.remove(), 300);
            }, 3000);
        }

        // Update status with AJAX
        function updateStatus(selectElement) {
            const form = selectElement.closest('form');
            const formData = new FormData(form);
            const row = selectElement.closest('tr');
            
            // Show loading state
            const originalColor = selectElement.style.color;
            selectElement.style.pointerEvents = 'none';
            
            // Send AJAX request
            fetch('', {
                method: 'POST',
                body: formData
            })
            .then(response => response.text())
            .then(() => {
                // Update status class
                selectElement.className = `status-select ${selectElement.value}`;
                
                // Show success message
                showToast('Status updated successfully!', 'success');
            })
            .catch(error => {
                console.error('Error:', error);
                showToast('Error updating status', 'error');
            })
            .finally(() => {
                selectElement.style.pointerEvents = 'auto';
            });
        }

        // Search with debounce
        let searchTimeout;
        document.querySelector('input[name="search"]')?.addEventListener('input', function(e) {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                e.target.closest('form').submit();
            }, 500);
        });

        // Check for URL parameters to show success message
        document.addEventListener('DOMContentLoaded', function() {
            const urlParams = new URLSearchParams(window.location.search);
            if (urlParams.has('updated')) {
                showToast('Status updated successfully!', 'success');
            }
            
            if (urlParams.has('success')) {
                showToast(urlParams.get('success'), 'success');
            }
        });
    </script>
</body>
</html>
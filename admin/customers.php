<?php
session_start();
require_once '../includes/config.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// Handle search and filtering
$whereClauses = [];
$params = [];
$paramTypes = [];

if (isset($_GET['search']) && !empty($_GET['search'])) {
    $search = "%" . $_GET['search'] . "%";
    $whereClauses[] = "(name LIKE ? OR email LIKE ? OR phone LIKE ? OR city LIKE ?)";
    for ($i = 0; $i < 4; $i++) {
        $params[] = $search;
        $paramTypes[] = PDO::PARAM_STR;
    }
}

// Build query
$query = "SELECT u.*, 
          (SELECT COUNT(*) FROM repair_requests WHERE user_id = u.id) as repair_count,
          (SELECT COUNT(*) FROM repair_requests WHERE user_id = u.id AND status = 'completed') as completed_repairs,
          (SELECT COUNT(*) FROM repair_requests WHERE user_id = u.id AND status = 'pending') as pending_repairs
          FROM users u";

if (!empty($whereClauses)) {
    $query .= " WHERE " . implode(" AND ", $whereClauses);
}

$query .= " ORDER BY u.created_at DESC";

// Prepare and execute query
$stmt = $conn->prepare($query);

if (!empty($params)) {
    for ($i = 0; $i < count($params); $i++) {
        $stmt->bindValue($i + 1, $params[$i], $paramTypes[$i]);
    }
}

$stmt->execute();
$customers = $stmt->fetchAll();

// Get total statistics
$totalCustomers = $conn->query("SELECT COUNT(*) FROM users")->fetchColumn();
$totalRepairs = $conn->query("SELECT COUNT(*) FROM repair_requests")->fetchColumn();
$activeCustomers = $conn->query("SELECT COUNT(DISTINCT user_id) FROM repair_requests WHERE created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Management - Mobile Repair Services</title>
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
            --radius: 10px;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', sans-serif; background: #f5f7fa; color: var(--dark); line-height: 1.6; }
        
        .admin-dashboard { min-height: 100vh; }
        
        .dashboard-header {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white; padding: 1.5rem 2rem; box-shadow: var(--shadow);
        }
        
        .dashboard-header h1 {
            font-size: 2rem; margin-bottom: 1.5rem; font-weight: 600;
            display: flex; align-items: center; gap: 10px;
        }
        
        .dashboard-header nav {
            display: flex; gap: 1rem; flex-wrap: wrap; align-items: center;
        }
        
        .dashboard-header nav a {
            color: rgba(255, 255, 255, 0.9); text-decoration: none;
            padding: 0.5rem 1rem; border-radius: 6px; transition: 0.3s;
            font-weight: 500; display: flex; align-items: center; gap: 8px;
        }
        
        .dashboard-header nav a:hover {
            background: rgba(255, 255, 255, 0.1);
        }
        
        .whatsapp-admin {
            background: #25D366 !important;
        }
        
        .whatsapp-admin:hover {
            background: #1DA851 !important;
        }
        
        .dashboard-content {
            padding: 2rem; max-width: 1600px; margin: 0 auto;
        }
        
        .stats-container {
            display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem; margin-bottom: 2rem;
        }
        
        .stat-card {
            background: white; padding: 1.5rem; border-radius: var(--radius);
            box-shadow: var(--shadow); text-align: center;
            border-top: 4px solid var(--primary);
        }
        
        .stat-icon {
            font-size: 2.5rem; color: var(--primary); margin-bottom: 1rem;
        }
        
        .stat-number {
            font-size: 2rem; font-weight: 700; color: var(--dark); margin: 0.5rem 0;
        }
        
        .table-controls {
            background: white; padding: 1.5rem; border-radius: var(--radius) var(--radius) 0 0;
            box-shadow: var(--shadow); margin-bottom: 1px; display: flex;
            justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;
        }
        
        .table-controls h2 {
            color: var(--dark); font-size: 1.5rem; display: flex; align-items: center; gap: 10px;
        }
        
        .filters {
            display: flex; gap: 1rem; align-items: center; flex-wrap: wrap;
        }
        
        .filter-form {
            display: flex; gap: 1rem; align-items: center; flex-wrap: wrap;
        }
        
        .filter-form input {
            padding: 0.75rem 1rem; border: 1px solid var(--border); border-radius: var(--radius);
            font-size: 0.9rem; min-width: 300px;
        }
        
        .btn {
            padding: 0.75rem 1.5rem; border: none; border-radius: var(--radius);
            font-size: 0.9rem; font-weight: 500; cursor: pointer; transition: 0.3s;
            text-decoration: none; display: inline-flex; align-items: center; gap: 8px;
        }
        
        .btn-primary {
            background: var(--primary); color: white;
        }
        
        .btn-primary:hover {
            background: var(--primary-dark); transform: translateY(-1px);
        }
        
        .btn-secondary {
            background: var(--gray); color: white;
        }
        
        .btn-view {
            background: var(--info); color: white; padding: 0.5rem 1rem; font-size: 0.85rem;
        }
        
        .btn-view:hover {
            background: #3182ce; transform: translateY(-1px);
        }
        
        .table-container {
            background: white; border-radius: 0 0 var(--radius) var(--radius);
            box-shadow: var(--shadow); overflow-x: auto;
        }
        
        table {
            width: 100%; border-collapse: collapse; min-width: 1200px;
        }
        
        thead { background: var(--light); }
        
        th {
            padding: 1rem; text-align: left; font-weight: 600; color: var(--dark);
            border-bottom: 2px solid var(--border); font-size: 0.9rem;
            text-transform: uppercase; letter-spacing: 0.5px;
        }
        
        td { padding: 1rem; border-bottom: 1px solid var(--border); color: var(--dark); }
        
        tbody tr:hover { background: var(--light); }
        
        .user-avatar {
            width: 50px; height: 50px; border-radius: 50%; object-fit: cover;
            border: 2px solid var(--primary);
        }
        
        .repair-stats {
            display: flex; gap: 10px; flex-wrap: wrap;
        }
        
        .repair-badge {
            padding: 0.25rem 0.5rem; border-radius: 4px; font-size: 0.8rem; font-weight: 500;
        }
        
        .badge-total { background: #e3f2fd; color: #1976d2; }
        .badge-completed { background: #e8f5e8; color: #388e3c; }
        .badge-pending { background: #fff3e0; color: #f57c00; }
        
        .address-preview {
            max-width: 200px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
        }
        
        @media (max-width: 768px) {
            .dashboard-content { padding: 1rem; }
            .stats-container { grid-template-columns: repeat(2, 1fr); }
            .table-controls { flex-direction: column; align-items: stretch; }
            .filter-form { width: 100%; }
            .filter-form input { min-width: unset; width: 100%; }
        }
        
        @media (max-width: 480px) {
            .stats-container { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <div class="admin-dashboard">
        <header class="dashboard-header">
            <h1><i class="fas fa-users"></i> Customer Management</h1>
            <nav>
                <a href="dashboard.php"><i class="fas fa-arrow-left"></i> Dashboard</a>
                <a href="analytics.php"><i class="fas fa-chart-line"></i> Analytics</a>
                <a href="https://chat.whatsapp.com/J4F3G61kDUp7hHwK4wxt7V" target="_blank" class="whatsapp-admin">
                    <i class="fab fa-whatsapp"></i> WhatsApp Group
                </a>
                <a href="../index.php"><i class="fas fa-external-link-alt"></i> View Site</a>
                <a href="../logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </nav>
        </header>
        
        <main class="dashboard-content">
            <!-- Customer Statistics -->
            <div class="stats-container">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <h3>Total Customers</h3>
                    <p class="stat-number"><?= number_format($totalCustomers) ?></p>
                    <small>Registered users</small>
                </div>
                <div class="stat-card">
                    <div class="stat-icon" style="color: var(--success);">
                        <i class="fas fa-user-check"></i>
                    </div>
                    <h3>Active Customers</h3>
                    <p class="stat-number"><?= number_format($activeCustomers) ?></p>
                    <small>Last 30 days</small>
                </div>
                <div class="stat-card">
                    <div class="stat-icon" style="color: var(--info);">
                        <i class="fas fa-tools"></i>
                    </div>
                    <h3>Total Repairs</h3>
                    <p class="stat-number"><?= number_format($totalRepairs) ?></p>
                    <small>All time</small>
                </div>
                <div class="stat-card">
                    <div class="stat-icon" style="color: var(--warning);">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <h3>Avg. Repairs/Customer</h3>
                    <p class="stat-number">
                        <?= $totalCustomers > 0 ? number_format($totalRepairs / $totalCustomers, 1) : '0.0' ?>
                    </p>
                    <small>Average repairs per customer</small>
                </div>
            </div>

            <!-- Customers Table -->
            <section class="customers-list">
                <div class="table-controls">
                    <h2><i class="fas fa-list"></i> Registered Customers</h2>
                    <div class="filters">
                        <form method="GET" class="filter-form">
                            <input type="text" name="search" placeholder="Search by name, email, phone, city..." 
                                   value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-search"></i> Search
                            </button>
                            <a href="customers.php" class="btn btn-secondary">
                                <i class="fas fa-redo"></i> Reset
                            </a>
                        </form>
                    </div>
                </div>
                
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Customer</th>
                                <th>Contact</th>
                                <th>Address</th>
                                <th>Repairs</th>
                                <th>Member Since</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($customers)): ?>
                            <tr>
                                <td colspan="6" style="text-align: center; padding: 3rem; color: var(--gray);">
                                    <i class="fas fa-user-slash" style="font-size: 3rem; margin-bottom: 1rem; opacity: 0.3;"></i>
                                    <br>No customers found.
                                </td>
                            </tr>
                            <?php else: ?>
                            <?php foreach ($customers as $customer): ?>
                            <tr>
                                <td>
                                    <div style="display: flex; align-items: center; gap: 10px;">
                                        <img src="../assets/avatars/<?= htmlspecialchars($customer['avatar'] ?? 'default.jpg') ?>" 
                                             class="user-avatar"
                                             alt="<?= htmlspecialchars($customer['name']) ?>"
                                             onerror="this.src='https://ui-avatars.com/api/?name=<?= urlencode($customer['name']) ?>&background=4361ee&color=fff'">
                                        <div>
                                            <strong><?= htmlspecialchars($customer['name']) ?></strong><br>
                                            <small>ID: #<?= $customer['id'] ?></small><br>
                                            <small><?= htmlspecialchars($customer['email']) ?></small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <?= htmlspecialchars($customer['phone'] ?? 'Not provided') ?><br>
                                    <small style="color: var(--gray);">Last login: 
                                        <?= $customer['updated_at'] ? date('M d, Y', strtotime($customer['updated_at'])) : 'Never' ?>
                                    </small>
                                </td>
                                <td>
                                    <div class="address-preview" title="<?= htmlspecialchars($customer['address_line'] ?? 'No address') ?>">
                                        <?= htmlspecialchars($customer['address_line'] ?? 'No address') ?>
                                    </div>
                                    <?php if ($customer['city']): ?>
                                        <small><?= htmlspecialchars($customer['city']) ?>, <?= htmlspecialchars($customer['state']) ?></small><br>
                                        <small><?= htmlspecialchars($customer['postal_code']) ?>, <?= htmlspecialchars($customer['country']) ?></small>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="repair-stats">
                                        <span class="repair-badge badge-total">
                                            <i class="fas fa-tools"></i> <?= $customer['repair_count'] ?>
                                        </span>
                                        <?php if ($customer['completed_repairs'] > 0): ?>
                                            <span class="repair-badge badge-completed">
                                                <i class="fas fa-check"></i> <?= $customer['completed_repairs'] ?>
                                            </span>
                                        <?php endif; ?>
                                        <?php if ($customer['pending_repairs'] > 0): ?>
                                            <span class="repair-badge badge-pending">
                                                <i class="fas fa-clock"></i> <?= $customer['pending_repairs'] ?>
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                    <?php if ($customer['repair_count'] > 0): ?>
                                        <small style="display: block; margin-top: 5px;">
                                            <a href="dashboard.php?search=<?= urlencode($customer['email']) ?>" style="color: var(--primary);">
                                                View all repairs →
                                            </a>
                                        </small>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?= date('M d, Y', strtotime($customer['created_at'])) ?><br>
                                    <small><?= date('h:i A', strtotime($customer['created_at'])) ?></small>
                                </td>
                                <td>
                                    <a href="customer_details.php?id=<?= $customer['id'] ?>" class="btn btn-view">
                                        <i class="fas fa-eye"></i> View Details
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
</body>
</html>
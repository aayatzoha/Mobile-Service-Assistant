<?php
session_start();
require_once '../includes/config.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

$customer_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Fetch customer details
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$customer_id]);
$customer = $stmt->fetch();

if (!$customer) {
    header("Location: customers.php?error=Customer+not+found");
    exit();
}

// Fetch customer's repair history with images count
$repairStmt = $conn->prepare("SELECT r.*, 
                              (SELECT COUNT(*) FROM repair_images WHERE repair_id = r.id) as image_count
                              FROM repair_requests r 
                              WHERE r.user_id = ? 
                              ORDER BY r.created_at DESC");
$repairStmt->execute([$customer_id]);
$repairs = $repairStmt->fetchAll();

// Get repair statistics for this customer
$repairStats = $conn->prepare("SELECT 
    COUNT(*) as total,
    SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed,
    SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending,
    SUM(CASE WHEN status = 'in_progress' THEN 1 ELSE 0 END) as in_progress,
    SUM(CASE WHEN status = 'cancelled' THEN 1 ELSE 0 END) as cancelled,
    COALESCE(SUM(actual_cost), 0) as total_spent
    FROM repair_requests 
    WHERE user_id = ?");
$repairStats->execute([$customer_id]);
$stats = $repairStats->fetch();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Details - Admin Panel</title>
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
            --border: #dee2e6;
            --shadow: 0 4px 20px rgba(0,0,0,0.08);
            --radius: 10px;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', sans-serif; background: #f5f7fa; color: var(--dark); line-height: 1.6; }
        .admin-dashboard { max-width: 1400px; margin: 0 auto; padding: 20px; }
        
        .dashboard-header { 
            background: linear-gradient(135deg, var(--primary), var(--secondary)); 
            color: white; padding: 1.5rem 2rem; border-radius: var(--radius); 
            margin-bottom: 2rem; display: flex; justify-content: space-between; align-items: center;
            box-shadow: var(--shadow);
        }
        
        .nav-links a { 
            color: white; text-decoration: none; margin-left: 15px; font-weight: 500;
            padding: 0.5rem 1rem; border-radius: 5px; transition: 0.3s;
            display: inline-flex; align-items: center; gap: 8px;
        }
        
        .nav-links a:hover { background: rgba(255,255,255,0.1); }
        
        .whatsapp-admin { background: #25D366 !important; }
        .whatsapp-admin:hover { background: #1DA851 !important; }
        
        .customer-details { background: white; border-radius: var(--radius); box-shadow: var(--shadow); overflow: hidden; }
        
        .customer-header {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white; padding: 2rem; text-align: center;
        }
        
        .customer-avatar {
            width: 120px; height: 120px; border-radius: 50%; object-fit: cover;
            border: 4px solid white; margin-bottom: 1rem;
        }
        
        .customer-stats {
            display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 1rem; margin: 2rem 0; padding: 0 2rem;
        }
        
        .stat-card {
            background: var(--light); padding: 1.5rem; border-radius: var(--radius);
            text-align: center; border-left: 4px solid var(--primary);
        }
        
        .stat-number {
            font-size: 1.8rem; font-weight: 700; color: var(--dark); margin: 0.5rem 0;
        }
        
        .info-grid {
            display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem; padding: 2rem;
        }
        
        .info-card {
            background: var(--light); padding: 1.5rem; border-radius: var(--radius);
        }
        
        .info-card h3 {
            color: var(--primary); margin-bottom: 1rem; display: flex; align-items: center; gap: 10px;
            padding-bottom: 0.5rem; border-bottom: 2px solid var(--border);
        }
        
        .repair-history {
            padding: 2rem;
        }
        
        .repair-table {
            width: 100%; border-collapse: collapse; margin-top: 1rem;
        }
        
        .repair-table th {
            background: var(--light); padding: 1rem; text-align: left;
            font-weight: 600; color: var(--dark); border-bottom: 2px solid var(--border);
        }
        
        .repair-table td {
            padding: 1rem; border-bottom: 1px solid var(--border);
        }
        
        .repair-table tr:hover { background: var(--light); }
        
        .status-badge {
            padding: 0.25rem 0.75rem; border-radius: 20px; font-size: 0.8rem;
            font-weight: 500; display: inline-block;
        }
        
        .pending { background: #fff3cd; color: #856404; }
        .in_progress { background: #cfe2ff; color: #084298; }
        .completed { background: #d1e7dd; color: #0f5132; }
        .cancelled { background: #f8d7da; color: #842029; }
        .approved { background: #e7f6e7; color: #2e7d32; }
        
        .btn {
            padding: 0.5rem 1rem; border: none; border-radius: var(--radius);
            cursor: pointer; font-weight: 500; text-decoration: none;
            display: inline-flex; align-items: center; gap: 5px; transition: 0.3s;
        }
        
        .btn-view {
            background: var(--info); color: white;
        }
        
        .btn-view:hover {
            background: #3182ce; transform: translateY(-1px);
        }
        
        @media (max-width: 768px) {
            .dashboard-header { flex-direction: column; text-align: center; gap: 15px; }
            .customer-stats { grid-template-columns: repeat(2, 1fr); }
            .info-grid { grid-template-columns: 1fr; }
            .repair-table { display: block; overflow-x: auto; }
        }
    </style>
</head>
<body>
    <div class="admin-dashboard">
        <header class="dashboard-header">
            <h1><i class="fas fa-user"></i> Customer Details</h1>
            <div class="nav-links">
                <a href="customers.php"><i class="fas fa-arrow-left"></i> Back to Customers</a>
                <a href="https://chat.whatsapp.com/J4F3G61kDUp7hHwK4wxt7V" target="_blank" class="whatsapp-admin">
                    <i class="fab fa-whatsapp"></i> WhatsApp Group
                </a>
                <a href="dashboard.php"><i class="fas fa-dashboard"></i> Dashboard</a>
                <a href="../logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </header>
        
        <main>
            <div class="customer-details">
                <!-- Customer Header -->
                <div class="customer-header">
                    <img src="../assets/avatars/<?= htmlspecialchars($customer['avatar'] ?? 'default.jpg') ?>" 
                         class="customer-avatar"
                         alt="<?= htmlspecialchars($customer['name']) ?>"
                         onerror="this.src='https://ui-avatars.com/api/?name=<?= urlencode($customer['name']) ?>&background=fff&color=4361ee&size=120'">
                    <h2><?= htmlspecialchars($customer['name']) ?></h2>
                    <p>Customer ID: #<?= $customer['id'] ?> | Member since: <?= date('F j, Y', strtotime($customer['created_at'])) ?></p>
                </div>
                
                <!-- Customer Statistics -->
                <div class="customer-stats">
                    <div class="stat-card">
                        <h3>Total Repairs</h3>
                        <p class="stat-number"><?= $stats['total'] ?></p>
                    </div>
                    <div class="stat-card">
                        <h3>Completed</h3>
                        <p class="stat-number"><?= $stats['completed'] ?></p>
                    </div>
                    <div class="stat-card">
                        <h3>Pending</h3>
                        <p class="stat-number"><?= $stats['pending'] ?></p>
                    </div>
                    <div class="stat-card">
                        <h3>Total Spent</h3>
                        <p class="stat-number">₹<?= number_format($stats['total_spent'], 2) ?></p>
                    </div>
                </div>
                
                <!-- Customer Information -->
                <div class="info-grid">
                    <div class="info-card">
                        <h3><i class="fas fa-id-card"></i> Contact Information</h3>
                        <p><strong>Email:</strong> <?= htmlspecialchars($customer['email']) ?></p>
                        <p><strong>Phone:</strong> <?= htmlspecialchars($customer['phone'] ?? 'Not provided') ?></p>
                        <p><strong>User ID:</strong> #<?= $customer['id'] ?></p>
                        <p><strong>Account Created:</strong> <?= date('F j, Y - h:i A', strtotime($customer['created_at'])) ?></p>
                        <p><strong>Last Updated:</strong> <?= date('F j, Y - h:i A', strtotime($customer['updated_at'])) ?></p>
                    </div>
                    
                    <div class="info-card">
                        <h3><i class="fas fa-map-marker-alt"></i> Address Details</h3>
                        <p><strong>Address:</strong> <?= htmlspecialchars($customer['address_line'] ?? 'Not provided') ?></p>
                        <p><strong>City:</strong> <?= htmlspecialchars($customer['city'] ?? '') ?></p>
                        <p><strong>State:</strong> <?= htmlspecialchars($customer['state'] ?? '') ?></p>
                        <p><strong>Postal Code:</strong> <?= htmlspecialchars($customer['postal_code'] ?? '') ?></p>
                        <p><strong>Country:</strong> <?= htmlspecialchars($customer['country'] ?? 'India') ?></p>
                    </div>
                </div>
                
                <!-- Repair History -->
                <div class="repair-history">
                    <h3><i class="fas fa-history"></i> Repair History</h3>
                    <?php if ($repairs): ?>
                        <table class="repair-table">
                            <thead>
                                <tr>
                                    <th>Repair ID</th>
                                    <th>Device</th>
                                    <th>Issue</th>
                                    <th>Status</th>
                                    <th>Images</th>
                                    <th>Cost</th>
                                    <th>Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($repairs as $repair): ?>
                                <tr>
                                    <td>#<?= $repair['id'] ?></td>
                                    <td>
                                        <strong><?= htmlspecialchars($repair['brand']) ?></strong><br>
                                        <small><?= htmlspecialchars($repair['model']) ?></small>
                                    </td>
                                    <td><?= htmlspecialchars(substr($repair['issue'], 0, 50)) . '...' ?></td>
                                    <td>
                                        <span class="status-badge <?= $repair['status'] ?>">
                                            <?= ucfirst($repair['status']) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php if ($repair['image_count'] > 0): ?>
                                            <span style="color: var(--info);">
                                                <i class="fas fa-images"></i> <?= $repair['image_count'] ?>
                                            </span>
                                        <?php else: ?>
                                            <span style="color: var(--gray);">No images</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ($repair['actual_cost']): ?>
                                            <strong>₹<?= number_format($repair['actual_cost'], 2) ?></strong>
                                        <?php elseif ($repair['estimated_cost']): ?>
                                            <span style="color: var(--warning);">₹<?= number_format($repair['estimated_cost'], 2) ?></span>
                                        <?php else: ?>
                                            <span style="color: var(--gray);">Not set</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= date('M d, Y', strtotime($repair['created_at'])) ?></td>
                                    <td>
                                        <a href="view_repair.php?id=<?= $repair['id'] ?>" class="btn btn-view">
                                            <i class="fas fa-eye"></i> View
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php else: ?>
                        <p style="text-align: center; padding: 2rem; color: var(--gray);">
                            <i class="fas fa-inbox" style="font-size: 2rem; margin-bottom: 1rem; opacity: 0.3;"></i><br>
                            No repair requests found for this customer.
                        </p>
                    <?php endif; ?>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
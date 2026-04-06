<?php
session_start();
require_once '../includes/config.php';

// 1. Security Check
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// 2. CSRF Token Generation
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// 3. Get repair ID
$repair_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// 4. Fetch Repair Data with user details
$stmt = $conn->prepare("SELECT r.*, 
                               u.name as user_name, 
                               u.email as user_email, 
                               u.phone as user_phone,
                               u.avatar as user_avatar
                        FROM repair_requests r 
                        LEFT JOIN users u ON r.user_id = u.id 
                        WHERE r.id = ?");
$stmt->execute([$repair_id]);
$repair = $stmt->fetch();

if (!$repair) {
    header("Location: dashboard.php?error=Repair+request+not+found");
    exit();
}

// 5. Handle Status Update
if (isset($_POST['update_status']) && $_POST['csrf_token'] === $_SESSION['csrf_token']) {
    $status = $_POST['status'];
    $upd = $conn->prepare("UPDATE repair_requests SET status = ?, updated_at = NOW() WHERE id = ?");
    $upd->execute([$status, $repair_id]);
    header("Location: view_repair.php?id=$repair_id&success=Status+updated");
    exit();
}

// 6. Handle Cost Update
if (isset($_POST['update_cost']) && $_POST['csrf_token'] === $_SESSION['csrf_token']) {
    $estimated_cost = $_POST['estimated_cost'];
    $actual_cost = $_POST['actual_cost'];
    $upd = $conn->prepare("UPDATE repair_requests SET estimated_cost = ?, actual_cost = ?, updated_at = NOW() WHERE id = ?");
    $upd->execute([$estimated_cost, $actual_cost, $repair_id]);
    header("Location: view_repair.php?id=$repair_id&success=Cost+updated");
    exit();
}

// 7. Handle Notes
if (isset($_POST['add_note']) && !empty($_POST['note_content']) && $_POST['csrf_token'] === $_SESSION['csrf_token']) {
    $note = trim($_POST['note_content']);
    $stmt = $conn->prepare("INSERT INTO repair_notes (repair_id, note, created_at) VALUES (?, ?, NOW())");
    $stmt->execute([$repair_id, $note]);
    header("Location: view_repair.php?id=$repair_id&success=Note+added");
    exit();
}

// 8. Fetch Images, Notes, and other data for display
$imagesStmt = $conn->prepare("SELECT * FROM repair_images WHERE repair_id = ? ORDER BY uploaded_at DESC");
$imagesStmt->execute([$repair_id]);
$repairImages = $imagesStmt->fetchAll();

$notesStmt = $conn->prepare("SELECT * FROM repair_notes WHERE repair_id = ? ORDER BY created_at DESC");
$notesStmt->execute([$repair_id]);
$notes = $notesStmt->fetchAll();

// Fetch feedback if exists
$feedbackStmt = $conn->prepare("SELECT * FROM repair_feedback WHERE repair_id = ?");
$feedbackStmt->execute([$repair_id]);
$feedback = $feedbackStmt->fetch();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Repair #<?= $repair['id'] ?> - Admin Panel</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #4361ee;
            --primary-dark: #3a56d4;
            --secondary: #7209b7;
            --success: #4CAF50;
            --warning: #FF9800;
            --danger: #f44336;
            --light: #f8f9fa;
            --dark: #212529;
            --border: #dee2e6;
            --radius: 10px;
            --shadow: 0 4px 20px rgba(0,0,0,0.08);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', sans-serif; background: #f5f7fa; color: #333; line-height: 1.6; }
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
        }
        .nav-links a:hover { background: rgba(255,255,255,0.1); }
        
        .repair-card { background: white; border-radius: var(--radius); box-shadow: var(--shadow); overflow: hidden; }
        .repair-header { 
            padding: 20px; background: var(--light); border-bottom: 1px solid var(--border); 
            display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap;
        }
        
        .status-badge { padding: 5px 15px; border-radius: 20px; font-size: 0.85rem; font-weight: bold; text-transform: uppercase; }
        .pending { background: #fff3cd; color: #856404; }
        .in_progress { background: #cfe2ff; color: #084298; }
        .completed { background: #d1e7dd; color: #0f5132; }
        .cancelled { background: #f8d7da; color: #842029; }
        .approved { background: #e7f6e7; color: #2e7d32; }

        .detail-section { padding: 30px; border-bottom: 1px solid var(--border); }
        .info-grid { 
            display: grid; 
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); 
            gap: 30px; 
            margin-top: 15px; 
        }
        .info-card { background: var(--light); padding: 20px; border-radius: var(--radius); }
        .info-card h4 { margin-bottom: 15px; color: var(--primary); display: flex; align-items: center; gap: 10px; }
        
        .user-avatar { width: 80px; height: 80px; border-radius: 50%; object-fit: cover; border: 3px solid var(--primary); }
        
        .image-gallery { 
            display: grid; 
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); 
            gap: 20px; 
            margin-top: 15px; 
        }
        .image-item { 
            background: var(--light); 
            border-radius: var(--radius); 
            overflow: hidden; 
            border: 1px solid var(--border);
        }
        .image-item img { width: 100%; height: 180px; object-fit: cover; cursor: pointer; transition: 0.3s; }
        .image-item img:hover { transform: scale(1.05); }
        .image-meta { padding: 10px; font-size: 0.8rem; color: #666; }
        
        .note-box { background: var(--light); padding: 15px; border-left: 4px solid var(--primary); margin-bottom: 10px; border-radius: 4px; }
        .note-meta { font-size: 0.75rem; color: #666; margin-top: 5px; display: flex; justify-content: space-between; }
        
        .cost-form { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; margin-top: 15px; }
        
        textarea { width: 100%; padding: 15px; border: 1px solid var(--border); border-radius: var(--radius); margin-bottom: 10px; resize: vertical; }
        input, select { 
            width: 100%; padding: 10px 15px; border: 1px solid var(--border); border-radius: var(--radius); 
            font-size: 0.95rem;
        }
        
        .btn { padding: 10px 20px; border: none; border-radius: var(--radius); cursor: pointer; font-weight: 600; 
               text-decoration: none; display: inline-flex; align-items: center; gap: 8px; transition: 0.3s; }
        .btn-primary { background: var(--primary); color: white; }
        .btn-primary:hover { background: var(--primary-dark); transform: translateY(-2px); }
        .btn-success { background: var(--success); color: white; }
        .btn-warning { background: var(--warning); color: white; }
        .btn-danger { background: var(--danger); color: white; }
        
        .whatsapp-btn { background: #25D366; color: white; }
        .whatsapp-btn:hover { background: #1DA851; }
        
        .form-row { display: flex; gap: 15px; align-items: flex-end; }
        
        .message { padding: 15px; border-radius: var(--radius); margin-bottom: 20px; }
        .success { background: #d1e7dd; color: #0f5132; border-left: 4px solid var(--success); }
        .error { background: #f8d7da; color: #842029; border-left: 4px solid var(--danger); }
        
        .section-title { display: flex; align-items: center; justify-content: space-between; margin-bottom: 20px; }
        
        /* Modal */
        #imageModal { display: none; position: fixed; z-index: 9999; top: 0; left: 0; width: 100%; height: 100%; 
                      background: rgba(0,0,0,0.9); justify-content: center; align-items: center; }
        #modalImg { max-width: 90%; max-height: 80%; border-radius: 10px; }
        .close-modal { position: absolute; top: 20px; right: 30px; color: white; font-size: 40px; cursor: pointer; 
                       background: rgba(0,0,0,0.5); width: 50px; height: 50px; border-radius: 50%; 
                       display: flex; align-items: center; justify-content: center; }
        
        @media (max-width: 768px) {
            .dashboard-header { flex-direction: column; text-align: center; gap: 15px; }
            .nav-links { flex-wrap: wrap; justify-content: center; }
            .info-grid { grid-template-columns: 1fr; }
            .form-row { flex-direction: column; }
        }
    </style>
</head>
<body>

<div class="admin-dashboard">
    <header class="dashboard-header">
        <h1><i class="fas fa-tools"></i> Repair Details - #<?= $repair['id'] ?></h1>
        <div class="nav-links">
            <a href="dashboard.php"><i class="fas fa-arrow-left"></i> Dashboard</a>
            <a href="https://chat.whatsapp.com/J4F3G61kDUp7hHwK4wxt7V" target="_blank" class="btn whatsapp-btn">
                <i class="fab fa-whatsapp"></i> WhatsApp Admin
            </a>
            <a href="../logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </header>

    <?php if (isset($_GET['success'])): ?>
        <div class="message success">
            <i class="fas fa-check-circle"></i> <?= htmlspecialchars($_GET['success']) ?>
        </div>
    <?php endif; ?>
    
    <?php if (isset($_GET['error'])): ?>
        <div class="message error">
            <i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($_GET['error']) ?>
        </div>
    <?php endif; ?>

    <div class="repair-card">
        <!-- Repair Header -->
        <div class="repair-header">
            <div>
                <h2 style="margin-bottom: 10px;">Ticket #<?= $repair['id'] ?></h2>
                <span class="status-badge <?= $repair['status'] ?>">
                    <?= str_replace('_', ' ', $repair['status']) ?>
                </span>
            </div>
            <form method="POST" class="form-row">
                <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                <div>
                    <select name="status" style="min-width: 200px;">
                        <option value="pending" <?= $repair['status'] == 'pending' ? 'selected' : '' ?>>Pending</option>
                        <option value="approved" <?= $repair['status'] == 'approved' ? 'selected' : '' ?>>Approved</option>
                        <option value="in_progress" <?= $repair['status'] == 'in_progress' ? 'selected' : '' ?>>In Progress</option>
                        <option value="completed" <?= $repair['status'] == 'completed' ? 'selected' : '' ?>>Completed</option>
                        <option value="cancelled" <?= $repair['status'] == 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
                    </select>
                </div>
                <button type="submit" name="update_status" class="btn btn-primary">
                    <i class="fas fa-sync-alt"></i> Update Status
                </button>
            </form>
        </div>

        <!-- Customer Details -->
        <div class="detail-section">
            <div class="section-title">
                <h3><i class="fas fa-user-circle"></i> Customer Information</h3>
                <a href="customers.php?view=<?= $repair['user_id'] ?>" class="btn btn-primary">
                    <i class="fas fa-external-link-alt"></i> View Full Profile
                </a>
            </div>
            
            <div class="info-grid">
                <div class="info-card">
                    <h4><i class="fas fa-user"></i> Personal Details</h4>
                    <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 15px;">
                        <img src="../assets/avatars/<?= htmlspecialchars($repair['user_avatar'] ?? 'default.jpg') ?>" 
                             class="user-avatar" 
                             alt="<?= htmlspecialchars($repair['user_name']) ?>">
                        <div>
                            <p style="font-size: 1.2rem; font-weight: bold;"><?= htmlspecialchars($repair['user_name']) ?></p>
                            <p style="color: #666;">User ID: #<?= $repair['user_id'] ?></p>
                        </div>
                    </div>
                    <p><strong><i class="fas fa-envelope"></i> Email:</strong> <?= htmlspecialchars($repair['user_email']) ?></p>
                    <p><strong><i class="fas fa-phone"></i> Phone:</strong> <?= htmlspecialchars($repair['user_phone']) ?></p>
                </div>
                
                <div class="info-card">
                    <h4><i class="fas fa-map-marker-alt"></i> Service Address</h4>
                    <p><strong>Address:</strong> <?= htmlspecialchars($repair['address_line'] ?? 'Not provided') ?></p>
                    <p><strong>City:</strong> <?= htmlspecialchars($repair['city'] ?? '') ?></p>
                    <p><strong>State:</strong> <?= htmlspecialchars($repair['state'] ?? '') ?></p>
                    <p><strong>Postal Code:</strong> <?= htmlspecialchars($repair['postal_code'] ?? '') ?></p>
                    <p><strong>Country:</strong> <?= htmlspecialchars($repair['country'] ?? 'India') ?></p>
                </div>
                
                <div class="info-card">
                    <h4><i class="fas fa-clock"></i> Service Preferences</h4>
                    <p><strong>Contact Phone:</strong> <?= htmlspecialchars($repair['contact_phone'] ?? $repair['user_phone']) ?></p>
                    <p><strong>Preferred Time:</strong> <?= htmlspecialchars($repair['preferred_time'] ?? 'Not specified') ?></p>
                    <p><strong>Service Type:</strong> <?= htmlspecialchars(ucfirst($repair['service_type'] ?? 'Standard')) ?></p>
                    <p><strong>Submitted:</strong> <?= date('M j, Y - g:i A', strtotime($repair['created_at'])) ?></p>
                    <?php if ($repair['updated_at'] != $repair['created_at']): ?>
                        <p><strong>Last Updated:</strong> <?= date('M j, Y - g:i A', strtotime($repair['updated_at'])) ?></p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Device & Issue Details -->
        <div class="detail-section">
            <h3><i class="fas fa-mobile-alt"></i> Device & Issue Details</h3>
            <div class="info-grid">
                <div class="info-card">
                    <h4><i class="fas fa-info-circle"></i> Device Information</h4>
                    <p><strong>Brand:</strong> <?= htmlspecialchars(ucfirst($repair['brand'])) ?></p>
                    <p><strong>Model:</strong> <?= htmlspecialchars($repair['model']) ?></p>
                    <p><strong>Service Type:</strong> <?= htmlspecialchars(ucfirst($repair['device_type'])) ?></p>
                </div>
                
                <div class="info-card">
                    <h4><i class="fas fa-exclamation-circle"></i> Reported Issue</h4>
                    <div style="background: #fff9db; padding: 15px; border-radius: 8px; margin-top: 10px;">
                        <?= nl2br(htmlspecialchars($repair['issue'])) ?>
                    </div>
                </div>
                
                <div class="info-card">
                    <h4><i class="fas fa-sticky-note"></i> Additional Notes</h4>
                    <div style="background: #f8f9fa; padding: 15px; border-radius: 8px; margin-top: 10px;">
                        <?= nl2br(htmlspecialchars($repair['additional_notes'] ?? 'No additional notes provided.')) ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Cost Management -->
        <div class="detail-section">
            <h3><i class="fas fa-money-bill-wave"></i> Cost Management</h3>
            <form method="POST" class="cost-form">
                <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                <div>
                    <label>Estimated Cost (₹)</label>
                    <input type="number" name="estimated_cost" value="<?= $repair['estimated_cost'] ?? '' ?>" 
                           min="0" step="0.01" placeholder="Enter estimated cost">
                </div>
                <div>
                    <label>Actual Cost (₹)</label>
                    <input type="number" name="actual_cost" value="<?= $repair['actual_cost'] ?? '' ?>" 
                           min="0" step="0.01" placeholder="Enter actual cost">
                </div>
                <div>
                    <button type="submit" name="update_cost" class="btn btn-success" style="margin-top: 25px;">
                        <i class="fas fa-save"></i> Update Costs
                    </button>
                </div>
            </form>
            
            <?php if ($repair['estimated_cost'] || $repair['actual_cost']): ?>
            <div style="margin-top: 20px; padding: 15px; background: #f8f9fa; border-radius: var(--radius);">
                <h4><i class="fas fa-chart-bar"></i> Cost Summary</h4>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; margin-top: 10px;">
                    <?php if ($repair['estimated_cost']): ?>
                        <div style="background: #e3f2fd; padding: 10px; border-radius: 5px;">
                            <strong>Estimated:</strong> ₹<?= number_format($repair['estimated_cost'], 2) ?>
                        </div>
                    <?php endif; ?>
                    <?php if ($repair['actual_cost']): ?>
                        <div style="background: #e8f5e8; padding: 10px; border-radius: 5px;">
                            <strong>Actual:</strong> ₹<?= number_format($repair['actual_cost'], 2) ?>
                        </div>
                    <?php endif; ?>
                    <?php if ($repair['estimated_cost'] && $repair['actual_cost']): 
                        $difference = $repair['actual_cost'] - $repair['estimated_cost'];
                    ?>
                        <div style="background: <?= $difference > 0 ? '#ffebee' : '#e8f5e8'; ?>; padding: 10px; border-radius: 5px;">
                            <strong>Difference:</strong> 
                            <span style="color: <?= $difference > 0 ? '#f44336' : '#4CAF50'; ?>">
                                ₹<?= number_format(abs($difference), 2) ?> 
                                (<?= $difference > 0 ? 'Over Budget' : 'Under Budget' ?>)
                            </span>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            <?php endif; ?>
        </div>

        <!-- Damage Images -->
        <div class="detail-section">
            <h3><i class="fas fa-images"></i> Damage Images Uploaded by User</h3>
            <?php if ($repairImages): ?>
                <div class="image-gallery">
                    <?php foreach ($repairImages as $img): ?>
                        <div class="image-item">
                            <img src="../uploads/repair_images/<?= $img['image_name'] ?>" 
                                 onclick="viewImg(this.src)"
                                 alt="Damage Image <?= $img['id'] ?>">
                            <div class="image-meta">
                                <div><i class="far fa-calendar"></i> <?= date('M d, Y', strtotime($img['uploaded_at'])) ?></div>
                                <div><i class="far fa-clock"></i> <?= date('g:i A', strtotime($img['uploaded_at'])) ?></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p style="color: #999; margin-top: 10px; padding: 20px; background: #f8f9fa; border-radius: var(--radius); text-align: center;">
                    <i class="fas fa-image" style="font-size: 2rem; margin-bottom: 10px; display: block; color: #ccc;"></i>
                    No images uploaded by user.
                </p>
            <?php endif; ?>
        </div>

        <!-- Internal Notes -->
        <div class="detail-section">
            <h3><i class="fas fa-sticky-note"></i> Internal Notes</h3>
            <div style="margin: 15px 0;">
                <?php foreach ($notes as $n): ?>
                    <div class="note-box">
                        <?= nl2br(htmlspecialchars($n['note'])) ?>
                        <div class="note-meta">
                            <span><?= date('M j, Y g:i A', strtotime($n['created_at'])) ?></span>
                            <span>Note ID: #<?= $n['id'] ?></span>
                        </div>
                    </div>
                <?php endforeach; ?>
                
                <?php if (empty($notes)): ?>
                    <p style="color: #999; text-align: center; padding: 20px;">No internal notes yet.</p>
                <?php endif; ?>
            </div>
            
            <form method="POST">
                <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                <textarea name="note_content" rows="3" placeholder="Enter progress update, technician notes, or customer communication..."></textarea>
                <button type="submit" name="add_note" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Add Note
                </button>
            </form>
        </div>

        <!-- Customer Feedback -->
        <?php if ($feedback): ?>
        <div class="detail-section">
            <h3><i class="fas fa-star"></i> Customer Feedback</h3>
            <div class="info-card">
                <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 15px;">
                    <div style="font-size: 2rem; color: #FFD700;">
                        <?php for ($i = 1; $i <= 5; $i++): ?>
                            <i class="fas fa-star<?= $i <= $feedback['rating'] ? '' : '-o' ?>"></i>
                        <?php endfor; ?>
                    </div>
                    <div>
                        <strong>Rating: <?= $feedback['rating'] ?>/5</strong><br>
                        <small>Submitted: <?= date('M j, Y', strtotime($feedback['created_at'])) ?></small>
                    </div>
                </div>
                <?php if ($feedback['comment']): ?>
                    <div style="background: white; padding: 15px; border-radius: var(--radius); border: 1px solid var(--border);">
                        <p style="font-style: italic;">"<?= htmlspecialchars($feedback['comment']) ?>"</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- Image Modal -->
<div id="imageModal">
    <span class="close-modal" onclick="document.getElementById('imageModal').style.display='none'">&times;</span>
    <img id="modalImg">
</div>

<script>
    function viewImg(src) {
        const modal = document.getElementById('imageModal');
        const modalImg = document.getElementById('modalImg');
        modal.style.display = "flex";
        modalImg.src = src;
    }
    
    // Close modal on click outside image or ESC key
    window.onclick = function(event) {
        if (event.target == document.getElementById('imageModal')) {
            document.getElementById('imageModal').style.display = "none";
        }
    }
    
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            document.getElementById('imageModal').style.display = "none";
        }
    });
    
    // Auto-focus on note textarea
    document.addEventListener('DOMContentLoaded', function() {
        const noteTextarea = document.querySelector('textarea[name="note_content"]');
        if (noteTextarea) {
            noteTextarea.focus();
        }
        
        // Show success message with timeout
        const successMsg = document.querySelector('.message.success');
        if (successMsg) {
            setTimeout(() => {
                successMsg.style.opacity = '0';
                successMsg.style.transition = 'opacity 0.5s';
                setTimeout(() => successMsg.remove(), 500);
            }, 5000);
        }
    });
</script>

</body>
</html>
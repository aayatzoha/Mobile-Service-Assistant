<?php
session_start();
require_once '../includes/config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Get repair ID from URL
$repair_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Fetch repair request details
$stmt = $conn->prepare("SELECT * FROM repair_requests WHERE id = ? AND user_id = ?");
$stmt->execute([$repair_id, $_SESSION['user_id']]);
$repair = $stmt->fetch();

// If repair not found or doesn't belong to user, redirect
if (!$repair) {
    redirectWith('dashboard.php', 'Repair request not found', 'error');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Repair Details - Mobile Repair Services</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <div class="user-dashboard">
        <header class="dashboard-header">
            <h1>Repair Details</h1>
            <nav>
                <a href="dashboard.php">← Back to Dashboard</a>
                <a href="../index.php">Home</a>
                <a href="../logout.php">Logout</a>
            </nav>
        </header>
        
        <main class="dashboard-content">
            <div class="repair-detail-card">
                <div class="repair-header">
                    <span class="repair-id">#<?= $repair['id'] ?></span>
                    <span class="repair-status <?= $repair['status'] ?>"><?= ucfirst($repair['status']) ?></span>
                </div>
                <div class="repair-details">
                    <div class="detail-group">
                        <h3>Device Information</h3>
                        <p><strong>Brand:</strong> <?= htmlspecialchars($repair['brand']) ?></p>
                        <p><strong>Model:</strong> <?= htmlspecialchars($repair['model']) ?></p>
                        <p><strong>Service Type:</strong> <?= ucfirst($repair['device_type']) ?></p>
                    </div>
                    <div class="detail-group">
                        <h3>Issue Description</h3>
                        <p><?= htmlspecialchars($repair['issue']) ?></p>
                    </div>
                    <!-- Add after the detail-group divs -->
                    <div class="detail-group">
                        <h3>Repair Progress</h3>
                        <div class="repair-timeline">
                            <div class="timeline-item <?= in_array($repair['status'], ['pending', 'approved', 'in_progress', 'completed']) ? 'active' : '' ?>">
                                <div class="timeline-icon">✓</div>
                                <div class="timeline-content">
                                    <h4>Request Received</h4>
                                    <p><?= date('F j, Y', strtotime($repair['created_at'])) ?></p>
                                </div>
                            </div>
                            <div class="timeline-item <?= in_array($repair['status'], ['approved', 'in_progress', 'completed']) ? 'active' : '' ?>">
                                <div class="timeline-icon">✓</div>
                                <div class="timeline-content">
                                    <h4>Approved</h4>
                                    <p><?= $repair['status'] == 'pending' ? 'Pending' : 'Your repair request has been approved' ?></p>
                                </div>
                            </div>
                            <div class="timeline-item <?= in_array($repair['status'], ['in_progress', 'completed']) ? 'active' : '' ?>">
                                <div class="timeline-icon">🔧</div>
                                <div class="timeline-content">
                                    <h4>In Progress</h4>
                                    <p><?= $repair['status'] == 'in_progress' ? 'Your device is being repaired' : ($repair['status'] == 'completed' ? 'Completed' : 'Waiting') ?></p>
                                </div>
                            </div>
                            <div class="timeline-item <?= $repair['status'] == 'completed' ? 'active' : '' ?>">
                                <div class="timeline-icon">🎉</div>
                                <div class="timeline-content">
                                    <h4>Completed</h4>
                                    <p><?= $repair['status'] == 'completed' ? 'Your device has been repaired' : 'Waiting' ?></p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="detail-group">
                        <h3>Request Information</h3>
                        <p><strong>Submitted:</strong> <?= date('F j, Y g:i A', strtotime($repair['created_at'])) ?></p>
                        <p><strong>Status:</strong> <?= ucfirst($repair['status']) ?></p>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
<!-- Add after the repair-details div for completed repairs -->
<?php if ($repair['status'] == 'completed'): ?>
    <div class="detail-group">
        <h3>Feedback</h3>
        <?php
        // Check if feedback already exists
        $feedbackStmt = $conn->prepare("SELECT * FROM repair_feedback WHERE repair_id = ?");
        $feedbackStmt->execute([$repair_id]);
        $feedback = $feedbackStmt->fetch();
        
        if ($feedback): ?>
            <div class="feedback-display">
                <div class="rating">
                    <?php for ($i = 1; $i <= 5; $i++): ?>
                        <span class="star <?= $i <= $feedback['rating'] ? 'filled' : '' ?>">★</span>
                    <?php endfor; ?>
                </div>
                <p class="feedback-comment"><?= htmlspecialchars($feedback['comment']) ?></p>
                <p class="feedback-date">Submitted on <?= date('F j, Y', strtotime($feedback['created_at'])) ?></p>
            </div>
        <?php else: ?>
            <form method="POST" action="submit_feedback.php" class="feedback-form">
                <input type="hidden" name="repair_id" value="<?= $repair_id ?>">
                <div class="rating-select">
                    <p>How would you rate our service?</p>
                    <div class="stars">
                        <?php for ($i = 5; $i >= 1; $i--): ?>
                            <input type="radio" id="star<?= $i ?>" name="rating" value="<?= $i ?>" />
                            <label for="star<?= $i ?>">★</label>
                        <?php endfor; ?>
                    </div>
                </div>
                <div class="form-group">
                    <label for="comment">Comments (optional)</label>
                    <textarea id="comment" name="comment" rows="4" placeholder="Tell us about your experience"></textarea>
                </div>
                <button type="submit" class="btn-primary">Submit Feedback</button>
            </form>
        <?php endif; ?>
    </div>
<?php endif; ?>
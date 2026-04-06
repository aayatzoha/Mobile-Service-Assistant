<?php
session_start();
require_once '../includes/config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Fetch user profile
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

// Handle profile update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);

    // Address fields
    $address_line = trim($_POST['address_line']);
    $city = trim($_POST['city']);
    $state = trim($_POST['state']);
    $postal_code = trim($_POST['postal_code']);

    // Password fields
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    $updates = [];
    $params = [];

    // ================= Avatar Upload =================
    if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] === 0) {

        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $filename = $_FILES['avatar']['name'];
        $filetype = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

        if (in_array($filetype, $allowed)) {

            if ($_FILES['avatar']['size'] <= 2 * 1024 * 1024) {

                $newname = 'user_' . $_SESSION['user_id'] . '_' . time() . '.' . $filetype;
                $target = '../assets/avatars/' . $newname;

                if (move_uploaded_file($_FILES['avatar']['tmp_name'], $target)) {

                    $updates[] = "avatar = ?";
                    $params[] = $newname;

                    if ($user['avatar'] !== 'default.jpg' && file_exists('../assets/avatars/' . $user['avatar'])) {
                        unlink('../assets/avatars/' . $user['avatar']);
                    }

                } else {
                    $error = "Failed to upload profile picture";
                }

            } else {
                $error = "Image size must be less than 2MB";
            }

        } else {
            $error = "Invalid image format";
        }
    }

    // ================= Email Validation =================
    if ($email !== $user['email']) {
        $check = $conn->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
        $check->execute([$email, $_SESSION['user_id']]);
        if ($check->fetch()) {
            $error = "Email already in use";
        } else {
            $updates[] = "email = ?";
            $params[] = $email;
        }
    }

    // ================= Basic Fields =================
    $updates[] = "name = ?";
    $params[] = $name;

    $updates[] = "phone = ?";
    $params[] = $phone;

    // ================= Address Fields =================
    $updates[] = "address_line = ?";
    $params[] = $address_line;

    $updates[] = "city = ?";
    $params[] = $city;

    $updates[] = "state = ?";
    $params[] = $state;

    $updates[] = "postal_code = ?";
    $params[] = $postal_code;

    // ================= Password Update =================
    if (!empty($current_password) || !empty($new_password)) {

        if (!password_verify($current_password, $user['password'])) {
            $error = "Current password is incorrect";
        } elseif ($new_password !== $confirm_password) {
            $error = "New passwords do not match";
        } elseif (strlen($new_password) < 6) {
            $error = "Password must be at least 6 characters";
        } else {
            $updates[] = "password = ?";
            $params[] = password_hash($new_password, PASSWORD_DEFAULT);
        }
    }

    // ================= Update Database =================
    if (!isset($error) && !empty($updates)) {

        $params[] = $_SESSION['user_id'];
        $sql = "UPDATE users SET " . implode(", ", $updates) . " WHERE id = ?";

        try {
            $stmt = $conn->prepare($sql);
            if ($stmt->execute($params)) {
                $_SESSION['message'] = "Profile updated successfully";
                $_SESSION['message_type'] = "success";
                header("Location: profile.php");
                exit();
            }
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $error = "Failed to update profile";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Profile - Mobile Repair Services</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../style.css">
</head>
<body>

<div class="user-dashboard">
    <header class="dashboard-header">
        <h1>Edit Profile</h1>
        <nav>
            <a href="dashboard.php">← Back to Dashboard</a>
            <a href="../index.php">Home</a>
            <a href="../logout.php">Logout</a>
        </nav>
    </header>

    <main class="dashboard-content">
        <div class="profile-edit-card">

            <?php if (isset($error)): ?>
                <div class="error-message"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <?php if (isset($_SESSION['message'])): ?>
                <div class="<?= $_SESSION['message_type'] ?>-message">
                    <?= htmlspecialchars($_SESSION['message']) ?>
                </div>
                <?php unset($_SESSION['message'], $_SESSION['message_type']); ?>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data" class="profile-form">

                <!-- Avatar -->
                <div class="avatar-upload">
                    <div class="avatar-preview">
                        <img id="avatar-preview"
                             src="../assets/avatars/<?= htmlspecialchars($user['avatar'] ?? 'default.jpg') ?>"
                             alt="Profile Picture">
                    </div>
                    <input type="file" name="avatar" accept=".jpg,.jpeg,.png,.gif" onchange="previewImage(this)">
                </div>

                <!-- Basic Info -->
                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" name="name" value="<?= htmlspecialchars($user['name']) ?>" required>
                </div>

                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required>
                </div>

                <div class="form-group">
                    <label>Phone</label>
                    <input type="tel" name="phone" value="<?= htmlspecialchars($user['phone']) ?>" required>
                </div>

                <!-- Address -->
                <h3>Address Details</h3>

                <div class="form-group">
                    <label>Address</label>
                    <textarea name="address_line" rows="3" required><?= htmlspecialchars($user['address_line'] ?? '') ?></textarea>
                </div>

                <div class="form-group">
                    <label>City</label>
                    <input type="text" name="city" value="<?= htmlspecialchars($user['city'] ?? '') ?>" required>
                </div>

                <div class="form-group">
                    <label>State</label>
                    <input type="text" name="state" value="<?= htmlspecialchars($user['state'] ?? '') ?>" required>
                </div>

                <div class="form-group">
                    <label>Postal Code</label>
                    <input type="text" name="postal_code" value="<?= htmlspecialchars($user['postal_code'] ?? '') ?>" required>
                </div>

                <!-- Password -->
                <h3>Change Password</h3>
                <p class="form-hint">Leave blank to keep current password</p>

                <div class="form-group">
                    <input type="password" name="current_password" placeholder="Current Password">
                </div>

                <div class="form-group">
                    <input type="password" name="new_password" placeholder="New Password">
                </div>

                <div class="form-group">
                    <input type="password" name="confirm_password" placeholder="Confirm New Password">
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn-primary">Save Changes</button>
                    <a href="dashboard.php" class="btn-secondary">Cancel</a>
                </div>

            </form>
        </div>
    </main>
</div>

<script>
function previewImage(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => document.getElementById('avatar-preview').src = e.target.result;
        reader.readAsDataURL(input.files[0]);
    }
}
</script>

</body>
</html>

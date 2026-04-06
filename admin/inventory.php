<?php
session_start();
require_once '../includes/config.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

if (isset($_POST['add_part'])) {
    $stmt = $conn->prepare(
        "INSERT INTO parts (name, category, compatible_with, quantity, price)
         VALUES (?, ?, ?, ?, ?)"
    );
    $stmt->execute([
        trim($_POST['name']),
        trim($_POST['category']),
        trim($_POST['compatible_with']),
        (int)$_POST['quantity'],
        (float)$_POST['price']
    ]);
    header("Location: inventory.php?added=1");
    exit();
}

if (isset($_POST['update_quantity'])) {
    $stmt = $conn->prepare("UPDATE parts SET quantity = ? WHERE id = ?");
    $stmt->execute([(int)$_POST['quantity'], (int)$_POST['part_id']]);
    header("Location: inventory.php?updated=1");
    exit();
}

$parts = $conn->query("SELECT * FROM parts ORDER BY category, name")->fetchAll();
$lowStockCount = $conn->query("SELECT COUNT(*) FROM parts WHERE quantity <= 5")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Inventory Management</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
body{
    font-family:'Segoe UI',Tahoma,sans-serif;
    background:#f4f6fb;
    margin:0;
}
.admin-dashboard{
    max-width:1400px;
    margin:auto;
    padding:1.5rem;
}
.dashboard-header{
    background:linear-gradient(135deg,#1f2937,#4361ee);
    color:#fff;
    padding:1.5rem 2rem;
    border-radius:16px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:2rem;
}
.dashboard-header nav a{
    color:#fff;
    margin-left:1rem;
    text-decoration:none;
    font-weight:500;
}
.dashboard-header nav a:hover{text-decoration:underline}

/* Alerts */
.alert{
    padding:1rem;
    border-radius:12px;
    margin-bottom:1rem;
    font-weight:600;
}
.success{background:#e8f9f1;color:#27ae60}
.warning{background:#fff3cd;color:#856404}

/* Grid */
.inventory-grid{
    display:grid;
    grid-template-columns:360px 1fr;
    gap:2rem;
}

/* Form */
.add-part-form, .inventory-list{
    background:#fff;
    padding:1.8rem;
    border-radius:18px;
    box-shadow:0 10px 25px rgba(0,0,0,.08);
}
.form-group{margin-bottom:1rem}
label{font-weight:600;display:block;margin-bottom:.3rem}
input,select{
    width:100%;
    padding:.7rem 1rem;
    border-radius:10px;
    border:1px solid #ddd;
}
input:focus,select:focus{
    outline:none;
    border-color:#4361ee;
}

/* Buttons */
.btn-primary{
    width:100%;
    padding:.8rem;
    background:#4361ee;
    color:#fff;
    border:none;
    border-radius:25px;
    font-weight:600;
    cursor:pointer;
}
.btn-primary:hover{background:#3a56d4}

.btn-update{
    background:#4caf50;
    color:#fff;
    border:none;
    padding:.4rem .8rem;
    border-radius:8px;
    cursor:pointer;
}
.btn-update:hover{background:#3e8e41}

.btn-view{
    background:#6c757d;
    color:#fff;
    padding:.4rem .8rem;
    border-radius:8px;
    text-decoration:none;
}
.btn-view:hover{background:#5a6268}

/* Table */
.table-container{overflow-x:auto}
table{
    width:100%;
    border-collapse:collapse;
}
th,td{
    padding:.8rem;
    border-bottom:1px solid #eee;
}
th{background:#f1f3f8}
.low-stock{background:#fff0f0}

.quantity-form{
    display:flex;
    gap:.5rem;
}
.quantity-input{width:70px}

/* Responsive */
@media(max-width:900px){
    .inventory-grid{grid-template-columns:1fr}
}
</style>
</head>

<body>

<div class="admin-dashboard">

<header class="dashboard-header">
    <h1>Inventory Management</h1>
    <nav>
        <a href="dashboard.php">Dashboard</a>
        <a href="../index.php">Home</a>
        <a href="../logout.php">Logout</a>
    </nav>
</header>

<?php if (isset($_GET['added'])): ?>
<div class="alert success">New part added successfully!</div>
<?php endif; ?>

<?php if (isset($_GET['updated'])): ?>
<div class="alert success">Inventory updated successfully!</div>
<?php endif; ?>

<?php if ($lowStockCount > 0): ?>
<div class="alert warning"><?= $lowStockCount ?> items are low in stock (≤ 5)</div>
<?php endif; ?>

<div class="inventory-grid">

<section class="add-part-form">
<h2>Add New Part</h2>
<form method="POST">
    <div class="form-group">
        <label>Part Name</label>
        <input type="text" name="name" required>
    </div>
    <div class="form-group">
        <label>Category</label>
        <select name="category" required>
            <option value="">Select</option>
            <option value="screen">Screen</option>
            <option value="battery">Battery</option>
            <option value="charging_port">Charging Port</option>
            <option value="camera">Camera</option>
            <option value="speaker">Speaker</option>
            <option value="other">Other</option>
        </select>
    </div>
    <div class="form-group">
        <label>Compatible With</label>
        <input type="text" name="compatible_with">
    </div>
    <div class="form-group">
        <label>Quantity</label>
        <input type="number" name="quantity" min="0" required>
    </div>
    <div class="form-group">
        <label>Price (₹)</label>
        <input type="number" name="price" min="0" step="0.01" required>
    </div>
    <button name="add_part" class="btn-primary">Add Part</button>
</form>
</section>

<section class="inventory-list">
<h2>Current Inventory</h2>
<div class="table-container">
<table>
<thead>
<tr>
<th>ID</th><th>Name</th><th>Category</th><th>Compatible</th>
<th>Quantity</th><th>Price</th><th>Action</th>
</tr>
</thead>
<tbody>
<?php foreach($parts as $part): ?>
<tr class="<?= $part['quantity'] <= 5 ? 'low-stock' : '' ?>">
<td>#<?= $part['id'] ?></td>
<td><?= htmlspecialchars($part['name']) ?></td>
<td><?= ucfirst($part['category']) ?></td>
<td><?= htmlspecialchars($part['compatible_with']) ?></td>
<td>
<form method="POST" class="quantity-form" onsubmit="return confirmUpdate()">
<input type="hidden" name="part_id" value="<?= $part['id'] ?>">
<input type="number" name="quantity" value="<?= $part['quantity'] ?>" class="quantity-input">
<button name="update_quantity" class="btn-update">Update</button>
</form>
</td>
<td>₹<?= number_format($part['price'],2) ?></td>
<td><a href="part_history.php?id=<?= $part['id'] ?>" class="btn-view">History</a></td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>
</section>

</div>
</div>

<script>
function confirmUpdate(){
    return confirm("Are you sure you want to update this quantity?");
}
</script>

</body>
</html>

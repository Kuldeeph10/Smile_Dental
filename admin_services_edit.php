<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("login.php");
    exit;
}
include 'db.php';
include 'admin_header.php';

$id = intval($_GET['id']);

// Handle form submission
if (isset($_POST['update'])) {
    $name = trim($_POST['name']);
    $icon = trim($_POST['icon']);
    $duration = trim($_POST['duration']);
    $price = intval($_POST['price']);
    $description = trim($_POST['description']);

    $stmt = $conn->prepare("UPDATE services SET name=?, icon=?, duration=?, price=?, description=? WHERE id=?");
    $stmt->bind_param("sssisi", $name, $icon, $duration, $price, $description, $id);
    $stmt->execute();

    header("Location: admin_index.php?page=services");
    exit;
}

// Fetch existing service
$stmt = $conn->prepare("SELECT * FROM services WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$service = $result->fetch_assoc();

if (!$service) {
    echo "<div class='alert alert-danger'>Service not found!</div>";
    include 'includes/admin_footer.php';
    exit;
}
?>

<div class="container py-4">
    <h3>Edit Service</h3>

    <form method="POST">
        <div class="row g-3 mt-3">
            <div class="col-md-6">
                <label>Service Name</label>
                <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($service['name']) ?>"
                    required>
            </div>
            <div class="col-md-6">
                <label>Bootstrap Icon Class</label>
                <input type="text" name="icon" class="form-control" value="<?= htmlspecialchars($service['icon']) ?>">
            </div>
            <div class="col-md-6">
                <label>Duration</label>
                <input type="text" name="duration" class="form-control"
                    value="<?= htmlspecialchars($service['duration']) ?>" required>
            </div>
            <div class="col-md-6">
                <label>Price (₹)</label>
                <input type="number" name="price" class="form-control" value="<?= $service['price'] ?>" required>
            </div>
            <div class="col-12">
                <label>Description</label>
                <textarea name="description" class="form-control" rows="4"
                    required><?= htmlspecialchars($service['description']) ?></textarea>
            </div>
            <div class="col-12">
                <button type="submit" name="update" class="btn btn-primary">Update Service</button>
                <a href="admin_services_edit.php" class="btn btn-secondary">Cancel</a>
            </div>
        </div>
    </form>
</div>
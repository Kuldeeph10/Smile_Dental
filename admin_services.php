<?php
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
  header("Location: login.php");
  exit;
}
include 'db.php';
?>

<div class="container py-4">
  <h3 class="mb-4">Manage Services</h3>

  <!-- Add New Service Form -->
  <div class="card mb-4">
    <div class="card-header">Add New Service</div>
    <div class="card-body">
      <form method="POST" action="services_add.php">
        <div class="row g-3">
          <div class="col-md-6">
            <input type="text" name="name" class="form-control" placeholder="Service Name" required>
          </div>
          <div class="col-md-6">
            <input type="text" name="icon" class="form-control" placeholder="Bootstrap Icon class (e.g., bi bi-stars)">
          </div>
          <div class="col-md-6">
            <input type="text" name="duration" class="form-control" placeholder="Duration (e.g., 45 mins)" required>
          </div>
          <div class="col-md-6">
            <input type="number" name="price" class="form-control" placeholder="Price (in ₹)" required>
          </div>
          <div class="col-12">
            <textarea name="description" rows="3" class="form-control" placeholder="Description" required></textarea>
          </div>
          <div class="col-12">
            <button type="submit" name="add" class="btn btn-success">Add Service</button>
          </div>
        </div>
      </form>
    </div>
  </div>

  <!-- Services List -->
  <div class="card">
    <div class="card-header">All Services</div>
    <div class="card-body p-0">
      <div class="table-responsive">
        <table class="table table-bordered mb-0">
          <thead class="table-light">
            <tr>
              <th>Name</th>
              <th>Price</th>
              <th>Duration</th>
              <th>Icon</th>
              <th>Description</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $result = $conn->query("SELECT * FROM services ORDER BY id DESC");
            while ($row = $result->fetch_assoc()):
            ?>
            <tr>
              <td><?= htmlspecialchars($row['name']) ?></td>
              <td>₹<?= number_format($row['price']) ?></td>
              <td><?= $row['duration'] ?></td>
              <td><i class="<?= $row['icon'] ?>"></i></td>
              <td><?= htmlspecialchars($row['description']) ?></td>
              <td>
                <a href="admin_services_edit.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                <a href="admin_services_delete.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this service?')">Delete</a>
              </td>
            </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>


<?php
include 'db.php'; 
// Delete user if requested
if (isset($_GET['delete'])) {
  $uid = intval($_GET['delete']);
  if ($uid != 1) { // optionally prevent deleting superadmin
    $conn->query("DELETE FROM users WHERE id = $uid");
    echo "<div class='alert alert-danger'>User deleted.</div>";
  }
}

// Pagination setup
$limit = 10;
$page = isset($_GET['p']) && is_numeric($_GET['p']) ? $_GET['p'] : 1;
$offset = ($page - 1) * $limit;

$total_users = $conn->query("SELECT COUNT(*) AS total FROM users")->fetch_assoc()['total'];
$total_pages = ceil($total_users / $limit);

$result = $conn->query("SELECT * FROM users ORDER BY created_at DESC LIMIT $limit OFFSET $offset");
?>


<h3 class="mb-4">Registered Users</h3>
<a href="admin_index.php" class="btn btn-sm btn-outline-secondary mb-3">
  <i class="bi bi-arrow-left"></i> Go Back
</a>

<input type="text" id="userSearch" class="form-control mb-3" placeholder="Search users by name or email...">

<?php if ($result->num_rows > 0): ?>
  <div class="table-responsive">
    <table class="table table-bordered table-hover text-center align-middle" id="userTable">
      <thead class="table-dark">
        <tr>
          <th>#</th>
          <th>Name</th>
          <th>Email</th>
          <th>Role</th>
          <th>Registered</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php $i = $offset + 1; while ($row = $result->fetch_assoc()): ?>
          <tr>
            <td><?= $i++ ?></td>
            <td><?= htmlspecialchars($row['name']) ?></td>
            <td><?= htmlspecialchars($row['email']) ?></td>
            <td>
              <span class="badge <?= $row['role'] === 'admin' ? 'bg-danger' : 'bg-info' ?>">
                <?= ucfirst($row['role']) ?>
              </span>
            </td>
            <td><?= date("d M Y", strtotime($row['created_at'])) ?></td>
            <td>
              <?php if ($row['role'] !== 'admin'): ?>
                <a href="index.php?page=users&delete=<?= $row['id'] ?>&p=<?= $page ?>" class="btn btn-sm btn-danger"
                   onclick="return confirm('Delete this user?');">
                  Delete
                </a>
              <?php else: ?>
                <span class="text-muted">N/A</span>
              <?php endif; ?>
            </td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
<?php else: ?>
  <p class="text-center text-muted">No users found.</p>
<?php endif; ?>

<script>
  document.getElementById("userSearch").addEventListener("keyup", function () {
    let value = this.value.toLowerCase();
    document.querySelectorAll("#userTable tbody tr").forEach(row => {
      row.style.display = row.innerText.toLowerCase().includes(value) ? "" : "none";
    });
  });
</script>

<?php
include 'db.php';

// Delete message
if (isset($_GET['delete'])) {
  $id = intval($_GET['delete']);
  $conn->query("DELETE FROM messages WHERE id=$id");
  echo "<div class='alert alert-danger'>Message deleted.</div>";
}

// Pagination
$limit = 10;
$page = isset($_GET['p']) && is_numeric($_GET['p']) ? $_GET['p'] : 1;
$offset = ($page - 1) * $limit;

$total_msgs = $conn->query("SELECT COUNT(*) AS total FROM messages")->fetch_assoc()['total'];
$total_pages = ceil($total_msgs / $limit);

$result = $conn->query("SELECT * FROM messages ORDER BY created_at DESC LIMIT $limit OFFSET $offset");
?>

<h3 class="mb-4">Inbox Messages</h3>
<a href="admin_index.php" class="btn btn-sm btn-outline-secondary mb-3">
  <i class="bi bi-arrow-left"></i> Go Back
</a>

<input type="text" id="messageSearch" class="form-control mb-3" placeholder="Search by name, email, or subject...">

<?php if ($result->num_rows > 0): ?>
  <div class="table-responsive">
    <table class="table table-bordered table-hover align-middle text-center" id="messageTable">
      <thead class="table-secondary">
        <tr>
          <th>#</th>
          <th>Name</th>
          <th>Email</th>
          <th>Subject</th>
          <th>Message</th>
          <th>Sent</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php $i = $offset + 1; while ($row = $result->fetch_assoc()): ?>
          <tr>
            <td><?= $i++ ?></td>
            <td><?= htmlspecialchars($row['name']) ?></td>
            <td><?= htmlspecialchars($row['email']) ?></td>
            <td><?= htmlspecialchars($row['subject']) ?></td>
            <td class="text-start"><?= nl2br(htmlspecialchars($row['message'])) ?></td>
            <td><?= date("d M Y, h:i A", strtotime($row['created_at'])) ?></td>
            <td>
              <a href="index.php?page=messages&delete=<?= $row['id'] ?>&p=<?= $page ?>" class="btn btn-sm btn-danger"
                 onclick="return confirm('Delete this message?');">
                Delete
              </a>
            </td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
<?php else: ?>
  <p class="text-muted text-center">No messages found.</p>
<?php endif; ?>

<?php if ($total_pages > 1): ?>
  <nav>
    <ul class="pagination justify-content-center mt-3">
      <?php for ($i = 1; $i <= $total_pages; $i++): ?>
        <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
          <a class="page-link" href="index.php?page=messages&p=<?= $i ?>"><?= $i ?></a>
        </li>
      <?php endfor; ?>
    </ul>
  </nav>
<?php endif; ?>

<script>
  document.getElementById("messageSearch").addEventListener("keyup", function () {
    const value = this.value.toLowerCase();
    document.querySelectorAll("#messageTable tbody tr").forEach(row => {
      row.style.display = row.innerText.toLowerCase().includes(value) ? "" : "none";
    });
  });
</script>

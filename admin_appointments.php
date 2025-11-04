<?php
include 'db.php';
?>

<h3 class="mb-4">Appointments</h3>
<a href="admin_index.php" class="btn btn-sm btn-outline-secondary mb-3">
  <i class="bi bi-arrow-left"></i> Go Back
</a>

<?php
// Handle confirm
if (isset($_GET['confirm'])) {
  $id = intval($_GET['confirm']);
  $conn->query("UPDATE appointments SET status='confirmed' WHERE id=$id");
  echo "<div class='alert alert-success'>Appointment confirmed.</div>";
}

// Handle delete
if (isset($_GET['delete'])) {
  $id = intval($_GET['delete']);
  $conn->query("DELETE FROM appointments WHERE id=$id");
  echo "<div class='alert alert-danger'>Appointment deleted.</div>";
}

// Fetch appointments
$result = $conn->query("SELECT * FROM appointments ORDER BY date DESC, time DESC");
?>

<?php if ($result->num_rows > 0): ?>
  <input type="text" id="appointmentSearch" class="form-control mb-3" placeholder="Search by name, email, or date...">

  <div class="table-responsive">
    <table class="table table-bordered table-hover text-center align-middle id=appointmentTable">
      <thead class="table-primary">
        <tr>
          <th>#</th>
          <th>Patient Name</th>
          <th>Email</th>
          <th>Phone</th>
          <th>Date</th>
          <th>Time</th>
          <th>Message</th>
          <th>Status</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php $i = 1;
        while ($row = $result->fetch_assoc()): ?>
          <tr>
            <td><?= $i++ ?></td>
            <td><?= htmlspecialchars($row['name']) ?></td>
            <td><?= htmlspecialchars($row['email']) ?></td>
            <td><?= htmlspecialchars($row['phone']) ?></td>
            <td><?= $row['date'] ?></td>
            <td><?= date("h:i A", strtotime($row['time'])) ?></td>
            <td><?= nl2br(htmlspecialchars($row['message'])) ?></td>
            <td>
              <?php if ($row['status'] === 'confirmed'): ?>
                <span class="badge bg-success">Confirmed</span>
              <?php else: ?>
                <span class="badge bg-warning text-dark">Pending</span>
              <?php endif; ?>
            </td>
            <td>
              <?php if ($row['status'] !== 'confirmed'): ?>
                <a href="admin_index.php?page=appointments&confirm=<?= $row['id'] ?>" class="btn btn-sm btn-success mb-1">
                  Confirm
                </a>
              <?php endif; ?>
              <a href="admin_index.php?page=appointments&delete=<?= $row['id'] ?>" class="btn btn-sm btn-danger"
                onclick="return confirm('Are you sure you want to delete this appointment?');">
                Delete
              </a>
            </td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
    <script>
      document.getElementById("appointmentSearch").addEventListener("keyup", function () {
        let value = this.value.toLowerCase();
        let rows = document.querySelectorAll("#appointmentTable tbody tr");

        rows.forEach(row => {
          let text = row.innerText.toLowerCase();
          row.style.display = text.includes(value) ? "" : "none";
        });
      });
    </script>
  </div>
<?php else: ?>
  <p class="text-center text-muted">No appointments found.</p>
<?php endif; ?>
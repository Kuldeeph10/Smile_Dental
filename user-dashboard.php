<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'user') {
  header('Location: ../login.php');
  exit;
}
include 'header.php';
?>

<div class="container py-5">
  <h2 class="text-center text-primary">User Dashboard</h2>
  <p class="text-center">Hello, <strong><?php echo $_SESSION['username']; ?></strong>!</p>

  <div class="row text-center mt-4">
    <div class="col-md-4 offset-md-4">
      <div class="card shadow-sm">
        <div class="card-body">
          <h5 class="card-title">Book New Appointment</h5>
          <p class="card-text">Quickly book your next dental checkup.</p>
          <a href="../appointment.php" class="btn btn-primary">Book Now</a>
        </div>
      </div>
    </div>
  </div>
</div>

<?php include 'footer.php'; ?>

<?php
include 'admin_auth.php';
include 'admin_header.php';

$page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';

switch ($page) {
  case 'appointments':
    include 'admin_appointments.php';
    break;
  case 'users':
    include 'admin_users.php';
    break;
  case 'messages':
    include 'admin_messages.php';
    break;
  case 'services':
    include 'admin_services.php';
    break;
  default:
    ?>
    <h2>Welcome, <?= $_SESSION['username']; ?> 👋</h2>
    <p>This is your admin control panel.</p>
    <div class="row mt-4">
      <div class="col-md-4">
        <div class="card">
          <div class="card-body">
            <h5>Manage Appointments</h5>
            <a href="?page=appointments" class="btn btn-primary">Open</a>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card">
          <div class="card-body">
            <h5>Manage Users</h5>
            <a href="?page=users" class="btn btn-primary">Open</a>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card">
          <div class="card-body">
            <h5>Check Messages</h5>
            <a href="?page=messages" class="btn btn-primary">Open</a>
          </div>
        </div>
      </div>
      <div class="col-md-4 mt-2">
        <div class="card">
          <div class="card-body">
            <h5>Check Services</h5>
            <a href="?page=services" class="btn btn-primary">Open</a>
          </div>
        </div>
      </div>
    </div>
  <?php
}

?>
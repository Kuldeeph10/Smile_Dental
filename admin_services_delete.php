<?php
include 'db.php';
if (isset($_GET['id'])) {
  $id = $_GET['id'];
  $conn->query("DELETE FROM services WHERE id = $id");
}
header("Location: admin_index.php?page=services");
exit;

<?php
include 'db.php';

if (isset($_POST['add'])) {
  $name = trim($_POST['name']);
  $icon = trim($_POST['icon']);
  $duration = trim($_POST['duration']);
  $price = intval($_POST['price']);
  $description = trim($_POST['description']);

  $stmt = $conn->prepare("INSERT INTO services (name, icon, duration, price, description) VALUES (?, ?, ?, ?, ?)");
  $stmt->bind_param("sssds", $name, $icon, $duration, $price, $description);
  $stmt->execute();
}

header("Location: admin_index.php?page=services");
exit;

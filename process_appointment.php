<?php
// session_start();
// if ($_SERVER['REQUEST_METHOD'] === 'POST') {
//   if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'user') {
//     echo "<div class='alert alert-warning'>You must be logged in to book an appointment.</div>";
//     exit;
  // }

  include 'db.php';

  $name = $conn->real_escape_string($_POST['name']);
  $email = $conn->real_escape_string($_POST['email']);
  $phone = $conn->real_escape_string($_POST['phone']);
  $date = $_POST['date'];
  $time = $_POST['time'];
  $message = $conn->real_escape_string($_POST['message']);

  $sql = "INSERT INTO appointments (name, email, phone, date, time, message) 
          VALUES ('$name', '$email', '$phone', '$date', '$time', '$message')";

  if ($conn->query($sql)) {
    echo "<div class='alert alert-success'>Appointment booked successfully! We will confirm it soon.</div>";
  } else {
    echo "<div class='alert alert-danger'>Failed to book appointment. Please try again.</div>";
  }
// }
?>

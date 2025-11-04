<?php
session_start();
include 'db.php';

if (isset($_POST['send'])) {
  $name = htmlspecialchars(trim($_POST['name']));
  $email = htmlspecialchars(trim($_POST['email']));
  $subject = htmlspecialchars(trim($_POST['subject']));
  $message = htmlspecialchars(trim($_POST['message']));

  $stmt = $conn->prepare("INSERT INTO messages (name, email, subject, message) VALUES (?, ?, ?, ?)");
  $stmt->bind_param("ssss", $name, $email, $subject, $message);
  if ($stmt->execute()) {
    header("Location: contact.php?sent=true");
  } else {
    echo "Failed to send message. Please try again.";
  }
}
?>

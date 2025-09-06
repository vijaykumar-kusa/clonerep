<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
  // Capture form data
  $data = [
    'fullname' => $_POST['fullname'],
    'email' => $_POST['email'],
    'gender' => $_POST['gender'],
    'room_type' => $_POST['room_type'],
    'checkin' => $_POST['checkin'],
    'checkout' => $_POST['checkout'],
    'guests' => $_POST['guests'],
  ];

  // Store in session to use in bill.php
  session_start();
  $_SESSION['booking'] = $data;

  header("Location: bill.php");
  exit();
}
?>

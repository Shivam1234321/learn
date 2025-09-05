<?php
  $conn = mysqli_connect('localhost', 'root', 'shivam', 'learn');
  if (!$conn) {
    die("Connection Failed: " . mysqli_connect_error());
  }
?>
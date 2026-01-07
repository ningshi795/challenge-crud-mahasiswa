<?php
require 'db/connection.php';
$name = $_POST['nama'];
$email = $_POST['email'];
$umur = $_POST['umur'];

$query = "INSERT INTO students (name, email, age) VALUES ('$name', '$email', '$umur')";
mysqli_query($conn, $query);

header("Location: index.php");
?>
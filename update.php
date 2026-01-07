<?php
require 'db/connection.php';

$id = $_GET['id'];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['nama'];
    $email = $_POST['email'];
    $umur = $_POST['umur'];

    $updateQuery = "UPDATE students SET name='$name', email='$email', age='$umur' WHERE id=$id";
    
    if (mysqli_query($conn, $updateQuery)) {
        header("Location: index.php");
        exit;
    } else {
        echo "Gagal memperbarui data: " . mysqli_error($conn);
    }
}

header("Location: index.php");
?>
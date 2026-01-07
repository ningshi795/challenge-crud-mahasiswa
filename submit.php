<?php
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    echo json_encode([
        "status" => "online",
        "api_name" => "Surya Ningshi API",
        "server_time" => date("H:i:s"),
        "message" => "Silahkan kirim data melalui Form POST."
    ], JSON_PRETTY_PRINT);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $name    = htmlspecialchars(trim($_POST['nama'] ?? ''));
    $email   = trim($_POST['email'] ?? '');
    $alamat  = htmlspecialchars(trim($_POST['alamat'] ?? '')); // <-- Tangkap alamat
    $umur    = htmlspecialchars(trim($_POST['umur'] ?? ''));
    
    $errors = [];

    // Validasi Nama
    if (empty($name)) {
        $errors['nama'] = "Nama tidak boleh kosong.";
    }

    // Validasi Email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Format email tidak valid.";
    } elseif (!preg_match('/@(gmail\.com|yahoo\.com)$/i', $email)) {
        $errors['email'] = "Email harus menggunakan domain @gmail.com atau @yahoo.com.";
    }

    // Validasi Alamat
    if (empty($alamat)) {
        $errors['alamat'] = "Alamat tidak boleh kosong.";
    }

    // Validasi Umur
    if (empty($umur) || $umur <= 0) {
        $errors['umur'] = "Umur tidak valid!";
    }

    if (!empty($errors)) {
        http_response_code(400);
        echo json_encode([
            "success" => false,
            "message" => "Validasi Gagal",
            "errors" => $errors
        ], JSON_PRETTY_PRINT);
    } else {
    
        require 'db/connection.php'; 

        $query = "INSERT INTO students (name, email, address, age) VALUES ('$name', '$email', '$alamat', '$umur')";
        
        if (mysqli_query($conn, $query)) {
            echo json_encode([
                "success" => true,
                "message" => "Terima kasih $name, data berhasil disimpan ke database!",
                "payload" => [
                    "nama" => $name,
                    "email" => $email,
                    "alamat" => $alamat, 
                    "umur" => $umur
                ]
            ], JSON_PRETTY_PRINT);
        } else {
            http_response_code(500);
            echo json_encode([
                "success" => false,
                "message" => "Gagal menyimpan ke database: " . mysqli_error($conn)
            ], JSON_PRETTY_PRINT);
        }
    }
    exit;
}
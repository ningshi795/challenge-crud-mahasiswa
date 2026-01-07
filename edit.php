<?php
require 'db/connection.php';

$id = $_GET['id'];
$query = "SELECT * FROM students WHERE id=$id";
$result = mysqli_query($conn, $query);
$student = mysqli_fetch_assoc($result);

//Logika untuk menyimpan perubahan saat tombol diklik
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['nama'];
    $email = $_POST['email'];
    $umur = $_POST['umur'];

    $updateQuery = "UPDATE students SET name='$name', email='$email', age='$umur' WHERE id=$id";
    
    if (mysqli_query($conn, $updateQuery)) {
        // Alihkan kembali ke index.php jika berhasil
        header("Location: index.php");
        exit;
    } else {
        echo "Gagal memperbarui data: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data - Surya Ningshi</title>
    <style>
        /* Menyalin style dari index.php kamu agar konsisten */
        :root {
            --lavender-main: #E6E6FA;
            --iphone-purple: #BDB5D5;
            --text-dark: #4A4A4A;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background-color: var(--lavender-main);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .container {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(10px);
            padding: 30px;
            border-radius: 24px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            width: 100%;
            max-width: 380px;
            border: 1px solid white;
        }

        h1 { text-align: center; font-size: 1.5rem; margin-bottom: 25px; }
        label { display: block; margin-bottom: 5px; font-weight: 600; }
        input {
            width: 100%;
            padding: 12px;
            margin-bottom: 15px;
            border: 1px solid #ddd;
            border-radius: 12px;
            box-sizing: border-box;
        }

        button {
            width: 100%;
            padding: 14px;
            background-color: #81c784; /* Warna hijau simpan */
            color: white;
            border: none;
            border-radius: 12px;
            font-weight: 600;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Edit Data</h1>
        <form action="update.php?id=<?php echo $id; ?>" method="POST">
            <label>Nama</label>
            <input type="text" name="nama" value="<?php echo $student['name']; ?>" required>
            
            <label>Email</label>
            <input type="email" name="email" value="<?php echo $student['email']; ?>" required>

            <label>Umur</label>
            <input type="number" name="umur" value="<?php echo $student['age']; ?>" required>

            <button type="submit">Simpan Perubahan</button>
            <p style="text-align: center; margin-top: 15px;">
                <a href="index.php" style="text-decoration: none; color: #666; font-size: 0.9rem;">Batal</a>
            </p>
        </form>
    </div>
</body>
</html>
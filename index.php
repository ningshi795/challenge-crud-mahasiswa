<?php
require 'db/connection.php';

// Ambil data dari database
$query = "SELECT * FROM students";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Belajar Database - Surya Ningshi</title>
    <style>
        :root {
            --lavender-main: #E6E6FA;
            --lavender-deep: #D8BFD8;
            --iphone-purple: #BDB5D5;
            --text-dark: #4A4A4A;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background-color: var(--lavender-main);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 20px 0;
            color: var(--text-dark);
        }

        .container {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(10px);
            padding: 30px;
            border-radius: 24px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            width: 100%;
            max-width: 400px; /* Sedikit diperlebar agar tabel lebih leluasa */
            border: 1px solid white;
        }

        h1, h3 { text-align: center; font-weight: 500; margin-bottom: 20px; }
        h1 { font-size: 1.5rem; }
        h3 { font-size: 1rem; margin-top: 20px; border-top: 1px solid #ddd; padding-top: 15px; }

        label { display: block; margin-bottom: 5px; font-size: 0.9rem; font-weight: 600; }

        input {
            width: 100%;
            padding: 12px;
            margin-bottom: 15px;
            border: 1px solid #ddd;
            border-radius: 12px;
            box-sizing: border-box;
            background: rgba(255, 255, 255, 0.9);
            transition: all 0.3s ease;
        }

        input:focus {
            outline: none;
            border-color: var(--iphone-purple);
            box-shadow: 0 0 0 3px rgba(189, 181, 213, 0.4);
        }

        button {
            width: 100%;
            padding: 14px;
            background-color: var(--iphone-purple);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        button:hover { background-color: #ae9dd1ff; }

        /* Tabel Styles */
        .table-wrapper { width: 100%; overflow-x: auto; margin-top: 10px; }
        table { width: 100%; border-collapse: collapse; font-size: 0.75rem; }
        th { background-color: var(--lavender-deep); padding: 10px 5px; text-align: left; }
        td { padding: 8px 5px; border-bottom: 1px solid rgba(0,0,0,0.05); }
        
        .action-links { display: flex; gap: 8px; }
        .btn-edit { color: orange; text-decoration: none; font-weight: bold; }
        .btn-delete { color: red; text-decoration: none; font-weight: bold; }

        .api-link { text-align: center; margin-top: 20px; font-size: 0.8rem; }
        .api-link a { color: var(--text-dark); text-decoration: none; opacity: 0.7; }
        
        #responseBox { display: none; margin-top: 20px; padding: 15px; border-radius: 12px; font-size: 0.9rem; text-align: center; }
    </style>
</head>
<body>

<div class="container">
    <h1>Message Form</h1>

    <form id="messageForm">
        <label>Nama</label>
        <input type="text" name="nama" placeholder="Nama Lengkap" required>

        <label>Email</label>
        <input type="email" name="email" placeholder="example@gmail.com" required>

        <label>Umur</label>
        <input type="number" name="umur" placeholder="Contoh: 20" min="1" max="100" required>

        <label>Alamat</label>
        <input type="text" name="alamat" placeholder="Alamat Lengkap" required>
        
        <button type="submit">Simpan Data</button>
    </form>

    <div id="responseBox"></div>

    <h3>Daftar Mahasiswa</h3>
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Alamat</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                mysqli_data_seek($result, 0); 
                while ($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['name']) ?></td>
                        <td><?= htmlspecialchars($row['email']) ?></td>
                        <td><?= htmlspecialchars($row['address'] ?? '-') ?></td>
                        <td>
                            <div class="action-links">
                                <a href="edit.php?id=<?= $row['id'] ?>" class="btn-edit">EDIT</a>
                                <a href="delete.php?id=<?= $row['id'] ?>" class="btn-delete" onclick="return confirm('Yakin hapus?')">HAPUS</a>
                            </div>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <div class="api-link">
        <a href="submit.php">🔗 Lihat API Status</a>
    </div>
</div>

<script>
    const form = document.getElementById('messageForm');
    const responseBox = document.getElementById('responseBox');

    form.addEventListener('submit', async (e) => {
        e.preventDefault(); 
        const formData = new FormData(form);
        
        responseBox.style.display = 'block';
        responseBox.innerHTML = 'Sedang mengirim...';
        responseBox.style.backgroundColor = '#f0f0f0';
        responseBox.style.color = '#333';

        try {
            const response = await fetch('submit.php', {
                method: 'POST',
                body: formData
            });

            const result = await response.json();

            if (result.success) {
                responseBox.style.backgroundColor = '#D1E7DD';
                responseBox.style.color = '#0F5132';
                responseBox.innerHTML = `<strong>Berhasil!</strong><br>${result.message}`;
                form.reset();
                setTimeout(() => { window.location.reload(); }, 1500);
            } else {
                responseBox.style.backgroundColor = '#F8D7DA';
                responseBox.style.color = '#842029';
                const errorMsg = result.errors ? Object.values(result.errors).join('<br>') : result.message;
                responseBox.innerHTML = `<strong>Gagal:</strong><br>${errorMsg}`;
            }
        } catch (error) {
            responseBox.style.backgroundColor = '#F8D7DA';
            responseBox.innerHTML = 'Terjadi kesalahan koneksi ke server.';
        }
    });
</script>

</body>
</html>
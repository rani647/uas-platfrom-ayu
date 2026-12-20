<?php
$host = 'db';
$dbname = 'app_db';
$user = 'app_user';
$pass = trim(file_get_contents('/run/secrets/db_password'));
$conn = pg_connect("host=$host dbname=$dbname user=$user password=$pass");
if (!$conn) {
    die("❌ Gagal terhubung ke database. Silakan cek koneksi jaringan.");
}
$result = pg_query($conn, "SELECT * FROM catatan ORDER BY dibuat_pada DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data dari Database</title>
    <style>
        body {
            font-family: Arial;
            max-width: 800px;
            margin: 2rem auto;
            padding: 0 1rem;
        }
        h1 {
            color: #2563eb;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1rem;
        }
        th,
        td {
            padding: 0.75rem;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: #f3f4f6;
            font-weight: bold;
        }
        tr:hover {
            background-color: #f9fafb;
        }
        .status {
            background: #dcfce7;
            padding: 0.5rem 1rem;
            border-radius: 6px;
            display: inline-block;
            margin-bottom: 1rem;
        }
    </style>
</head>
<body>
    <h1>📝 Data Catatan dari Database</h1>
    <p class="status">✅ Terhubung ke Database PostgreSQL</p>
    <?php if (pg_num_rows($result) > 0): ?>
        <table>
            <tr>
                <th>ID</th>
                <th>Judul</th>
                <th>Isi</th>
                <th>Dibuat Pada</th>
            </tr>
            <?php while ($row = pg_fetch_assoc($result)): ?>
                <tr>
                    <td><?= htmlspecialchars($row['id']) ?></td>
                    <td><?= htmlspecialchars($row['judul']) ?></td>
                    <td><?= htmlspecialchars($row['isi']) ?></td>
                    <td><?= htmlspecialchars($row['dibuat_pada']) ?></td>
                </tr>
            <?php endwhile; ?>
        </table>
    <?php else: ?>
        <p>Belum ada data. Silakan tambahkan data dulu.</p>
    <?php endif; ?>
    <p style="margin-top: 2rem;"><a href="index.html">← Kembali ke Halaman Utama</a></p>
</body>
</html>
<?php
pg_close($conn);
?>
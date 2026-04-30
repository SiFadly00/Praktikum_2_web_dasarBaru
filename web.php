<?php include "koneksi.php"; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Project Web Dynamic - Informatika UMMI</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header>
        <h1>Portal Akademik Informatika</h1>
        <p>Status Database: 
            <span style="color: #2ecc71;">
                <?php if($conn) echo "Terhubung ke Database"; ?>
            </span>
        </p>
    </header>

    <div class="container">
        <main id="main-content">
            <section id="profil">
                <h2>Profil Mahasiswa (PHP Integrated)</h2>
                <p>Selamat datang, <strong>Mochamad Fadly Akbar Athallah</strong>!</p>
            </section>

            <section id="data-pendaftar">
                <h3>Daftar Peserta Seminar (Dari Database)</h3>
                <table border="1" class="informasi-tabel">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Materi: Mengambil Data (SELECT)
                        $no = 1;
                        $query = mysqli_query($conn, "SELECT * FROM pendaftar");
                        
                        // Materi: Perulangan While
                        while ($data = mysqli_fetch_assoc($query)) {
                            // Materi: Logika Percabangan untuk menentukan status
                            $status = ($data['nilai'] >= 75) ? "Lulus" : "Tidak Lulus";
                        ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td><?php echo $data['nama']; ?></td>
                            <td><?php echo $data['email']; ?></td>
                            <td><strong><?php echo $status; ?></strong></td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </section>
        </main>

        <aside>
            <h3>Info Sidebar</h3>
            <p>Data di samping diambil secara real-time dari database MySQL <code>db_ummi</code>.</p>
        </aside>
    </div>

    <!-- Script JS lama tetap bisa berfungsi di sini -->
    <script src="script.js"></script>
</body>
</html>
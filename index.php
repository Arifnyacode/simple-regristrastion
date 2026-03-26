<?php
include 'config/db_koneksi.php';

$query = "SELECT * FROM jurusan";
$result = mysqli_query($koneksi, $query);
$jurusan_list = [];
while ($row = mysqli_fetch_assoc($result)) {
    $jurusan_list[] = $row;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Pendaftaran - Landing Page</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <!-- Navigation -->
    <nav>
        <div class="container">
            <div class="logo">SiPendaftaran</div>
            <ul>
                <li><a href="#home">Home</a></li>
                <li><a href="#pendaftaran">Pendaftaran</a></li>
            </ul>
        </div>
    </nav>

    <!-- Banner -->
    <section class="banner" id="home">
        <h1>Selamat Datang</h1>
        <p>Sistem Pendaftaran Online Terpadu</p>
    </section>

    <!-- Form Pendaftaran -->
    <section class="form-section" id="pendaftaran">
        <div class="form-container">
            <h2>Form Pendaftaran</h2>
            <p class="subtitle">Silakan isi data diri Anda dengan lengkap</p>

            <form action="daftar.php" method="POST" enctype="multipart/form-data">
                <div class="form-row">
                    <div class="form-group">
                        <label for="nisn">NISN</label>
                        <input type="text" id="nisn" name="nisn" required placeholder="Masukkan NISN">
                    </div>
                    <div class="form-group">
                        <label for="nama">Nama Lengkap</label>
                        <input type="text" id="nama" name="nama" required placeholder="Masukkan nama lengkap">
                    </div>
                </div>

                <div class="form-group">
                    <label for="asal_sekolah">Asal Sekolah</label>
                    <input type="text" id="asal_sekolah" name="asal_sekolah" required placeholder="Masukkan nama sekolah asal">
                </div>

                <div class="form-group">
                    <label for="jurusan">Pilihan Jurusan</label>
                    <select id="jurusan" name="jurusan" required>
                        <option value="">-- Pilih Jurusan --</option>
                        <?php foreach ($jurusan_list as $jurusan): ?>
                            <option value="<?php echo $jurusan['id_jurusan']; ?>"><?php echo $jurusan['nama_jurusan']; ?></option>
                        <?php endforeach; ?>

                    </select>
                </div>

                <div class="form-group">
                    <label for="foto">Foto Calon Siswa</label>
                    <input type="file" id="foto" name="foto" accept="image/*" required>
                    <small style="color: #666; margin-top: 0.5rem; display: block;">Format: JPG, PNG (Maks. 2MB)</small>
                </div>

                <button type="submit" class="btn-submit">Daftar Sekarang</button>
            </form>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <p>&copy; 2025 Sistem Pendaftaran Online. All rights reserved.</p>
    </footer>
</body>
</html>
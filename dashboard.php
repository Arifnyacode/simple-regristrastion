<?php
include 'config/db_koneksi.php';
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
//ambil data pendaftaran
$query = "SELECT * FROM pendaftar JOIN jurusan ON pendaftar.id_jurusan = jurusan.id_jurusan";
$result = mysqli_query($koneksi, $query);
$pendaftaran = [];
while ($row = mysqli_fetch_assoc($result)) {
    $pendaftaran[] = $row;
}

//ambil data jurusan untuk filter
$sql ="SELECT * FROM jurusan";
$result = mysqli_query($koneksi, $sql);
$jurusan_list = [];
while ($row = mysqli_fetch_assoc($result)) {
    $jurusan_list[] = $row;
}

//filter data berdasarkan jurusan
$jurusan_filter = isset($_GET['jurusan']) ? $_GET['jurusan'] : '';
if ($jurusan_filter && $jurusan_filter !== 'Semua') {
    $query = "SELECT * FROM pendaftar JOIN jurusan ON pendaftar.id_jurusan = jurusan.id_jurusan WHERE jurusan.id_jurusan = '$jurusan_filter'";
    $result = mysqli_query($koneksi, $query);
    $pendaftaran = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $pendaftaran[] = $row;
    }
}

//ambil data untuk grafik
$grafik_query = "SELECT jurusan.nama_jurusan, COUNT(pendaftar.id_pendaftar) AS jumlah FROM pendaftar JOIN jurusan ON pendaftar.id_jurusan = jurusan.id_jurusan GROUP BY jurusan.nama_jurusan";
$grafik_result = mysqli_query($koneksi, $grafik_query);
$grafik_data = [];
while ($row = mysqli_fetch_assoc($grafik_result)) {
    $grafik_data[] = $row;
}

?>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Pendaftaran - Dashboard</title>
    <link rel="stylesheet" href="assets/style.css">
    <style>
         .filter-btns button {
      margin: 5px;
      padding: 8px 15px;
      background-color: #007BFF;
      color: white;
      border: none;
      border-radius: 5px;
      cursor: pointer;
  }
        .filter-btns button:hover { background-color: #0056b3; }
        table { border-collapse: collapse; width: 100%; margin-top: 15px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <nav>
        <div class="container">
            <div class="logo">Sistem Pendaftaran</div>
            <ul>
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="pendaftaran.php">Pendaftaran</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </div>
    </nav>
    <section class="dashboard">
        <div class="container">
            <h1>Selamat Datang di Dashboard Admin</h1>
            <p>Di sini Anda dapat mengelola data pendaftaran siswa.</p>
            <div class="grafik">
                <h2>Statistik Pendaftaran</h2>
                <p>Grafik jumlah pendaftaran per jurusan akan ditampilkan di sini.</p>
                <div class="placeholder-grafik">[Grafik Placeholder]</div>
                <canvas id="pendaftaranChart" width="400" height="200"></canvas>
                <p>Jumlah pendaftar saat ini: <?php echo count($pendaftaran); ?></p>
            </div>
            <div>
                <h2>Data Pendaftaran</h2>
                <p>Daftar pendaftaran siswa akan ditampilkan di sini.</p>
                <p>Silahkan pilih filter jurusan</p>
                <div class="filter-btns">
                    <form method="GET" action="">
                        <?php foreach ($jurusan_list as $jurusan): ?>
                            <button type="submit" name="jurusan" value="<?php echo $jurusan['id_jurusan']; ?>"><?php echo $jurusan['nama_jurusan']; ?></button>
                        <?php endforeach; ?>

                        <button type="submit" name="kota" value="Semua">Semua</button>
                    </form>
                </div>
                <table border="1" cellpadding="10" cellspacing="0" width="100%" style="border-collapse: collapse;">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>NISN</th>
                            <th>Nama</th>
                            <th>Asal Sekolah</th>
                            <th>Jurusan</th>
                            <th>Foto</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        foreach ($pendaftaran as $p): ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td><?php echo $p['nisn']; ?></td>
                            <td><?php echo $p['nama_lengkap']; ?></td>
                            <td><?php echo $p['asal_sekolah']; ?></td>
                            <td><?php echo $p['nama_jurusan']; ?></td>
                            <td><img src="uploads/<?php echo $p['foto_path']; ?>" alt="Foto" width="100"></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

        </div>
    </section>
    <script src="assets/chart.js/dist/chart.umd.min.js"></script>
    <script>
        const ctx = document.getElementById('pendaftaranChart').getContext('2d');
        const pendaftaranChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: <?php echo json_encode(array_column($grafik_data, 'nama_jurusan')); ?>,
                datasets: [{
                    label: 'Jumlah Pendaftar',
                    data: <?php echo json_encode(array_column($grafik_data, 'jumlah')); ?>,
                    backgroundColor: 'rgba(54, 162, 235, 0.5)',
                    borderColor: 'rgba(54, 162, 235, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                scales: {
                    y: {
                        beginAtZero: true,
                        precision: 0
                    }
                }
            }
        });
    </script>
    <footer>
        <p>&copy; 2025 Sistem Pendaftaran Online. All rights reserved.</p>
    </footer>
</body>
</html>
<?php 
include 'koneksi.php'; 

// Fitur Sorting
$sort = isset($_GET['sort']) ? $_GET['sort'] : 'tgl_periksa';
$order = isset($_GET['order']) ? $_GET['order'] : 'DESC';
$new_order = ($order == 'ASC') ? 'DESC' : 'ASC';

$query = "SELECT * FROM pasien_kia ORDER BY $sort $order";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin KIA Digital</title>
    
    <link rel="manifest" href="/KIA/manifest.json">
    <meta name="theme-color" content="#0d6efd">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black">
    <link rel="apple-touch-icon" href="https://cdn-icons-png.flaticon.com/512/2864/2864319.png">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-dark bg-primary mb-4">
    <div class="container">
        <span class="navbar-brand mb-0 h1">Dashboard Admin KIA</span>
    </div>
</nav>

<div class="container">
    <div class="card shadow-sm border-0">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="card-title">Data Monitoring KIA</h5>
                <div>
                    <a href="cetak.php" target="_blank" class="btn btn-success btn-sm">Cetak PDF</a>
                    <a href="index.php" class="btn btn-primary btn-sm">Tambah Data</a>
                </div>
            </div>
            
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th><a href="?sort=nama_ibu&order=<?= $new_order ?>" class="text-decoration-none text-dark">Nama Ibu ↕</a></th>
                            <th>Nama Anak</th>
                            <th>BB</th>
                            <th>TB</th>
                            <th><a href="?sort=tgl_periksa&order=<?= $new_order ?>" class="text-decoration-none text-dark">Tgl Periksa ↕</a></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no=1; while($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td class="fw-bold"><?= $row['nama_ibu']; ?></td>
                            <td><?= $row['nama_anak']; ?></td>
                            <td><?= $row['berat_badan']; ?> kg</td>
                            <td><?= $row['tinggi_badan']; ?> cm</td>
                            <td><?= date('d M Y', strtotime($row['tgl_periksa'])); ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
  if ('serviceWorker' in navigator) {
    window.addEventListener('load', () => {
      navigator.serviceWorker.register('/KIA/sw.js')
        .then(reg => console.log('Admin PWA Aktif!', reg.scope))
        .catch(err => console.log('Gagal daftar Service Worker:', err));
    });
  }
</script>

</body>
</html>
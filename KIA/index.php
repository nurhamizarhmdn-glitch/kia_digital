<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KIA Digital - Input Data</title>
    
    <link rel="manifest" href="/KIA/manifest.json">
    <meta name="theme-color" content="#0d6efd">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black">
    <meta name="apple-mobile-web-app-title" content="KIA Digital">
    <link rel="apple-touch-icon" href="https://cdn-icons-png.flaticon.com/512/2864/2864319.png">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .card { border-radius: 15px; border: none; }
        .btn-primary { border-radius: 8px; padding: 10px; }
    </style>
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="text-center mb-4">
                    <h3>Monitoring KIA Digital</h3>
                    <p class="text-muted">Puskesmas Digital System</p>
                </div>
                <div class="card shadow">
                    <div class="card-body p-4">
                        <form action="proses_simpan.php" method="POST">
                            <div class="mb-3">
                                <label class="form-label">Nama Ibu</label>
                                <input type="text" name="nama_ibu" class="form-control" placeholder="Contoh: Siti Aminah" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Nama Anak</label>
                                <input type="text" name="nama_anak" class="form-control" placeholder="Contoh: Budi" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Tanggal Lahir Anak</label>
                                <input type="date" name="tgl_lahir" class="form-control" required>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Berat Badan (kg)</label>
                                    <input type="number" step="0.01" name="bb" class="form-control" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Tinggi Badan (cm)</label>
                                    <input type="number" step="0.01" name="tb" class="form-control" required>
                                </div>
                            </div>
                            <button type="submit" name="submit" class="btn btn-primary w-100 shadow-sm">Simpan Data Pemeriksaan</button>
                            <hr>
                            <a href="admin.php" class="btn btn-light w-100">Masuk ke Halaman Admin</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
      if ('serviceWorker' in navigator) {
        window.addEventListener('load', () => {
          // Menggunakan path absolut agar lebih aman
          navigator.serviceWorker.register('/KIA/sw.js')
            .then(reg => {
              console.log('Aplikasi KIA Digital siap dijalankan offline!', reg.scope);
            })
            .catch(err => {
              console.log('Gagal mendaftarkan Service Worker:', err);
            });
        });
      }
    </script>
</body>
</html>
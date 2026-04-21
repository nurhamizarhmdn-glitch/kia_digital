<?php 
include 'koneksi.php'; 
?>
<!DOCTYPE html>
<html>
<head>
    <title>Laporan KIA</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 10px; text-align: left; }
        .header { text-align: center; margin-bottom: 30px; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body onload="window.print()">
    <div class="header">
        <h2>LAPORAN PEMERIKSAAN KIA PUSKESMAS</h2>
        <p>Data Monitoring Kesehatan Ibu dan Anak Digital</p>
    </div>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Ibu</th>
                <th>Nama Anak</th>
                <th>Tgl Lahir Anak</th>
                <th>Berat Badan</th>
                <th>Tinggi Badan</th>
                <th>Tanggal Periksa</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $res = mysqli_query($conn, "SELECT * FROM pasien_kia");
            $i = 1;
            while($d = mysqli_fetch_assoc($res)): ?>
            <tr>
                <td><?= $i++; ?></td>
                <td><?= $d['nama_ibu']; ?></td>
                <td><?= $d['nama_anak']; ?></td>
                <td><?= $d['tgl_lahir_anak']; ?></td>
                <td><?= $d['berat_badan']; ?> kg</td>
                <td><?= $d['tinggi_badan']; ?> cm</td>
                <td><?= $d['tgl_periksa']; ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
    <div class="no-print" style="margin-top: 20px;">
        <button onclick="window.print()">Cetak Ulang</button>
        <button onclick="window.close()">Tutup</button>
    </div>
</body>
</html>

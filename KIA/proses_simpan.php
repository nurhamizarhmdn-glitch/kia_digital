<?php
include 'koneksi.php';

if(isset($_POST['submit'])){
    $nama_ibu = $_POST['nama_ibu'];
    $nama_anak = $_POST['nama_anak'];
    $tgl_lahir = $_POST['tgl_lahir'];
    $bb = $_POST['bb'];
    $tb = $_POST['tb'];

    $query = "INSERT INTO pasien_kia (nama_ibu, nama_anak, tgl_lahir_anak, berat_badan, tinggi_badan) 
              VALUES ('$nama_ibu', '$nama_anak', '$tgl_lahir', '$bb', '$tb')";
    
    if(mysqli_query($conn, $query)){
        echo "<script>alert('Data Berhasil Disimpan!'); window.location='admin.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

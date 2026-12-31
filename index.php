<?php
include 'koneksi.php';

//menghitung jumlah data dari masing masing tabel
$jml_divisi = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM divisi"));
$jml_kegiatan = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM kegiatan"));
$jml_panitia = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM panitia"));
?>
<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <title>UAS Kepanitiaan Kampus</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="style.css">
    </head>
    <body class="bg-light">
        <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
            <div class="container">
                <a class="navbar-brand" href="index.php">kepanitiaan kampus</a>
                <div class="navbar-nav">
                    <a class="nav-link" href="index.php">beranda</a>
                    <a class="nav-link" href="divisi.php">divisi</a>
                    <a class="nav-link" href="kegiatan.php">kegiatan</a>
                    <a class="nav-link" href="anggota.php">anggota panitia</a>
                </div>
            </div>
        </nav>
        <div class="container mt-5">
            <h1 class="mb-4">Dashboard Kepanitiaan Kampus</h1>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <div class="card text-center">
                        <div class="card-body">
                            <h5 class="card-title">Jumlah Divisi</h5>
                            <p class="card-text display-4"><?php echo $jml_divisi; ?></p>
                            <a href="divisi.php" class="btn btn-primary">Kelola Divisi</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="card text-center">
                        <div class="card-body">
                            <h5 class="card-title">Jumlah Kegiatan</h5>
                            <p class="card-text display-4"><?php echo $jml_kegiatan; ?></p>
                            <a href="kegiatan.php" class="btn btn-primary">Kelola Kegiatan</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="card text-center">
                        <div class="card-body">
                            <h5 class="card-title">Jumlah Anggota Panitia</h5>
                            <p class="card-text display-4"><?php echo $jml_panitia; ?></p>
                            <a href="anggota.php" class="btn btn-primary">Kelola Anggota Panitia</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <footer class="text-center text-muted mt-5 py-3">
            <small>&copy; 2026 sistem manajemen kepanitiaan kampus - dibuat oleh <strong>yuliyanti</strong>(tugas UAS pemprograman web)</small>
        </footer>
    </body>
</html>
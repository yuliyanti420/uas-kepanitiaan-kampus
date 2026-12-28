<?php
include 'koneksi.php';

//tambah data
if (isset($_POST['simpan'])) {
    $nama_kegiatan = $_POST['nama_kegiatan'];
    $tanggal_kegiatan = $_POST['tanggal_kegiatan'];
    $lokasi = $_POST['lokasi'];

    mysqli_query($conn, "INSERT INTO kegiatan (nama_kegiatan, tanggal_kegiatan, lokasi) VALUES ('$nama_kegiatan', '$tanggal_kegiatan', '$lokasi')");
    header("Location: kegiatan.php");
}

//ubah data
if (isset($_POST['ubah'])) {
    $id_kegiatan = $_POST['id_kegiatan'];
    $nama_kegiatan = $_POST['nama_kegiatan'];
    $tanggal_kegiatan = $_POST['tanggal_kegiatan'];
    $lokasi = $_POST['lokasi'];

    mysqli_query($conn, "UPDATE kegiatan SET nama_kegiatan='$nama_kegiatan', tanggal_kegiatan='$tanggal_kegiatan', lokasi='$lokasi' WHERE id_kegiatan='$id_kegiatan'");
    header("Location: kegiatan.php");
}

//hapus data
if (isset($_GET['hapus'])) {
    $id_kegiatan = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM kegiatan WHERE id_kegiatan='$id_kegiatan'");
    header("Location: kegiatan.php");
}

//ambil data untuk edit
$edit_data = null;
if (isset($_GET['edit'])) {
    $id_kegiatan = $_GET['edit'];
    $result = mysqli_query($conn, "SELECT * FROM kegiatan WHERE id_kegiatan='$id_kegiatan'");
    $edit_data = mysqli_fetch_assoc($result);
}
?>
<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <title>Kelola Data Kegiatan</title>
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
            <a href="index.php" class="btn btn-secondary mb-3">Kembali ke Beranda</a>

            <!-- Form Tambah/Ubah Data Kegiatan -->
             <div class="card mb-4">
                <div class="card-body">
                    <h5><?= $edit_data ? 'Edit Kegiatan' : 'Tambah Kegiatan' ?></h5>
                    <form method="POST" class="d-flex gap-2 flex-column">
                        <?php if ($edit_data): ?>
                            <input type="hidden" name="id_kegiatan" value="<?= $edit_data['id_kegiatan'] ?>">
                        <?php endif; ?>

                        <input type="text" name="nama_kegiatan" class="form-control" placeholder="Nama Kegiatan" value="<?= $edit_data ? $edit_data['nama_kegiatan'] : '' ?>" required>
                        <input type="date" name="tanggal_kegiatan" class="form-control" placeholder="Tanggal Kegiatan" value="<?= $edit_data ? $edit_data['tanggal_kegiatan'] : '' ?>" required>
                        <input type="text" name="lokasi" class="form-control" placeholder="Lokasi" value="<?= $edit_data ? $edit_data['lokasi'] : '' ?>" required>

                        <?php if ($edit_data): ?>
                            <button type="submit" name="ubah" class="btn btn-warning">Ubah</button>
                            <a href="kegiatan.php" class="btn btn-secondary">Batal</a>
                        <?php else: ?>
                            <button type="submit" name="simpan" class="btn btn-primary">Simpan</button>
                        <?php endif; ?>
                    </form>
                </div>
             </div>
             <!-- Tabel Data Kegiatan -->
              <table class="table table-bordered bg-white">
                <thead>
                    <tr>
                        <th>no</th>
                        <th>nama kegiatan</th>
                        <th>tanggal kegiatan</th>
                        <th>lokasi</th>
                        <th>aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $result = mysqli_query($conn, "SELECT * FROM kegiatan");
                    $no = 1;
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo "<tr>";
                        echo "<td>" . $no++ . "</td>";
                        echo "<td>" . $row['nama_kegiatan'] . "</td>";
                        echo "<td>" . $row['tanggal_kegiatan'] . "</td>";
                        echo "<td>" . $row['lokasi'] . "</td>";
                        echo "<td>
                                <a href='kegiatan.php?edit=" . $row['id_kegiatan'] . "' class='btn btn-warning btn-sm'>Edit</a>
                                <a href='kegiatan.php?hapus=" . $row['id_kegiatan'] . "' class='btn btn-danger btn-sm' onclick=\"return confirm('Apakah Anda yakin ingin menghapus data ini?')\">Hapus</a>
                              </td>";
                        echo "</tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </body>
</html>

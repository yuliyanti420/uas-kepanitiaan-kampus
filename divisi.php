<?php
include 'koneksi.php';
//tambah data
if (isset($_POST['simpan'])) {
    $nama_divisi = $_POST['nama_divisi'];
   mysqli_query($conn, "INSERT INTO divisi (nama_divisi) VALUES ('$nama_divisi')");
    header("Location: divisi.php");
}
//ubah data
if (isset($_POST['ubah'])) {
    $id_divisi = $_POST['id_divisi'];
    $nama_divisi = $_POST['nama_divisi'];
    mysqli_query($conn, "UPDATE divisi SET nama_divisi='$nama_divisi' WHERE id_divisi='$id_divisi'");
    header("Location: divisi.php");
}
//hapus data
if (isset($_GET['hapus'])) {
    $id_divisi = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM divisi WHERE id_divisi='$id_divisi'");
    header("Location: divisi.php");
}
//ambil data untuk edit
$edit_data = null;
if (isset($_GET['edit'])) {
    $id_divisi = $_GET['edit'];
    $result = mysqli_query($conn, "SELECT * FROM divisi WHERE id_divisi='$id_divisi'");
    $edit_data = mysqli_fetch_assoc($result);
}
?>
<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <title>Kelola Data Divisi</title>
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

            <!-- Form Tambah/Ubah Data Divisi -->
             <div class="card mb-4">
                <div class="card-body">
                    <h5><?= $edit_data ? 'Edit Divisi' : 'Tambah Divisi' ?></h5>
                    <form method="POST" class="d-flex gap-2">
                        <?php if ($edit_data): ?>
                            <input type="hidden" name="id_divisi" value="<?= $edit_data['id_divisi'] ?>">
                        <?php endif; ?>

                        <input type="text" name="nama_divisi" class="form-control" placeholder="Nama Divisi" value="<?= $edit_data ? $edit_data['nama_divisi'] : '' ?>" required>
                        <?php if ($edit_data): ?>
                            <button type="submit" name="ubah" class="btn btn-warning">Ubah</button>
                            <a href="divisi.php" class="btn btn-secondary">Batal</a>
                        <?php else: ?>
                            <button type="submit" name="simpan" class="btn btn-primary">Simpan</button>
                        <?php endif; ?>
                    </form>
                </div>
             </div>
             <!-- Tabel Data Divisi -->
              <table class="table table-bordered bg-white">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Divisi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $query = mysqli_query($conn, "SELECT * FROM divisi");
                    $no = 1;
                    while ($row = mysqli_fetch_assoc($query)) {
                        echo "<tr>";
                        echo "<td>{$no}</td>";
                        echo "<td>{$row['nama_divisi']}</td>";
                        echo "<td>
                                <a href='divisi.php?edit={$row['id_divisi']}' class='btn btn-warning btn-sm'>Ubah</a>
                                <a href='divisi.php?hapus={$row['id_divisi']}' class='btn btn-danger btn-sm' onclick=\"return confirm('Apakah Anda yakin ingin menghapus data ini?')\">Hapus</a>
                              </td>";
                        echo "</tr>";
                        $no++;
                    }
                    ?>
         </table>
    </body>
</html>
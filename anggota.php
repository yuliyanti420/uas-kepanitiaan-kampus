<?php
include 'koneksi.php';

//tambahkan data
if (isset($_POST['simpan'])) {
    $id_kegiatan = $_POST['id_kegiatan'];
    $id_divisi = $_POST['id_divisi'];
    $nim = $_POST['nim'];
    $nama_mahasiswa = $_POST['nama_mahasiswa'];
    $jabatan = $_POST['jabatan'];
    $no_hp = $_POST['no_hp'];

    mysqli_query($conn, "INSERT INTO panitia (id_kegiatan, id_divisi, nim, nama_mahasiswa, jabatan, no_hp) VALUES ('$id_kegiatan', '$id_divisi', '$nim', '$nama_mahasiswa', '$jabatan', '$no_hp')");
    header("location:anggota.php");
}

//ubah data
if (isset($_POST['ubah'])) {
    $id_panitia = $_POST['id_panitia'];
    $id_kegiatan = $_POST['id_kegiatan'];
    $id_divisi = $_POST['id_divisi'];
    $nim = $_POST['nim'];
    $nama_mahasiswa = $_POST['nama_mahasiswa'];
    $jabatan = $_POST['jabatan'];
    $no_hp = $_POST['no_hp'];

    mysqli_query($conn, "UPDATE panitia SET id_kegiatan='$id_kegiatan', id_divisi='$id_divisi', nim='$nim', nama_mahasiswa='$nama_mahasiswa', jabatan='$jabatan', no_hp='$no_hp' WHERE id_panitia='$id_panitia'");
    header("location:anggota.php");
}

//hapus data
if (isset($_GET['hapus'])) {
    $id_panitia = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM panitia WHERE id_panitia='$id_panitia'");
    header("location:anggota.php");
}

//ambil data untuk edit
if (isset($_GET['edit'])) {
    $id_panitia = $_GET['edit'];
    $result = mysqli_query($conn, "SELECT * FROM panitia WHERE id_panitia='$id_panitia'");
    $edit_data = mysqli_fetch_assoc($result);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>kelola data anggota panitia</title>
    <link href="https://jsdelivr.net" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
         <a href="index.php" class="btn btn-secondary mb-3">Kembali</a>
        <!-- Form tambah & edit anggota panitia -->
         <div class="card mb-4">
            <div class="card-header">
                <?php echo isset($edit_data) ? 'Edit Anggota Panitia' : 'Tambah Anggota Panitia'; ?>
            </div>
            <div class="card-body">
                <form method="POST" action="">
                    <?php if (isset($edit_data)) { ?>
                        <input type="hidden" name="id_panitia" value="<?php echo $edit_data['id_panitia']; ?>">
                    <?php } ?>
                    <div class="mb-3">
                        <label for="id_kegiatan" class="form-label">ID Kegiatan</label>
                        <input type="text" class="form-control" id="id_kegiatan" name="id_kegiatan" value="<?php echo isset($edit_data) ? $edit_data['id_kegiatan'] : ''; ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="id_divisi" class="form-label">ID Divisi</label>
                        <input type="text" class="form-control" id="id_divisi" name="id_divisi" value="<?php echo isset($edit_data) ? $edit_data['id_divisi'] : ''; ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="nim" class="form-label">NIM</label>
                        <input type="text" class="form-control" id="nim" name="nim" value="<?php echo isset($edit_data) ? $edit_data['nim'] : ''; ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="nama_mahasiswa" class="form-label">Nama Mahasiswa</label>
                        <input type="text" class="form-control" id="nama_mahasiswa" name="nama_mahasiswa" value="<?php echo isset($edit_data) ? $edit_data['nama_mahasiswa'] : ''; ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="jabatan" class="form-label">Jabatan</label>
                        <input type="text" class="form-control" id="jabatan" name="jabatan" value="<?php echo isset($edit_data) ? $edit_data['jabatan'] : ''; ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="no_hp" class="form-label">No HP</label>
                        <input type="text" class="form-control" id="no_hp" name="no_hp" value="<?php echo isset($edit_data) ? $edit_data['no_hp'] : ''; ?>" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </form>
            </div>
        </div>
    </div>
    <!-- Tabel data anggota panitia -->
     <table class="table table-bordered bg-white">
        <thead>
            <tr>
                <th>ID Panitia</th>
                <th>ID Kegiatan</th>
                <th>ID Divisi</th>
                <th>NIM</th>
                <th>Nama Mahasiswa</th>
                <th>Jabatan</th>
                <th>No HP</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $result = mysqli_query($conn, "SELECT * FROM panitia");
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>";
                echo "<td>" . $row['id_panitia'] . "</td>";
                echo "<td>" . $row['id_kegiatan'] . "</td>";
                echo "<td>" . $row['id_divisi'] . "</td>";
                echo "<td>" . $row['nim'] . "</td>";
                echo "<td>" . $row['nama_mahasiswa'] . "</td>";
                echo "<td>" . $row['jabatan'] . "</td>";
                echo "<td>" . $row['no_hp'] . "</td>";
                echo "<td>
                        <a href='anggota.php?edit=" . $row['id_panitia'] . "' class='btn btn-warning btn-sm'>Edit</a>
                        <a href='anggota.php?hapus=" . $row['id_panitia'] . "' class='btn btn-danger btn-sm' onclick=\"return confirm('Apakah Anda yakin ingin menghapus data ini?')\">Hapus</a>
                      </td>";
                echo "</tr>";
            }
            ?>
        </tbody>
     </table>
</body>
</html>
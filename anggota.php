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
    <label for="id_kegiatan" class="form-label">Kegiatan</label>
    <select class="form-select" id="id_kegiatan" name="id_kegiatan" required>
        <option value="">-- Pilih Kegiatan --</option>
        <?php
        $keg = mysqli_query($conn, "SELECT * FROM kegiatan");
        while ($k = mysqli_fetch_assoc($keg)) {
            $selected = (isset($edit_data) && $edit_data['id_kegiatan'] == $k['id_kegiatan']) ? 'selected' : '';
            echo "<option value='{$k['id_kegiatan']}' $selected>{$k['nama_kegiatan']}</option>";
        }
        ?>
    </select>
</div>

                    <div class="mb-3">
    <label for="id_divisi" class="form-label">Divisi</label>
    <select class="form-select" id="id_divisi" name="id_divisi" required>
        <option value="">-- Pilih Divisi --</option>
        <?php
        $div = mysqli_query($conn, "SELECT * FROM divisi");
        while ($d = mysqli_fetch_assoc($div)) {
            $selected = (isset($edit_data) && $edit_data['id_divisi'] == $d['id_divisi']) ? 'selected' : '';
            echo "<option value='{$d['id_divisi']}' $selected>{$d['nama_divisi']}</option>";
        }
        ?>
    </select>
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
                    <?php if (isset($edit_data)) { ?>
    <button type="submit" name="ubah" class="btn btn-warning">Ubah</button>
    <a href="anggota.php" class="btn btn-secondary">Batal</a>
<?php } else { ?>
    <button type="submit" name="simpan" class="btn btn-primary">Simpan</button>
<?php } ?>

                </form>
            </div>
               </div>

        <!-- Kotak Pencarian Data -->
        <form method="GET" class="d-flex gap-2 mb-3">
            <input type="text" name="cari" class="form-control" placeholder="Cari nama mahasiswa, NIM, kegiatan, atau divisi..." value="<?php echo isset($_GET['cari']) ? htmlspecialchars($_GET['cari']) : ''; ?>">
            <button type="submit" class="btn btn-dark">Cari</button>
            <button type="button" onclick="window.print()" class="btn btn-success">cetak</button>
            <?php if (isset($_GET['cari']) && $_GET['cari'] != '') { ?>
                <a href="anggota.php" class="btn btn-outline-secondary">Reset</a>
            <?php } ?>
        </form>
        <!-- kop judul khusus saat di cetaak (print) -->
         <div class="d-none d-print-block text-center mb-4">
            <h3 class="fw-bold mb-1">LAPORAN DATA ANGGOTA KEPANITIAAN KAMPUS</h3>
            <p class="mb-0">dicetak pada: <?=  date('d-m-Y') ?></p>
            <hr class="border-dark">
         </div>  

        <!-- Tabel data anggota panitia -->
     <table class="table table-bordered bg-white">
        <thead>
            <tr>
                <th>ID Panitia</th>
                <th>Nama kegiatan</th>
                <th>Nama Divisi</th>
                <th>NIM</th>
                <th>Nama Mahasiswa</th>
                <th>Jabatan</th>
                <th>No HP</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
           $cari = isset($_GET['cari']) ? $_GET['cari'] : '';
$sql = "SELECT panitia.*, kegiatan.nama_kegiatan, divisi.nama_divisi 
        FROM panitia 
        JOIN kegiatan ON panitia.id_kegiatan = kegiatan.id_kegiatan 
        JOIN divisi ON panitia.id_divisi = divisi.id_divisi
        WHERE panitia.nama_mahasiswa LIKE '%$cari%' 
           OR panitia.nim LIKE '%$cari%' 
           OR kegiatan.nama_kegiatan LIKE '%$cari%' 
           OR divisi.nama_divisi LIKE '%$cari%'";
$result = mysqli_query($conn, $sql);

            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>";
                echo "<td>" . $row['id_panitia'] . "</td>";
                echo "<td>" . $row['nama_kegiatan'] . "</td>";
                echo "<td>" . $row['nama_divisi'] . "</td>";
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
</div>
</body>
</html>
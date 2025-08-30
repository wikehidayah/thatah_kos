<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}
include 'db.php';

// Hapus data
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $conn->query("DELETE FROM penghuni_kos WHERE id_penghuni='$id'");
    header("Location: penghuni_kos.php");
    exit;
}

// Tambah atau update data
if (isset($_POST['simpan'])) {
    $id = $_POST['id_penghuni'];
    $nama = $_POST['nama_penghuni'];
    $alamat = $_POST['alamat_asli'];
    $kode = $_POST['kode_kamar'];
    $harga = $_POST['harga_kamar'];
    $bayar = $_POST['keterangan_bayar'];

    if ($_POST['aksi'] == "tambah") {
        $conn->query("INSERT INTO penghuni_kos VALUES (NULL, '$nama', '$alamat', '$kode', '$harga', '$bayar')");
    } else {
        $conn->query("UPDATE penghuni_kos SET nama_penghuni='$nama', alamat_asli='$alamat', kode_kamar='$kode', harga_kamar='$harga', keterangan_bayar='$bayar' WHERE id_penghuni='$id'");
    }
    header("Location: penghuni_kos.php");
    exit;
}

// Ambil data untuk edit
$editData = null;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $editData = $conn->query("SELECT * FROM penghuni_kos WHERE id_penghuni='$id'")->fetch_assoc();
}

$data = $conn->query("SELECT * FROM penghuni_kos");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Penghuni Kos</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="navbar">
    <h1>👨‍👩‍👧‍👦 Penghuni Kos</h1>
    <a href="dashboard.php">⬅ Kembali</a>
</div>

<!-- Form Tambah / Edit -->
<div class="form-container">
    <form method="POST">
        <input type="hidden" name="aksi" value="<?= $editData ? 'edit' : 'tambah' ?>">
        <input type="hidden" name="id_penghuni" value="<?= $editData['id_penghuni'] ?? '' ?>">
        <input type="text" name="nama_penghuni" placeholder="Nama Penghuni" value="<?= $editData['nama_penghuni'] ?? '' ?>" required>
        <input type="text" name="alamat_asli" placeholder="Alamat Asli" value="<?= $editData['alamat_asli'] ?? '' ?>" required>
        <input type="text" name="kode_kamar" placeholder="Kode Kamar" value="<?= $editData['kode_kamar'] ?? '' ?>" required>
        <input type="number" name="harga_kamar" placeholder="Harga Kamar" value="<?= $editData['harga_kamar'] ?? '' ?>" required>
        <select name="keterangan_bayar">
            <option value="Sudah Bayar" <?= isset($editData) && $editData['keterangan_bayar']=='Sudah Bayar' ? 'selected' : '' ?>>Sudah Bayar</option>
            <option value="Belum Bayar" <?= isset($editData) && $editData['keterangan_bayar']=='Belum Bayar' ? 'selected' : '' ?>>Belum Bayar</option>
        </select>
        <button type="submit" name="simpan">💾 Simpan</button>
    </form>
</div>

<!-- Tabel Data -->
<table>
    <tr>
        <th>Nama</th>
        <th>Alamat Asli</th>
        <th>Kode Kamar</th>
        <th>Harga Kamar</th>
        <th>Keterangan Bayar</th>
        <th>Aksi</th>
    </tr>
    <?php while ($row = $data->fetch_assoc()) { ?>
    <tr>
        <td><?= $row['nama_penghuni'] ?></td>
        <td><?= $row['alamat_asli'] ?></td>
        <td><?= $row['kode_kamar'] ?></td>
        <td>Rp <?= number_format($row['harga_kamar'],0,',','.') ?></td>
        <td><?= $row['keterangan_bayar'] ?></td>
        <td>
            <a href="?edit=<?= $row['id_penghuni'] ?>">✏ Edit</a> |
            <a href="?hapus=<?= $row['id_penghuni'] ?>" onclick="return confirm('Yakin mau hapus?')">🗑 Hapus</a>
        </td>
    </tr>
    <?php } ?>
</table>
</body>
</html>

<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}
include 'db.php';

// Hapus data
if (isset($_GET['hapus'])) {
    $kode = $_GET['hapus'];
    $conn->query("DELETE FROM data_kos WHERE kode_kamar='$kode'");
    header("Location: data_kos.php");
    exit;
}

// Tambah atau update data
if (isset($_POST['simpan'])) {
    $kode = $_POST['kode_kamar'];
    $tipe = $_POST['tipe_kos'];
    $harga = $_POST['harga_kamar'];
    $ket = $_POST['keterangan'];

    if ($_POST['aksi'] == "tambah") {
        $conn->query("INSERT INTO data_kos VALUES ('$kode', '$tipe', '$harga', '$ket')");
    } else {
        $conn->query("UPDATE data_kos SET tipe_kos='$tipe', harga_kamar='$harga', keterangan='$ket' WHERE kode_kamar='$kode'");
    }
    header("Location: data_kos.php");
    exit;
}

// Ambil data untuk edit
$editData = null;
if (isset($_GET['edit'])) {
    $kode = $_GET['edit'];
    $editData = $conn->query("SELECT * FROM data_kos WHERE kode_kamar='$kode'")->fetch_assoc();
}

$data = $conn->query("SELECT * FROM data_kos");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Kos</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="navbar">
    <h1>🏘 Data Kos</h1>
    <a href="dashboard.php">⬅ Kembali</a>
</div>

<!-- Form Tambah / Edit -->
<div class="form-container">
    <form method="POST">
        <input type="hidden" name="aksi" value="<?= $editData ? 'edit' : 'tambah' ?>">
        <input type="text" name="kode_kamar" placeholder="Kode Kamar" value="<?= $editData['kode_kamar'] ?? '' ?>" <?= $editData ? 'readonly' : '' ?> required>
        <input type="text" name="tipe_kos" placeholder="Tipe Kos" value="<?= $editData['tipe_kos'] ?? '' ?>" required>
        <input type="number" name="harga_kamar" placeholder="Harga Kamar" value="<?= $editData['harga_kamar'] ?? '' ?>" required>
        <select name="keterangan">
            <option value="Terisi" <?= isset($editData) && $editData['keterangan']=='Terisi' ? 'selected' : '' ?>>Terisi</option>
            <option value="Belum Terisi" <?= isset($editData) && $editData['keterangan']=='Belum Terisi' ? 'selected' : '' ?>>Belum Terisi</option>
        </select>
        <button type="submit" name="simpan">💾 Simpan</button>
    </form>
</div>

<!-- Tabel Data -->
<table>
    <tr>
        <th>Kode Kamar</th>
        <th>Tipe Kos</th>
        <th>Harga Kamar</th>
        <th>Keterangan</th>
        <th>Aksi</th>
    </tr>
    <?php while ($row = $data->fetch_assoc()) { ?>
    <tr>
        <td><?= $row['kode_kamar'] ?></td>
        <td><?= $row['tipe_kos'] ?></td>
        <td>Rp <?= number_format($row['harga_kamar'],0,',','.') ?></td>
        <td><?= $row['keterangan'] ?></td>
        <td>
            <a href="?edit=<?= $row['kode_kamar'] ?>">✏ Edit</a> |
            <a href="?hapus=<?= $row['kode_kamar'] ?>" onclick="return confirm('Yakin mau hapus?')">🗑 Hapus</a>
        </td>
    </tr>
    <?php } ?>
</table>
</body>
</html>

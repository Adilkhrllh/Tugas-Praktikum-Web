<?php
include 'koneksi.php';

if (!isset($_GET['id'])) {
    echo "<script>alert('ID tidak ditemukan!'); window.location='index.php';</script>";
    exit;
}

$id = $_GET['id'];

// Ambil data dari database
$sql = "SELECT * FROM pendaftar WHERE id = '$id'";
$result = mysqli_query($koneksi, $sql);

if (mysqli_num_rows($result) == 0) {
    echo "<script>alert('Data tidak ditemukan!'); window.location='index.php';</script>";
    exit;
}

$data = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Detail Pendaftar - Bimbel Babarsari</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <div class="container py-5">
        <div class="card shadow-lg">
            <div class="card-header bg-primary text-white text-center">
                <h3>Detail Pendaftaran Bimbel Babarsari</h3>
            </div>

            <div class="card-body">
                <table class="table table-striped table-bordered">
                    <tr>
                        <th>ID</th>
                        <td><?= $data['id'] ?></td>
                    </tr>
                    <tr>
                        <th>Nama</th>
                        <td><?= htmlspecialchars($data['nama']) ?></td>
                    </tr>
                    <tr>
                        <th>Email</th>
                        <td><?= htmlspecialchars($data['email']) ?></td>
                    </tr>
                    <tr>
                        <th>Paket Bimbel</th>
                        <td><?= htmlspecialchars($data['paket']) ?> (Rp <?= number_format($data['price1'], 0, ",", ".") ?>)</td>
                    </tr>
                    <tr>
                        <th>Fasilitas Tambahan</th>
                        <td><?= htmlspecialchars($data['fasilitas']) ?> (Rp <?= number_format($data['price3'], 0, ",", ".") ?>)</td>
                    </tr>
                    <tr>
                        <th>Lokasi Cabang</th>
                        <td><?= htmlspecialchars($data['lokasi']) ?> (Rp <?= number_format($data['price2'], 0, ",", ".") ?>)</td>
                    </tr>
                    <tr>
                        <th>Metode Pembayaran</th>
                        <td><?= htmlspecialchars($data['metode_pembayaran']) ?> (Rp <?= number_format($data['price4'], 0, ",", ".") ?>)</td>
                    </tr>
                    <tr>
                        <th>Pajak (<?= $data['tax'] ?>%)</th>
                        <td>Rp <?= number_format($data['taxes'], 0, ",", ".") ?></td>
                    </tr>
                    <tr class="table-success fw-bold">
                        <th>Total Biaya</th>
                        <td>Rp <?= number_format($data['total_biaya'], 0, ",", ".") ?></td>
                    </tr>
                    <tr>
                        <th>Catatan</th>
                        <td><?= nl2br(htmlspecialchars($data['catatan'])) ?></td>
                    </tr>
                    <tr>
                        <th>Tanggal Daftar</th>
                        <td><?= date("d-m-Y", strtotime($data['tanggal_daftar'])) ?></td>
                    </tr>
                </table>

                <div class="text-center mt-4">
                    <a href="index.php" class="btn btn-secondary">Kembali</a>
                </div>
            </div>
        </div>
    </div>
</body>

</html>
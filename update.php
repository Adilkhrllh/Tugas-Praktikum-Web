<?php
include 'koneksi.php';

// Cek apakah ID ada di URL
if (!isset($_GET['id'])) {
    echo "<script>alert('ID tidak ditemukan!'); window.location='index.php';</script>";
    exit;
}

$id = $_GET['id'];

// Ambil data lama dari database
$sql = "SELECT * FROM pendaftar WHERE id = '$id'";
$result = mysqli_query($koneksi, $sql);

if (mysqli_num_rows($result) == 0) {
    echo "<script>alert('Data tidak ditemukan!'); window.location='index.php';</script>";
    exit;
}

$data = mysqli_fetch_assoc($result);

// === Jika tombol update ditekan ===
if (isset($_POST['update'])) {
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $paket = $_POST['paket'];
    $lokasi = $_POST['lokasi'];
    $metode_pembayaran = $_POST['pembayaran'];
    $catatan = $_POST['catatan'];
    $fasilitas = isset($_POST['fasilitas']) ? implode(", ", $_POST['fasilitas']) : "-";

    // Hitung ulang harga
    $price1 = 0;
    $price2 = 0;
    $price3 = 0;
    $price4 = 0;
    $tax = 10;
    $taxes = 0;
    $hargatotal = 0;

    // Paket
    if ($paket == "Intensif") $price1 = 500000;
    elseif ($paket == "Reguler") $price1 = 750000;
    elseif ($paket == "Supercamp") $price1 = 1000000;

    // Lokasi
    if ($lokasi == "Jakarta") $price2 = 100000;
    elseif ($lokasi == "Surabaya") $price2 = 150000;
    elseif ($lokasi == "Yogyakarta") $price2 = 80000;
    elseif ($lokasi == "Makassar") $price2 = 115000;
    elseif ($lokasi == "Aceh") $price2 = 120000;

    // Fasilitas
    if (isset($_POST['fasilitas'])) {
        foreach ($_POST['fasilitas'] as $f) {
            if ($f == "Modul Cetak") $price3 += 50000;
            if ($f == "Modul PDF") $price3 += 25000;
            if ($f == "Video") $price3 += 75000;
            if ($f == "Diskusi") $price3 += 40000;
        }
    }

    // Metode Pembayaran
    if ($metode_pembayaran == "Transfer") $price4 = 3000;
    elseif ($metode_pembayaran == "EWallet") $price4 = 2000;
    else $price4 = 0;

    // Hitung total
    $subtotal = $price1 + $price2 + $price3;
    $taxes = $subtotal * ($tax / 100);
    $hargatotal = $subtotal + $taxes + $price4;

    // Update data ke database
    $update = "UPDATE pendaftar SET 
                nama='$nama', 
                email='$email', 
                paket='$paket', 
                fasilitas='$fasilitas', 
                lokasi='$lokasi', 
                metode_pembayaran='$metode_pembayaran', 
                catatan='$catatan',
                price1='$price1',
                price2='$price2',
                price3='$price3',
                price4='$price4',
                tax='$tax',
                taxes='$taxes',
                total_biaya='$hargatotal'
                WHERE id='$id'";

    if (mysqli_query($koneksi, $update)) {
        echo "<script>alert('Data berhasil diperbarui!'); window.location='index.php';</script>";
    } else {
        echo "Error: " . mysqli_error($koneksi);
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Edit Data Pendaftar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <div class="container py-5">
        <div class="card shadow-lg">
            <div class="card-header bg-primary text-white text-center">
                <h3>Edit Data Pendaftaran</h3>
            </div>
            <div class="card-body">
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Nama</label>
                        <input type="text" name="nama" class="form-control" value="<?= htmlspecialchars($data['nama']) ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($data['email']) ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Paket Bimbingan</label><br>
                        <?php
                        $pakets = [
                            "Intensif" => "Intensif SBMPTN (+Rp500.000)",
                            "Reguler" => "Reguler (+Rp750.000)",
                            "Supercamp" => "Supercamp SBMPTN (+Rp1.000.000)"
                        ];
                        foreach ($pakets as $val => $label):
                        ?>
                            <input type="radio" name="paket" value="<?= $val ?>"
                                <?= ($data['paket'] == $val) ? 'checked' : '' ?>> <?= $label ?><br>
                        <?php endforeach; ?>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Fasilitas Tambahan</label><br>
                        <?php
                        $fasilitas_tersedia = ["Modul Cetak", "Modul PDF", "Video", "Diskusi"];
                        $fasilitas_user = explode(", ", $data['fasilitas']);
                        foreach ($fasilitas_tersedia as $f):
                        ?>
                            <input type="checkbox" name="fasilitas[]" value="<?= $f ?>"
                                <?= (in_array($f, $fasilitas_user)) ? 'checked' : '' ?>> <?= $f ?><br>
                        <?php endforeach; ?>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Lokasi Cabang</label>
                        <select name="lokasi" class="form-select" required>
                            <?php
                            $lokasi_list = ["Jakarta", "Surabaya", "Yogyakarta", "Makassar", "Aceh"];
                            foreach ($lokasi_list as $l):
                            ?>
                                <option value="<?= $l ?>" <?= ($data['lokasi'] == $l) ? 'selected' : '' ?>><?= $l ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Metode Pembayaran</label>
                        <select name="pembayaran" class="form-select" required>
                            <?php
                            $pembayaran_list = ["Transfer", "EWallet", "Tunai"];
                            foreach ($pembayaran_list as $p):
                            ?>
                                <option value="<?= $p ?>" <?= ($data['metode_pembayaran'] == $p) ? 'selected' : '' ?>><?= $p ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Catatan</label>
                        <textarea name="catatan" class="form-control" rows="3"><?= htmlspecialchars($data['catatan']) ?></textarea>
                    </div>

                    <div class="text-center">
                        <a href="index.php" class="btn btn-secondary">Kembali</a>
                        <button type="submit" name="update" class="btn btn-primary text-white">Update Data</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>

</html>
<?php
// Ambil data dari form
$nama = $_POST['nama'] ?? "-";
$email = $_POST['email'] ?? "-";
$paket = $_POST['paket'] ?? "Undefined";
$lokasi = $_POST['lokasi'] ?? "-";
$pembayaran = $_POST['pembayaran'] ?? "-";
$catatan = $_POST['catatan'] ?? "-";
$fasilitas = $_POST['fasilitas'] ?? [];

// Harga Paket
$hargaPaket = [
    "intensif" => 500000,
    "reguler" => 750000,
    "supercamp" => 1000000
];

// Harga Fasilitas
$hargaFasilitas = [
    "modulCetak" => 50000,
    "modulPDF" => 25000,
    "video" => 75000,
    "telegram" => 40000
];

// Harga Lokasi
$hargaLokasi = [
    "jakarta" => 100000,
    "surabaya" => 150000,
    "yogyakarta" => 80000,
    "makassar" => 115000,
    "aceh" => 120000
];

// Biaya Pembayaran
$biayaPembayaran = [
    "transfer" => 3000,
    "ewallet" => 2000,
    "tunai" => 0
];

// Hitung total
$total = 0;
if ($paket != "Undefined") {
    $total += $hargaPaket[$paket];
    $total += $hargaLokasi[$lokasi] ?? 0;
    $total += $biayaPembayaran[$pembayaran] ?? 0;
    foreach ($fasilitas as $f) {
        $total += $hargaFasilitas[$f] ?? 0;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Hasil Pendaftaran</title>
  <link rel="stylesheet" href="style.css">
  <!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous"> -->
</head>
<body>
<div class="container">
  <h2>Hasil Pendaftaran</h2>
  <table>
    <tr><th>Nama</th><td><?= htmlspecialchars($nama) ?></td></tr>
    <tr><th>Email</th><td><?= htmlspecialchars($email) ?></td></tr>
    <tr><th>Paket</th><td><?= htmlspecialchars($paket) ?></td></tr>
    <tr><th>Fasilitas</th><td><?= !empty($fasilitas) ? implode(", ", $fasilitas) : "-" ?></td></tr>
    <tr><th>Lokasi</th><td><?= htmlspecialchars($lokasi) ?></td></tr>
    <tr><th>Pembayaran</th><td><?= htmlspecialchars($pembayaran) ?></td></tr>
    <tr><th>Catatan</th><td><?= htmlspecialchars($catatan) ?></td></tr>
    <?php if ($paket != "Undefined"): ?>
      <tr><th>Total Biaya</th><td>Rp<?= number_format($total, 0, ',', '.') ?></td></tr>
    <?php endif; ?>
  </table>
  <button onclick="window.location.href='utama.html'" class="btn-daftarulang">Daftar Lagi</button>
</div>
</body>
</html>
<?php
include 'koneksi.php';
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Pendaftaran Bimbel Babarsari</title>
    <meta charset="UTF-8">
    <title>Data Pendaftaran Bimbel</title>
    <link rel="stylesheet" href="styling.css">
</head>

<body>
    <div class="container">
        <h2>Pendaftaran Bimbel Babarsari</h2>

        <form method="post">
            <label>Nama <span class="wajib">*</span></label><br>
            <input type="text" name="nama" style="width: 483px" required><br><br>

            <label>Email <span class="wajib">*</span></label><br>
            <input type="email" name="email" style="width: 483px" required><br><br>

            <label>Paket Bimbingan <span class="wajib">*</span></label><br>
            <input type="radio" name="paket" value="Intensif"> Intensif SBMPTN (+Rp500.000)<br>
            <input type="radio" name="paket" value="Reguler"> Reguler (+Rp750.000)<br>
            <input type="radio" name="paket" value="Supercamp"> Supercamp SBMPTN (+Rp1.000.000)<br><br>

            <label>Fasilitas Tambahan</label><br>
            <input type="checkbox" name="fasilitas[]" value="Modul Cetak"> Modul Cetak (+Rp50.000)<br>
            <input type="checkbox" name="fasilitas[]" value="Modul PDF"> Modul PDF (+Rp25.000)<br>
            <input type="checkbox" name="fasilitas[]" value="Video"> Video Rekaman (+Rp75.000)<br>
            <input type="checkbox" name="fasilitas[]" value="Diskusi"> Grup Diskusi (+Rp40.000)<br><br>

            <label>Lokasi Cabang <span class="wajib">*</span></label><br>
            <select name="lokasi" required>
                <option value="">-- Pilih Lokasi --</option>
                <option value="Jakarta">Jakarta (+Rp100.000)</option>
                <option value="Surabaya">Surabaya (+Rp150.000)</option>
                <option value="Yogyakarta">Yogyakarta (+Rp80.000)</option>
                <option value="Makassar">Makassar (+Rp115.000)</option>
                <option value="Aceh">Aceh (+Rp120.000)</option>
            </select><br><br>

            <label>Metode Pembayaran</label><br>
            <select name="pembayaran" required>
                <option value="Transfer">Transfer Bank (+Rp3.000)</option>
                <option value="EWallet">E-Wallet (+Rp2.000)</option>
                <option value="Tunai">Tunai</option>
            </select><br><br>

            <label>Catatan</label><br>
            <textarea name="catatan" style="width: 483px" placeholder="Write your additional note here"></textarea>

            <div class="btn-group">
                <button type="reset" class="btn-reset">Reset</button>
                <button type="submit" name="submit" class="btn-submit">Submit</button> <br>
                <button type="button" class="btn-dashboard" onclick="location.href='index.php'"> Kembali ke Dashboard</button>
                <!-- <a href="index.php" class="home">Kembali ke Dashboard</a> -->
            </div>
        </form>
    </div>
</body>

</html>

<?php
//Tangkap Data
if (isset($_POST['submit'])) {
    $nama = isset($_POST['nama']) ? $_POST['nama'] : 'kosong';
    $email = isset($_POST['email']) ? $_POST['email'] : 'kosong';
    $paket = isset($_POST['paket']) ? $_POST['paket'] : 'undefined';
    $lokasi = isset($_POST['lokasi']) ? $_POST['lokasi'] : 'kosong';
    $metode_pembayaran = isset($_POST['pembayaran']) ? $_POST['pembayaran'] : 'kosong';
    $catatan = isset($_POST['catatan']) ? $_POST['catatan'] : 'kosong';
    $fasilitas = isset($_POST['fasilitas']) ? implode(", ", $_POST['fasilitas']) : "-";


    $price1 = 0; // variabel buat nyimpen harga Paket
    $price2 = 0; // variabel buat nyimpen harga lokasi belajar
    $price3 = 0; // variabel buat nyimpen harga Fasilitas tambahan
    $tax = 0; // buat nyimpen tax
    $price4 = 0; // untuk variabel buat nyimpen payment
    $hargatotal = 0;
    $taxes = 0;

    if ($paket) {
        // HARGA PAKET (Wajib - radio button)
        if ($paket == "Intensif") {
            $price1 = 50000; // kalau user milih Paket Intensif SBMPTN, harga nya bakal di set 50000
            $tax = 10; // tax nya 10 ( sesuai di soal)
        } elseif ($paket == "Reguler") {
            $price1 = 750000;
            $tax = 10;
        } elseif ($paket == "Supercamp") {
            $price1 = 1000000;
            $tax = 10;
        } else {
            $paket = "Undefined";
            $tax = 0;
        }

        // HARGA Lokasi
        if ($lokasi == "Jakarta") {
            $price2 = 100000;
        } elseif ($lokasi == "Yogyakarta") {
            $price2 = 80000;
        } elseif ($lokasi == "Aceh") {
            $price2 = 120000;
        } elseif ($lokasi == "Surabaya") {
            $price2 = 150000;
        } elseif ($lokasi == "Makassar") {
            $price2 = 115000;
        } else {
            $lokasi = "Undefined";
        }

        // FASILITAS TAMBAHAN (Checkbox)
        if (isset($_POST['fasilitas'])) {
            foreach ($_POST['fasilitas'] as $f) {
                if ($f == "Modul Cetak") $price3 += 50000;
                if ($f == "Modul PDF") $price3 += 25000;
                if ($f == "Video") $price3 += 75000;
                if ($f == "Diskusi") $price3 += 40000;
            }
        }

        // untuk payment
        if ($metode_pembayaran == "Transfer") {
            $price4 = 3000;
        } elseif ($metode_pembayaran == "Tunai") {
            $price4 = 0;
        } elseif ($metode_pembayaran == "EWallet") {
            $price4 = 2000;
        } else {
            $_POST['payment'] = "Undefined";
        }

        // HITUNG TOTAL
        $taxes = 0;
        // ini operasi aritmatika nya, setelah harga2 nya disimpan di dalam variabel, 
        // di sini eksekusi aritmatikanya
        $subtotal = $price1 + $price2 + $price3;
        $taxes = $subtotal * ($tax / 100);
        $hargatotal = $subtotal + $taxes + $price4;
        $tanggal_daftar = date('Y-m-d');

        //simpan ke database
        $sql = "INSERT INTO pendaftar (nama, email, paket, fasilitas, lokasi, metode_pembayaran, catatan, price1, price2, price3, price4, tax, taxes, total_biaya, tanggal_daftar)
                VALUES ('$nama', '$email', '$paket', '$fasilitas', '$lokasi', '$metode_pembayaran', '$catatan', '$price1', '$price2', '$price3', '$price4', '$tax', '$taxes', '$hargatotal', '$tanggal_daftar')";
    } else {
        $_POST['paket'] = "Undefined";
    }

    if ($koneksi->query($sql)) {
        echo "<script>alert('Data berhasil disimpan!'); window.location='index.php';</script>";
    } else {
        echo "Error: " . $koneksi->error;
    }
}
?>
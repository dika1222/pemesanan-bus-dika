<?php
include "koneksi.php";

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: pemesanan.php");
    exit;
}

$nama = trim($_POST['nama'] ?? '');
$no_hp = trim($_POST['no_hp'] ?? '');
$asal = $_POST['kota_asal'] ?? '';
$tujuan = $_POST['kota_tujuan'] ?? '';
$tanggal = $_POST['tanggal'] ?? '';
$jumlah = (int)($_POST['jumlah'] ?? 0);

$daftar_kota = [
    "Medan",
    "Binjai",
    "Pematangsiantar",
    "Tebing Tinggi"
];

if (
    $nama == '' ||
    !preg_match('/^[0-9+\-\s]{8,20}$/', $no_hp) ||
    !in_array($asal, $daftar_kota, true) ||
    !in_array($tujuan, $daftar_kota, true) ||
    $asal == $tujuan ||
    $tanggal < date('Y-m-d') ||
    $jumlah < 1 ||
    $jumlah > 10
) {
    die("Data pemesanan tidak valid. Silakan kembali dan periksa data Anda.");
}

$harga = 25000;
$total = $harga * $jumlah;

$nomor_tiket = "BUS" . date("ymd") . strtoupper(bin2hex(random_bytes(3)));

$sql = "INSERT INTO pemesanan
(nomor_tiket, nama, no_hp, kota_asal, kota_tujuan,
tanggal_berangkat, jumlah_tiket, harga_tiket, total_pembayaran)
VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param(
    $stmt,
    "ssssssiii",
    $nomor_tiket,
    $nama,
    $no_hp,
    $asal,
    $tujuan,
    $tanggal,
    $jumlah,
    $harga,
    $total
);

if (!mysqli_stmt_execute($stmt)) {
    die("Pemesanan gagal disimpan.");
}

function aman($data) {
    return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Bukti Pemesanan Tiket Bus</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="tiket-container">

    <h2>BUS<span>TRAVEL</span></h2>
    <h3>Bukti Pemesanan Tiket Bus</h3>

    <hr>

    <p>Nomor Tiket: <b><?= aman($nomor_tiket) ?></b></p>

    <p>Nama Penumpang: <?= aman($nama) ?></p>

    <p>Nomor HP: <?= aman($no_hp) ?></p>

    <p>Kota Asal: <?= aman($asal) ?></p>

    <p>Kota Tujuan: <?= aman($tujuan) ?></p>

    <p>Tanggal Berangkat: <?= date('d-m-Y', strtotime($tanggal)) ?></p>

    <p>Jumlah Tiket: <?= $jumlah ?> Tiket</p>

    <p>Harga Tiket: Rp <?= number_format($harga, 0, ',', '.') ?></p>

    <hr>

    <h3>Total Pembayaran</h3>

    <h2 class="total">
        Rp <?= number_format($total, 0, ',', '.') ?>
    </h2>

    <p class="berhasil">Pemesanan Berhasil!</p>

    <button onclick="window.print()">Cetak Tiket</button>

    <a href="index.php" class="btn">Kembali ke Beranda</a>

</div>

</body>
</html>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Pemesanan Tiket Bus</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="form-container">

    <h2>Form Pemesanan Tiket Bus</h2>
    <p>Silakan isi data perjalanan Anda.</p>

    <form action="tiket.php" method="POST">

        <label>Nama Lengkap</label>
        <input type="text" name="nama"
        placeholder="Masukkan nama lengkap" required>

        <label>Nomor HP</label>
        <input type="tel" name="no_hp"
        placeholder="Masukkan nomor HP" required>

        <label>Kota Asal</label>
        <select name="kota_asal" required>
            <option value="">Pilih Kota Asal</option>
            <option value="Medan">Medan</option>
            <option value="Binjai">Binjai</option>
            <option value="Pematangsiantar">Pematangsiantar</option>
            <option value="Tebing Tinggi">Tebing Tinggi</option>
        </select>

        <label>Kota Tujuan</label>
        <select name="kota_tujuan" required>
            <option value="">Pilih Kota Tujuan</option>
            <option value="Medan">Medan</option>
            <option value="Binjai">Binjai</option>
            <option value="Pematangsiantar">Pematangsiantar</option>
            <option value="Tebing Tinggi">Tebing Tinggi</option>
        </select>

        <label>Tanggal Keberangkatan</label>
        <input type="date" name="tanggal" min="<?= date('Y-m-d') ?>" required>

        <label>Jumlah Tiket</label>
        <input type="number" name="jumlah"
        placeholder="Jumlah tiket" min="1" max="10" required>

        <button type="submit" name="pesan">
            Pesan Tiket Sekarang
        </button>

    </form>

    <a href="index.php" class="kembali">Kembali ke Beranda</a>

</div>

</body>
</html>
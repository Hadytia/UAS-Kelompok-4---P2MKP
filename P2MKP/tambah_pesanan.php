<?php
$conn = new mysqli("localhost", "root", "", "p2mkp");
$barang = $conn->query("SELECT stockId, namaBarang, hargaJual, jumlah FROM stock_barang");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Pesanan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">

<h3 class="mb-3">🧾 Tambah Pesanan</h3>

<form action="proses_pesanan.php" method="POST">

    <div class="row mb-3">
        <div class="col-md-6">
            <label>Nama Pelanggan</label>
            <input type="text" name="namaPelanggan" class="form-control" required>
        </div>
        <div class="col-md-6">
            <label>Kontak Pelanggan</label>
            <input type="text" name="kontakPelanggan" class="form-control">
        </div>
    </div>

    <div class="row mb-3">
        <div class="col-md-6">
            <label>Tanggal Kirim</label>
            <input type="date" name="tanggalKirim" class="form-control" required>
        </div>
    </div>

    <div class="mb-3">
        <label>Keterangan Pesanan</label>
        <textarea name="keterangan" class="form-control" rows="3"
            placeholder="Contoh: Pembayaran transfer, kirim besok pagi"></textarea>
    </div>

    <table class="table table-bordered">
        <thead class="table-dark">
            <tr>
                <th>Barang</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Qty</th>
            </tr>
        </thead>
        <tbody>
        <?php while($b = $barang->fetch_assoc()) { ?>
            <tr>
                <td>
                    <?= $b['namaBarang'] ?>
                    <input type="hidden" name="stockId[]" value="<?= $b['stockId'] ?>">
                    <input type="hidden" name="harga[]" value="<?= $b['hargaJual'] ?>">
                </td>
                <td>Rp <?= number_format($b['hargaJual']) ?></td>
                <td><?= $b['jumlah'] ?></td>
                <td>
                    <input type="number" name="qty[]" class="form-control"
                           min="0" max="<?= $b['jumlah'] ?>">
                </td>
            </tr>
        <?php } ?>
        </tbody>
    </table>

    <!-- sementara adminId hardcode -->
    <input type="hidden" name="adminId" value="1">

    <button class="btn btn-success w-100">Simpan Pesanan</button>
</form>

</body>
</html>

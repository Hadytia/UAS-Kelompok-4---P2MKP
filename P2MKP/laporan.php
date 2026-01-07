<?php
include("fungsi/fungsi_indotgl.php");
include("fungsi/fungsi_rupiah.php");
session_start();
if (!isset($_SESSION['userId'])) {
    header("Location: login.php");
}
?>
<?php
$conn = new mysqli("localhost", "root", "", "p2mkp");
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

$query = "
SELECT 
    kodeBarang,
    namaBarang,
    jumlah,
    satuan,
    hargaBeli,
    hargaJual,
    (hargaJual - hargaBeli) AS margin,
    CASE 
        WHEN jumlah <= minStock THEN 'Perlu Restok'
        ELSE 'Aman'
    END AS status_stock
FROM stock_barang
ORDER BY jumlah ASC
";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Laporan Stok Barang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">



<h3 class="mb-3">📦 Laporan Stok Barang</h3>

<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>Kode</th>
            <th>Nama Barang</th>
            <th>Stok</th>
            <th>Satuan</th>
            <th>Harga Beli</th>
            <th>Harga Jual</th>
            <th>Margin</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?= $row['kodeBarang'] ?></td>
            <td><?= $row['namaBarang'] ?></td>
            <td><?= $row['jumlah'] ?></td>
            <td><?= $row['satuan'] ?></td>
            <td>Rp <?= number_format($row['hargaBeli']) ?></td>
            <td>Rp <?= number_format($row['hargaJual']) ?></td>
            <td>Rp <?= number_format($row['margin']) ?></td>
            <td>
                <span class="badge <?= $row['status_stock']=='Perlu Restok'?'bg-danger':'bg-success' ?>">
                    <?= $row['status_stock'] ?>
                </span>
            </td>
        </tr>
        <?php } ?>
    </tbody>
</table>

</body>
</html>

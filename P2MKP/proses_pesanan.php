<?php
$conn = new mysqli("localhost", "root", "", "p2mkp");
$conn->begin_transaction();

try {

    $kodePesanan  = "PSN-" . date("YmdHis");
    $tanggalPesan = date("Y-m-d");
    $tanggalKirim = $_POST['tanggalKirim'];

    // 1. Insert pesanan (PAKAI tanggalKirim)
    $stmt = $conn->prepare("
        INSERT INTO pesanan
        (kodePesanan, namaPelanggan, kontakPelanggan,
         tanggalPesan, tanggalKirim, status, adminId)
        VALUES (?, ?, ?, ?, ?, 'Diproses', ?)
    ");

    $stmt->bind_param(
        "sssssi",
        $kodePesanan,
        $_POST['namaPelanggan'],
        $_POST['kontakPelanggan'],
        $tanggalPesan,
        $tanggalKirim,
        $_POST['adminId']
    );
    $stmt->execute();
    $pesananId = $conn->insert_id;

    $totalNilai = 0;

    // 2. Loop barang
    foreach ($_POST['stockId'] as $i => $stockId) {
        $qty   = (int) $_POST['qty'][$i];
        $harga = $_POST['harga'][$i];

        if ($qty > 0) {

            // cek stok
            $stok = $conn->query(
                "SELECT jumlah FROM stock_barang WHERE stockId=$stockId"
            )->fetch_assoc();

            if ($stok['jumlah'] < $qty) {
                throw new Exception("Stok barang tidak cukup!");
            }

            $subtotal = $qty * $harga;
            $totalNilai += $subtotal;

            // detail pesanan
            $conn->query("
                INSERT INTO detail_pesanan
                (pesananId, stockId, jumlah, harga, subtotal)
                VALUES ($pesananId, $stockId, $qty, $harga, $subtotal)
            ");

            // kurangi stok
            $conn->query("
                UPDATE stock_barang
                SET jumlah = jumlah - $qty
                WHERE stockId = $stockId
            ");

            // barang keluar + keterangan
            $conn->query("
                INSERT INTO barang_keluar
                (stockId, pesananId, adminId, tanggal, jumlah,
                 tujuan, hargaJual, totalHarga, keterangan)
                VALUES
                (
                    $stockId,
                    $pesananId,
                    {$_POST['adminId']},
                    '$tanggalPesan',
                    $qty,
                    '{$_POST['namaPelanggan']}',
                    $harga,
                    $subtotal,
                    '{$_POST['keterangan']}'
                )
            ");
        }
    }

    // update total nilai
    $conn->query("
        UPDATE pesanan
        SET totalNilai = $totalNilai
        WHERE pesananId = $pesananId
    ");

    $conn->commit();
header("Location: index.php");
exit;


} catch (Exception $e) {
    $conn->rollback();
    echo "Gagal menyimpan pesanan: " . $e->getMessage();
}

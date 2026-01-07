<?php
include("database.php");

$act=$_GET['act'];

if ($act=='delete'){
	$transaksi_masuk_id=$_GET['transaksi_masuk_id'];
	$row = mysqli_query($koneksi, "DELETE FROM barang_masuk WHERE transaksiMasukId = '$transaksi_masuk_id'");
	header('location:data_barang.php');
}

elseif ($act=='input'){
	$supplier = $_POST["supplier"];
	$jumlah = $_POST["jumlah"];
	$harga_beli = $_POST["harga_beli"];
	$keterangan = $_POST["keterangan"];
	$tanggal = $_POST["tanggal"];

	$sql = "INSERT INTO barang_masuk (supplier, jumlah, hargaBeli, keterangan, tanggal) VALUES ('$supplier', '$jumlah', '$harga_beli', '$keterangan', '$tanggal' )";
	$aksi =mysqli_query($koneksi, $sql);

	if($aksi)
	{
	header('location:data_barang.php');
	}
	else {echo "gagal";}

}

elseif ($act=='update'){
	$stock_id = $_POST["stock_id"];
	$kode_barang = $_POST["kode_barang"];
	$nama_barang = $_POST["nama_barang"];
	$jumlah = $_POST["jumlah"];
	$satuan = $_POST["satuan"];
	$harga_beli = $_POST["harga_beli"];
	$harga_jual = $_POST["harga_jual"];
	$min_stock = $_POST["min_stock"];

	$sql = "UPDATE stock_barang SET kodeBarang='$kode_barang', namaBarang='$nama_barang', jumlah='$jumlah', hargaBeli='$harga_beli', hargaJual='$harga_jual', minStock='$min_stock' WHERE stockId='$stock_id'";

	if(mysqli_query($koneksi, $sql)){
		mysqli_close($koneksi);
		header('location:data_barang.php');
	}
	else {
		echo '<script type="text/javascript">';
		echo 'alert("gagal");';
		echo '</script>';
	}

}
?>

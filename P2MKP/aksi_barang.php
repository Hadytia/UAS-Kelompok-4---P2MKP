<?php
include("database.php");

$act=$_GET['act'];

if ($act=='delete'){
	$stock_id=$_GET['stock_id'];
	$row = mysqli_query($koneksi, "DELETE FROM stock_barang WHERE stockId = '$stock_id'");
	header('location:data_barang.php');
}

elseif ($act=='input'){
	$kode_barang = $_POST["kode_barang"];
	$nama_barang = $_POST["nama_barang"];
	$jumlah = $_POST["jumlah"];
	$satuan = $_POST["satuan"];
	$harga_beli = $_POST["harga_beli"];
	$harga_jual = $_POST["harga_jual"];
	$min_stock = $_POST["min_stock"];

	$sql = "INSERT INTO stock_barang (kodeBarang, namaBarang, jumlah, satuan, hargaBeli, hargaJual, minStock) VALUES ('$kode_barang','$nama_barang', '$jumlah', '$satuan', '$harga_beli', '$harga_jual', '$min_stock' )";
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

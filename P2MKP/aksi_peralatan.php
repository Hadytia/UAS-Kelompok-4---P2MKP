<?php
include("database.php");

$act=$_GET['act'];

if ($act=='delete'){
	$alat_id=$_GET['alat_id'];
	$row = mysqli_query($koneksi, "DELETE FROM peralatan WHERE alatId = '$alat_id'");
	header('location:peralatan.php');
}

elseif ($act=='input'){
	$kode_alat = $_POST["kode_alat"];
	$nama_alat = $_POST["nama_alat"];
	$jumlah = $_POST["jumlah"];
	$kondisi = $_POST["kondisi"];
	$tanggal_beli = $_POST["tanggal_beli"];
	$nilai_aset = $_POST["nilai_aset"];
	$keterangan = $_POST["keterangan"];

	$sql = "INSERT INTO peralatan 
        (kodeAlat, namaAlat, jumlah, kondisi, tanggalBeli, nilaiAset, keterangan)
        VALUES 
        ('$kode_alat', '$nama_alat', '$jumlah', '$kondisi', '$tanggal_beli', '$nilai_aset', '$keterangan')";

	$aksi =mysqli_query($koneksi, $sql);

	if($aksi)
	{
	header('location:peralatan.php');
	}
	else {echo "gagal";}

}


elseif ($act=='update'){
	$kode_alat = $_POST["kode_alat"];
	$nama_alat = $_POST["nama_alat"];
	$jumlah = $_POST["jumlah"];
	$kondisi = $_POST["kondisi"];
	$tanggal_beli = $_POST["tanggal_beli"];
	$nilai_aset = $_POST["nilai_aset"];
	$keterangan = $_POST["keterangan"];

	$sql = "UPDATE peralatan SET kodeAlat='$kode_alat', namaAlat='$nama_alat', jumlah='$jumlah', kondisi='$kondisi', tanggalBeli='$tanggal_beli', nilaiAset='$nilai_aset', keterangan='$keterangan' WHERE alatId='$alat_id'";

	if(mysqli_query($koneksi, $sql)){
		mysqli_close($koneksi);
		header('location:peralatan.php');
	}
	else {
		echo '<script type="text/javascript">';
		echo 'alert("gagal");';
		echo '</script>';
	}

}
?>

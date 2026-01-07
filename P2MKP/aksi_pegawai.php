<?php
include("database.php");

$act=$_GET['act'];

if ($act=='delete'){
	$id_pegawai=$_GET['id_pegawai'];
	$row = mysqli_query($koneksi, "DELETE FROM pegawai WHERE pegawaiId = '$id_pegawai'");
	header('location:pegawai.php');
}

elseif ($act=='input'){
	$nik = $_POST["nik"];
	$nama_pegawai = $_POST["nama_pegawai"];
	$jabatan = $_POST["jabatan"];
	$kontak = $_POST["kontak"];
	$alamat = $_POST["alamat"];
	$tanggal_masuk = $_POST["tanggal_masuk"];
	$status = $_POST["status"];

	$sql = "INSERT INTO pegawai 
        (nik, namaPegawai, jabatan, kontak, alamat, tanggalMasuk, status)
        VALUES 
        ('$nik', '$nama_pegawai', '$jabatan', '$kontak', '$alamat', '$tanggal_masuk', '$status')";

	$aksi =mysqli_query($koneksi, $sql);

	if($aksi)
	{
	header('location:pegawai.php');
	}
	else {echo "gagal";}

}


elseif ($act=='update'){
	$id_pegawai = $_POST["id_pegawai"];
	$nik = $_POST["nik"];
	$nama_pegawai = $_POST["nama_pegawai"];
	$jabatan = $_POST["jabatan"];
	$kontak = $_POST["kontak"];
	$alamat = $_POST["alamat"];
	$status = $_POST["status"];


	$sql = "UPDATE pegawai SET nik='$nik', namaPegawai='$nama_pegawai', jabatan='$jabatan', kontak='$kontak', alamat='$alamat', status='$status' WHERE pegawaiId='$id_pegawai'";

	if(mysqli_query($koneksi, $sql)){
		mysqli_close($koneksi);
		header('location:pegawai.php');
	}
	else {
		echo '<script type="text/javascript">';
		echo 'alert("gagal");';
		echo '</script>';
	}

}
?>

<?php
include("database.php");

$act=$_GET['act'];

if ($act=='delete'){
	$pesanan_id=$_GET['pesanan_id'];
	$row = mysqli_query($koneksi, "DELETE FROM pesanan WHERE pesananId = '$pesanan_id'");
	header('location:pesanan.php');
}

elseif ($act=='input'){
	$kode_pesanan = $_POST["kode_pesanan"];
	$nama_pelanggan = $_POST["nama_pelanggan"];
	$kontak_pelanggan = $_POST["kontak_pelanggan"];
	$tanggal_pesan = $_POST["tanggal_pesan"];
	$tanggal_kirim = $_POST["tanggal_kirim"];
	$status = $_POST["status"];
	$total_nilai = $_POST["total_nilai"];
    $id_admin = $_POST["id_admin"];

	$sql = "INSERT INTO pesanan 
        (kodePesanan, namaPelanggan, kontakPelanggan, tanggalPesan, tanggalKirim, status, totalNilai, adminId)
        VALUES 
        ('$kode_pesanan', '$nama_pelanggan', '$kontak_pelanggan', '$tanggal_pesan', '$tanggal_kirim', '$status', '$total_nilai', '$id_admin')";

	$aksi =mysqli_query($koneksi, $sql);

	if($aksi)
	{
	header('location:pesanan.php');
	}
	else {echo "gagal";}

}


elseif ($act=='update'){
	$pesanan_id = $_POST["pesanan_id"];
	$kode_pesanan = $_POST["kode_pesanan"];
	$nama_pelanggan = $_POST["nama_pelanggan"];
	$kontak_pelanggan = $_POST["kontak_pelanggan"];
	$tanggal_pesan = $_POST["tanggal_pesan"];
	$tanggal_kirim = $_POST["tanggal_kirim"];
	$status = $_POST["status"];
	$total_nilai = $_POST["total_nilai"];
    $id_admin = $_POST["id_admin"];

	$sql = "UPDATE pesanan SET kodePesanan='$kode_pesanan', namaPelanggan='$nama_pelanggan', kontakPelanggan='$kontak_pelanggan', tanggalPesan='$tanggal_pesan', tanggalKirim='$tanggal_kirim', status='$status', totalNilai='$total_nilai', adminId='$id_admin' WHERE pesananId='$pesanan_id'";

	if(mysqli_query($koneksi, $sql)){
		mysqli_close($koneksi);
		header('location:pesanan.php');
	}
	else {
		echo '<script type="text/javascript">';
		echo 'alert("gagal");';
		echo '</script>';
	}

}
?>

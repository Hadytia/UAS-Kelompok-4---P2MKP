<?php
include("database.php");
session_start();session_start();
if (!isset($_SESSION['userId'])) {
    header("Location: login.php");
}
?>
<!DOCTYPE html>
<html>
	<head>
		<title>Edit Data Pesanan</title>
		<meta charset="utf-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<?php include("include/css.php"); ?>
	</head>
	<body>
		<header>
			<?php include("include/header.php"); ?>
		</header>
		<div class='container' style='margin-top:70px'>
			<div class='row' style='min-height:520px'>
				<div class='col-md-12'>


					<?php
						$pesanan_id = $_GET['pesanan_id'];
						$sqlquery = "SELECT * FROM pesanan WHERE pesananId='$pesanan_id'";
						$result = mysqli_query($koneksi, $sqlquery) or die (mysqli_connect_error());
						$row = mysqli_fetch_assoc($result);
						?>
					<div class='panel panel-success'>
						<div class='panel-heading'>Edit Data Pesanan</div>
						<div class='panel-body'>
							<form method='post' action='aksi_pesanan.php?act=update'>
								<div class='form-group'>
									<input type="hidden" name="pesanan_id" id="pesanan_id" value="<?php echo $row["pesananId"]; ?>">
									<label>Kode Pesanan</label>
									<input type='text' class='form-control' name='kode_pesanan' value="<?php echo $row["kodePesanan"]; ?>" required/>
								</div>
								<div class='form-group'>
									<label>Nama Pelanggan</label>
									<input type='text' class='form-control' name='nama_pelanggan' value="<?php echo $row["namaPelanggan"]; ?>" required/>
								</div>
								<div class='form-group'>
									<label>Kontak Pelanggan</label>
									<input type='text' class='form-control' name='kontak_pelanggan' value="<?php echo $row["kontakPelanggan"]; ?>" required/>
								</div>
								<div class='form-group'>
									<label>Tanggal Pesan</label>
									<input type='date' class='form-control' name='tanggal_pesan' value="<?php echo $row["tanggalPesan"]; ?>" required/>
								</div>
								<div class='form-group'>
									<label>Tanggal Kirim</label>
									<input type='date' class='form-control' name='tanggal_kirim' value="<?php echo $row["tanggalKirim"]; ?>" required/>
								</div>
								<div class='form-group'>
									<label>Status</label>
									<input type='text' class='form-control' name='status' value="<?php echo $row["status"]; ?>" required/>
								</div>
								<div class='form-group'>
									<label>Total Nilai</label>
									<input type='text' class='form-control' name='total_nilai' value="<?php echo $row["totalNilai"]; ?>" required/>
								</div>
								<div class='form-group'>
									<label>ID Admin</label>
									<input type='text' class='form-control' name='id_admin' value="<?php echo $row["adminId"]; ?>" required/>
								</div>
								<button type='input' name='update' class='btn btn-success'>Edit</button>
							</form>
						</div>
					</div>
				</div>
			</div>
		</div>
		<?php include("include/footer.php"); ?>
	</body>
	<?php include("include/js.php"); ?>
</html>

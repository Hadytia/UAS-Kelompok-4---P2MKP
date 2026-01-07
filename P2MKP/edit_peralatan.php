<?php
include("database.php");
session_start();
if (!isset($_SESSION['userId'])) {
    header("Location: login.php");
}
?>
<!DOCTYPE html>
<html>
	<head>
		<title>Edit Data Petani</title>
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
						$alat_id = $_GET['alat_id'];
						$sqlquery = "SELECT * FROM peralatan WHERE alatId='$alat_id'";
						$result = mysqli_query($koneksi, $sqlquery) or die (mysqli_connect_error());
						$row = mysqli_fetch_assoc($result);
						?>
					<div class='panel panel-success'>
						<div class='panel-heading'>Edit Data Pegawai</div>
						<div class='panel-body'>
							<form method='post' action='aksi_peralatan.php?act=update'>
								<div class='form-group'>
									<input type="hidden" name="alat_id" id="alat_id" value="<?php echo $row["alatId"]; ?>">
									<label>Nama Alat</label>
									<input type='text' class='form-control' name='nama_alat' value="<?php echo $row["namaAlat"]; ?>" required/>
								</div>
								<div class='form-group'>
									<label>Kode Alat</label>
									<input type='text' class='form-control' name='kode_alat' value="<?php echo $row["kodeAlat"]; ?>" required/>
								</div>
								<div class='form-group'>
									<label>Jumlah</label>
									<input type='text' class='form-control' name='jumlah' value="<?php echo $row["jumlah"]; ?>" required/>
								</div>
								<div class='form-group'>
									<label>Kondisi</label>
									<input type='text' class='form-control' name='kondisi' value="<?php echo $row["kondisi"]; ?>" required/>
								</div>
								<div class='form-group'>
									<label>Tanggal Beli</label>
									<input type='date' class='form-control' name='tanggal_beli' value="<?php echo $row["tanggalBeli"]; ?>" required/>
								</div>
								<div class='form-group'>
									<label>Nilai aset</label>
									<input type='text' class='form-control' name='nilai_aset' value="<?php echo $row["nilaiAset"]; ?>" required/>
								</div>
								<div class='form-group'>
									<label>Keterangan</label>
									<input type='text' class='form-control' name='keterangan' value="<?php echo $row["keterangan"]; ?>" required/>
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

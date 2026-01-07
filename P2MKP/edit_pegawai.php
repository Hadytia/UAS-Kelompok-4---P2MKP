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
						$id_pegawai = $_GET['id_pegawai'];
						$sqlquery = "SELECT * FROM pegawai WHERE pegawaiId='$id_pegawai'";
						$result = mysqli_query($koneksi, $sqlquery) or die (mysqli_connect_error());
						$row = mysqli_fetch_assoc($result);
						?>
					<div class='panel panel-success'>
						<div class='panel-heading'>Edit Data Pegawai</div>
						<div class='panel-body'>
							<form method='post' action='aksi_pegawai.php?act=update'>
								<div class='form-group'>
									<input type="hidden" name="id_pegawai" id="id_pegawai" value="<?php echo $row["pegawaiId"]; ?>">
									<label>Nama Pegawai</label>
									<input type='text' class='form-control' name='nama_pegawai' value="<?php echo $row["namaPegawai"]; ?>" required/>
								</div>
								<div class='form-group'>
									<label>NIK</label>
									<input type='text' class='form-control' name='nik' value="<?php echo $row["nik"]; ?>" required/>
								</div>
								<div class='form-group'>
									<label>Jabatan</label>
									<input type='text' class='form-control' name='jabatan' value="<?php echo $row["jabatan"]; ?>" required/>
								</div>
								<div class='form-group'>
									<label>Kontak</label>
									<input type='text' class='form-control' name='kontak' value="<?php echo $row["kontak"]; ?>" required/>
								</div>
								<div class='form-group'>
									<label>Alamat</label>
									<input type='text' class='form-control' name='alamat' value="<?php echo $row["alamat"]; ?>" required/>
								</div>
								<div class='form-group'>
									<label>Status</label>
									<input type='text' class='form-control' name='status' value="<?php echo $row["status"]; ?>" required/>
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

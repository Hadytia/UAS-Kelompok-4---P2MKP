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
		<title>Tambah Data Pegawai</title>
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
					<div class='panel panel-success' id='tambah'>
						<div class='panel-heading'>Tambah Data Pegawai</div>
						<div class='panel-body'>
							<form method='post' action='aksi_pegawai.php?act=input'>
								<div class='form-group'>
									<label>NIK</label>
									<input type='text' class='form-control' name='nik' required/>
								</div>
								<div class='form-group'>
									<label>Nama Pegawai</label>
									<input type='text' class='form-control' name='nama_pegawai' required/>
								</div>
								<div class='form-group'>
									<label>Jabatan</label>
									<input type='text' class='form-control' name='jabatan' required/>
								</div>
								<div class='form-group'>
									<label>Kontak</label>
									<input type='text' class='form-control' name='kontak' required/>
								</div>
								
								<div class='form-group'>
									<label>Alamat</label>
									<input type='text' class='form-control' name='alamat' required/>
								</div>
								<div class='form-group'>
									<label>Tanggal Masuk</label>
									<input type='date' class='form-control' name='tanggal_masuk' required/>
								</div>
								<label>Status:</label><br>

									<label>
									<input type="radio" name="status" value="aktif" required>
									Aktif
									</label>

									<label>
									<input type="radio" name="status" value="non-aktif">
									Non-Aktif
									</label>
								<br>
								<button type='input' name='input' class='btn btn-success'>Simpan</button>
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

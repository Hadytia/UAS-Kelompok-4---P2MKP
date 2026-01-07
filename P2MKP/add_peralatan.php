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
		<title>Tambah Data Peralatan</title>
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
						<div class='panel-heading'>Tambah Data Peralatan</div>
						<div class='panel-body'>
							<form method='post' action='aksi_peralatan.php?act=input'>
								<div class='form-group'>
									<label>Kode Alat</label>
									<input type='text' class='form-control' name='kode_alat' required/>
								</div>
								<div class='form-group'>
									<label>Nama Alat</label>
									<input type='text' class='form-control' name='nama_alat' required/>
								</div>
								<div class='form-group'>
									<label>Jumlah</label>
									<input type='text' class='form-control' name='jumlah' required/>
								</div>
								<div class='form-group'>
									<label>Kondisi</label>
									<input type='text' class='form-control' name='kondisi' required/>
								</div>
								
								<div class='form-group'>
									<label>Tanggal Beli</label>
									<input type='date' class='form-control' name='tanggal_beli' required/>
								</div>
								<div class='form-group'>
									<label>Nilai Aset</label>
									<input type='text' class='form-control' name='nilai_aset' required/>
								</div>
								<div class='form-group'>
									<label>Keterangan</label>
									<input type='text' class='form-control' name='keterangan' required/>
								</div>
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

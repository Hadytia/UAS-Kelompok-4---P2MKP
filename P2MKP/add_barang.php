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
		<title>Tambah Data Buah</title>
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
					<div class='panel panel-success'>
						<div class='panel-heading'>Tambah Stock Barang</div>
						<div class='panel-body'>
							<form method='post' action='aksi_barang.php?act=input'>
								<div class='form-group'>
									<label>Kode Barang</label>
									<input type='text' class='form-control' name='kode_barang' required/>
								</div>
								<div class='form-group'>
									<label>Nama Barang</label>
									<input type='text' class='form-control' name='nama_barang' required/>
								</div>
								<div class='form-group'>
									<label>Jumlah</label>
									<input type='text' class='form-control' name='jumlah' required/>
								</div>
								<div class='form-group'>
									<label>satuan</label>
									<input type='text' class='form-control' name='satuan' required/>
								</div>
								<div class='form-group'>
									<label>Harga Beli</label>
									<input type='text' class='form-control' name='harga_beli' required/>
								</div>
								<div class='form-group'>
									<label>Harga Jual</label>
									<input type='text' class='form-control' name='harga_jual' required/>
								</div>
								<div class='form-group'>
									<label>Minimal Stock</label>
									<input type='text' class='form-control' name='min_stock' required/>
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

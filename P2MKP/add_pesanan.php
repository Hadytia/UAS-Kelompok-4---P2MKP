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
		<title>Tambah Data Pesanan</title>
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
						<div class='panel-heading'>Tambah Data Pesanan</div>
						<div class='panel-body'>
							<form method='post' action='aksi_pesanan.php?act=input'>
								<div class='form-group'>
									<label>Kode Pesanan</label>
									<input type='text' class='form-control' name='kode_pesanan' required/>
								</div>
								<div class='form-group'>
									<label>Nama Pelanggan</label>
									<input type='text' class='form-control' name='nama_pelanggan' required/>
								</div>
								<div class='form-group'>
									<label>Kontak Pelanggan</label>
									<input type='text' class='form-control' name='kontak_pelanggan' required/>
								</div>
								<div class='form-group'>
									<label>Tanggal Pesan</label>
									<input type='date' class='form-control' name='tanggal_pesan' required/>
								</div>
								
								<div class='form-group'>
									<label>Tanggal Kirim</label>
									<input type='date' class='form-control' name='tanggal_kirim' required/>
								</div>
								<label>Status:</label><br>

									<label>
									<input type="radio" name="status" value="Selesai" required>
									Selesai
									</label>

									<label>
									<input type="radio" name="status" value="Pending">
									Pending
									</label>

                                    <label>
									<input type="radio" name="status" value="Dikirim">
									Dikirim
									</label>
								<div class='form-group'>
									<label>Total Nilai</label>
									<input type='text' class='form-control' name='total_nilai' required/>
								</div>
                                <div class='form-group'>
									<label>ID Admin</label>
									<input type='text' class='form-control' name='id_admin' required/>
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

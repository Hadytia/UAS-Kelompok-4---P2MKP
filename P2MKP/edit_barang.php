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
		<title>Edit Data Sawit</title>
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
						$stock_id = $_GET['stock_id'];
						$sqlquery = "SELECT * FROM stock_barang WHERE stockId='$stock_id'";
						$result = mysqli_query($koneksi, $sqlquery) or die (mysqli_connect_error());
						$row = mysqli_fetch_assoc($result);
						?>

					<div class='panel panel-success'>
						<div class='panel-heading'>Edit Stock Barang</div>
						<div class='panel-body'>
							<form method='post' action='aksi_barang.php?act=update'>
								<div class='form-group'>
								<input type="hidden" name="stock_id" id="stock_id" value="<?php echo $row["stockId"]; ?>">
									<label>Kode Barang</label>
									<input type='text' class='form-control' name='kode_barang' value="<?php echo $row["kodeBarang"]; ?>" required/>
								</div>
							
								<div class='form-group'>
									<label>Nama Barang</label>
									<input type='text' class='form-control' name='nama_barang' value="<?php echo $row["namaBarang"]; ?>" required/>
								</div>
								<div class='form-group'>
									<label>Jumlah</label>
									<input type='text' class='form-control' name='jumlah' value="<?php echo $row["jumlah"]; ?>" required/>
								</div>
								<div class='form-group'>
									<label>satuan</label>
									<input type='text' class='form-control' name='satuan' value="<?php echo $row["satuan"]; ?>" required/>
								</div>
								<div class='form-group'>
									<label>Harga Beli</label>
									<input type='text' class='form-control' name='harga_beli' value="<?php echo $row["hargaBeli"]; ?>" required/>
								</div>
								<div class='form-group'>
									<label>Harga Jual</label>
									<input type='text' class='form-control' name='harga_jual' value="<?php echo $row["hargaJual"]; ?>" required/>
								</div>
								<div class='form-group'>
									<label>Minimal Stock</label>
									<input type='text' class='form-control' name='min_stock' value="<?php echo $row["minStock"]; ?>" required/>
								</div>
								<button type='input' name='input' class='btn btn-success'>Edit</button>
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

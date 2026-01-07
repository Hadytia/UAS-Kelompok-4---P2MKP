<?php
include("database.php");
include("fungsi/fungsi_rupiah.php");
session_start();
if (!isset($_SESSION['userId'])) {
    header("Location: login.php");
}
?>
<!DOCTYPE html>
<html>
	<head>
		<title>Data Barang</title>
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

					<div class='panel panel-info'>
						<div class='panel-heading'>Semua Data Barang</div>
						<div class='panel-body'>
							<a class='btn btn-info' href='add_barang.php'><i class='fa fa-plus'></i> Tambah Stock Barang</a>
							<p>

							<h1>Stock Barang</h1>
							<table class="table table-hover table-bordered">
							  <thead>
								<tr>
								  <th>Kode Barang</th>
								  <th>Nama Barang</th>
								  <th>Jumlah</th>
								  <th>Satuan</th>
								  <th>Harga Beli</th>
								  <th>Harga Jual</th>
								  <th>Minimal Stock</th>
								  <th>Aksi</th>
								</tr>
							  </thead>
							  <tbody>
								<?php
									$sqlquery = "SELECT * FROM stock_barang";
									if ($result = mysqli_query($koneksi, $sqlquery)) {
										while ($row = mysqli_fetch_assoc($result)) {
								?>
								<tr>
								<td><?php echo $row["kodeBarang"];?></td>
								<td><?php echo $row["namaBarang"];?></td>
								<td><?php echo $row["jumlah"];?></td>
								<td><?php echo $row["satuan"];?></td>
								<td><?php echo rupiah($row["hargaBeli"]);?></td>
								<td><?php echo rupiah($row["hargaJual"]);?></td>
								<td><?php echo $row["minStock"];?></td>
								
								<td>
								<div class="btn-group">
								 <a href="edit_barang.php?stock_id=<?php echo $row["stockId"];?>" class="btn btn-xs btn-success" title='Edit'> <i class="fa fa-edit"></i> </a>
								  <a onclick="return confirm('Anda yakin ingin menghapus data tersebut?');" href="aksi_barang.php?act=delete&stock_id=<?php echo $row["stockId"];?>" class="btn btn-xs btn-danger"> <i class="fa fa-remove" title='Hapus'></i> </a>
								</div>
								</td>
								</tr>
								<?php
										}
										mysqli_free_result($result);
									}									
									?>
							  </tbody>
							</table>

							<a class='btn btn-info' href='add_barang_masuk.php'><i class='fa fa-plus'></i> Tambah Barang Masuk</a>

							<h1>Barang Masuk</h1>
							<table class="table table-hover table-bordered">
							  <thead>
								<tr>
								  <th>Supplier</th>
								  <th>Jumlah</th>
								  <th>Harga Beli</th>
								  <th>Total Harga</th>
								  <th>Keterangan</th>
								  <th>Tanggal Masuk</th>
								  <th>Aksi</th>
								</tr>
							  </thead>
							  <tbody>
								<?php
									$sqlquery = "SELECT transaksiMasukId, supplier, jumlah, hargaBeli, (jumlah * hargabeli) as total_harga , keterangan, tanggal FROM barang_masuk";
									if ($result = mysqli_query($koneksi, $sqlquery)) {
										while ($row = mysqli_fetch_assoc($result)) {
								?>
								<tr>
								<td><?php echo $row["supplier"];?></td>
								<td><?php echo $row["jumlah"];?></td>
								<td><?php echo rupiah($row["hargaBeli"]);?></td>
								<td><?php echo rupiah($row["total_harga"]);?></td>
								<td><?php echo $row["keterangan"];?></td>
								<td><?php echo $row["tanggal"];?></td>
								
								<td>
								<div class="btn-group">
								 <a href="edit_barang_masuk.php?transaksi_masuk_id=<?php echo $row["transaksiMasukId"];?>" class="btn btn-xs btn-success" title='Edit'> <i class="fa fa-edit"></i> </a>
								  <a onclick="return confirm('Anda yakin ingin menghapus data tersebut?');" href="aksi_barang_masuk.php?act=delete&transaksi_masuk_id=<?php echo $row["transaksiMasukId"];?>" class="btn btn-xs btn-danger"> <i class="fa fa-remove" title='Hapus'></i> </a>
								</div>
								</td>
								</tr>
								<?php
										}
										mysqli_free_result($result);
									}									
									?>
							  </tbody>
							</table>

							<a class='btn btn-info' href='add_barang_keluar.php'><i class='fa fa-plus'></i> Tambah Barang Keluar</a>

							<h1>Barang Keluar</h1>
							<table class="table table-hover table-bordered">
							  <thead>
								<tr>
								  <th>Tujuan</th>
								  <th>Jumlah</th>
								  <th>Harga Jual</th>
								  <th>Total Harga</th>
								  <th>Keterangan</th>
								  <th>Tanggal Keluar</th>
								  <th>Aksi</th>
								</tr>
							  </thead>
							  <tbody>
								<?php
									$sqlquery = "SELECT transaksiKeluarId, tujuan, jumlah, hargaJual, (jumlah * hargaJual) as total_harga , keterangan, tanggal FROM barang_keluar";
									if ($result = mysqli_query($koneksi, $sqlquery)) {
										while ($row = mysqli_fetch_assoc($result)) {
								?>
								<tr>
								<td><?php echo $row["tujuan"];?></td>
								<td><?php echo $row["jumlah"];?></td>
								<td><?php echo rupiah($row["hargaJual"]);?></td>
								<td><?php echo rupiah($row["total_harga"]);?></td>
								<td><?php echo $row["keterangan"];?></td>
								<td><?php echo $row["tanggal"];?></td>
								
								<td>
								<div class="btn-group">
								 <a href="edit_barang_keluar.php?transaksi_keluar_id=<?php echo $row["transaksiKeluarId"];?>" class="btn btn-xs btn-success" title='Edit'> <i class="fa fa-edit"></i> </a>
								  <a onclick="return confirm('Anda yakin ingin menghapus data tersebut?');" href="aksi_barang_keluar.php?act=delete&transaksi_keluar_id=<?php echo $row["transaksiKeluarId"];?>" class="btn btn-xs btn-danger"> <i class="fa fa-remove" title='Hapus'></i> </a>
								</div>
								</td>
								</tr>
								<?php
										}
										mysqli_free_result($result);
									}									
									?>
							  </tbody>
							</table>
						</div>
					</div>
					

				</div>
			</div>
		</div>
		<?php include("include/footer.php"); ?>
	</body>
	<?php include("include/js.php"); ?>
</html>

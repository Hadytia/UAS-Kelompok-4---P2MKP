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
		<title>Data Keuangan</title>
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


					<div class='panel panel-primary'>
						<div class='panel-heading'>Data Keuangan</div>
						<div class='panel-body'>
							<a class='btn btn-primary' href='add_pesanan.php'><i class='fa fa-plus'></i> Tambah Data Keuangan</a>
							<p>

                            <h1>Pemasukan</h1>
							<table class="table table-hover table-bordered">
							  <thead>
								<tr>
								  <th>Sumber</th>
								  <th>Kategori</th>
								  <th>Nominal</th>
								  <th>Keterangan</th>
								  <th>bukti transaksi</th>
								  <th>tanggal</th>							
								  <th>Aksi</th>
								</tr>
							  </thead>
							  <tbody>
								<?php
									$sqlquery = "SELECT * FROM pemasukan";
									if ($result = mysqli_query($koneksi, $sqlquery)) {
										while ($row = mysqli_fetch_assoc($result)) {
								?>
								<tr>
								<td><?php echo $row["sumber"];?></td>
								<td><?php echo $row["kategori"];?></td>
								<td><?php echo rupiah($row["nominal"]);?></td>
								<td><?php echo $row["keterangan"];?></td>
								<td><?php echo $row["buktiTransaksi"];?></td>
                                <td><?php echo $row["tanggal"];?></td>
								<td>
								<div class="btn-group">
								   <a href="edit_pemasukan.php?pemasukan_id=<?php echo $row["pemasukanId"];?>" class="btn btn-xs btn-success" title='Edit'> <i class="fa fa-edit"></i> </a>
								  <a onclick="return confirm('Anda yakin ingin menghapus data tersebut?');" href="aksi_pemasukan.php?act=delete&pemasukan_id=<?php echo $row["pemasukanId"];?>" class="btn btn-xs btn-danger"> <i class="fa fa-remove" title='Hapus'></i> </a>
								</div>
								</tr>
								<?php
										}
										mysqli_free_result($result);
									}
									
									?>
							  </tbody>
							</table>

                            <h1>Pengeluaran</h1>
							<table class="table table-hover table-bordered">
							  <thead>
								<tr>
								  <th>Tujuan</th>
								  <th>Kategori</th>
								  <th>Nominal</th>
								  <th>Keterangan</th>
								  <th>bukti transaksi</th>
								  <th>tanggal</th>							
								  <th>Aksi</th>
								</tr>
							  </thead>
							  <tbody>
								<?php
									$sqlquery = "SELECT * FROM pengeluaran";
									if ($result = mysqli_query($koneksi, $sqlquery)) {
										while ($row = mysqli_fetch_assoc($result)) {
								?>
								<tr>
								<td><?php echo $row["tujuan"];?></td>
								<td><?php echo $row["kategori"];?></td>
								<td><?php echo rupiah($row["nominal"]);?></td>
								<td><?php echo $row["keterangan"];?></td>
								<td><?php echo $row["buktiTransaksi"];?></td>
                                <td><?php echo $row["tanggal"];?></td>
								<td>
								<div class="btn-group">
								   <a href="edit_pengeluaran.php?pengeluaran_id=<?php echo $row["pengeluaranId"];?>" class="btn btn-xs btn-success" title='Edit'> <i class="fa fa-edit"></i> </a>
								  <a onclick="return confirm('Anda yakin ingin menghapus data tersebut?');" href="aksi_pengeluaran.php?act=delete&pengeluaran_id=<?php echo $row["pengeluaranId"];?>" class="btn btn-xs btn-danger"> <i class="fa fa-remove" title='Hapus'></i> </a>
								</div>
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

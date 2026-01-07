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
		<title>Data Peralatan</title>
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
						<div class='panel-heading'>Semua Data Peralatan</div>
						<div class='panel-body'>
							<a class='btn btn-primary' href='add_peralatan.php'><i class='fa fa-plus'></i> Tambah Data Peralatan</a>
							<p>
							<table class="table table-hover table-bordered">
							  <thead>
								<tr>
								  <th>Kode Alat</th>
								  <th>Nama Alat</th>
								  <th>Jumlah</th>
								  <th>Kondisi</th>
								  <th>Tanggal Beli</th>
								  <th>Nilai Aset</th>
								  <th>Keterangan</th>
								  <th>Aksi</th>
								</tr>
							  </thead>
							  <tbody>
								<?php
									$sqlquery = "SELECT * FROM peralatan";
									if ($result = mysqli_query($koneksi, $sqlquery)) {
										while ($row = mysqli_fetch_assoc($result)) {
								?>
								<tr>
								<td><?php echo $row["kodeAlat"];?></td>
								<td><?php echo $row["namaAlat"];?></td>
								<td><?php echo $row["jumlah"];?></td>
								<td><?php echo $row["kondisi"];?></td>
								<td><?php echo $row["tanggalBeli"];?></td>
								<td><?php echo rupiah($row["nilaiAset"]);?></td>
								<td><?php echo $row["keterangan"];?></td>
								<td>
								<div class="btn-group">
								   <a href="edit_peralatan.php?alat_id=<?php echo $row["alatId"];?>" class="btn btn-xs btn-success" title='Edit'> <i class="fa fa-edit"></i> </a>
								  <a onclick="return confirm('Anda yakin ingin menghapus data tersebut?');" href="aksi_peralatan.php?act=delete&alat_id=<?php echo $row["alatId"];?>" class="btn btn-xs btn-danger"> <i class="fa fa-remove" title='Hapus'></i> </a>
								</div>
								</td>
								</tr>
								<?php
										}
										mysqli_free_result($result);
									}
									mysqli_close($koneksi);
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

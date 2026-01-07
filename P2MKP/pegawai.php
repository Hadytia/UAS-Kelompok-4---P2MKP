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
		<title>Data Petani</title>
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
						<div class='panel-heading'>Semua Data Pegawai</div>
						<div class='panel-body'>
							<a class='btn btn-primary' href='add_pegawai.php'><i class='fa fa-plus'></i> Tambah Data Pegawai</a>
							<p>
							<table class="table table-hover table-bordered">
							  <thead>
								<tr>
								  <th>NIK</th>
								  <th>Nama Pegawai</th>
								  <th>Jabatan</th>
								  <th>Kontak</th>
								  <th>Alamat</th>
								  <th>Tanggal Masuk</th>
								  <th>Status</th>
								  <th>Aksi</th>
								</tr>
							  </thead>
							  <tbody>
								<?php
									$sqlquery = "SELECT * FROM pegawai";
									if ($result = mysqli_query($koneksi, $sqlquery)) {
										while ($row = mysqli_fetch_assoc($result)) {
								?>
								<tr>
								<td><?php echo $row["nik"];?></td>
								<td><?php echo $row["namaPegawai"];?></td>
								<td><?php echo $row["jabatan"];?></td>
								<td><?php echo $row["kontak"];?></td>
								<td><?php echo $row["alamat"];?></td>
								<td><?php echo $row["tanggalMasuk"];?></td>
								<td><?php echo $row["status"];?></td>
								<td>
								<div class="btn-group">
								   <a href="edit_pegawai.php?id_pegawai=<?php echo $row["pegawaiId"];?>" class="btn btn-xs btn-success" title='Edit'> <i class="fa fa-edit"></i> </a>
								  <a onclick="return confirm('Anda yakin ingin menghapus data tersebut?');" href="aksi_pegawai.php?act=delete&id_pegawai=<?php echo $row["pegawaiId"];?>" class="btn btn-xs btn-danger"> <i class="fa fa-remove" title='Hapus'></i> </a>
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

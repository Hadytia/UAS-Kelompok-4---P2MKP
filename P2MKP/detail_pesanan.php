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
		<title>Detail Pesanan</title>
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
						<div class='panel-heading'>Detail Pesanan</div>
						<div class='panel-body'>
							<a class='btn btn-primary' href='add_pesanan.php'><i class='fa fa-plus'></i> Tambah Detail Pesanan</a>
							<p>
							<table class="table table-hover table-bordered">
							  <thead>
								<tr>
								  <th>Kode Pesanan</th>
								  <th>Nama Pelanggan</th>
								  <th>Kontak Pelanggan</th>
								  <th>Tanggal Pesan</th>
								  <th>Tanggal Kirim</th>
								  <th>Status</th>
								  <th>Total Nilai</th>
                                  <th>Id Admin</th>
								  <th>Aksi</th>
                                  <th>Detail Pesanan</th>
								</tr>
							  </thead>
							  <tbody>
								<?php
									$sqlquery = "SELECT * FROM pesanan";
									if ($result = mysqli_query($koneksi, $sqlquery)) {
										while ($row = mysqli_fetch_assoc($result)) {
								?>
								<tr>
								<td><?php echo $row["kodePesanan"];?></td>
								<td><?php echo $row["namaPelanggan"];?></td>
								<td><?php echo $row["kontakPelanggan"];?></td>
								<td><?php echo $row["tanggalPesan"];?></td>
								<td><?php echo $row["tanggalKirim"];?></td>
                                <td><?php echo $row["status"];?></td>
								<td><?php echo rupiah($row["totalNilai"]);?></td>
								<td><?php echo $row["adminId"];?></td>
								<td>
								<div class="btn-group">
								   <a href="edit_pesanan.php?pesanan_id=<?php echo $row["pesananId"];?>" class="btn btn-xs btn-success" title='Edit'> <i class="fa fa-edit"></i> </a>
								  <a onclick="return confirm('Anda yakin ingin menghapus data tersebut?');" href="aksi_pesanan.php?act=delete&pesanan_id=<?php echo $row["pesananId"];?>" class="btn btn-xs btn-danger"> <i class="fa fa-remove" title='Hapus'></i> </a>
								</div>
                                
                                <td>
								<div class="btn-group">
								   <a href="detail_pesanan.php?pesanan_id=<?php echo $row["pesananId"];?>" class="btn btn-xs btn-success" title='Edit'> <i class="fa fa-edit"></i> </a>
								  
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

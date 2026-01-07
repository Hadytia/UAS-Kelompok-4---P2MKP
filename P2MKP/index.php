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

  <title>Beranda</title>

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

        <div class="jumbotron">

          <center>
            <h1>Aplikasi Inventory P2MKP</h1>

            <p>Aplikasi Pengelolaan Inventory P2MKP</p>

            <p>

              <a class='btn btn-primary' href='pegawai.php'>Data Pegawai</a>

              <a class='btn btn-info' href='data_barang.php'>Data barang</a>

              <a class='btn btn-info' href='peralatan.php'>Peralatan</a>

              <a class='btn btn-info' href='pesanan.php'>Pesanan</a>

              <a class='btn btn-danger' href='tambah_pesanan.php'>Tambah Pesanan</a>

              <a class='btn btn-success' href='keuangan.php'>Keuangan</a>

              <a class='btn btn-success' href='laporan.php'>Laporan</a>

              <a class='btn btn-danger' href="logout.php">Logout</a>

            </center>

          </div>

        </div>

      </div>

    </div>

  </body>
  
</html>

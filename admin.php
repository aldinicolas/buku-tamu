<?php
session_start(); // Mulai sesi
include "header.php";

// Periksa apakah pengguna sudah login
if (!isset($_SESSION['username'])) {
    header("Location: index.php"); // Redirect ke halaman login jika belum login
    exit();
}

if (isset($_POST['bsimpan'])) {
    $tgl = date('Y-m-d');

    // Ambil data dari form dan hindari kesalahan penulisan
    $nama = htmlspecialchars($_POST['nama'], ENT_QUOTES);
    $alamat = htmlspecialchars($_POST['alamat'], ENT_QUOTES);
    $tujuan = htmlspecialchars($_POST['tujuan'], ENT_QUOTES);
    $nope = htmlspecialchars($_POST['nope'], ENT_QUOTES);

    // Simpan data ke database
    $simpan = mysqli_query($koneksi, "INSERT INTO ttamu VALUES ('', '$tgl', '$nama', '$alamat', '$tujuan', '$nope')");

    if ($simpan) {
        echo "<script>alert('Simpan Data Sukses, Terima kasih...!'); document.location='admin.php';</script>";
    } else {
        echo "<script>alert('Simpan Data GAGAL!!'); document.location='admin.php';</script>";
    }
}
?>

<!-- Head -->
<div class="head text-center">
    <img src="assets/img/aderizki.png" width="150">
    <h2 class="text-white" style="font-size: 2.5rem; line-height: 1.5; font-weight: bold;">
       Data Pengunjung 
        <span style="color:rgb(43, 238, 8);">Di Desa</span> Langkan
    </h2>
    <br>
</div>
<!-- End Head -->

<!-- Form Input -->
<div class="row mt-2">
    <div class="col-lg-7 mb-3">
        <div class="card shadow bg-gradient-light">
            <div class="card-body">
                <div class="text-center">
                    <h1 class="h4 text-gray-900 mb-4">Identitas Pengunjung </h1>
                </div>
                <form class="user" method="POST" action="">
                    <div class="form-group">
                        <input type="text" class="form-control form-control-user" name="nama" placeholder="Nama Pengunjung" required>
                    </div>
                    <br>
                    <div class="form-group">
                        <input type="text" class="form-control form-control-user" name="alamat" placeholder="Alamat Pengunjung" required>
                    </div>
                    <br>
                    <div class="form-group">
                        <input type="text" class="form-control form-control-user" name="tujuan" placeholder="Tujuan Pengunjung" required>
                    </div>
                    <br>
                    <div class="form-group">
                        <input type="text" class="form-control form-control-user" name="nope" placeholder="No.hp pengunjung" required>
                    </div>
                    <br>
                    <button type="submit" name="bsimpan" class="btn btn-primary btn-user btn-block" >Simpan Data</button>
                </form>
                <hr>
                <div class="text-center">
                    <a class="small" href="#">by. Aldi Pratama | 2025 - <?= date('Y') ?></a>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistik Pengunjung -->
    <div class="col-lg-5 mb-3">
        <div class="card shadow bg">
            <div class="card-body">
                <div class="text-center">
                    <h1 class="h4 text-gray-900 mb-4">Statistik Pengunjung</h1>
                </div>
                <?php 
                
            $tgl_sekarang = date('Y-m-d');
            $kemarin = date('Y-m-d', strtotime('-1 day', strtotime($tgl_sekarang)));
            $bulan_ini = date('Y-m');
            $seminggu = date('Y-m-d', strtotime('-7 day', strtotime($tgl_sekarang)));
            $hari_ini = mysqli_fetch_array(mysqli_query($koneksi, "SELECT COUNT(*) AS jumlah FROM ttamu WHERE tanggal LIKE '%$tgl_sekarang%'"))['jumlah'];
            $kemarin = mysqli_fetch_array(mysqli_query($koneksi, "SELECT COUNT(*) AS jumlah FROM ttamu WHERE tanggal LIKE '%$kemarin%'"))['jumlah'];
            $bulan_ini = mysqli_fetch_array(mysqli_query($koneksi, "SELECT COUNT(*) AS jumlah FROM ttamu WHERE tanggal LIKE '%$bulan_ini%'"))['jumlah'];
            $seminggu_ini = mysqli_fetch_array(mysqli_query($koneksi, "SELECT COUNT(*) AS jumlah FROM ttamu WHERE tanggal BETWEEN '$seminggu' AND '$tgl_sekarang'"))['jumlah'];
            $total_keseluruhan = mysqli_fetch_array(mysqli_query($koneksi, "SELECT COUNT(*) AS jumlah FROM ttamu"))['jumlah'];
                ?>
                <table class="table table-bordered">
                    <tr>
                        <td>Hari ini</td>
                        <td>: <?= $tgl_sekarang[0]?></td>
                    </tr>
                    <tr>
                        <td>Kemarin</td>
                        <td>: <?= $kemarin[0]?></td>
                    </tr>
                    <tr>
                        <td>Seminggu Terakhir</td>
                        <td>: <?= $seminggu_ini ?></td>
                    </tr>
                    <tr>
                        <td>Bulan ini</td>
                        <td>: <?= $bulan_ini[0]?></td>
                    </tr>
                    <tr>
                        <td>Keseluruhan</td>
                        <td>: <?= $total_keseluruhan[0]?></td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Tabel Pengunjung -->
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Data Tamu Desa Langkan[<?= date('d-m-Y') ?>]</h6>
    </div>
    <div class="card-body">
    <a href="rekapitulasi.php" class="btn btn-success mb-3"><i class="fa fa-table"></i> Rekapitulasi</a>
    <a href="logout.php" class="btn btn-danger mb-3"><i class="fa fa-sign-out-alt"></i> Logout</a>
        <div class="table-responsive">
            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                    <th>No.</th>
                        <th>tanggal</th>
                        <th>Nama Pengunjung</th>
                        <th>Alamat</th>
                        <th>Tujuan</th>
                        <th>No Hp</th>
                    </tr>
                </thead>
                <tfoot>
                    <tr>
                        <th>No.</th>
                        <th>tanggal</th>
                        <th>Nama Pengunjung</th>
                        <th>Alamat</th>
                        <th>Tujuan</th>
                        <th>No Hp</th>
                    </tr>
                </tfoot>
                <tbody>
                    <?php
                    $tgl = date('Y-m-d');
                    $tampil = mysqli_query($koneksi, "SELECT * FROM ttamu WHERE tanggal LIKE '%$tgl%' ORDER BY id DESC");
                    $no = 1;
                    while ($data = mysqli_fetch_array($tampil)) {
                    ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= $data['tanggal'] ?></td>
                            <td><?= $data['nama'] ?></td>
                            <td><?= $data['alamat'] ?></td>
                            <td><?= $data['tujuan'] ?></td>
                            <td><?= $data['nope'] ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include "footer.php"; ?>

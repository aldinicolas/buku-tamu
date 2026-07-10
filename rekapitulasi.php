<?php include "header.php"; ?>

<div class="row justify-content-center mt-5">
    <div class="col-lg-10"> <!-- Lebar kolom lebih besar -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary text-center">Rekapitulasi Pengunjung</h6>
            </div>
            <div class="card-body">
                <form method="POST" actions="">
                    <div class="row mb-3"> <!-- Tambahkan margin bawah untuk jarak antar elemen -->
                        <div class="col-md-6"> <!-- Dibagi rata 2 kolom -->
                            <div class="form-group">
                                <label>Dari Tanggal</label>
                                <input class="form-control" type="date" name="tanggal1" value="<?= isset($_POST['tanggal1'])? $_POST ['tanggal1']: date('Y-m-d') ?>" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Sampai Tanggal</label>
                                <input class="form-control" type="date" name="tanggal2" value="<?= isset($_POST['tanggal2'])? $_POST ['tanggal2']: date('Y-m-d') ?>" required>
                            </div>
                        </div>
                    </div>
                    <div class="row justify-content-center"> <!-- Pusatkan tombol -->
                        <div class="col-md-3">
                            <button class="btn btn-primary btn-block" name="btampilkan"><i class="fa fa-search"></i> Tampilkan</button>
                        </div>
                        <div class="col-md-3">
                            <a href="admin.php" class="btn btn-danger btn-block"><i class="fa fa-backward"></i> Kembali</a>
                        </div>
                    </div>
                </form>

                <?php if(isset($_POST['btampilkan'])) : ?>
                <div class="mt-4"> <!-- Tambahkan margin atas untuk tabel -->
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Tanggal</th>
                                <th>Nama Pengunjung</th>
                                <th>Alamat</th>
                                <th>Tujuan</th>
                                <th>No.HP</th>
                            </tr>
                        </thead>
                        <tfoot>
                            <tr>
                                <th>No.</th>
                                <th>Tanggal</th>
                                <th>Nama Pengunjung</th>
                                <th>Alamat</th>
                                <th>Tujuan</th>
                                <th>No.HP</th>
                            </tr>
                        </tfoot>
                        <tbody>
                            <?php
                            $tgl1 = $_POST['tanggal1'];
                            $tgl2 = $_POST['tanggal2'];

                            $tampil = mysqli_query($koneksi, "SELECT * FROM ttamu WHERE tanggal BETWEEN '$tgl1' AND '$tgl2' ORDER BY id DESC");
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

                    <center>
                        <form method="POST" action="exportexcel.php">
                            <div class="col-md-4">
                            <input type="hidden" name="tanggala" value="<?=@$_POST ['tanggal1']?>">
                        <input type="hidden" name="tanggalb" value="<?=@$_POST ['tanggal2']?>">

                        <button class="btn btn-success form-control" name="bexport"> <i class="fa fa-download"></i>Export Data Excel</button>
                            </div>
                        </form>
                    </center>



                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include "footer.php"; ?>

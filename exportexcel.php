<?php
include "koneksi.php";

// Header untuk file Excel
header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=Export_Excel_Data_Pengunjung.xls");
header("Pragma: no-cache");
header("Expires: 0");

?>

<!-- Tabel dengan tulisan lebih besar dan tabel lebih kecil -->
<table border="1" style="border-collapse: collapse; width: 70%; font-family: Arial, sans-serif; font-size: 13px;">
    <thead>
        <tr>
            <th colspan="6" style="font-size: 15px; font-weight: bold; text-align: center; padding: 8px; background-color: #f2f2f2;">
                Rekapitulasi Data Pengunjung
            </th>
        </tr>
        <tr style="background-color: #d9d9d9; text-align: center; font-weight: bold;">
            <th style="padding: 6px; border: 1px solid #000; width: 5%;">No.</th>
            <th style="padding: 6px; border: 1px solid #000; width: 15%;">Tanggal</th>
            <th style="padding: 6px; border: 1px solid #000; width: 20%;">Nama Pengunjung</th>
            <th style="padding: 6px; border: 1px solid #000; width: 20%;">Alamat</th>
            <th style="padding: 6px; border: 1px solid #000; width: 20%;">Tujuan</th>
            <th style="padding: 6px; border: 1px solid #000; width: 10%;">No. HP</th>
        </tr>
    </thead>
    <tbody>
        <?php
        // Validasi input tanggal
        $tgl1 = isset($_POST['tanggala']) ? $_POST['tanggala'] : '';
        $tgl2 = isset($_POST['tanggalb']) ? $_POST['tanggalb'] : '';

        // Query untuk mengambil data
        $query = "SELECT * FROM ttamu WHERE tanggal BETWEEN '$tgl1' AND '$tgl2' ORDER BY id DESC";
        $tampil = mysqli_query($koneksi, $query);
        $no = 1;

        // Loop data dan isi tabel
        while ($data = mysqli_fetch_array($tampil)) {
            echo "<tr>";
            echo "<td style='padding: 10px; border: 1px solid #000; text-align: center;'>" . $no++ . "</td>";
            echo "<td style='padding: 10px; border: 1px solid #000; text-align: center;'>" . $data['tanggal'] . "</td>";
            echo "<td style='padding: 10px; border: 1px solid #000;'>" . $data['nama'] . "</td>";
            echo "<td style='padding: 10px; border: 1px solid #000;'>" . $data['alamat'] . "</td>";
            echo "<td style='padding: 10px; border: 1px solid #000;'>" . $data['tujuan'] . "</td>";
            echo "<td style='padding: 10px; border: 1px solid #000; text-align: center;'>" . $data['nope'] . "</td>";
            echo "</tr>";
        }
        ?>
    </tbody>
</table>

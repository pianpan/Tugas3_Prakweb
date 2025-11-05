<?php
include 'php/koneksi.php';
?>
<?php


// ambil id dari URL
$id = $_GET['id'];

// query berdasarkan id
$sql = "SELECT * FROM pendaftar WHERE id = '$id'";
$query = mysqli_query($koneksi, $sql);

// ambil data hasil query
$data = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Pendaftaran</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        .box {
            margin: 70px;
        }

        a {
            color: white;
        }
    </style>
</head>

<body>
    <div class="box">
        <center>
            <h2>Data Pendaftaran Bimbel</h2>
            <table class="table table-striped">
                <tr>
                    <td><b>Nama</b></td>
                    <td><?= $data['nama'] ?></td>
                </tr>
                <tr>
                    <td><b>Email</b></td>
                    <td><?= $data['email'] ?></td>
                </tr>
                <tr>
                    <td><b>Paket Bimbel</b></td>
                    <td><?= $data['paket'] ?></td>
                </tr>
                <tr>
                    <td><b>Lokasi Belajar</b></td>
                    <td><?= $data['lokasi'] ?></td>
                </tr>
                <tr>
                    <td><b>Fasilitas Tambahan</b></td>
                    <td><?= $data['fasilitas'] ?></td>
                </tr>
                <tr>
                    <td><b>Pajak</b></td>
                    <td><?= $data['tax'] ?>%</td>
                </tr>
                <tr>
                    <td><b>Catatan</b></td>
                    <td><?= !empty($data['catatan']) ? $data['catatan'] : "-" ?></td>
                </tr>
                <tr>
                    <td><b>Metode Pembayaran</b></td>
                    <td><?= $data['metode_pembayaran'] ?></td>
                </tr>

                <!-- di sini logika nya, kalau user udah milih paket dan paketnya itu != undefined, nanti bakal dimunculin row baru -->
                <?php if (!empty($data['paket']) && $data['paket'] != "Undefined"): ?>
                    <tr>
                        <td><b>Total Biaya</b></td>
                        <td>
                            Paket <span style="margin-left:121px;">Rp<?= $data['price1'] ?></span> <br>
                            Lokasi Belajar <span style="margin-left:65px;">Rp<?= $data['price2'] ?></span> <br>
                            Fasilitas Tambahan <span style="margin-left:29px;">Rp<?= $data['price3'] ?></span> <br>
                            Pajak <span style="margin-left:125px;">Rp<?= $data['taxes'] ?></span> <br>
                            Biaya Layanan <span style="margin-left:61px;">Rp<?= $data['price4'] ?></span> <br>
                            <span style="margin-left:165px;"><b>Rp<?= $data['total_biaya'] ?></b></span>
                        </td>
                    </tr>
                <?php endif; ?>
            </table>

            <br><br>
            <button type="button" class="btn btn-success"><a href="tambahData.php">Daftar Lagi</a></button>
            <button type="button" class="btn btn-primary"><a href="index.php">ke tabel index</button>
        </center>
    </div>
</body>

</html>
<?php
include 'php/koneksi.php';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pendaftaran Bimbel Babarsari</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container mt-5">
        <h1 class="text-center mb-4 text-primary">Data Pendaftaran Bimbel Babarsari</h1>

        <div class="d-flex justify-content-between mb-3">
            <a href="tambahData.php" class="btn btn-secondary">+ Tambah Data</a>
        </div>

        <div class="card shadow-sm">
            <div class="card-body">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-primary text-center">
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Paket</th>
                            <th>Total Biaya</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $sql = "SELECT * FROM pendaftar";
                        $query = mysqli_query($koneksi, $sql);

                        if (mysqli_num_rows($query) == 0) {
                            echo "<tr><td colspan='5' class='text-center text-muted'>DATA MASIH KOSONG</td></tr>";
                        } else {
                            $NO = 1;
                            while ($data = mysqli_fetch_assoc($query)) {
                                echo "
                                <tr>
                                    <td class='text-center'>" . $NO++ . "</td>
                                    <td>" . ($data['nama']) . "</td>
                                    <td>" . ($data['paket']) . "</td>
                                    <td class='text-success fw-bold'>Rp " . number_format($data['total_biaya'], 0, ',', '.') . ",00</td>
                                    <td class='text-center'>
                                        <a href='result.php?id=" . $data['id'] . "' class='btn btn-primary btn-sm'>Detail</a>
                                        <a href='editData.php?id=" . $data['id'] . "' class='btn btn-info btn-sm text-white'>Edit</a>
                                        <a href='php/hapus.php?id=" . $data['id'] . "' class='btn btn-danger btn-sm' onclick='return confirm(\"Yakin hapus data ini?\")'>Hapus</a>
                                    </td>
                                </tr>
                                ";
                            }
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>

</html>
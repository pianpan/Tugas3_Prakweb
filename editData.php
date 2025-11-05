<?php
include 'php/koneksi.php';

$id = $_GET['id'];

// query untuk ambil data pendaftar
$sql = "SELECT * FROM pendaftar WHERE id = $id";
$query = mysqli_query($koneksi, $sql);
$data = mysqli_fetch_assoc($query);

if (mysqli_num_rows($query) < 1) {
  die("Data tidak ditemukan..");
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Edit Data Pendaftar</title>
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">

  <style>
    body {
      background-color: #f8f9fa;
      font-family: "Poppins", sans-serif;
    }

    header {
      background-color: blue;
      color: white;
      text-align: center;
      padding: 20px;
    }

    header h1 {
      font-size: 28px;
      font-weight: bold;
      margin: 0;
    }

    h2 {
      text-align: center;
      color: #007bff;
      margin-top: 25px;
      margin-bottom: 30px;
    }

    form {
      background: white;
      padding: 25px 35px;
      border-radius: 15px;
      box-shadow: 0px 4px 15px rgba(0, 0, 0, 0.1);
      max-width: 600px;
      margin: 0 auto;
    }

    label {
      font-weight: bold;
      margin-top: 10px;
    }

    input[type="text"],
    input[type="email"],
    select,
    textarea {
      border-radius: 8px;
      border: 1px solid #ccc;
      padding: 8px;
      width: 100%;
      margin-bottom: 15px;
    }

    input[type="radio"],
    input[type="checkbox"] {
      margin-right: 8px;
    }

    button,
    input[type="submit"],
    input[type="reset"] {
      margin: 10px 5px;
      border-radius: 8px;
      padding: 8px 15px;
      border: none;
    }

    .btn-dark a {
      color: white;
      text-decoration: none;
    }

    .btn-dark a:hover {
      text-decoration: none;
      color: white;
    }

    .back-link {
      display: inline-block;
      margin: 15px 0;
      color: #007bff;
      text-decoration: none;
    }

    .back-link:hover {
      text-decoration: underline;
    }
  </style>
</head>

<body>
  <header>
    <h1>Bimbel Babarsari</h1>
  </header>

  <h2>Form Edit Data Pendaftar</h2>

  <div class="container">
    <form id="formBimbel" action="php/prosesEdit.php" method="POST">
      <input type="hidden" name="id" value="<?php echo $data['id']; ?>">

      <label for="nama">Nama:</label>
      <input type="text" name="nama" value="<?php echo $data['nama']; ?>" required>

      <label for="email">Email:</label>
      <input type="email" name="email" value="<?php echo $data['email']; ?>">

      <label for="paket">Paket Bimbingan:</label><br>
      <div class="ml-3">
        <input type="radio" name="paket" value="Paket Intensif SBMPTN" <?php if ($data['paket'] == "Paket Intensif SBMPTN") echo "checked"; ?>> Paket Intensif SBMPTN<br>
        <input type="radio" name="paket" value="Paket Reguler" <?php if ($data['paket'] == "Paket Reguler") echo "checked"; ?>> Paket Reguler<br>
        <input type="radio" name="paket" value="Paket Supercamp SBMPTN" <?php if ($data['paket'] == "Paket Supercamp SBMPTN") echo "checked"; ?>> Paket Supercamp SBMPTN
      </div>

      <br>
      <?php $fasilitas = explode(", ", $data['fasilitas']); ?>
      <label for="fasilitas">Fasilitas Tambahan:</label><br>
      <div class="ml-3">
        <input type="checkbox" name="fasilitas[]" value="Modul Cetak Lengkap" <?= in_array("Modul Cetak Lengkap", $fasilitas) ? 'checked' : ''; ?>> Modul Cetak Lengkap <br>
        <input type="checkbox" name="fasilitas[]" value="Modul PDF" <?= in_array("Modul PDF", $fasilitas) ? 'checked' : ''; ?>> Modul PDF <br>
        <input type="checkbox" name="fasilitas[]" value="Video Rekaman Kelas" <?= in_array("Video Rekaman Kelas", $fasilitas) ? 'checked' : ''; ?>> Video Rekaman Kelas <br>
        <input type="checkbox" name="fasilitas[]" value="Grup Diskusi" <?= in_array("Grup Diskusi", $fasilitas) ? 'checked' : ''; ?>> Grup Diskusi
      </div>

      <br>
      <label for="lokasi">Lokasi Cabang:</label>
      <select name="lokasi" required>
        <option value="Jakarta Pusat" <?php if ($data['lokasi'] == "Jakarta Pusat") echo "selected"; ?>>Jakarta Pusat</option>
        <option value="Surabaya" <?php if ($data['lokasi'] == "Surabaya") echo "selected"; ?>>Surabaya</option>
        <option value="Yogyakarta" <?php if ($data['lokasi'] == "Yogyakarta") echo "selected"; ?>>Yogyakarta</option>
        <option value="Makassar" <?php if ($data['lokasi'] == "Makassar") echo "selected"; ?>>Makassar</option>
        <option value="Aceh" <?php if ($data['lokasi'] == "Aceh") echo "selected"; ?>>Aceh</option>
      </select>

      <label for="payment">Metode Pembayaran:</label>
      <select name="payment" required>
        <option value="Transfer Bank" <?php if ($data['metode_pembayaran'] == "Transfer Bank") echo "selected"; ?>>Transfer Bank +3000</option>
        <option value="Tunai" <?php if ($data['metode_pembayaran'] == "Tunai") echo "selected"; ?>>Tunai</option>
        <option value="E-Wallet" <?php if ($data['metode_pembayaran'] == "E-Wallet") echo "selected"; ?>>E-Wallet +2000</option>
      </select>

      <label for="note">Note:</label>
      <textarea name="note" placeholder="Write your additional note here"><?php echo $data['catatan']; ?></textarea>

      <div class="text-center mt-4">
        <input type="reset" class="btn btn-secondary" value="Reset">
        <input type="submit" class="btn btn-success" value="Update">
        <button type="button" class="btn btn-dark">
          <a href="index.php">Ke Tabel Index</a>
        </button>
      </div>
    </form>
  </div>

 
</body>

</html>

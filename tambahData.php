<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Tugas 1</title>

  <!-- Bootstrap 4 -->
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">

  <style>
    header {
      background-color: blue;
      color: white;
      text-align: center;
      padding: 20px;
    }

    header h1 {
      display: inline;
      font-size: 28px;
    }

    form label {
      font-weight: 500;
    }

    a {
      text-decoration: none;
    }
  </style>
</head>

<body class="bg-light">
  <header>
    <h1>Bimbel Babarsari</h1>
  </header>

  <div class="container mt-5">
    <div class="card shadow-sm">
      <div class="card-body">
        <h2 class="text-center text-primary mb-4">Form Tambah Barang</h2>

        <div class="mb-3">
          <a href="index.php" class="btn btn-outline-secondary btn-sm">&laquo; Kembali ke tabel data awal</a>
        </div>

        <form action="php/prosesTambah.php" method="POST" id="formBimbel">
          <!-- Nama -->
          <div class="form-group">
            <label for="nama">Nama:</label>
            <input type="text" name="nama" class="form-control" required>
          </div>

          <!-- Email -->
          <div class="form-group">
            <label for="email">Email:</label>
            <input type="email" name="email" class="form-control">
          </div>

          <!-- Paket -->
          <div class="form-group">
            <label for="PaketBimbingan">Paket Bimbingan</label><br>
            <div class="form-check form-check-inline">
              <input class="form-check-input" type="radio" name="paket" value="Paket Intensif SBMPTN">
              <label class="form-check-label">Paket Intensif SBMPTN</label>
            </div>
            <div class="form-check form-check-inline">
              <input class="form-check-input" type="radio" name="paket" value="Paket Reguler">
              <label class="form-check-label">Paket Reguler</label>
            </div>
            <div class="form-check form-check-inline">
              <input class="form-check-input" type="radio" name="paket" value="Paket Supercamp SBMPTN">
              <label class="form-check-label">Paket Supercamp SBMPTN</label>
            </div>
          </div>

          <!-- Fasilitas -->
          <div class="form-group">
            <label for="Fasilitas Tambahan">Fasilitas Tambahan</label><br>
            <div class="form-check">
              <input class="form-check-input" type="checkbox" name="fasilitas[]" value="Modul Cetak Lengkap">
              <label class="form-check-label">Modul Cetak Lengkap</label>
            </div>
            <div class="form-check">
              <input class="form-check-input" type="checkbox" name="fasilitas[]" value="Modul PDF">
              <label class="form-check-label">Modul PDF</label>
            </div>
            <div class="form-check">
              <input class="form-check-input" type="checkbox" name="fasilitas[]" value="Video Rekaman Kelas">
              <label class="form-check-label">Video Rekaman Kelas</label>
            </div>
            <div class="form-check">
              <input class="form-check-input" type="checkbox" name="fasilitas[]" value="Grup Diskusi">
              <label class="form-check-label">Grup Diskusi</label>
            </div>
          </div>

          <!-- Lokasi -->
          <div class="form-group">
            <label for="lokasi">Lokasi Cabang:</label>
            <select name="lokasi" class="form-control w-50">
              <option value="Jakarta Pusat">Jakarta Pusat</option>
              <option value="Surabaya">Surabaya</option>
              <option value="Yogyakarta">Yogyakarta</option>
              <option value="Makassar">Makassar</option>
              <option value="Aceh">Aceh</option>
            </select>
          </div>

          <!-- Payment -->
          <div class="form-group">
            <label for="payment">Metode Pembayaran:</label>
            <select name="payment" class="form-control w-50" required>
              <option value="" selected disabled>Pilih</option>
              <option value="Transfer Bank">Transfer Bank +3000</option>
              <option value="Tunai">Tunai</option>
              <option value="E-Wallet">E-Wallet +2000</option>
            </select>
          </div>

          <!-- Note -->
          <div class="form-group">
            <label for="note">Note:</label>
            <textarea name="note" id="note" class="form-control" rows="4"
              placeholder="Write your additional note here"></textarea>
          </div>

          <!-- Tombol -->
          <div class="d-flex justify-content-between mt-4">
            <div>
              <input type="reset" class="btn btn-outline-danger" value="Reset">
              <input type="submit" class="btn btn-primary" value="Submit">
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>

  
  
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>

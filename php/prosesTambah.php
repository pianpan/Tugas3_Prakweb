<?php
include "koneksi.php";



$price1 = 0; // variabel buat nyimpen harga Paket
$price2 = 0; // variabel buat nyimpen harga lokasi belajar
$price3 = 0; // variabel buat nyimpen harga Fasilitas tambahan
$tax = 0; // buat nyimpen tax
$price4 = 0; // untuk variabel buat nyimpen payment
$hargatotal = 0;
$taxes = 0;

if (isset($_POST['paket'])) {
    
    if ($_POST['paket'] == "Paket Intensif SBMPTN") {
        $price1 = 50000; // kalau user milih Paket Intensif SBMPTN, harga nya bakal di set 50000
        $tax = 10; // tax nya 10 ( sesuai di soal)
    } elseif ($_POST['paket'] == "Paket Reguler") {
        $price1 = 750000;
        $tax = 10;
    } elseif ($_POST['paket'] == "Paket Supercamp SBMPTN") {
        $price1 = 1000000;
        $tax = 10;
    } else {
        $_POST['paket'] = "Undefined";
        $tax = 0;
    }

  
    if ($_POST['lokasi'] == "Jakarta Pusat") {
        $price2 = 100000; // kalau user milih lokasi nya jakarta pusat, harganya di simpen 100.000
    } elseif ($_POST['lokasi'] == "Yogyakarta") {
        $price2 = 80000;
    } elseif ($_POST['lokasi'] == "Aceh") {
        $price2 = 120000;
    } elseif ($_POST['lokasi'] == "Surabaya") {
        $price2 = 150000;
    } elseif ($_POST['lokasi'] == "Makassar") {
        $price2 = 115000;
    } else {
        $_POST['lokasi'] = "Undefined";
    }


    if (isset($_POST['fasilitas'])) {
        foreach ($_POST['fasilitas'] as $fasilitas) {
            if ($fasilitas == "Modul Cetak Lengkap") {
                $price3 += 50000; // $price3 = $price3 + 50000
            } elseif ($fasilitas == "Modul PDF") {
                $price3 += 25000;
            } elseif ($fasilitas == "Video Rekaman Kelas") {
                $price3 += 75000;
            } elseif ($fasilitas == "Grup Diskusi") {
                $price3 += 40000;
            }
        }
    }

   
    if ($_POST['payment'] == "Transfer Bank") {
        $price4 = 3000;
    } elseif ($_POST['payment'] == "Tunai") {
        $price4 = 0;
    } elseif ($_POST['payment'] == "E-Wallet") {
        $price4 = 2000;
    } else {
        $_POST['payment'] = "Undefined";
    }

    
    $taxes = 0;
    // ini operasi aritmatika nya, setelah harga2 nya disimpan di dalam variabel, 
    // di sini eksekusi aritmatikanya
    $hargatotal = $price1 + $price2 + $price3;
    $taxes = $hargatotal * ($tax / 100); // tax nya ($tax / 100) karena di soal 10% tax nya
    $hargatotal += $taxes + $price4;
} else {
    $_POST['paket'] = "Undefined";
}


date_default_timezone_set("Asia/Jakarta");

$tanggal_daftar = date("Y-m-d H:i:s");
$nama = isset($_POST['nama']) ? $_POST['nama'] : "kosong";
$email = isset($_POST['email']) ? $_POST['email'] : "kosong";
$paket = isset($_POST['paket']) ? $_POST['paket'] : "kosong";
$lokasi = isset($_POST['lokasi']) ? $_POST['lokasi'] : "kosong";
$metode_pembayaran = isset($_POST['payment']) ? $_POST['payment'] : "kosong";
$catatan = isset($_POST['note']) ? $_POST['note'] : "kosong";
if (isset($_POST['fasilitas'])) {
    // gabungkan array fasilitas jadi string, dipisahkan koma
    $fasilitas = implode(", ", $_POST['fasilitas']);
} else {
    $fasilitas = "Tidak ada fasilitas tambahan";
}






$sql = "INSERT INTO pendaftar(nama ,email, paket ,fasilitas ,lokasi, metode_pembayaran,catatan,price1,price2,price3,price4,tax,taxes, total_biaya,tanggal_pendaftar)
            VALUES('$nama','$email' ,'$paket','$fasilitas','$lokasi','$metode_pembayaran','$catatan','$price1','$price2','$price3','$price4','$tax','$taxes', '$hargatotal','$tanggal_daftar')";

// jalanin
$query = mysqli_query($koneksi, $sql);

//handling
if ($query) {
    header('location: ../index.php');
} else {
    echo "gagal lek";
}

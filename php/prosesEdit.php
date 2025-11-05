<?php

include 'koneksi.php';

//ambil data dari editData.php
$id = $_POST['id'];
$nama = $_POST['nama'];
$email = $_POST['email'];
$paket = $_POST['paket'];
$lokasi = $_POST['lokasi'];
$metode_pembayaran = $_POST['payment'];
$catatan = $_POST['note'] ;


$price1 = 0; // variabel buat nyimpen harga Paket
$price2 = 0; // variabel buat nyimpen harga lokasi belajar
$price3 = 0; // variabel buat nyimpen harga Fasilitas tambahan
$tax = 0; // buat nyimpen tax
$price4 = 0; // untuk variabel buat nyimpen payment
$hargatotal = 0;
$taxes = 0;

if (isset($_POST['paket'])) {
    // HARGA PAKET (Wajib - radio button)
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

    // HARGA Lokasi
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

    // untuk payment
    if ($_POST['payment'] == "Transfer Bank") {
        $price4 = 3000;
    } elseif ($_POST['payment'] == "Tunai") {
        $price4 = 0;
    } elseif ($_POST['payment'] == "E-Wallet") {
        $price4 = 2000;
    } else {
        $_POST['payment'] = "Undefined";
    }

    // HITUNG TOTAL
    $taxes = 0;
    // ini operasi aritmatika nya, setelah harga2 nya disimpan di dalam variabel, 
    // di sini eksekusi aritmatikanya
    $hargatotal = $price1 + $price2 + $price3;
    $taxes = $hargatotal * ($tax / 100); // tax nya ($tax / 100) karena di soal 10% tax nya
    $hargatotal += $taxes + $price4;
} else {
    $_POST['paket'] = "Undefined";
}

if (isset($_POST['fasilitas']) && is_array($_POST['fasilitas'])) {
    $fasilitas = implode(", ", $_POST['fasilitas']);
} else {
    $fasilitas = "-"; // tidak ada fasilitas tambahan
}

//query untuk update data di mysql
$sql = "UPDATE pendaftar set nama = '$nama',tax ='$tax',taxes ='$taxes',total_biaya ='$hargatotal',price1 ='$price1',price2 ='$price2',price3 ='$price3',price4 ='$price4',fasilitas ='$fasilitas', email = '$email',lokasi = '$lokasi', paket = '$paket', metode_pembayaran = '$metode_pembayaran',catatan = '$catatan' WHERE id = '$id'";
$query = mysqli_query($koneksi, $sql);

if($query){
header('location: ../index.php');

}else{
    die("gagal menyimpan perubahan");
}
?>
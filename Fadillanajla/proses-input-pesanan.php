<?php
// Ambil data dari form
$NP = $_POST['NP'];
$NAMA = $_POST['NAMA'];
$VARIAN = $_POST['VARIAN'];
$HARGA = $_POST['HARGA'];
$ALAMAT = $_POST['ALAMAT'];

// Koneksi ke database
include "koneksi.php";

// Escape string supaya aman dari tanda ' atau "
$NAMA = mysqli_real_escape_string($koneksi, $NAMA);
$VARIAN = mysqli_real_escape_string($koneksi, $VARIAN);
$ALAMAT = mysqli_real_escape_string($koneksi, $ALAMAT);

// Simpan ke database
$simpan = $koneksi->query("INSERT INTO pesanan (NP, NAMA, VARIAN, HARGA, ALAMAT) 
                           VALUES ('$NP', '$NAMA', '$VARIAN', '$HARGA', '$ALAMAT')");

// Cek hasil simpan
if($simpan){
    header("location:input-pesanan.php?pesan=inputBerhasil");
} else {
    echo "Error: " . $koneksi->error;
}
?>

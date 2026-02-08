<?php
  session_start();
  if (empty($_SESSION['user_id'])){
    header("location:../login.php");
  }
?>
<?php

$NP=$_POST['NP'];
$NAMA=$_POST['NAMA'];
$VARIAN=$_POST['VARIAN'];
$ALAMAT=$_POST['ALAMAT'];
$HARGA=$_POST['HARGA'];

include "../koneksi.php";

$simpan=$koneksi->query("insert into pesanan(NP,NAMA,VARIAN,ALAMAT,HARGA) 
                        values ('$NP', '$NAMA', '$VARIAN', '$ALAMAT', '$HARGA')");

if($simpan==true){

    header("location:tampil-pesanan.php?pesan=inputBerhasil");
} else{
    echo "Error";
}




?>
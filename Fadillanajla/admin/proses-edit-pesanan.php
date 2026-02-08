<?php
  session_start();
  if (empty($_SESSION['user_id'])){
    header("location:../login.php");
  }
?>
<?php

include "../koneksi.php";

$NP=$_POST['NP'];
$NAMA=$_POST['NAMA'];
$VARIAN=$_POST['VARIAN'];
$ALAMAT=$_POST['ALAMAT'];
$HARGA=$_POST['HARGA'];


$simpan=$koneksi->query("insert into pesanan(NP,NAMA,VARIAN,ALAMAT,HARGA) 
                        values ('$NP', '$NAMA', '$VARIAN', '$ALAMAT' ,'$HARGA')");
                        if($ubah=true){
    header("location:tampil-pesanan.php?pesan=editBerhasil");

} else{
    echo "Error";
}

?>
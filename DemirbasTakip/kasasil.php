<?php
//session başlatma
session_start();
//session kontrol

$id = $_SESSION["kullanici_id"];

require "veritabani.php";



$urunid = $_POST['urunid'];



$guncelle = $db->prepare('DELETE FROM urunler WHERE urun_id = ?');
$guncelle->bind_param('i', $urunid);
$guncelle->execute();

header("Location: donanim.php");
exit;
?>
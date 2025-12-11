<?php
//session başlatma
session_start();
//session kontrol

$id = $_SESSION["kullanici_id"];

require "veritabani.php";


$marka = $_POST['marka'];
$model = $_POST['model'];
$aciklama = $_POST['aciklama'];
$tarih = $_POST['tarih'];
$urunid = $_POST['urunid'];


$guncelle = $db->prepare('UPDATE urunler SET marka = ?, model = ?, tarih = ?, aciklama = ? WHERE urun_id = ?');
$guncelle->bind_param('ssssi', $marka, $model, $tarih, $aciklama, $urunid);
$guncelle->execute();

header("Location: donanim.php");
exit;
?>
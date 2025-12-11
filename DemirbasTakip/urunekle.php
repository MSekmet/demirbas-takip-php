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


$guncelle = $db->prepare ("INSERT INTO `urunler`(`urun_id`, `marka`, `model`, `tarih`, `aciklama`, `islemci`, `ram`, `disk`, `ekrankarti`, `monitorboyut`, `k_id`) VALUES (NULL,? ,? ,? ,? , NULL, NULL, NULL, NULL, NULL, ?)");
$guncelle->bind_param('ssssi', $marka, $model, $tarih, $aciklama, $id);
$guncelle->execute();

header("Location: donanim.php");
exit;
?>
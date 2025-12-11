<?php
//session başlatma
session_start();
//session kontrol

$id = $_SESSION["kullanici_id"];

require "veritabani.php";

$mail = $_POST['mail'];
$ad = $_POST['ad'];
$soyad = $_POST['soyad'];
$sicilno = $_POST['sicilno'];
$unvan = $_POST['unvan'];
$bolum = $_POST['bolum'];
$odano = $_POST['odano'];
$baslamatarih = $_POST['baslamatarih'];
$aciklama = $_POST['aciklama'];

$guncelle = $db->prepare('UPDATE kullanicilar SET ad = ?, soyad = ?, sicilno = ?, unvan = ?, bolum = ?, odano = ?, baslamatarih = ?, aciklama = ?, mail = ? WHERE kullanici_id = ?');
$guncelle->bind_param('ssissssssi', $ad, $soyad, $sicilno, $unvan, $bolum, $odano, $baslamatarih, $aciklama, $mail, $id);
$guncelle->execute();

header("Location: demirbastakip.php");
exit;
?>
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
$islemci = $_POST['islemci'];
$ram = $_POST['ram'];
$disk = $_POST['disk'];
$ekrankarti = $_POST['ekrankarti'];
$monitorboyut = $_POST['monitorboyut'];


$guncelle = $db->prepare('UPDATE urunler SET marka = ?, model = ?, tarih = ?, aciklama = ?, islemci = ?, ram = ?, `disk` = ?, ekrankarti = ?, monitorboyut = ? WHERE urun_id = ?');
$guncelle->bind_param('sssssiisii', $marka, $model, $tarih, $aciklama, $islemci, $ram, $disk, $ekrankarti, $monitorboyut, $urunid);
$guncelle->execute();

header("Location: donanim.php");
exit;
?>
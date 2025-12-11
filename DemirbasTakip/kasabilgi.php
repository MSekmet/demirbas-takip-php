<?php
//session başlatma
session_start();
//session kontrol

$id = $_SESSION["kullanici_id"];

require "veritabani.php";

if (isset($_POST["geri"])) {
    header("Location: donanim.php");
}

$urunid = $_GET['id'];

$listelesorgu = $db->query("SELECT * FROM kullanicilar WHERE kullanici_id = '$id'") or die($db->error);
$kullanicidizi = $listelesorgu->fetch_array(MYSQLI_ASSOC);
$sicilno = $kullanicidizi["sicilno"];

$listelesorgu1 = $db->query("SELECT * FROM urunler WHERE urun_id = '$urunid'") or die($db->error);
$urundizi = $listelesorgu1->fetch_array(MYSQLI_ASSOC);

$marka = $urundizi["marka"];
$model = $urundizi["model"];
$aciklama = $urundizi["aciklama"];
$islemci = $urundizi["islemci"];
$ram = $urundizi["ram"];
$disk = $urundizi["disk"];
$ekrankarti = $urundizi["ekrankarti"];
$monitorboyut = $urundizi["monitorboyut"];
$tarih = $urundizi["tarih"];


/*$guncelle = $db->prepare('UPDATE urunler SET marka = ?, model = ?, tarih = ?, aciklama = ? WHERE urun_id = ?');
$guncelle->bind_param('ssssi', $marka, $model, $tarih, $aciklama, $urunid);
$guncelle->execute();

header("Location: donanim.php");
exit;*/
?>

<!DOCTYPE html>
<html lang="tr">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-KK94CHFLLe+nY2dmCWGMq91rCGa5gtU4mk92HdvYe+M/SXH301p5ILy+dN9+nJOZ" crossorigin="anonymous">
    <title>Kasa Bilgileri</title>
    <style>
        html,
        body {
            height: 100%;
        }
    </style>
</head>

<body>
    <nav class="navbar bg-body-tertiary">
        <div class="container-fluid justify-content-center">
            <span class="navbar-brand mb-0 h1">
                Kasa Bilgileri
            </span>
        </div>
    </nav>
    <nav class="navbar bg-body-tertiary">
        <div class="container-fluid">
            <form method="POST">
                <input class="btn btn-dark" type="submit" name="geri" value="Önceki Sayfa">
            </form>
        </div>
    </nav>
    <div class="container text-center m-4 mx-auto">
        <form action="kasakaydet.php" method="POST">
            <div class="row row-cols-2 row-gap-2">

                <div class="col-3">
                    <p class="my-2 text-start fw-semibold">Kasa Demirbaş no</p>
                </div>
                <div class="col-9"><input class="form-control " readonly name="urunid" type="text" value="<?php echo $urunid ?>" aria-label="default input example"></div>

                <div class="col-3">
                    <p class="my-2 text-start fw-semibold">Çalışan Sicil no</p>
                </div>
                <div class="col-9"><input class="form-control " readonly name="sicilno" type="text" value="<?php echo $sicilno ?>" aria-label="default input example"></div>

                <div class="col-3">
                    <p class="my-2 text-start fw-semibold">Marka</p>
                </div>
                <div class="col-9"><input class="form-control " name="marka" type="text" value="<?php echo $marka ?>" aria-label="default input example"></div>

                <div class="col-3">
                    <p class="my-2 text-start fw-semibold">Model</p>
                </div>
                <div class="col-9"><input class="form-control " name="model" type="text" value="<?php echo $model ?>" aria-label="default input example"></div>

                <div class="col-3">
                    <p class="my-2 text-start fw-semibold">Açıklama</p>
                </div>
                <div class="col-9"><input class="form-control " name="aciklama" type="text" value="<?php echo $aciklama ?>" aria-label="default input example"></div>

                <div class="col-3">
                    <p class="my-2 text-start fw-semibold">Verildiği Tarih</p>
                </div>
                <div class="col-9"><input class="form-control " name="tarih" type="text" value="<?php echo $tarih ?>" aria-label="default input example"></div>

                <div class="col-3">
                    <p class="my-2 text-start fw-semibold">İşlemci</p>
                </div>
                <div class="col-9"><input class="form-control " name="islemci" type="text" value="<?php echo $islemci ?>" aria-label="default input example"></div>

                <div class="col-3">
                    <p class="my-2 text-start fw-semibold">Ram</p>
                </div>
                <div class="col-9"><input class="form-control " name="ram" type="text" value="<?php echo $ram ?>" aria-label="default input example"></div>

                <div class="col-3">
                    <p class="my-2 text-start fw-semibold">Disk</p>
                </div>
                <div class="col-9"><input class="form-control " name="disk" type="text" value="<?php echo $disk ?>" aria-label="default input example"></div>

                <div class="col-3">
                    <p class="my-2 text-start fw-semibold">Ekran Kartı</p>
                </div>
                <div class="col-9"><input class="form-control " name="ekrankarti" type="text" value="<?php echo $ekrankarti ?>" aria-label="default input example"></div>

                <div class="col-3">
                    <p class="my-2 text-start fw-semibold">Monitör Boyutu</p>
                </div>
                <div class="col-9"><input class="form-control " name="monitorboyut" type="text" value="<?php echo $monitorboyut ?>" aria-label="default input example"></div>
            </div>
            <div class="d-flex justify-content-end p-2">
                <button type="submit" name="kaydet" class="btn btn-info">Kaydet</button>
            </div>
        </form>
        <form action="kasasil.php" method="POST">
            <div style="display: none;"><input name="urunid" type="text" value="<?php echo $urunid ?>"></div>
            <div class="d-flex justify-content-end p-2">
                <button type="submit" name="sil" class="btn btn-danger">Sil</button>
            </div>
        </form>
    </div>
</body>

</html>
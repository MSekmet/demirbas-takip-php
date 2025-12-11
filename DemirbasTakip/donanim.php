<?php
//session başlatma
session_start();
//session kontrol

$id = $_SESSION["kullanici_id"];

require "veritabani.php";

if (isset($_POST["cikis"])) {
    unset($_SESSION["kullanici_id"]);
    session_destroy();
    header("Location: index.php");
    exit;
}

$listelesorgu = $db->query("SELECT * FROM kullanicilar WHERE kullanici_id = '$id'") or die($db->error);
$kullanicidizi = $listelesorgu->fetch_array(MYSQLI_ASSOC);
$ad = $kullanicidizi["ad"];
$soyad = $kullanicidizi["soyad"];
$sicilno = $kullanicidizi["sicilno"];

$urunlersorgu = $db->query("SELECT * FROM urunler WHERE k_id = '$id'") or die($db->error);
$urunlerdizi = array();
while ($urunlerparcala = $urunlersorgu->fetch_array(MYSQLI_ASSOC)) {
    $urunlerdizi[] = $urunlerparcala;
}

?>

<!DOCTYPE html>
<html lang="tr">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-KK94CHFLLe+nY2dmCWGMq91rCGa5gtU4mk92HdvYe+M/SXH301p5ILy+dN9+nJOZ" crossorigin="anonymous">
    <title>Donanım Sayfası</title>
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
                <?php echo $ad . " " . $soyad ?>
            </span>
        </div>
    </nav>
    <nav class="navbar bg-body-tertiary">
        <div class="container-fluid">
            <span class="navbar-text">Sicil: <?php echo $sicilno ?></span>
            <form method="POST">
                <input class="btn btn-dark" type="submit" name="cikis" value="Çıkış">
            </form>
        </div>
    </nav>
    <nav class="navbar navbar-expand-lg bg-body-tertiary">
        <div class="container-fluid">
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="demirbastakip.php">Genel</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="donanim.php">Donanım</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <div class="container mx-auto">
        <table class="table">
            <thead>
                <tr>
                    <th scope="col">Marka</th>
                    <th scope="col">Model</th>
                    <th scope="col">Açıklama</th>
                    <th scope="col">Verildiği Tarih</th>
                    <th scope="col"></th>
                    <th scope="col"></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($urunlerdizi as $urun) { ?>
                    <form action="urunkaydet.php" method="POST">
                        <tr>
                            <td><input class="form-control " name="marka" type="text" value="<?php echo $urun["marka"] ?>" aria-label="default input example"></td>
                            <td><input class="form-control " name="model" type="text" value="<?php echo $urun["model"] ?>" aria-label="default input example"></td>
                            <td><input class="form-control " name="aciklama" type="text" value="<?php echo $urun["aciklama"] ?>" aria-label="default input example"></td>
                            <td><input class="form-control " name="tarih" type="text" value="<?php echo $urun["tarih"] ?>" aria-label="default input example"></td>
                            <td style="display: none;"><input type="text" name="urunid" value="<?php echo $urun["urun_id"] ?>"></td>
                            <td><input type="submit" class="btn btn-primary" value="Kaydet"> <a class="btn btn-success" href="kasabilgi.php?id=<?php echo $urun["urun_id"] ?>">Kasa Bilgisi</a></td>
                        </tr>
                    </form>
                <?php  } ?>
                <form action="urunekle.php" method="POST">
                    <tr>
                        <td><input class="form-control " name="marka" type="text" value="" aria-label="default input example"></td>
                        <td><input class="form-control " name="model" type="text" value="" aria-label="default input example"></td>
                        <td><input class="form-control " name="aciklama" type="text" value="" aria-label="default input example"></td>
                        <td><input class="form-control " name="tarih" type="text" value="" aria-label="default input example"></td>
                        <td><input type="submit" class="btn btn-primary" value="Ekle"></td>
                    </tr>
                </form>
            </tbody>
        </table>
    </div>
</body>

</html>
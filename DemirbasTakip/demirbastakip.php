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

$listelesorgu = $db->query("SELECT * FROM kullanicilar WHERE kullanici_id = '$id'") or die ($db->error);
$kullanicidizi = $listelesorgu->fetch_array(MYSQLI_ASSOC);
$mail = $kullanicidizi["mail"];
$ad = $kullanicidizi["ad"];
$soyad = $kullanicidizi["soyad"];
$sicilno = $kullanicidizi["sicilno"];
$unvan = $kullanicidizi["unvan"];
$bolum = $kullanicidizi["bolum"];
$odano = $kullanicidizi["odano"];
$baslamatarih = $kullanicidizi["baslamatarih"];
$aciklama = $kullanicidizi["aciklama"];

?>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-KK94CHFLLe+nY2dmCWGMq91rCGa5gtU4mk92HdvYe+M/SXH301p5ILy+dN9+nJOZ" crossorigin="anonymous">
    <title>Demirbaş Takip Sistemi</title>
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
    <div class="container text-center m-4 mx-auto">
        <form action="kullanicikaydet.php" method="POST">
        <div class="row row-cols-2">
            <div class="col-7 row row-cols-2 row-gap-2">

                <div class="col-3">
                    <p class="my-2 text-start fw-semibold">Ad</p>
                </div>
                <div class="col-9"><input class="form-control " name="ad" type="text" value="<?php echo $ad ?>" aria-label="default input example"></div>

                <div class="col-3">
                    <p class="my-2 text-start fw-semibold">Soyad</p>
                </div>
                <div class="col-9"><input class="form-control " name="soyad" type="text" value="<?php echo $soyad ?>" aria-label="default input example"></div>

                <div class="col-3">
                    <p class="my-2 text-start fw-semibold">Sicil no</p>
                </div>
                <div class="col-9"><input class="form-control " name="sicilno" type="text" value="<?php echo $sicilno ?>" aria-label="default input example"></div>

                <div class="col-3">
                    <p class="my-2 text-start fw-semibold">Unvan</p>
                </div>
                <div class="col-9"><select class="form-select" name="unvan" aria-label="Default select example">
                        <option selected><?php echo $unvan ?></option>
                        <option value="Usta">Usta</option>
                        <option value="Çırak">Çırak</option>
                        <option value="Çırak">Darth</option>
                        <option value="Profesör">Profesör</option>
                    </select></div>

                <div class="col-3">
                    <p class="my-2 text-start fw-semibold">Bölüm</p>
                </div>
                <div class="col-9"><select class="form-select" name="bolum" aria-label="Default select example">
                        <option selected><?php echo $bolum ?></option>
                        <option value="Jedi">Jedi</option>
                        <option value="Sith">Sith</option>
                        <option value="Makine">Makine</option>
                        <option value="Bilgisayar">Bilgisayar</option>
                    </select></div>

                <div class="col-3">
                    <p class="my-2 text-start fw-semibold">E-posta</p>
                </div>
                <div class="col-9"><input class="form-control " name="mail" type="text" value="<?php echo $mail ?>" aria-label="default input example"></div>

                <div class="col-3">
                    <p class="my-2 text-start fw-semibold">Oda Numarası</p>
                </div>
                <div class="col-9"><input class="form-control " name="odano" type="text" value="<?php echo $odano ?>" aria-label="default input example"></div>

                <div class="col-3">
                    <p class="my-2 text-start fw-semibold">İşe Başlama Tarihi</p>
                </div>
                <div class="col-9"><input class="form-control " name="baslamatarih" type="text" value="<?php echo $baslamatarih ?>" aria-label="default input example"></div>

            </div>
            <div class="col-5">
                <div class="row"><img src="resimler/<?php echo $id ?>.jpg" class="rounded mx-auto d-block border border-5 p-0" style="width: 140px; height: 140px;" alt="user"></div>
                <div class="row" style="height: 70px;"></div>
                <div class="row">
                    <div class="mb-3">
                        <p class="my-2 text-start fw-semibold">Notlar</p>
                        <textarea class="form-control" name="aciklama" rows="3"><?php echo $aciklama ?></textarea>
                    </div>
                </div>
            </div>

        </div>
        <div class="d-flex justify-content-end p-2">
            <button type="submit" name="kaydet" class="btn btn-info">Kaydet</button>
        </div>
        
        </form>
    </div>
</body>

</html>
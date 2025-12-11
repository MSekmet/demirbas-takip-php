<?php
//session başlatma
session_start();
//session kontrol

require "veritabani.php";

if(isset($_SESSION['kullanici_id'])){
        header("Location: demirbastakip.php");
        exit;
    }



if ($_POST) {
    $mail = $_POST["mail"];
    $sifre = $_POST["sifre"];

    $dogrulama = $db->query("SELECT * FROM kullanicilar WHERE mail = '$mail' AND sifre = '$sifre'") or die($db->error);
    $sonuc = $dogrulama->fetch_array(MYSQLI_ASSOC);
    if ($sonuc) {
        $_SESSION['kullanici_id'] = $sonuc['kullanici_id'];
        header("Location: demirbastakip.php");
        exit;
    } else {
        echo 'Mail ya da şifre hatalı, lütfen kontrol ediniz.';
    }
}


?>

<!DOCTYPE html>
<html lang="tr">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-KK94CHFLLe+nY2dmCWGMq91rCGa5gtU4mk92HdvYe+M/SXH301p5ILy+dN9+nJOZ" crossorigin="anonymous">
    <title>Giriş Ekranı</title>
    <style>
        html,
        body {
            height: 100%;
        }
    </style>
</head>

<body>
    <div class="container mx-auto d-flex align-items-center justify-content-center h-100 ">
        <form action="" method="POST" class="w-25">
            <div class="mb-3">
                <label for="exampleInputEmail1" class="form-label">Email address</label>
                <input name="mail" type="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
            </div>
            <div class="mb-3">
                <label for="exampleInputPassword1" class="form-label">Password</label>
                <input name="sifre" type="password" class="form-control" id="exampleInputPassword1">
            </div>
            <button type="submit" class="btn btn-primary">Giriş Yap</button>
        </form>
    </div>
</body>

</html>
<?php
$db = @new mysqli('localhost', 'root', '', 'demirbastakip');
if ($db->connect_error) {
    die("Bağlantı hatası: (" . $db->connect_errno . ") " . $db->connect_error);
}
mysqli_set_charset($db, "utf8");
?>
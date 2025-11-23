<?php
require_once "models/Prodi.php";
$prodi=new Prodi();
$prodi->simpan($_POST['prodi'],$_POST['kode'],$_POST['status'],$_POST['jenjang'],$_POST['kaprodi'],$_POST['fakultas']);
header("Location: index.php");
?>
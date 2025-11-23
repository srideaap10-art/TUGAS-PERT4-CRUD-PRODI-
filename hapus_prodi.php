<?php
require_once "models/Prodi.php";
$prodi=new Prodi();
$prodi->hapus($_GET['id']);
header("Location: index.php");
?>
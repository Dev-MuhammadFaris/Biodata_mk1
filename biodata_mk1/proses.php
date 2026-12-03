<?php
session_start();

$nama = $_POST['nama'];
$matrik = $_POST['matrik'];
$umur = $_POST['umur'];
$jantina = $_POST['jantina'];
$kursus = $_POST ['kursus'];
$alamat = $_POST ['alamat'];

$_SESSION ['nama'] = $nama;
$_SESSION ['matrik'] = $matrik;
$_SESSION ['umur'] = $umur;
$_SESSION ['jantina'] = $jantina;
$_SESSION ['kursus'] = $kursus;
$_SESSION ['alamat'] = $alamat;

header("Location: papar.php");
exit();
?>
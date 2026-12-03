<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Biodata Pelajar</title>
</head>

<body>

   <h2>Biodata Pelajar</h2>

   Nama: <?php echo
   htmlspecialchars($_SESSION['nama']); ?><br><br>

   No.Matrix: <?php echo
   htmlspecialchars($_SESSION['matri']); ?><br><br>

   Umur: <?php echo
   htmlspecialchars($_SESSION['umur']); ?><br><br>

   Jantina: <?php echo
   htmlspecialchars($_SESSION['jantina']); ?><br><br>


   Kursus: <?php echo
   htmlspecialchars($_SESSION['kursus']); ?><br><br>

   Alamat: <?php echo
   htmlspecialchars($_SESSION['alamat']); ?><br><br>

   <a href="index.php">KEMBALI KE BORANG</a>

</body>
</html>
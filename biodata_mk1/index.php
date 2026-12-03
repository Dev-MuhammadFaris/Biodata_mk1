<!DOCTYPE html>
<html>
    <head>
        <title>Borang Biodata Pelajar</title>
    </head>
    <body>

     <h2>Borang Biodata Pelajar</h2>

     <form action="proses.php" method="POST">

       Nama:
       <input type="text" name="nama" required><br><br>

       No.Matrix:
       <input type="text" name="matrix" required><br>

       Umur:
       <input type="number" name="Umur" required><br>

       Jantina:
       <select name="jantina">
         <option value="Lelaki">Lelaki</option>
         <option value="Perempuan">Perempuan</option>
       </select><br>

       Kursus:
       <input type="text" name="Kursus" required><br>

       Alamat:
       <textarea name="Alamat" required></textarea><br>

       <input type="submit" name="Submit" required><br>

     </form>

    </body>
</html>

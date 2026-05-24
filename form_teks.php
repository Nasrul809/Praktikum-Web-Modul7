<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Input</title>
</head>
<body>
<form enctype="multipart/form-data" action="proses_teks.php" method="POST">
    Nama : <input type="text" name="nama"><br>
    Tempat <input type="text" name="tempat"> <br>
    Tanggal lahir :<br> 
    <input type="date" name="tgl"><br>
    Jenis kelamin : <br>
    <input type="radio" name="jk"
    value="Laki-Laki"> Laki-laki <br> 
    <input type="radio" name="jk"
    value="Perempuan"> Perempuan <br> 
    Agama :
    <select name="agama" id="">
        <option value="islam">Islam</option>
        <option value="kristen">kristen</option>
        <option value="Budha">Budha</option>
        <option value="Hindu">Hindu</option>
        <option value="Konghucu">Konghucu</option>
    </select> <br><br>
    Alamat : <textarea name="alamat" id=""></textarea> <br> <br>
    Hobi : <br>
    <input type="checkbox" name="hobi1" id="" value="berenang"> Berenang <br>
    <input type="checkbox" name="hobi2" id="" value="berlari"> Berlari <br>
    <input type="checkbox" name="hobi3" id="" value="memancing"> Memancing <br>
    <input type="checkbox" name="hobi4" id="" value="membaca"> Membaca <br>
    <input type="checkbox" name="hobi5" id="" value="lainnya"> Lainnya <br>
    <br><br>
    Masukkan Foto : <input type="file" name="file"> <br><br>
    <input type="submit" value="kirim">
 </form>

</body>
</html>
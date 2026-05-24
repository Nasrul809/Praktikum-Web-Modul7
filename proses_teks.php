<?php
$nama = $_POST['nama'];
$tempat = $_POST['tempat'];
$tgl = $_POST['tgl'];
$jk = $_POST['jk'];
$agama = $_POST['agama'];
$alamat = $_POST['alamat'];
echo "Nama : " .$nama. "<br>";
echo "Tempat Lahir : " .$tempat. "<br>";
echo "Tanggal Lahir : " .$tgl. "<br>";
echo "Jenis Kelamin : " .$jk. "<br>";
echo "agama : " .$agama. "<br>";
echo "Alamat : " .$alamat. "<br>";

echo "Hobi anda adalah : ";
if(isset($_POST['hobi1'])) {
    echo "" .$_POST['hobi1']."<br>";}
if(isset($_POST['hobi2'])){
    echo "" .$_POST['hobi2']."<br>";}
if(isset($_POST['hobi3'])){
    echo "" .$_POST['hobi3']."<br>";}
if(isset($_POST['hobi4'])){
    echo "" .$_POST['hobi4']."<br>";}

$dir_upload = "files/";
$uploadfile = $dir_upload . $_FILES['file']['name'];
if (is_uploaded_file($_FILES['file']['tmp_name'])){
    echo "File berhasil diupload ke server pada folder <b>$uploadfile</b>";
} else {
    echo "File gagal diupload";
    echo "error : ", $_FILES['file']['error'];
}
?>
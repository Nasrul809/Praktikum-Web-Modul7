<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form id="form_teks" name="form_teks" method="POST" action="proses_hitung.php">
        <table width="400" cellspacing="0" cellpading="3">
            <tr>
                <td>Angka 1</td>
                <td>:<input type="teks" name="angka1" /></td>
            </tr>
            <tr>
                <td>Operator</td>
                <td><input type="radio" name="operator" value="tambah"> +
                <input type="radio" name="operator" value="kurang"> -
                <input type="radio" name="operator" value="kali"> *
                <input type="radio" name="operator" value="bagi"> /
                <input type="radio" name="operator" value="modulo"> % </td>
            </tr>
            <tr>
                <td>Angka 2</td>
                <td>:<input type="teks" name="angka2" /></td>
            </tr>
            <tr>
                <td></td>
                <td><br><input name="submit" type="submit" value="Hitung">
                <input name="Reset" type="reset" value="CLEAR"></td>
            </tr>
        </table>
    </form>
    
</body>
</html>
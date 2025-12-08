<?php
if(isset($_POST["submit"]))
{$tdir="C:\\xampp\htdocs\\Programming_Files\\FILE\\";
$tfile=$tdir.basename($_FILES["upload"]["name"]);
if(!is_dir($tdir))
{
    mkdir($tdir,0777,true);
}
if(move_uploaded_file($_FILES["upload"]["tmp_name"],$tfile)){
    echo"file uploaded";
}else
echo"file not uploaded";}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Document</title>
</head>
<body>
    <form action=""method="POST" enctype="multipart/form-data">
    <input type="file"name="upload"value="upload">
    <input type="submit"name="submit">

    </form>
</body>
</html>
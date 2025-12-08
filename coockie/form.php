<?php
if($_SERVER["REQUEST_METHOD"]==="POST"){
    $name=$_POST["name"];
    $age=$_POST["age"];
    $record=(isset($_COOKIE['record']))?unserialize($_COOKIE['record']):[];
    $record[]=[
        'name'=>$name,
        'age'=>$age
    ];
    setcookie("record",serialize($record),time()+3600 ,"/");
}

?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>ADD COOCKIE</h2>
    <form action=""method="POST">
    <input type="text" name="name" placeholder="name">
    <input type="number" name="age"placeholder="age">
    <input type="submit">

    </form>
</body>
</html>
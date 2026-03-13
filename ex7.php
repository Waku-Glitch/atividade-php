<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<form method="get">
    Número 1: <input type="number" name="n1"><br><br>
    Númeeero 2: <input type="number" name="n2"><br><br>
    <input type="submit" value="Monstrar">
</form>

<?php

if(isset($_GET["n1"]) && isset($_GET["n2"])){

    $nota1 = $_GET["n1"];
    $nota2 = $_GET["n2"];
    $media = ($nota1 + $nota2)/2;

 echo("$media");


    
}
?>
</body>
</html>
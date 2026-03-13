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

    <input type="submit" value="monstrar">
</form>

<?php

if(isset($_GET["n1"])){

    $numero = $_GET["n1"];
   

if($numero %2 == 0){
    echo("o número $numero é par.");
}else{
    echo("o número $numero é ímpar.");
}

    
}
?>
</body>
</html>
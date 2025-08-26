<?php
$n =  $_GET["n"];
$r;

 
?>
 
 <!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Imposto</title>
    <link rel="stylesheet" href="./../css/style.css">
</head>
<body>
    <h1>tabuada:</h1>
    <div id="resultado">
 
     <?php for($tn = 0;$tn <= 10; $tn++){
    $r = $tn * $n;
    echo $n."x".$tn." = ".$r."<br>";
 }  ?>
 
    </div>
 
</body>
</html>
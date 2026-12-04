<?php 

$meta = 5;

function haGanado($apuesta, $pos, $meta)
{
    if ($apuesta === "")
        return false;
    return (int)$pos[$apuesta] >= $meta;
}

$nombre1 = $_POST['nombre1'] ?? "";
$nombre2 = $_POST['nombre2'] ?? "";
$pos = $_POST['pos'] ?? [];

$gana1 = haGanado($_POST['apuesta1'] ?? "", $pos, $meta);
$gana2 = haGanado($_POST['apuesta2'] ?? "", $pos, $meta);

$mensaje = "NO ha ganado nadie.";
if ($gana1 && $gana2)
    $mensaje = "Han ganado todos.";
else if ($gana1)
    $mensaje = "HA ganado $nombre1";
else if ($gana2)
    $mensaje ="Ha ganado $nombre2";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRI CRI RACE</title>
</head>
<body>
    
</body>
</html>

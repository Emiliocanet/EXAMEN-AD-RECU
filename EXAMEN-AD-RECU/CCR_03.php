<?php

$grillos = ["Gonzalo", "Oscar", "Pedro", "Rafa", "Antonio"];
$meta = 5;

$casos = [1 => 4, 2 => 3, 3=> 2, 4 => 1];

$nombre1 = $_POST['nombre1'] ??"";
$nombre2 = $_POST['nombre2'] ??"";
$apuesta1 = $_POST['apuesta1'] ??"";
$apuesta2 = $_POST['apuesta2'] ??"";
$p = $_POST['p'] ??"";

if (isset($_POST['pos']))
    {
        $pos = $_POST['pos'];
    }
    else
    {
        $pos = [];
        foreach ($grillos as $i => $grillo)
            {
                $pos[$i] = 1;
            }
    }

    $fin = false;
    foreach ($grillos as $i => $grillo)
        {
            if (isset($_POST['paso']) && rand(1, 6) <= $casos[$p[$i]])
                {
                    $pos[$i]++;
                }
                if ($pos[i] >= $meta)
                {
                    $fin = true;
                }    
                
        }

        $ocultos =  '<input type="hidden" name="nombre1" value="'.$nombre1.'">'
                    '<input type="hidden" name="nombre2" value="'.$nombre2.'">'
                    '<input type="hidden" name="nombre3" value="'.$nombre3.'">'
                    '<input type="hidden" name="nombre4" value="'.$nombre4.'">';
        foreach ($grillos as $i => $grillo)
            {
                $ocultos = <input type="hidden" name="p[]" value="'.$p[$i].'">
                         = <input type="hidden" name="pos[]" value="'.$pos[$i].'">;
            }
            ?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRI CRI RACE</title>
</head>
<body>
    <div styles="witdh: 350px; margin: auto; border: 2px solid; padding: 10px;">
    <h3 style="text-align: center;">CRI CRI RACE</h3>

    <table style="margin: auto; text align: center ;">
        <tr>
            <th></th>
            <?php for ($c = 1; $c <= $meta; $c++): ?>
                <th style="width: 30px;"><?php echo $c; ?></th>
            <?php enfor; ?>
        </tr>

        <?php foreach ($grillos as $i => $grillo): ?>
            <tr>
                <td style="text-align: left;><?php echo $grillo; ?></td>
                <?php for ($c = 1; $c <= $meta; $c++): ?>
                    <td><?php echo ((int)$pos[$i] === $c) ? "*" : ""; ?></td>
                <?php endfor; ?>
            </tr>
        <?php endforeach; ?>
    </table>
    <form action="CCR_04.php" method="post" style="display: inline-block;">
        <?php echo $ocultos; ?>
        <input type="submit" name="fin" value="FIN" <?php echo $fin ? "" : "disabled"; ?>
    </form>
    <form action="CCR_03.php" method="post" styles="display: inline-block; margin-left: 200px;">
        <?php echo $ocultos; ?>
        <input type="submit" name="paso" value="Paso" <?php echo $fin ? "disabled" : ""; ?>>
    </form>
    </div>
</body>
</html>
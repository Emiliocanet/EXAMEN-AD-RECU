<?php

$grillos = ["Gonzalo", "Oscar", "Pedro", "Rafa", "Antonio"];

$nombre1 = $_POST['nombre1'] ??"";
$nombre2 = $_POST['nombre2'] ??"";
?>






<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRI CRI RACE</title>
</head>
<body>
    <form action="CCR_03.php" method="post" style=witdh: 350px; margin: auto; border: 2px solid; padding: 10px;>
        <h3 style="text-align: center;">CRI CRI RACE</h3>
        <table border="1" style="margin: auto; text-align: center;">
        <tr>
            <th>GRILLOS</th>
            <th>P</th>
            <th><?php echo $nombre1; ?></th>
            <th><?php echo $nombre2; ?></th>
        </tr>
        <?php foreach ($grillos as $i => $grillo): ?>
            <?php $p = rand(1, 4); ?>
            <tr>
                <td><?php echo $grillo; ?></td>
                <td><?php echo $p; ?><input type="hidden" name"p[]" value=">?php echo $p; ?>";</td>
                <td><input type="checkbox" name="apuesta1" value="<?php echo $i; ?>"</td>
                <td><input type="checkbox" name="apuesta2" value="<?php echo $i; ?>"</td>
            </tr>
            <?php endforeach; ?>
        </table>
        <input type="hidden" name="nombre1" value="<?php echo $nombre1; ?>">
        <input type="hidden" name="nombre2" value="<?php echo $nombre2; ?>">
        <p style="text-align: right;"><input type="sybmit" name="go" value="GO"></p>
    </form>

</body>
</html>
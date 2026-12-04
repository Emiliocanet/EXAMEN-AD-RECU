<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRI CRI RACE</title>
</head>
<body>
    <form action="CCR_02.php" method="post" style="width: 350px; margin: auto; border: 2px solid;>
        <h3 style="text-align: center;">CRI CRI RACE</h3>
        <fieldset>
            <legend>Jugadores</legend>
            <?php
                for ($j = 1; $j <= 2; $j++)
                {
                    echo '<p>nombre <input type="text" name="nombre'.$j. '" placeholder="(nombre'.$j.')";>';
                }
                ?>
        </fieldset>
        <p style="text-align: right;"><input type="submit" name="empezar" value="empezar"></p>
    </form>
</body>
</html>
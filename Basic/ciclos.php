<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
        // ciclo for
    # impresionmes de los numeros del 0 al 1000 .w.
    $limite = 1000;
   for ($i=0; $i < $limite; $i++) { 
    echo "Numero for: $i<br>";
   }

    echo "<hr>";

    # ciclo While
    $limite = rand(50, 100);
    $inicio = 1;

    while ($inicio <= $limite) {
        echo "Numero While: " .$inicio."<br>";
        $inicio ++;
    }

    # ciclo do while

    $dia = date("d");
    $inicio = rand(10,20);

    echo "<hr>";

    #mostrar los numeros del 1 a la fecha actual
    do {
        echo "Numero Do While: $inicio";
        $inicio ++;
    } while ($inicio <= $dia);

   ?>
</body>
</html>
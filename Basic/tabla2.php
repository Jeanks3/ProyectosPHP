<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php 

    echo "tabla del 2 usando ... <br>";
    echo "<h3> 1. Ciclo for </h3><br>";
    echo "<hr>";

    for ($i=1; $i <= 10 ; $i++) { 
        $resultado = $i * 2;
        echo "Tabla del 2 = 2x $i = $resultado <br>";
    }

    echo "<h3> 2. Ciclo While </h3> <br>";
    echo "<hr>";

    $i = 1;

    while ($i <= 10) {
        $resultado1 = $i * 2;
        echo "Tabla del 2 = 2 x $i = $resultado1 <br>";
        $i ++;
    }

    echo "<h3> 3. Ciclo Do While </h3><br>";
    echo "<hr>";

    $i = 1;
    do {
        $resultados2 = $i *2;
        echo "Tabla del 2 = 2x $ i = $resultados2 <br>";
        $i ++;
    } while ($i <= 10);

    ?>
</body>
</html>
<?php

$nombre = isset($_POST["txtNombre"]) ? $_POST["txtNombre"] : "";
$tipoEstudio = isset($_POST["txtTipoEstudio"]) ? $_POST["txtTipoEstudio"] : "";
$tipoDeporte = isset($_POST["txtTipoDeporte"]) ? $_POST["txtTipoDeporte"] : "";
$observaciones = $_POST["txtObservaciones"] ?? "";
$txtBaloncesto = $_POST["txtBaloncesto"] ?? "";
$txtFutbol = $_POST["txtFutbol"] ?? "";
$txtTenis = $_POST["txtTenis"] ?? "";
$txtVoleibol = $_POST["txtVoleibol"] ?? "";

switch ($tipoDeporte) {
    case 'txtBaloncesto':
        $tipoDeporte = "Baloncesto";
        break;
    case 'txtFutbol':
        $tipoDeporte = "Futbol";
        break;
    case 'txtTenis':
        $tipoDeporte = "Tenis";
        break;
    case 'txtVoleibol':
        $tipoDeporte = "Voleibol";
        break;
}


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="container">
        <div class="campo2">
            <label>Nombre: </label>
            <span><?php echo $nombre; ?></span>
        </div>
        <div class="campo2">
            <label>Tipo Estudio:  </label>
            <span><?php echo $tipoEstudio; ?></span>
        </div>
        <div class="campo2">
            <label>Tipo Deporte: </label>
            <span><?php echo $tipoDeporte; ?></span>
        </div>
        <div class="campo2">
            <label>Observaciones: </label>
            <span><?php echo $observaciones;?></span>
        </div>
    </main>
</body>
</html>
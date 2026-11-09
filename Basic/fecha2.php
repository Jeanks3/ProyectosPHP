<?php	
// 1. Configurar siempre la zona horaria al principio de todo
date_default_timezone_set('America/Bogota');

// echo: permite imprimir en pantalla
// https://localhost/TrabajosADSO3410390/fechas_Test.php
echo "Fecha de hoy: " . date('Y-m-d H:i:s') . "</br></br>";

// 2. Crear el formateador en español
$formateador = new IntlDateFormatter(
    'es_ES',
    IntlDateFormatter::FULL,
    IntlDateFormatter::FULL,
    date_default_timezone_get(),
    IntlDateFormatter::GREGORIAN
);

// 3. Definir el patrón exacto
$formateador->setPattern("'hoy es' eeee d 'de' MMMM 'de' y 'y son las' hh:mmma");

// 4. Formatear la fecha actual
$fechaFormateada = $formateador->format(new DateTime());

// 5. Mostrar el resultado en minúsculas
echo strtolower($fechaFormateada);
?>

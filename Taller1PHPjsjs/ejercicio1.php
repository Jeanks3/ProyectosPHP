<?php
    date_default_timezone_set("America/Bogota");

    $meses = ["January" => "Enero", "February" => "Febrero", "March" => "Marzo", "April" => "Abril", "May" => "Mayo", "June" => "Junio", "July" => "Julio", "August" => "Agosto", "September" => "Septiembre", "October" => "Octubre", "November" => "Noviembre", "December" => "Diciembre" ];

    echo date ("d/m/y");

    echo "<hr>";

    $mesIngles  = date("F");        // "November"
    $mesEspanol = $meses[$mesIngles]; // "Noviembre"

    echo $mesEspanol;

    echo "<hr>";

    echo date("H:i:s"); 

    echo "<hr>";

    echo date("Y-m-d");

    echo "<hr>";

    $numDiaMes = date('j');
    $ano = date('Y');
    $hora12 = date('h:i:s A');

    echo ("hoy es $numDiaMes de $mesEspanol del $ano, y son las $hora12" );

    echo "<hr>";

    echo date("h:i A");

    echo "<hr>";

    echo ":3";

?>
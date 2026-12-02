<?php

    $b = "ola ola";

    echo "Antes: ";
    //Suelta bool(true)
    var_dump(isset($b));

    unset($b);

    echo "<br>Después: ";
    //Suelta bool(false), osea desaparecio de la fucking existencia :D
    var_dump(isset($b));
?>
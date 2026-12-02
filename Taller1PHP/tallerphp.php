<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>wiii</title>

    <link rel="stylesheet" href="Estilos/Style.css">

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Google+Sans+Code:ital,wght,MONO@0,300..800,1;1,300..800,1&display=swap');
    </style>
</head>
<body>

    <header>
        <h1>Taller 1 PHP</h1>
        <p>Ejercicios de fechas, tipos de datos y variables.</p>
        <p>Proyecto por jean karlo velasquez</p>
    </header>

    <main>

        <nav class="indice">
            <details>
                <summary>☰ Índice</summary>
                <ol>
                <li><a href="#punto-1">Fecha y hora en diferentes formatos</a></li>
                <li><a href="#punto-2">Tipos de datos con gettype()</a></li>
                <li><a href="#punto-3">isset()</a></li>
                <li><a href="#punto-4">unset() e isset()</a></li>
                <li><a href="#punto-5">empty()</a></li>
                <li><a href="#punto-6">Arreglo escalar: sort() y rsort()</a></li>
                <li><a href="#punto-7">Arreglo asociativo: ksort() y krsort()</a></li>
                <li><a href="#punto-8">substr() — extraer "definida por los parámetros"</a></li>
                <li><a href="#punto-9">strlen() — cantidad de caracteres</a></li>
                <li><a href="#punto-10">explode() — convertir string en arreglo</a></li>
                <li><a href="#punto-11">str_replace() — vocales a mayúsculas</a></li>
                <li><a href="#punto-12">ucfirst() / ucwords() — mayúscula inicial</a></li>
                <li><a href="#punto-13">strtolower() — email en minúscula</a></li>
                <li><a href="#punto-14">strlen() — letras del nombre</a></li>
                <li><a href="#punto-15">strstr() — nombre del correo sin @ ni dominio</a></li>
                <li><a href="#punto-16">str_replace() — a→@, e→3, i→1</a></li>
                <li><a href="#punto-17">strpos() — posición de "@"</a></li>
                <li><a href="#punto-18">sqrt() — raíz cuadrada del peso</a></li>
                <li><a href="#punto-19">substr() — últimos 4 caracteres</a></li>
                <li><a href="#punto-20">in_array() — verificar si un nombre existe</a></li>
                </ol>
            </details>
        </nav>

        <!-- Punto 1 -->
        <section class="ejercicio" id="punto-1">
            <h2>Punto 1: Fecha y hora en diferentes formatos</h2>
            <div class="resultado">
                <p><strong>date()</strong> devuelve la fecha y hora actuales con el formato indicado, y <strong>date_default_timezone_set()</strong> fija la zona horaria. Cada formato muestra la misma fecha de otra manera: <code>d/m/y</code>, <code>F</code>, <code>H:i:s</code>, <code>Y-m-d</code> y <code>h:i A</code>.</p>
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

                    echo ("hoy es $numDiaMes de $mesEspanol del $ano, y son las $hora12");

                    echo "<hr>";

                    echo date("h:i A");

                    echo "<hr>";

                    echo ":3";
                ?>
            </div>
        </section>

        <!-- Punto 2 -->
        <section class="ejercicio" id="punto-2">
            <h2>Punto 2: Tipos de datos con gettype()</h2>
            <div class="resultado">
                <p><strong>gettype()</strong> devuelve el tipo de dato de una variable: <code>integer</code> para enteros, <code>string</code> para texto, <code>double</code> para decimales y <code>boolean</code> para verdadero/falso.</p>
                <?php
                    $a = 67;
                    $b = "ola";
                    $c = 1.3;
                    $d = true;

                    echo "$a = " . $a . " tipo = " . gettype($a) . "<br>";
                    echo "$b = " . $b . " tipo = " . gettype($b) . "<br>";
                    echo "$c = " . $c . " tipo = " . gettype($c) . "<br>";
                    echo "$d = " . $d . " tipo = " . gettype($d) . "<br>";
                ?>
            </div>
        </section>

        <!-- Punto 3 -->
        <section class="ejercicio" id="punto-3">
            <h2>Punto 3: isset()</h2>
            <div class="resultado">
                <p><strong>isset()</strong> devuelve <code>true</code> si la variable existe y no es <code>null</code>. Aquí <code>$b</code> está definida, por eso el resultado es <code>bool(true)</code>.</p>
                <?php
                    $b = "ola ola";
                    // uso var_dump en vez de echo, para evitar que en el caso de que sea false no se muestre nada
                    var_dump(isset($b));
                ?>
            </div>
        </section>

        <!-- Punto 4 -->
        <section class="ejercicio" id="punto-4">
            <h2>Punto 4: unset() e isset()</h2>
            <div class="resultado">
                <p><strong>unset()</strong> elimina una variable. Antes de eliminarla, <code>isset()</code> devuelve <code>true</code>; después, devuelve <code>false</code> porque la variable ya no existe.</p>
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
            </div>
        </section>

        <!-- Punto 5 -->
        <section class="ejercicio" id="punto-5">
            <h2>Punto 5: empty()</h2>
            <div class="resultado">
                <p><strong>empty()</strong> devuelve <code>true</code> si la variable está vacía (<code>""</code>, <code>0</code>, <code>null</code>, <code>false</code>…) y <code>false</code> si tiene contenido. <code>$c</code> vale <code>1.3</code> y <code>$asdaksd</code> es <code>null</code>.</p>
                <?php
                    $c = 1.3;
                    $asdaksd = null;

                    echo "1. variable 1 (tiene contenido): ";
                    var_dump(empty($c));

                    echo "<br> 2. variable 2 (no tiene nada, esta marcada como null): ";
                    var_dump(empty($asdaksd));
                ?>
            </div>
        </section>

        <!-- Punto 6 -->
        <section class="ejercicio" id="punto-6">
            <h2>Punto 6: Arreglo escalar: sort() y rsort()</h2>
            <div class="resultado">
                <p><strong>sort()</strong> ordena los valores de menor a mayor (A→Z) y <strong>rsort()</strong> de mayor a menor (Z→A). Ambas modifican el arreglo original y reindexan las claves desde 0.</p>
                <?php
                    $nombres = ["Ana", "Juan", "Pedro", "Maria", "Esteban", "Luis", "Jose", "Alejandro"];

                     echo "aqui mostramos el arreglo tal como esta<br>";

                     print_r ($nombres);

                     echo "<br>Aqui mostramos el arreglo en orden ascendente (de A a la Z) <br>";

                     sort($nombres);
                     print_r ($nombres);

                     echo "<br>por ultimo, aqui lo mostramos en orden descendente (de Z a A) <br>";

                     rsort($nombres);
                     print_r($nombres);
                ?>
            </div>
        </section>

        <!-- Punto 7 -->
        <section class="ejercicio" id="punto-7">
            <h2>Punto 7: Arreglo asociativo: ksort() y krsort()</h2>
            <div class="resultado">
                <p><strong>ksort()</strong> ordena el arreglo por sus claves de menor a mayor y <strong>krsort()</strong> de mayor a menor, conservando siempre la pareja clave → valor.</p>
                <?php
                    $prendas = [
                        48 => "Camisa",
                        75 => "Pantalon",
                        26 => "Chaqueta",
                        35 => "Gorra",
                        45 => "Camiseta",
                        22 => "Medias",
                        17 => "Correa",
                        15 => "Zapatos",
                    ];

                    echo "<pre>";
                    echo "Original:\n";
                    print_r($prendas);

                    ksort($prendas);
                    echo "\nDespués de ksort():\n";
                    print_r($prendas);

                    krsort($prendas);
                    echo "\nDespués de krsort():\n";
                    print_r($prendas);
                    echo "</pre>";
                ?>
            </div>
        </section>

        <!-- Punto 8 -->
        <section class="ejercicio" id="punto-8">
            <h2>Punto 8: substr() — extraer "definida por los parámetros"</h2>
            <div class="resultado">
                <p><strong>strpos()</strong> encuentra la posición de <code>"definida"</code> y de <code>" start"</code>, y <strong>substr()</strong> usa esas posiciones para extraer el texto que hay entre ambas.</p>
                <?php
                    $cadena = "Devuelve una parte del string definida por los parametros start y length.";

                    $inicio = strpos($cadena, "definida");   // 30
                    $fin    = strpos($cadena, " start");     // 57

                    $subcadena = substr($cadena, $inicio, $fin - $inicio); // 27

                    echo $subcadena;
                ?>
            </div>
        </section>

        <!-- Punto 9 -->
        <section class="ejercicio" id="punto-9">
            <h2>Punto 9: strlen() — cantidad de caracteres</h2>
            <div class="resultado">
                <p><strong>strlen()</strong> cuenta bytes y <strong>mb_strlen()</strong> cuenta caracteres reales. Como las tildes ocupan 2 bytes en UTF-8, la frase da 100 con <code>strlen()</code> y 96 con <code>mb_strlen()</code>.</p>
                <?php
                    echo "Tenemos 2 opciones<br>";

                    $frase = "El formulario de inscripción podrá imprimirse descargándose de la página institucional del SENA.";

                    echo "strlen() Cuenta la cantidad de Bytes: " . strlen($frase) . " caracteres<br>";
                    echo "mb_strlen() cuenta los caracteres reales: " . mb_strlen($frase, "UTF-8") . " caracteres reales";
                ?>
            </div>
        </section>

        <!-- Punto 10 -->
        <section class="ejercicio" id="punto-10">
            <h2>Punto 10: explode() — convertir string en arreglo</h2>
            <div class="resultado">
                <p><strong>explode()</strong> parte una cadena en un arreglo cada vez que encuentra el separador indicado. Aquí el separador es <code>*</code>.</p>
                <p>Cadena original: <code>Rosa*Juan*Pedro*Jose</code></p>
                <?php
                    $cadena = "Rosa*Juan*Pedro*Jose";
                    $nombres = explode("*", $cadena);

                    echo "<pre>";
                    print_r($nombres);
                    echo "</pre>";

                    echo "<p>El arreglo tiene " . count($nombres) . " elementos, con claves de 0 a " . (count($nombres) - 1) . ".</p>";
                ?>
            </div>
        </section>

        <!-- Punto 11 -->
        <section class="ejercicio" id="punto-11">
            <h2>Punto 11: str_replace() — vocales a mayúsculas</h2>
            <div class="resultado">
                <p><strong>str_replace()</strong> busca uno o varios textos y los reemplaza por otros. Si le pasas <strong>arreglos</strong>, reemplaza cada vocal minúscula por su versión mayúscula (también las acentuadas).</p>
                <p>Frase original: <em>PHP es un lenguaje de programación interpretado, diseñado originalmente para la creación de páginas web dinámicas.</em></p>
                <?php
                    $frase = "PHP es un lenguaje de programación interpretado, diseñado originalmente para la creación de páginas web dinámicas.";

                    $minusculas = ["a", "e", "i", "o", "u", "á", "é", "í", "ó", "ú"];
                    $mayusculas = ["A", "E", "I", "O", "U", "Á", "É", "Í", "Ó", "Ú"];

                    $resultado = str_replace($minusculas, $mayusculas, $frase);

                    echo "<p>Frase con las vocales en mayúscula:</p>";
                    echo "<p>$resultado</p>";
                ?>
            </div>
        </section>

        <!-- Punto 12 -->
        <section class="ejercicio" id="punto-12">
            <h2>Punto 12: ucfirst() / ucwords() — mayúscula inicial</h2>
            <div class="resultado">
                <p><strong>ucfirst()</strong> pone en mayúscula la primera letra del texto. <strong>ucwords()</strong> hace lo mismo con la primera letra de cada palabra.</p>
                <?php
                    $nombre = "tomas turbado";

                    echo "<p>Nombre original: $nombre</p>";
                    echo "<p>Con ucfirst(): " . ucfirst($nombre) . "</p>";
                    echo "<p>Con ucwords(): " . ucwords($nombre) . "</p>";
                ?>
            </div>
        </section>

        <!-- Punto 13 -->
        <section class="ejercicio" id="punto-13">
            <h2>Punto 13: strtolower() — email en minúscula</h2>
            <div class="resultado">
                <p><strong>strtolower()</strong> convierte todo el texto a minúsculas. Se usa mucho para normalizar correos, porque los emails no distinguen mayúsculas de minúsculas.</p>
                <?php
                    $email = "ElTumbaAbuelas.xxxPROxxx@Gmail.COM";

                    echo "<p>Email original: $email</p>";
                    echo "<p>Email en minúscula: " . strtolower($email) . "</p>";
                ?>
            </div>
        </section>

        <!-- Punto 14 -->
        <section class="ejercicio" id="punto-14">
            <h2>Punto 14: strlen() — letras del nombre</h2>
            <div class="resultado">
                <p><strong>strlen()</strong> cuenta cuántos caracteres tiene un texto. Aquí también usamos <strong>mb_strlen()</strong> para contar letras reales y <strong>str_replace()</strong> para quitar los espacios.</p>
                <?php
                    $nombre = "Tomas Turbado";

                    $conEspacios = mb_strlen($nombre, "UTF-8");
                    $sinEspacios = mb_strlen(str_replace(" ", "", $nombre), "UTF-8");

                    echo "<p>Nombre: $nombre</p>";
                    echo "<p>Total de caracteres (incluyendo espacios): $conEspacios</p>";
                    echo "<p>Letras sin contar espacios: $sinEspacios</p>";
                ?>
            </div>
        </section>

        <!-- Punto 15 -->
        <section class="ejercicio" id="punto-15">
            <h2>Punto 15: strstr() — nombre del correo sin @ ni dominio</h2>
            <div class="resultado">
                <p><strong>strstr()</strong> busca un texto dentro de otro y devuelve desde esa posición hasta el final. Si el tercer parámetro es <code>true</code>, devuelve lo que está <strong>antes</strong> de esa posición.</p>
                <?php
                    $email = "tomas.turbado@gmail.com";

                    $nombre = strstr($email, "@", true);

                    echo "<p>Email: $email</p>";
                    echo "<p>Solo el nombre (sin @ ni dominio): $nombre</p>";
                ?>
            </div>
        </section>

        <!-- Punto 16 -->
        <section class="ejercicio" id="punto-16">
            <h2>Punto 16: str_replace() — a→@, e→3, i→1</h2>
            <div class="resultado">
                <p><strong>str_replace()</strong> también acepta arreglos: busca cada letra del primer arreglo y la cambia por la del segundo, respetando el orden.</p>
                <?php
                    $nombre = "Tres Tristes Tigres Comieron Trigo en un Trigan, uno se murio porque el trigo tenia tendinitis";

                    $buscar     = ["a", "e", "i"];
                    $reemplazar = ["@", "3", "1"];

                    $resultado = str_replace($buscar, $reemplazar, $nombre);

                    echo "<p>Original: $nombre</p>";
                    echo "<p>Transformado: $resultado</p>";
                ?>
            </div>
        </section>

        <!-- Punto 17 -->
        <section class="ejercicio" id="punto-17">
            <h2>Punto 17: strpos() — posición de "@"</h2>
            <div class="resultado">
                <p><strong>strpos()</strong> devuelve la posición de la primera aparición de un texto, contando desde <strong>0</strong>. Si no lo encuentra, devuelve <code>false</code>.</p>
                <?php
                    $email = "tomasturbado@gmail.com";

                    $posicion = strpos($email, "@");

                    echo "<p>Email: $email</p>";
                    echo "<p>La @ está en la posición $posicion (contando desde 0)</p>";
                    echo "<p>Para contar desde 1 (como un humano): " . ($posicion + 1) . "</p>";
                ?>
            </div>
        </section>

        <!-- Punto 18 -->
        <section class="ejercicio" id="punto-18">
            <h2>Punto 18: sqrt() — raíz cuadrada del peso</h2>
            <div class="resultado">
                <p><strong>sqrt()</strong> calcula la raíz cuadrada de un número y devuelve un <code>float</code>.</p>
                <?php
                    $peso = 72.25;

                    $raiz = sqrt($peso);

                    echo "<p>Peso: $peso</p>";
                    echo "<p>Raíz cuadrada: $raiz</p>";
                    echo "<p>Redondeada a 2 decimales: " . round($raiz, 2) . "</p>";
                ?>
            </div>
        </section>

        <!-- Punto 19 -->
        <section class="ejercicio" id="punto-19">
            <h2>Punto 19: substr() — últimos 4 caracteres</h2>
            <div class="resultado">
                <p><strong>substr()</strong> acepta un número negativo como inicio: cuenta desde el final del texto. Con <code>-4</code> toma los últimos 4 caracteres.</p>
                <?php
                    $nombre = "asjbdhahjsdhhola";

                    $ultimos = substr($nombre, -4);

                    echo "<p>Nombre: $nombre</p>";
                    echo "<p>Últimos 4 caracteres: $ultimos</p>";
                ?>
            </div>
        </section>

        <!-- Punto 20 -->
        <section class="ejercicio" id="punto-20">
            <h2>Punto 20: in_array() — verificar si un nombre existe</h2>
            <div class="resultado">
                <p><strong>in_array()</strong> busca un valor dentro de un arreglo y devuelve <code>true</code> si existe o <code>false</code> si no.</p>
                <?php
                    $nombres = ["Ana", "Juan", "Pedro", "Maria", "Esteban", "Luis", "Jose", "Alejandro"];
                    $nombreBuscado = "Pedro";

                    echo "<p>Nombres: " . implode(", ", $nombres) . "</p>";

                    if (in_array($nombreBuscado, $nombres)) {
                        echo "<p>El nombre \"$nombreBuscado\" ya existe en el arreglo.</p>";
                    } else {
                        echo "<p>El nombre \"$nombreBuscado\" no existe en el arreglo.</p>";
                    }
                ?>
            </div>
        </section>

    </main>

    <footer>
        <p></p>
    </footer>

</body>
</html>

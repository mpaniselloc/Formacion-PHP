<?php
// SIN <!DOCTYPE>, <html>, <head> ni <body>: todo eso ya viene en la cabecera

// 1º la variable que usa la cabecera (ANTES del include)
$titulo = "Inicio";

// 2º la cabecera
include_once "includes/cabecera.php";

// 3º el contenido propio de esta página
echo "<h2> Bienvenido a Panigym! </h2>";
echo "<p>El mejor gimnasio para entrenar a tu ritmo: más de 20 clases a la semana.</p>";

// 4º el pie (cierra </body> y </html>)
include_once "includes/pie.php";

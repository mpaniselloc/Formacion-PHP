<?php
//PASO 1: Recoger los datos del formulario (method="POST")

$nombre = $_POST["nombre"] ?? ""; //Operador null si no existe
$clase = $_POST["clase"] ?? ""; //Operador null si no existe
$turno = $_POST["turno"] ?? ""; //Operador null si no existe
$extras = $_POST["extras"] ?? []; //Es un array, por eso ponemos [] para que si no seleccionamos nada, nos devuelva un array vacio
$comentarios = $_POST["comentarios"] ?? ""; //Operador null si no existe
$centro = $_POST["centro"] ?? ""; //Operador null si no existe
$acepta = isset($_POST["acepta"]);


?>


<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Datos recibidos inscripcion </title>
</head>

<body>

  <?php

  //PASO 2: MOSTRAR LOS DATOS RECIBIDOS 

  // Si no acepta las normas no se mostraran los datos, sino un mensaje que debe aceptar las normas
  if (!$acepta) {
    echo "<p>Debes aceptar las normas para inscribirte</p>";
  } else {
    echo "<p>Inscripcion de " . htmlspecialchars($nombre) . " en " . htmlspecialchars($centro) . "</p>";
    echo "<p>Clase: " . htmlspecialchars($clase) . "</p>";
    echo "<p>Turno: " . htmlspecialchars($turno) . "</p>";
    // Si no hay extras se mostrara un mensaje de que no hay extras
    if (empty($extras)) {
      echo "<p>No se han seleccionado extras</p>";
    } else {
      echo "<p>Extras:</p>";
      echo "<ul>";                                   // abre la lista UNA vez (fuera del foreach)
      foreach ($extras as $extra) {                  // $extra = cada value marcado: "toalla", "entrenador"...
        echo "<li>" . htmlspecialchars($extra) . "</li>";   // htmlspecialchars a CADA elemento
      }
      echo "</ul>";                                  // cierra la lista UNA vez
    }
    if ($comentarios === "") {
      echo "<p>No se han dejado comentarios</p>";
    } else {
      echo "<p>Comentarios: " . htmlspecialchars($comentarios) . "</p>";
    }
  }
  ?>
  <p></p>
  <a href="inscripcion.html"> Volver al Formulario </a>


  <?php
  //EXPERIMENTOS!

  // a) Envía sin marcar turno, primero con ?? "" y después quitándolo. ¿Qué sale en cada caso?
  //  Con ?? "" → NO sale ningún aviso: $turno vale "" y en la página sale "Turno: " vacío.
  //  Sin ?? → Warning: Undefined array key "turno". Es un AVISO (no un error): la página sigue y $turno vale null.

  // b) Marca dos extras y pon var_dump($_POST["extras"]);. ¿De qué tipo es? ¿Qué posiciones tiene?
  //  Es un array indexado con las posiciones 0 y 1, y cada elemento es un string:
  //  array(2) { [0]=> string(6) "toalla" [1]=> string(10) "entrenador" }

  // c) Quita los [] del name de los extras en el HTML, marca dos y envía. ¿Qué llega?
  //  Llega SOLO la última casilla marcada, como string ("entrenador"): cada una pisa a la anterior.
  //  Como $extras ya no es un array, el foreach da:
  //  Warning: foreach() argument must be of type array|object, string given → la lista sale vacía.

  // d) Cambia el texto visible de una opción del desplegable, sin tocar el value. ¿Cambia lo que llega a PHP?
  //  No cambia lo que llega a PHP: llega el value, no el texto visible.

  // e) Abre el formulario con Ctrl+U. ¿Se ve el campo oculto? ¿Qué significa eso para la seguridad?
  //  En la página no se ve, pero en el código fuente sí, y el usuario lo puede cambiar antes de enviar.
  //  Oculto NO es secreto: nunca pongas ahí precios ni datos de los que te tengas que fiar.



  // PREGUNTAS

  // 1. ¿Por qué todos los radios llevan el mismo name y distinto value?
  // Mismo name → forman UN grupo: solo se puede marcar uno y llega una sola clave a PHP.
  // Distinto value → sabemos CUÁL han elegido (sin value llegaría siempre "on").

  // 2. ¿Por qué en los extras se usa ?? [] y no ?? ""?
  // Para que $extras sea SIEMPRE un array, aunque no marquen nada. Así empty, count y foreach funcionan.
  // Con ?? "" sería un string y el foreach daría Warning (como en el experimento c).

  //3. ¿Qué pasa si haces htmlspecialchars($extras) con el array entero?
  // No lo convierte en string: htmlspecialchars SOLO acepta strings y da
  // Fatal error: Uncaught TypeError: htmlspecialchars(): Argument #1 ($string) must be of type string, array given
  // La página se DETIENE ahí. Se aplica a cada elemento, dentro del foreach.

  ?>

</body>

</html>
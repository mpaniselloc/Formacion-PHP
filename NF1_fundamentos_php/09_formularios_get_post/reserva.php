<?php

// Formulario todo en una sola pagina. Primero preparamos las variables

$nombre = "";
$clase = "";
$sesiones = "";

//Creamos un array para guardar los errores
$errores = [];


// Detectamos si se ha enviado el formulario

if ($_SERVER["REQUEST_METHOD"] === "POST") {

  // PASO 1: recoger los datos (?? pegado a $_POST, y trim para quitar espacios)
  $nombre = trim($_POST["nombre"] ?? "");
  $clase = trim($_POST["clase"] ?? "");
  $sesiones = trim($_POST["sesiones"] ?? "");   // string, como los demás: "" por defecto, no []

  // PASO 2: comprobar los datos. Tres if SEPARADOS: si fallan varios, se guardan todos
  if ($nombre === "") {
    $errores[] = "El nombre es obligatorio";            // [] vacíos = añadir al final
  }

  if ($clase === "") {
    $errores[] = "Elige una clase";                     // la opción "-- Elige una clase --" tiene value=""
  }

  if ($sesiones === "") {
    $errores[] = "Indica cuántas sesiones quieres";
  }
}

?>
<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Reserva</title>
</head>

<body>

  <h1>Reserva de sesiones</h1>

  <?php if ($_SERVER["REQUEST_METHOD"] === "POST" && empty($errores)): ?>
    <!-- ===== CASO 1: se ha enviado Y no hay errores → confirmación ===== -->

    <p>
      Reserva confirmada: <?= htmlspecialchars($nombre) ?>,
      <?= htmlspecialchars($sesiones) ?> sesiones de <?= htmlspecialchars($clase) ?>
    </p>

    <!-- Enlace a la misma página: al pulsarlo es una visita GET → formulario vacío -->
    <p><a href="reserva.php">Hacer otra reserva</a></p>

  <?php else: ?>
    <!-- ===== CASO 2: primera visita (GET) o enviado CON errores → errores + formulario ===== -->

    <?php
    // En la primera visita $errores está vacío → el foreach no da ninguna vuelta → no sale nada
    foreach ($errores as $error) {
      echo "<p style='color:red'>" . $error . "</p>";
    }
    ?>

    <!-- action="" → el formulario se envía a ESTA misma página -->
    <form action="" method="post">

      <!-- for busca el id; name es para PHP → el campo necesita los dos -->
      <p>
        <label for="nombre">Nombre:</label>
        <input type="text" id="nombre" name="nombre" value="<?= htmlspecialchars($nombre) ?>">
      </p>

      <p>
        <label for="clase">Clase:</label>
        <select id="clase" name="clase">
          <!-- value="" → si no eligen nada, llega "" y salta el error "Elige una clase" -->
          <option value="">-- Elige una clase --</option>
          <option value="yoga" <?= $clase === "yoga" ? "selected" : "" ?>>Yoga</option>
          <option value="pilates" <?= $clase === "pilates" ? "selected" : "" ?>>Pilates</option>
          <option value="spinning" <?= $clase === "spinning" ? "selected" : "" ?>>Spinning</option>
          <option value="crossfit" <?= $clase === "crossfit" ? "selected" : "" ?>>Crossfit</option>
        </select>
      </p>

      <p>
        <label for="sesiones">Sesiones:</label>
        <input type="number" id="sesiones" name="sesiones" value="<?= htmlspecialchars($sesiones) ?>">
      </p>

      <p><button type="submit">Reservar</button></p>

    </form>

  <?php endif; ?>


  <?php

  //EXPERIMENTOS!!

  //a) Abre la página por primera vez. ¿Salen errores? ¿Por qué no?
  // No salen errores porque la primera visita es GET: el if (POST) no se ejecuta, nadie comprueba nada
  // y $errores se queda en []. Por eso el foreach da 0 vueltas y solo sale el formulario.

  // b) Rellena solo el nombre y envía. ¿Qué pasa con el nombre? Ahora quita el value del nombre y repite. ¿Qué cambia?
  // Salen los errores de clase y sesiones y vuelve el formulario.
  // CON el value sticky, el nombre SIGUE escrito en el campo.
  // SIN él, el campo sale VACÍO (aunque en PHP $nombre sigue valiendo "Marc"): la página es nueva y nadie lo escribe.

  // c) Escribe como nombre Marc" style="color:red ... sin htmlspecialchars en el value y después con. ¿Qué pasa?
  // SIN htmlspecialchars → PHP escribe value="Marc" style="color:red": las comillas del usuario CIERRAN el value
  // y lo que viene detrás se convierte en un atributo nuevo. En el campo sale solo "Marc", y en ROJO.
  // CON htmlspecialchars → las comillas pasan a &quot; y el campo muestra el texto completo tal cual.

  // d) Haz una reserva correcta y, en la página de confirmación, pulsa F5. ¿Qué te pregunta el navegador? ¿Por qué?
  // Pregunta si quiero volver a enviar el formulario: F5 REPITE la última petición, que fue un POST con los datos.
  // Si guardáramos la reserva en una base de datos, se crearía una reserva REPETIDA.



  //PREGUNTAS

  //¿Por qué las variables se crean vacías antes del if (POST)?
  // Para la PRIMERA VISITA (GET): el if (POST) no se ejecuta y, sin ellas, el value sticky y el
  // foreach ($errores) darían Warning: Undefined variable. Cuando se envía, el if ya les da valor.

  //¿Para qué sirve la opción value="" del desplegable?
  // Para obligar a ELEGIR: si no eligen, llega "" y salta el error "Elige una clase".
  // Sin ella, Yoga saldría marcada por defecto y siempre llegaría algo: no sabríamos si la eligieron de verdad.

  // ¿Qué ventaja tiene guardar los errores en un array en vez de hacer echo directamente?
  // Se muestran TODOS a la vez, DONDE queramos (encima del formulario; un echo arriba saldría antes del <!DOCTYPE>),
  // y con empty($errores) sabemos de un vistazo si todo está bien.

  ?>




</body>

</html>
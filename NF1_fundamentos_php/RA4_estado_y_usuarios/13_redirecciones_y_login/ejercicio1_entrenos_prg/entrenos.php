<?php
// 1) La sesión, lo PRIMERO (antes de cualquier salida)
session_start();

//incorporem les funcions de validacio
// Ojo: hay que apuntar al ARCHIVO validaciones.php, no solo a la carpeta
require_once "../../../RA3_estructuras_y_formularios/10_validar_datos/validaciones.php";

// Lista blanca de ejercicios (para el desplegable y para validar)
$ejercicios = ["sentadilla", "press banca", "peso muerto", "dominadas", "remo"];

// La lista de entrenos en la sesión: se crea vacía SOLO la primera vez.
// Si ya existe (porque ya habías añadido algo), no se toca.
if (!isset($_SESSION["entrenos"])) {
  $_SESSION["entrenos"] = [];
}

// Variables del formulario, vacías al principio
$ejercicio = "";
$series = "";
$reps = "";
$peso = "";
$errores = [];

// ===== PROCESAR EL FORMULARIO =====
// Solo si se ha enviado (la primera vez que entras es GET y esto se salta)
if ($_SERVER["REQUEST_METHOD"] === "POST") {

  // ¿Qué botón se ha pulsado? (de momento solo "anadir"; luego "borrar" y "vaciar")
  $accion = $_POST["accion"] ?? "";

  if ($accion === "anadir") {

    // 1) RECOGER: trim quita espacios; ?? "" evita el warning si falta el campo
    $ejercicio = trim($_POST["ejercicio"] ?? "");
    $series = trim($_POST["series"] ?? "");
    $reps = trim($_POST["reps"] ?? "");
    $peso = trim($_POST["peso"] ?? "");

    // 2) VALIDAR: cada función devuelve el mensaje de error o null.
    //    Solo guardamos en $errores si NO es null.
    $error = validarOpcion($ejercicio, $ejercicios, "ejercicio");
    if ($error !== null) {
      $errores["ejercicio"] = $error;
    }

    $error = validarEnteroRango($series, 1, 10, "series");
    if ($error !== null) {
      $errores["series"] = $error;
    }

    $error = validarEnteroRango($reps, 1, 50, "repeticiones");
    if ($error !== null) {
      $errores["reps"] = $error;
    }

    $error = validarEnteroRango($peso, 0, 300, "peso");
    if ($error !== null) {
      $errores["peso"] = $error;
    }

    // 3) SI TODO ESTÁ BIEN: añadir a la lista de la sesión
    if (empty($errores)) {
      // [] vacío = "al final de la lista". Cada entreno es un array asociativo.
      // (int) convierte "4" (texto, como llega del formulario) en 4 (número),
      // así luego podremos multiplicar para el volumen.
      $_SESSION["entrenos"][] = [
        "ejercicio" => $ejercicio,
        "series" => (int)$series,
        "reps" => (int)$reps,
        "peso" => (int)$peso,
      ];

      // MENSAJE FLASH: se guarda en la SESIÓN porque la página la pintará la
      // petición SIGUIENTE (el GET de la redirección), y las variables normales
      // mueren al acabar esta petición. ucfirst: "sentadilla" -> "Sentadilla".
      $_SESSION["flash"] = ucfirst($ejercicio) . " añadida a la lista";

      // Después de un POST exitoso, SIEMPRE redirigir con header("Location:");
      // Esto evita que F5 repita el POST y duplique el ejercicio.
      header("Location: entrenos.php");
      exit;
    }
    // Si hay errores, NO se añade nada y las variables conservan lo escrito
    // (sticky): el usuario solo tiene que corregir el campo en rojo.

  } elseif ($accion === "borrar") {
    // ===== BORRAR UN ENTRENO =====
    // El índice llega del hidden del mini-formulario de esa fila.
    $indice = $_POST["indice"] ?? "";

    // isset: ¿existe de verdad ese índice en la lista?
    // Imprescindible: con F12 alguien puede cambiar el hidden a 99 o a "hola".
    if (isset($_SESSION["entrenos"][$indice])) {
      // unset borra SOLO ese elemento. Ojo: los demás NO se renumeran
      // (si borras el 1 de [0,1,2] quedan [0,2]).
      unset($_SESSION["entrenos"][$indice]);
      $_SESSION["flash"] = "Ejercicio borrado";
    } else {
      // Índice que no existe (manipulado con F12, o ya borrado en otra pestaña)
      $_SESSION["flash"] = "Ese ejercicio no existe";
    }

    // PRG: redirigir SIEMPRE (exista o no el índice), así F5 no repite el borrado.
    // Va fuera del if: si estuviera dentro, con un índice falso no redirigiría.
    header("Location: entrenos.php");
    exit;
  } elseif ($accion === "vaciar") {
    // ===== VACIAR LA LISTA =====
    // La dejamos como un array vacío (no hacemos unset de "entrenos"
    // ni session_destroy: solo queremos vaciar la lista, no cerrar la sesión).
    $_SESSION["entrenos"] = [];
    $_SESSION["flash"] = "Lista vaciada";

    // PRG: redirigir después de vaciar
    header("Location: entrenos.php");
    exit;
  }
}

// ===== LEER EL MENSAJE FLASH (una sola vez) =====
// Va DESPUÉS de procesar el POST: si hubo redirección, aquí ya estamos en el GET.
// Lo copiamos a una variable normal y lo BORRAMOS de la sesión:
// así se ve en esta carga, y en la siguiente (F5) ya no sale.
$flash = $_SESSION["flash"] ?? "";
unset($_SESSION["flash"]);
?>
<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <title>Mis entrenamientos</title>
  <style>
    .error {
      color: red;
      font-size: 0.9em;
    }

    .campo-error {
      border: 2px solid red;
    }

    /* Mensajes flash (en verde) */
    .ok {
      color: green;
      font-weight: bold;
    }
  </style>
</head>

<body>
  <h1>Mis entrenamientos de hoy</h1>

  <!-- Mensaje flash: solo si hay alguno -->
  <?php if ($flash !== ""): ?>
    <p class="ok"><?= htmlspecialchars($flash) ?></p>
  <?php endif; ?>

  <!-- action="" = se envía a esta misma página -->
  <form action="" method="post">

    <!-- Desplegable de ejercicios -->
    <p>
      <label for="ejercicio">Ejercicio:</label>
      <select name="ejercicio" id="ejercicio" class="<?= isset($errores["ejercicio"]) ? "campo-error" : "" ?>">
        <option value="">-- Elige --</option>
        <?php foreach ($ejercicios as $ej): ?>
          <!-- value tal cual (para validar); texto con ucfirst (para que se vea bonito) -->
          <!-- selected: sticky, se queda marcado si hay errores en otro campo -->
          <option value="<?= htmlspecialchars($ej) ?>" <?= $ejercicio === $ej ? "selected" : "" ?>>
            <?= htmlspecialchars(ucfirst($ej)) ?>
          </option>
        <?php endforeach; ?>
      </select>
      <span class="error"><?= $errores["ejercicio"] ?? "" ?></span>
    </p>

    <!-- Series: 1 a 10 -->
    <p>
      <label for="series">Series:</label>
      <input type="number" name="series" id="series" min="1" max="10"
        value="<?= htmlspecialchars($series) ?>"
        class="<?= isset($errores["series"]) ? "campo-error" : "" ?>">
      <span class="error"><?= $errores["series"] ?? "" ?></span>
    </p>

    <!-- Repeticiones: 1 a 50 -->
    <p>
      <label for="reps">Repeticiones:</label>
      <input type="number" name="reps" id="reps" min="1" max="50"
        value="<?= htmlspecialchars($reps) ?>"
        class="<?= isset($errores["reps"]) ? "campo-error" : "" ?>">
      <span class="error"><?= $errores["reps"] ?? "" ?></span>
    </p>

    <!-- Peso: 0 a 300 kg (0 = peso corporal) -->
    <p>
      <label for="peso">Peso (kg):</label>
      <input type="number" name="peso" id="peso" min="0" max="300"
        value="<?= htmlspecialchars($peso) ?>"
        class="<?= isset($errores["peso"]) ? "campo-error" : "" ?>">
      <span class="error"><?= $errores["peso"] ?? "" ?></span>
    </p>

    <!-- name="accion": así PHP sabe QUÉ botón se ha pulsado (luego habrá borrar y vaciar) -->
    <button type="submit" name="accion" value="anadir">Añadir</button>
  </form>

  <!-- ===== LA LISTA DE HOY ===== -->
  <h2>Lista de hoy</h2>

  <?php if (empty($_SESSION["entrenos"])): ?>
    <!-- Lista vacía: mensaje en vez de una tabla sin filas -->
    <p>Todavía no has registrado ningún ejercicio.</p>

  <?php else: ?>
    <table border="1" cellpadding="6">
      <tr>
        <th>#</th>
        <th>Ejercicio</th>
        <th>Series × Reps</th>
        <th>Peso</th>
        <th></th> <!-- columna para el botón Borrar (paso 5) -->
      </tr>

      <!-- $i = índice en la lista (0, 1, 2...), $e = el entreno (array asociativo) -->
      <?php foreach ($_SESSION["entrenos"] as $i => $e): ?>
        <tr>
          <!-- +1 para que el usuario vea 1, 2, 3 (las personas no cuentan desde 0) -->
          <td><?= $i + 1 ?></td>
          <td><?= htmlspecialchars(ucfirst($e["ejercicio"])) ?></td>
          <td><?= $e["series"] . " × " . $e["reps"] ?></td>
          <!-- Ternario: si el peso es 0 -> "Peso corporal"; si no -> "60 kg" -->
          <td><?= $e["peso"] === 0 ? "Peso corporal" : $e["peso"] . " kg" ?></td>
          <td>
            <!-- Un mini-formulario POR FILA: cada uno lleva SU índice $i (sin +1) -->
            <form method="post">
              <input type="hidden" name="indice" value="<?= $i ?>">
              <button type="submit" name="accion" value="borrar">Borrar</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
    </table>

    <?php
    // ===== TOTAL Y VOLUMEN =====
    // Volumen = suma de (series × reps × peso) de cada entreno.
    // Empieza en 0 y en cada vuelta le sumamos (+=) el volumen de ese ejercicio.
    // Funciona porque en el paso 2 guardamos los números con (int).
    $volumen = 0;
    foreach ($_SESSION["entrenos"] as $e) {
      $volumen += $e["series"] * $e["reps"] * $e["peso"];
    }
    ?>

    <!-- count() = cuántos elementos tiene la lista
         number_format(número, decimales, separador decimal, separador de miles)
         -> 3600 se ve como "3.600" (a la española) -->
    <p>
      <strong>Total:</strong> <?= count($_SESSION["entrenos"]) ?> ejercicios ·
      <strong>Volumen:</strong> <?= number_format($volumen, 0, ",", ".") ?> kg
    </p>

    <!-- Botón Vaciar: dentro del else, así solo sale si hay algo que vaciar -->
    <form method="post">
      <button type="submit" name="accion" value="vaciar">Vaciar lista</button>
    </form>
  <?php endif; ?>
</body>

</html>
<?php
//EXPERIMENTOS!!!!!!

//a) Añade un ejercicio y pulsa F5. ¿Pregunta algo el navegador? ¿Se duplica?
// Respuesta: No pregunta nada y no se duplica. Después de añadir, el servidor respondió
// 302 y el navegador hizo un GET a entrenos.php: la ÚLTIMA petición es ese GET.
// F5 repite el GET, que solo pinta la página. (En la Parte 12 la última era el POST.)

//b) Añade un ejercicio y recarga dos veces. ¿Cuántas veces sale el mensaje flash?
// Respuesta: Una sola vez, justo después de añadir. En esa carga se copia a $flash y
// se hace unset($_SESSION["flash"]); en las recargas ya no existe y no sale nada.

//c) Envía el formulario con un error y pulsa F5. ¿Qué pasa ahora? ¿Por qué?
// Respuesta: Vuelve a salir "¿Confirmar reenvío del formulario?". Con errores NO se
// redirige (para no perder los errores ni lo escrito), así que la última petición es
// un POST. Pero no pasa nada malo: repetirlo solo vuelve a dar los mismos errores,
// no guarda nada. PRG solo hace falta cuando el POST CAMBIA algo.

//d) Quita el exit; del header() de añadir y pon debajo una línea que añade un "remo".
//   Añade un ejercicio. ¿Qué ha pasado?
// Respuesta: Aparecen DOS ejercicios: el tuyo y un Remo 1x1 que no has pedido.
// header() NO para el script: solo prepara la cabecera. Sin exit, PHP sigue
// ejecutando todo lo de debajo (la línea del remo y hasta todo el HTML, que se envía
// junto al 302 aunque el navegador no lo muestre). Por eso header("Location") SIEMPRE
// va con exit detrás. (Comprobado con una copia temporal del archivo.)

//e) F12 -> Red (Network), "Conservar registro", añade un ejercicio.
//   ¿Cuántas peticiones ves? ¿Con qué códigos y métodos?
// Respuesta: Dos peticiones a entrenos.php:
//   1) POST  -> 302 Found   (con la cabecera Location: entrenos.php)
//   2) GET   -> 200 OK      (la que pinta la página con el mensaje flash)
// Es el patrón PRG visto "en directo": Post -> Redirect -> Get.


//PREGUNTAS!!!!!!

//1) ¿Qué es el patrón PRG y qué problema resuelve?
// Respuesta: Post -> Redirect -> Get. Después de procesar un POST que cambia algo, en vez
// de pintar la página se redirige con header("Location: ...") + exit, y el navegador
// pide la página con GET. Resuelve el reenvío con F5 (y con Atrás/Adelante): la última
// petición es un GET, que se puede repetir sin efectos.

//2) ¿Por qué cuando hay errores no se redirige?
// Respuesta: Porque la redirección es una petición NUEVA y en ella las variables empiezan
// vacías: se perderían $errores y lo que había escrito el usuario (sticky). Además, con
// errores no se ha cambiado nada, así que repetir ese POST no hace daño.

//3) ¿Por qué el mensaje flash se guarda en la sesión y no en una variable normal?
// Respuesta: Porque el mensaje se crea en la petición del POST, pero se muestra en la
// petición siguiente (el GET). Las variables normales mueren al acabar cada petición;
// lo único que sobrevive entre peticiones es la sesión. Luego se borra con unset para
// que solo se vea una vez.

//4) ¿Por qué hay que poner exit; después de header("Location: ...")?
// Respuesta: header() solo añade una cabecera a la respuesta; el script sigue. Sin exit
// se ejecutaría el código de debajo (como en el experimento d) y se generaría la página
// entera para nada. Con exit la ejecución termina justo ahí.
?>
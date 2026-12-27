<?php
// =====================================================================
// alta.php — Alta de socio en 3 pasos + confirmación, CON SESIÓN
// (el mismo asistente de la Parte 11, ejercicio 2, pero sin ningún hidden)
// =====================================================================
//
// Cómo funciona (resumen):
//   - TODO el alta vive en $_SESSION["alta"]: los datos Y el paso actual.
//   - Cada formulario envía SOLO sus campos + el botón pulsado ("accion").
//   - Si los campos del paso están bien -> se GUARDAN en la sesión y se avanza.
//     Si no -> se muestran los errores y NO se guarda nada.
//   - Como en la sesión solo entra lo que ya está validado, al confirmar
//     no hace falta volver a validar nada.
//   - El paso lo decide la SESIÓN, no el formulario: no se pueden saltar pasos.

// ---------------------------------------------------------------------
// 0. La sesión, lo PRIMERO (antes de cualquier salida y antes de header())
// ---------------------------------------------------------------------
session_start();

// Las funciones de validación de la Parte 10 (dos ../ porque estamos en una subcarpeta)
require_once "../../../RA3_estructuras_y_formularios/10_validar_datos/validaciones.php";

// Listas blancas
$planes = ["basico", "premium", "total"];
$extrasValidos = ["toalla", "taquilla", "nutricionista"];

// ---------------------------------------------------------------------
// 1. Funciones que validan un paso entero (copiadas de la Parte 11, sin cambios).
//    Devuelven un array de errores con clave (vacío si todo está bien).
// ---------------------------------------------------------------------
function validarPaso1(string $nombre, string $email, string $edad): array
{
  $errores = [];

  $error = validarTexto($nombre, 2, 40, "nombre");
  if ($error !== null) {
    $errores["nombre"] = $error;
  }

  $error = validarEmail($email);
  if ($error !== null) {
    $errores["email"] = $error;
  }

  $error = validarEnteroRango($edad, 16, 80, "edad");
  if ($error !== null) {
    $errores["edad"] = $error;
  }

  return $errores;
}

function validarPaso2(string $plan, string $meses, array $extras, array $planes, array $extrasValidos): array
{
  $errores = [];

  $error = validarOpcion($plan, $planes, "plan");
  if ($error !== null) {
    $errores["plan"] = $error;
  }

  $error = validarEnteroRango($meses, 1, 12, "meses");
  if ($error !== null) {
    $errores["meses"] = $error;
  }

  // Extras opcionales: solo se validan si ha marcado alguno
  if (!empty($extras)) {
    $error = validarVarias($extras, $extrasValidos, count($extrasValidos), "extras");
    if ($error !== null) {
      $errores["extras"] = $error;
    }
  }

  return $errores;
}

// ---------------------------------------------------------------------
// 2. Cancelar el alta (enlace ?cancelar=1)
//    Se borra SOLO el alta (no toda la sesión) y se redirige a alta.php
//    "limpio", para que el ?cancelar=1 no se quede en la URL (si no, F5
//    volvería a cancelar: lo mismo que el ?reiniciar=1 del ejercicio 1).
// ---------------------------------------------------------------------
if (isset($_GET["cancelar"])) {
  unset($_SESSION["alta"]);
  header("Location: alta.php");
  exit;   // después de header("Location") SIEMPRE exit: que no siga ejecutando
}

// ---------------------------------------------------------------------
// 3. Crear el alta en la sesión, SOLO la primera vez.
//    Si ya existe (el usuario está a medias), no se toca: así se recuerda
//    en qué paso estaba y qué había escrito.
// ---------------------------------------------------------------------
if (!isset($_SESSION["alta"])) {
  $_SESSION["alta"] = [
    "paso" => 1,
    "nombre" => "",
    "email" => "",
    "edad" => "",
    "plan" => "",
    "meses" => "",
    "extras" => [],
  ];
}

$errores = [];
$altaHecha = null;   // cuando se confirme, aquí guardaremos una copia de los datos

// ---------------------------------------------------------------------
// 4. Variables para pintar los formularios (sticky).
//    Por defecto salen de la SESIÓN: así, al volver atrás o al recargar,
//    los campos aparecen con lo que ya se había guardado.
//    Si luego hay un POST con errores, se sobrescriben con lo que acaba de escribir.
// ---------------------------------------------------------------------
$nombre = $_SESSION["alta"]["nombre"];
$email = $_SESSION["alta"]["email"];
$edad = $_SESSION["alta"]["edad"];
$plan = $_SESSION["alta"]["plan"];
$meses = $_SESSION["alta"]["meses"];
$extras = $_SESSION["alta"]["extras"];

// ---------------------------------------------------------------------
// 5. Procesar el formulario enviado
// ---------------------------------------------------------------------
if ($_SERVER["REQUEST_METHOD"] === "POST") {

  // ¿Qué botón se ha pulsado?
  $accion = $_POST["accion"] ?? "";

  // ¿En qué paso está el usuario? Lo dice la SESIÓN, no el formulario.
  // (en la Parte 11 venía de un hidden "paso", que se podía manipular)
  $pasoActual = $_SESSION["alta"]["paso"];

  // ------------------------- Viene del PASO 1 -------------------------
  if ($pasoActual === 1 && $accion === "siguiente") {
    // Recoger SOLO los campos del paso 1 (es lo único que envía este formulario)
    $nombre = trim($_POST["nombre"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $edad = trim($_POST["edad"] ?? "");

    $errores = validarPaso1($nombre, $email, $edad);

    if (empty($errores)) {
      // Todo bien: se GUARDA en la sesión (ya validado) y se avanza
      $_SESSION["alta"]["nombre"] = $nombre;
      $_SESSION["alta"]["email"] = $email;
      $_SESSION["alta"]["edad"] = $edad;
      $_SESSION["alta"]["paso"] = 2;
    }
    // Con errores: no se guarda nada y el paso sigue siendo 1.
    // $nombre, $email y $edad tienen lo que acaba de escribir (sticky).

    // ------------------------- Viene del PASO 2 -------------------------
  } elseif ($pasoActual === 2 && $accion === "atras") {
    // Atrás: SOLO se cambia el paso, sin validar ni guardar nada
    $_SESSION["alta"]["paso"] = 1;

  } elseif ($pasoActual === 2 && $accion === "siguiente") {
    $plan = trim($_POST["plan"] ?? "");
    $meses = trim($_POST["meses"] ?? "");
    $extras = $_POST["extras"] ?? [];
    if (!is_array($extras)) {     // por si lo manipulan y llega como texto
      $extras = [];
    }

    $errores = validarPaso2($plan, $meses, $extras, $planes, $extrasValidos);

    if (empty($errores)) {
      $_SESSION["alta"]["plan"] = $plan;
      $_SESSION["alta"]["meses"] = $meses;
      $_SESSION["alta"]["extras"] = $extras;
      $_SESSION["alta"]["paso"] = 3;
    }

    // ------------------------- Viene del PASO 3 -------------------------
  } elseif ($pasoActual === 3 && $accion === "atras") {
    $_SESSION["alta"]["paso"] = 2;

  } elseif ($pasoActual === 3 && $accion === "confirmar") {
    // NO hace falta revalidar: en la sesión solo entró lo que pasó la validación,
    // y el usuario no puede tocar la sesión (está en el servidor).
    //
    // Aquí, en una aplicación real, se guardaría el socio en la base de datos (NF2).
    //
    // Guardamos una copia para el mensaje final y BORRAMOS el alta de la sesión,
    // para que la siguiente visita a alta.php empiece de cero.
    $altaHecha = $_SESSION["alta"];
    unset($_SESSION["alta"]);
  }

  // Cualquier otra combinación (p. ej. "confirmar" estando en el paso 1, enviada
  // a mano) no coincide con ningún if y se IGNORA: el paso sigue igual.
  // Así es imposible saltarse pasos.
}

// ---------------------------------------------------------------------
// 6. ¿Qué paso se muestra?
//    4 = alta hecha (ya no hay $_SESSION["alta"]); si no, el de la sesión.
// ---------------------------------------------------------------------
if ($altaHecha !== null) {
  $paso = 4;
} else {
  $paso = $_SESSION["alta"]["paso"];
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Alta de socio (con sesión)</title>
  <style>
    .error {
      color: red;
    }

    .campo-error {
      border: 2px solid red;
    }
  </style>
</head>

<body>
  <h1>Alta de socio</h1>

  <?php if ($paso <= 3) : ?>
    <!-- Indicador de paso + Cancelar (solo mientras el alta está a medias) -->
    <p>
      <strong>Paso <?= $paso ?> de 3</strong> ·
      <!-- Enlace GET: el bloque 2 de arriba borra el alta y redirige -->
      <a href="alta.php?cancelar=1">Cancelar alta</a>
    </p>
  <?php endif; ?>

  <?php if (!empty($errores)) : ?>
    <p class="error">Revisa los campos marcados en rojo</p>
  <?php endif; ?>


  <?php if ($paso === 1) : ?>
    <!-- ============================ PASO 1 ============================ -->
    <!-- Ni un hidden: solo los campos de este paso -->
    <form action="" method="post">
      <p>
        <label for="nombre">Nombre</label>
        <input type="text" id="nombre" name="nombre" value="<?= htmlspecialchars($nombre) ?>"
          class="<?= isset($errores["nombre"]) ? "campo-error" : "" ?>">
        <span class="error"><?= htmlspecialchars($errores["nombre"] ?? "") ?></span>
      </p>
      <p>
        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="<?= htmlspecialchars($email) ?>"
          class="<?= isset($errores["email"]) ? "campo-error" : "" ?>">
        <span class="error"><?= htmlspecialchars($errores["email"] ?? "") ?></span>
      </p>
      <p>
        <label for="edad">Edad</label>
        <input type="number" id="edad" name="edad" value="<?= htmlspecialchars($edad) ?>"
          class="<?= isset($errores["edad"]) ? "campo-error" : "" ?>">
        <span class="error"><?= htmlspecialchars($errores["edad"] ?? "") ?></span>
      </p>

      <p>
        <button type="submit" name="accion" value="siguiente">Siguiente →</button>
      </p>
    </form>


  <?php elseif ($paso === 2) : ?>
    <!-- ============================ PASO 2 ============================ -->
    <!-- Ya no hay hidden con nombre/email/edad: están guardados en la sesión -->
    <form action="" method="post">
      <fieldset>
        <legend>Plan</legend>
        <?php foreach ($planes as $p) : ?>
          <label>
            <input type="radio" name="plan" value="<?= htmlspecialchars($p) ?>"
              <?= $p === $plan ? "checked" : "" ?>>
            <?= htmlspecialchars(ucfirst($p)) ?>
          </label>
        <?php endforeach; ?>
        <span class="error"><?= htmlspecialchars($errores["plan"] ?? "") ?></span>
      </fieldset>

      <p>
        <label for="meses">Meses (1 a 12)</label>
        <input type="number" id="meses" name="meses" value="<?= htmlspecialchars($meses) ?>"
          class="<?= isset($errores["meses"]) ? "campo-error" : "" ?>">
        <span class="error"><?= htmlspecialchars($errores["meses"] ?? "") ?></span>
      </p>

      <fieldset>
        <legend>Extras (opcional)</legend>
        <?php foreach ($extrasValidos as $x) : ?>
          <label>
            <input type="checkbox" name="extras[]" value="<?= htmlspecialchars($x) ?>"
              <?= in_array($x, $extras, true) ? "checked" : "" ?>>
            <?= htmlspecialchars(ucfirst($x)) ?>
          </label>
        <?php endforeach; ?>
        <span class="error"><?= htmlspecialchars($errores["extras"] ?? "") ?></span>
      </fieldset>

      <!-- Siguiente primero (Enter = primer botón). formnovalidate en Atrás. -->
      <p>
        <button type="submit" name="accion" value="siguiente">Siguiente →</button>
        <button type="submit" name="accion" value="atras" formnovalidate>← Atrás</button>
      </p>
    </form>


  <?php elseif ($paso === 3) : ?>
    <!-- ============================ PASO 3: RESUMEN ============================ -->
    <!-- Los datos salen de la sesión (ya validados) -->
    <ul>
      <li>Nombre: <?= htmlspecialchars($nombre) ?></li>
      <li>Email: <?= htmlspecialchars($email) ?></li>
      <li>Edad: <?= htmlspecialchars($edad) ?> años</li>
      <li>Plan: <?= htmlspecialchars(ucfirst($plan)) ?></li>
      <li>Meses: <?= htmlspecialchars($meses) ?></li>
      <li>Extras: <?= empty($extras) ? "sin extras" : htmlspecialchars(implode(", ", $extras)) ?></li>
    </ul>

    <!-- Solo los dos botones: ni un dato viaja en el formulario -->
    <form action="" method="post">
      <p>
        <button type="submit" name="accion" value="confirmar">Confirmar alta</button>
        <button type="submit" name="accion" value="atras">← Atrás</button>
      </p>
    </form>


  <?php else : ?>
    <!-- ============================ PASO 4: HECHO ============================ -->
    <!-- $altaHecha es la copia que hicimos antes del unset -->
    <p>
      ¡Alta completada! Bienvenido/a, <?= htmlspecialchars($altaHecha["nombre"]) ?>.
      Plan <?= htmlspecialchars(ucfirst($altaHecha["plan"])) ?> durante <?= htmlspecialchars($altaHecha["meses"]) ?> meses.
    </p>
    <!-- Como ya no existe $_SESSION["alta"], al entrar se crea una nueva desde el paso 1 -->
    <a href="alta.php">Nueva alta</a>

  <?php endif; ?>

</body>

</html>
<?php
//EXPERIMENTOS!!!!!!

//a) Rellena el paso 1, avanza, y cierra la pestaña. Ábrela otra vez. ¿En qué paso estás?
// Respuesta: En el paso 2, y si vas Atrás el paso 1 sale relleno. El alta está en la
// sesión (en el servidor) y la cookie PHPSESSID sigue en el navegador mientras no lo
// cierres entero. Con los hidden de la Parte 11 se perdía todo al cerrar la pestaña.

//b) Busca con F12 algún hidden. ¿Hay alguno? ¿Cómo sabe PHP en qué paso estás?
// Respuesta: No hay ninguno. PHP lo sabe por $_SESSION["alta"]["paso"]: el navegador
// solo envía la cookie PHPSESSID, y con ella PHP abre "su taquilla" y mira el paso.

//c) En el paso 1, ¿hay alguna forma de saltar al paso 3 desde el navegador?
// Respuesta: No. Aunque con F12 cambies el botón a value="confirmar" (o añadas campos),
// el código comprueba $pasoActual === 3 && $accion === "confirmar". Estando en el
// paso 1 ningún if coincide y se ignora. El paso solo cambia cuando el código lo decide.

//d) Termina un alta y abre alta.php otra vez. ¿Qué sale? ¿Y si quitas el unset final?
// Respuesta: Sale el paso 1 vacío: al confirmar se hizo unset($_SESSION["alta"]) y el
// bloque 3 crea un alta nueva. Sin el unset, al volver a entrar seguirías en el paso 3
// con los datos del alta anterior (y podrías "confirmar" la misma alta otra vez).

//e) Pulsa "Cancelar alta" a mitad. ¿Qué pasa? ¿Qué URL se queda en la barra?
// Respuesta: Se borra el alta y vuelves al paso 1 vacío. En la barra queda alta.php
// (sin ?cancelar=1) gracias al header("Location") + exit: F5 ya no cancela nada.


//PREGUNTAS!!!!!!

//1) ¿Por qué al confirmar ya no hace falta volver a validar todo?
// Respuesta: Porque en la sesión solo se guarda lo que ya pasó la validación, y la
// sesión vive en el servidor: el usuario no la puede modificar. En la Parte 11 los
// datos volvían del navegador en hidden y podían venir cambiados con F12.

//2) ¿Por qué se agrupa todo en $_SESSION["alta"] en vez de $_SESSION["nombre"], $_SESSION["plan"]...?
// Respuesta: Para no chocar con otras cosas de la sesión (otro formulario con "nombre",
// el usuario logueado...) y para poder borrar el alta entera de una vez con
// unset($_SESSION["alta"]). Es como meter todo el alta en una carpeta.

//3) ¿Por qué al terminar se hace unset($_SESSION["alta"]) y no session_destroy()?
// Respuesta: session_destroy borraría TODA la sesión (por ejemplo, el login o la lista de
// entrenos). Solo queremos olvidar este alta, así que solo borramos esa clave.

//4) ¿Por qué guardamos una copia en $altaHecha antes del unset?
// Respuesta: Porque después del unset $_SESSION["alta"] ya no existe y el mensaje final
// no podría mostrar el nombre ni el plan. La copia es una variable normal: dura solo
// esta petición, justo lo que necesitamos para pintar el mensaje.
?>

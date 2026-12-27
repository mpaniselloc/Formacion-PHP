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

      // Vaciamos las variables para que el formulario quede limpio
      // y puedas apuntar el siguiente ejercicio.
      $ejercicio = "";
      $series = "";
      $reps = "";
      $peso = "";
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
    }
  } elseif ($accion === "vaciar") {
    // ===== VACIAR LA LISTA =====
    // La dejamos como un array vacío (no hacemos unset de "entrenos"
    // ni session_destroy: solo queremos vaciar la lista, no cerrar la sesión).
    $_SESSION["entrenos"] = [];
  }
}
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
  </style>
</head>

<body>
  <h1>Mis entrenamientos de hoy</h1>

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

//a) Añade 3 ejercicios. Abre otra pestaña con la misma URL. ¿Está la lista? ¿Y en incógnito?
// Respuesta: En otra pestaña SÍ está: las pestañas del mismo navegador comparten la cookie
// PHPSESSID, así que PHP abre la misma "taquilla" (el mismo archivo sess_...).
// En incógnito NO: es como otro navegador, no tiene la cookie, PHP le da una sesión nueva
// y el if (!isset($_SESSION["entrenos"])) le crea una lista vacía.

//b) Borra el del medio. Con F12 mira los hidden de los botones Borrar. ¿Qué índices tienen?
//   Añade otro: ¿qué índice le toca?
// Respuesta: Quedan 0 y 2 (el 1 ha desaparecido): unset NO renumera.
// La columna # muestra 1 y 3 porque es $i + 1.
// El siguiente que añadas recibe el 3, no el 1: PHP sigue contando desde el índice
// más alto que ha usado. No pasa nada, porque cada botón lleva su índice REAL ($i).
// (Si se quiere renumerar: $_SESSION["entrenos"] = array_values($_SESSION["entrenos"]);)
// Después de "Vaciar lista" sí vuelve a empezar en 0, porque = [] crea un array nuevo.

//c) Con F12 cambia el índice de un botón Borrar a 99 y púlsalo. ¿Qué pasa?
//   ¿Y si quitas el isset antes del unset?
// Respuesta: No pasa nada: isset($_SESSION["entrenos"]["99"]) es false y no se borra nada.
// Sin el isset tampoco rompe (unset de algo que no existe no da error), PERO el isset
// es la forma correcta de decir "solo borro si existe": nunca te fíes de un hidden.
// Además, con el isset controlas el caso y podrías mostrar un mensaje de error.

//d) Añade un ejercicio y pulsa F5. ¿Qué pregunta el navegador? Acepta. ¿Qué pasa con la lista?
// Respuesta: Pregunta "¿Confirmar reenvío del formulario?". Al aceptar, el navegador
// repite el último POST (accion=anadir con los mismos datos) y el ejercicio se añade
// OTRA VEZ: aparece duplicado. Con "Borrar" no se nota tanto (el índice ya no existe),
// pero con "anadir" sí. Es el mismo problema que el ?reiniciar=1 del ejercicio 1.
// Se arregla con PRG (Post -> Redirect -> Get) en la Parte 13.

//e) Abre C:\xampp\tmp\sess_... con el Bloc de notas. ¿Cómo se guarda una lista de arrays?
// Respuesta: Así (con 2 entrenos), en formato serializado de PHP:
// entrenos|a:2:{i:0;a:4:{s:9:"ejercicio";s:10:"sentadilla";s:6:"series";i:4;s:4:"reps";i:10;s:4:"peso";i:60;}i:1;a:4:{...}}
//   a:2   -> un array (a) de 2 elementos
//   i:0   -> clave entera (i) 0
//   a:4   -> dentro, otro array de 4 elementos
//   s:9:"ejercicio" -> string (s) de 9 caracteres
//   i:4   -> entero 4 (por eso guardamos con (int): si no, saldría s:1:"4")
// Es el mismo formato de siempre (nombre|valor), pero con arrays dentro de arrays.


//PREGUNTAS!!!!!!

//1) ¿Por qué hay que comprobar con isset que existe la lista antes de añadir?
//   ¿Y que existe el índice antes de borrar?
// Respuesta: La lista: la primera vez no existe; si hiciéramos $_SESSION["entrenos"] = []
// sin el if, se vaciaría en CADA carga de la página. Con el if solo se crea la primera vez.
// El índice: llega de un hidden que el usuario puede cambiar con F12. Solo borramos si de
// verdad existe en la lista (nunca te fíes de lo que llega del navegador).

//2) ¿Por qué después de borrar, los índices "saltan" un número?
// Respuesta: Porque unset quita ese elemento pero los demás conservan su clave: de [0,1,2]
// borras el 1 y quedan [0,2]. Y al añadir con [] PHP usa "el índice más alto + 1" (3).
// Por eso el botón Borrar usa $i (el índice real) y no la posición que ve el usuario.

//3) ¿Por qué F5 añade el ejercicio otra vez? ¿Cómo crees que se arregla?
// Respuesta: Porque F5 repite la ÚLTIMA petición, y la última fue un POST con accion=anadir.
// Se arregla haciendo que la última petición sea un GET: después de procesar el POST,
// redirigir con header("Location: entrenos.php"); exit; (patrón PRG, Parte 13).
// Así F5 solo recarga la página (GET), sin volver a enviar nada.

//4) ¿Por qué para vaciar usamos $_SESSION["entrenos"] = [] y no session_destroy()?
// Respuesta: session_destroy borra TODA la sesión (si hubiera más cosas: usuario logueado,
// contador de visitas...). Solo queremos vaciar la lista, así que solo tocamos esa clave.

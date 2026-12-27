<?php
// =====================================================================
// alta.php — Alta de socio en 3 pasos + confirmación, TODO en un archivo
// =====================================================================
//
// Cómo funciona (resumen):
//   - $paso      = el paso que se va a MOSTRAR ahora (1, 2, 3 o 4 = hecho).
//   - "paso"     = un hidden en cada formulario que dice de qué paso VIENE el envío.
//   - "accion"   = el botón pulsado: "siguiente", "atras" o "confirmar".
//   - Cada formulario lleva en hidden los datos de TODOS los otros pasos,
//     para que nunca se pierda nada al ir adelante o atrás.
//   - Al confirmar (paso 3) se valida TODO otra vez: los hidden se pueden manipular.

// Las funciones de validación de la Parte 10 (dos ../ porque estamos en una subcarpeta)
require_once "../../10_validar_datos/validaciones.php";

// ---------------------------------------------------------------------
// 1. Variables de TODOS los pasos, vacías (así existen siempre, también en GET)
// ---------------------------------------------------------------------
// Paso 1
$nombre = "";
$email = "";
$edad = "";
// Paso 2
$plan = "";
$meses = "";
$extras = [];          // checkbox extras[] → array

$errores = [];

// Listas blancas
$planes = ["basico", "premium", "total"];
$extrasValidos = ["toalla", "taquilla", "nutricionista"];

// Primera visita (GET): se muestra el paso 1
$paso = 1;

// ---------------------------------------------------------------------
// 2. Funciones que validan un paso entero.
//    Cada una devuelve un array de errores con clave (vacío si todo está bien).
//    Así la validación de cada paso se escribe UNA vez y se usa en dos sitios:
//    al avanzar desde ese paso y al confirmar en el paso 3.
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

  // Los extras son OPCIONALES: no marcar ninguno es correcto.
  // validarVarias da error si el array está vacío, así que solo la usamos si ha marcado alguno.
  // El máximo es count($extrasValidos): puede marcar todos, pero ninguno inventado.
  if (!empty($extras)) {
    $error = validarVarias($extras, $extrasValidos, count($extrasValidos), "extras");
    if ($error !== null) {
      $errores["extras"] = $error;
    }
  }

  return $errores;
}

// ---------------------------------------------------------------------
// 3. Si se ha enviado algún formulario: recoger, validar y decidir el paso
// ---------------------------------------------------------------------
if ($_SERVER["REQUEST_METHOD"] === "POST") {

  // ¿De qué paso viene el formulario? ¿Qué botón se ha pulsado?
  $pasoEnviado = $_POST["paso"] ?? "1";
  $accion = $_POST["accion"] ?? "siguiente";

  // Recogemos TODOS los campos de TODOS los pasos.
  // En cada envío llegan los campos visibles del paso + los hidden de los demás.
  $nombre = trim($_POST["nombre"] ?? "");
  $email = trim($_POST["email"] ?? "");
  $edad = trim($_POST["edad"] ?? "");
  $plan = trim($_POST["plan"] ?? "");
  $meses = trim($_POST["meses"] ?? "");
  $extras = $_POST["extras"] ?? [];
  if (!is_array($extras)) {      // por si lo manipulan y llega como texto
    $extras = [];
  }

  if ($pasoEnviado === "1") {
    // Viene del paso 1 (solo tiene "Siguiente"): validamos el paso 1
    $errores = validarPaso1($nombre, $email, $edad);
    $paso = empty($errores) ? 2 : 1;          // bien → paso 2; mal → se queda en el 1

  } elseif ($pasoEnviado === "2") {
    if ($accion === "atras") {
      $paso = 1;                              // Atrás: volver SIN validar
    } else {
      $errores = validarPaso2($plan, $meses, $extras, $planes, $extrasValidos);
      $paso = empty($errores) ? 3 : 2;
    }

  } elseif ($pasoEnviado === "3") {
    if ($accion === "atras") {
      $paso = 2;
    } else {
      // Confirmar: validamos TODO otra vez (los hidden pueden venir manipulados)
      $erroresPaso1 = validarPaso1($nombre, $email, $edad);
      $erroresPaso2 = validarPaso2($plan, $meses, $extras, $planes, $extrasValidos);
      $errores = array_merge($erroresPaso1, $erroresPaso2);   // junta los dos arrays de errores

      // Si algo falla, llevamos al usuario al paso donde está el error, con el mensaje al lado del campo
      if (!empty($erroresPaso1)) {
        $paso = 1;
      } elseif (!empty($erroresPaso2)) {
        $paso = 2;
      } else {
        $paso = 4;                            // ¡todo correcto! → alta hecha
      }
    }
  }
  // Si "paso" llega con un valor raro (manipulado), ningún if coincide y $paso se queda en 1.
}

?>
<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Alta de socio</title>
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

  <!-- Indicador de paso (solo en los pasos 1 a 3) -->
  <?php if ($paso <= 3) : ?>
    <p><strong>Paso <?= $paso ?> de 3</strong></p>
  <?php endif; ?>

  <!-- Aviso general, solo si hay errores -->
  <?php if (!empty($errores)) : ?>
    <p class="error">Revisa los campos marcados en rojo</p>
  <?php endif; ?>


  <?php if ($paso === 1) : ?>
    <!-- ============================ PASO 1 ============================ -->
    <form action="" method="post">
      <!-- De qué paso viene este formulario -->
      <input type="hidden" name="paso" value="1">

      <!-- Los datos del PASO 2 viajan ocultos: si el usuario ha vuelto atrás, no se pierden -->
      <input type="hidden" name="plan" value="<?= htmlspecialchars($plan) ?>">
      <input type="hidden" name="meses" value="<?= htmlspecialchars($meses) ?>">
      <?php foreach ($extras as $x) : ?>
        <input type="hidden" name="extras[]" value="<?= htmlspecialchars($x) ?>">
      <?php endforeach; ?>

      <!-- Campos visibles del paso 1 (sticky + error al lado) -->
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
    <form action="" method="post">
      <input type="hidden" name="paso" value="2">

      <!-- Los datos del PASO 1 viajan ocultos -->
      <input type="hidden" name="nombre" value="<?= htmlspecialchars($nombre) ?>">
      <input type="hidden" name="email" value="<?= htmlspecialchars($email) ?>">
      <input type="hidden" name="edad" value="<?= htmlspecialchars($edad) ?>">

      <!-- Plan: radio (una opción). Sticky con checked si coincide con $plan -->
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

      <!-- Extras: checkbox (varias, opcional). Sticky con in_array -->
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

      <!--
        "Siguiente" va PRIMERO a propósito: si el usuario pulsa Enter en un campo,
        el navegador "pulsa" el primer botón del formulario. Así Enter avanza, no retrocede.
        formnovalidate en Atrás: el navegador no comprueba los campos (type="number"...) al volver.
      -->
      <p>
        <button type="submit" name="accion" value="siguiente">Siguiente →</button>
        <button type="submit" name="accion" value="atras" formnovalidate>← Atrás</button>
      </p>
    </form>


  <?php elseif ($paso === 3) : ?>
    <!-- ============================ PASO 3: RESUMEN ============================ -->
    <ul>
      <li>Nombre: <?= htmlspecialchars($nombre) ?></li>
      <li>Email: <?= htmlspecialchars($email) ?></li>
      <li>Edad: <?= htmlspecialchars($edad) ?> años</li>
      <li>Plan: <?= htmlspecialchars(ucfirst($plan)) ?></li>
      <li>Meses: <?= htmlspecialchars($meses) ?></li>
      <li>Extras: <?= empty($extras) ? "sin extras" : htmlspecialchars(implode(", ", $extras)) ?></li>
    </ul>

    <form action="" method="post">
      <input type="hidden" name="paso" value="3">

      <!-- En el resumen no hay campos visibles: TODO viaja oculto -->
      <input type="hidden" name="nombre" value="<?= htmlspecialchars($nombre) ?>">
      <input type="hidden" name="email" value="<?= htmlspecialchars($email) ?>">
      <input type="hidden" name="edad" value="<?= htmlspecialchars($edad) ?>">
      <input type="hidden" name="plan" value="<?= htmlspecialchars($plan) ?>">
      <input type="hidden" name="meses" value="<?= htmlspecialchars($meses) ?>">
      <?php foreach ($extras as $x) : ?>
        <input type="hidden" name="extras[]" value="<?= htmlspecialchars($x) ?>">
      <?php endforeach; ?>

      <p>
        <button type="submit" name="accion" value="confirmar">Confirmar alta</button>
        <button type="submit" name="accion" value="atras">← Atrás</button>
      </p>
    </form>


  <?php else : ?>
    <!-- ============================ PASO 4: HECHO ============================ -->
    <p>
      ¡Alta completada! Bienvenido/a, <?= htmlspecialchars($nombre) ?>.
      Plan <?= htmlspecialchars(ucfirst($plan)) ?> durante <?= htmlspecialchars($meses) ?> meses.
    </p>
    <!-- Enlace normal = petición GET = $paso vuelve a 1 con todo vacío -->
    <a href="alta.php">Nueva alta</a>

  <?php endif; ?>

</body>

</html>

<?php

//EXPERIMENTOS!!!!!!

//a) Paso 1 → paso 2 (plan, extras) → Atrás → cambia la edad → Siguiente. ¿Sigue el plan elegido?
//   Y si quitas del formulario del paso 1 los hidden del paso 2?
// Respuesta: sí, el plan, los meses y los extras siguen marcados en el paso 2. Al pulsar Atrás,
// el formulario del paso 1 se pinta con plan, meses y extras en hidden; al avanzar otra vez, viajan
// junto con nombre, email y edad, y el paso 2 los marca con checked / value (sticky).
// Sin esos hidden, al volver al paso 2 el plan sale sin marcar y los meses vacíos: se han perdido.
// El formulario del paso 1 no los llevaba, así que no se enviaron (HTTP no tiene memoria).

//b) En el paso 2 escribe 20 meses y pulsa Atrás. ¿Te deja volver? ¿Y con 2.5? ¿Y sin formnovalidate?
// Respuesta: con 20 sí te deja volver: Atrás cambia $paso a 1 SIN validar el paso 2 (y el input no
// tiene min/max, así que el navegador tampoco lo para). Los 20 meses viajan en el hidden y,
// cuando vuelvas a pulsar Siguiente en el paso 2, entonces sí saldrá el error.
// Con 2.5 también deja volver, gracias a formnovalidate: el navegador no comprueba los campos
// al pulsar ese botón. Sin formnovalidate, el navegador bloquea el envío ("introduce un valor válido",
// porque un number solo admite enteros por defecto) y no te deja ni volver atrás.
// Atrás no valida porque el usuario quiere ir a corregir otra cosa, no terminar este paso.

//c) En el resumen cambia con F12 el hidden de la edad a 5 y pulsa Confirmar. ¿Adónde te lleva?
// Respuesta: al paso 1, con "El campo edad debe ser un número entre 16 y 80" al lado de la edad
// y el resto de datos conservados. Al confirmar se valida TODO otra vez (validarPaso1 + validarPaso2):
// como falla el paso 1, $paso = 1. No se da el alta con un dato que nadie ha validado.

//d) Estando en el paso 1, cambia con F12 el hidden "paso" a 3 y envía. ¿Qué ocurre? ¿Es un problema?
// Respuesta: PHP cree que viene del resumen y, como el botón pulsado no es "atras", hace lo de
// Confirmar: valida todo. El paso 1 está bien, pero el plan y los meses están vacíos, así que te
// lleva al paso 2 con "Debes escoger una opcion en el campo plan" y "El campo meses es obligatorio".
// No es un problema: saltarse pasos no sirve de nada porque al confirmar se valida todo.
// Por eso es tan importante esa validación final: el número de paso también se puede manipular.
// (Si "paso" llegara con un valor raro, como 9, ningún if coincide y se muestra el paso 1.)

//e) En el paso 2 pulsa Enter dentro del campo meses. ¿Qué botón se pulsa? ¿Y si Atrás va primero?
// Respuesta: se "pulsa" Siguiente, porque el navegador usa el PRIMER botón de envío del formulario
// cuando pulsas Enter (y llega accion=siguiente). Si pones Atrás primero, Enter te haría retroceder
// al paso 1, algo que el usuario no espera. Por eso Siguiente está antes en el HTML.

//PREGUNTAS!!!!!!

//1) ¿Por qué el formulario del paso 1 tiene que llevar los datos del paso 2 en hidden?
// Respuesta: por el botón Atrás. Si el usuario ya rellenó el paso 2 y vuelve al 1, cuando pulse
// Siguiente solo viaja lo que hay dentro del formulario del paso 1. Si plan, meses y extras no van
// ahí en hidden, se pierden y tendría que rellenar el paso 2 otra vez. Regla: cada formulario lleva
// los datos de TODOS los otros pasos, no solo de los anteriores.

//2) ¿Por qué el botón Atrás no valida?
// Respuesta: porque el usuario quiere volver a corregir algo de antes, no terminar este paso.
// No tiene sentido decirle "los meses están mal" cuando lo que quiere es cambiar la edad.
// Los datos de este paso viajan igualmente (en hidden) y se validarán cuando vuelva a avanzar,
// y otra vez al confirmar.

//3) ¿Qué diferencia hay entre $paso y $_POST["paso"]?
// Respuesta: $_POST["paso"] (guardado en $pasoEnviado) es el paso del que VIENE el formulario
// que acaba de llegar: lo dice el hidden de ese formulario. $paso es el paso que se va a MOSTRAR
// ahora; lo decide PHP según ese valor, el botón pulsado y si hay errores. Por ejemplo: viene del 2
// ($_POST["paso"] = "2"), todo bien → $paso = 3; con errores → $paso = 2; Atrás → $paso = 1.

//4) ¿Qué problemas de este sistema resolverían las sesiones?
// Respuesta: ahora todos los datos viajan arriba y abajo en hidden: se ven y se cambian con F12
// (hay que revalidar todo), cada formulario tiene que repetir la lista de hidden (fácil equivocarse
// y perder datos), y si el usuario recarga desde la barra de direcciones o cierra la pestaña,
// lo pierde todo. Con sesiones ($_SESSION, Parte 12) los datos se guardan en el SERVIDOR:
// cada formulario solo envía los campos de su paso, el usuario no puede tocar lo ya validado,
// y los datos siguen ahí aunque cambie de página.

?>

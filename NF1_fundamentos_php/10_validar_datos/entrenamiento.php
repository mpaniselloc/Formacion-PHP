<?php

require_once "validaciones.php";


//Inicializamos las variables

$nombre = "";
$email = "";
$edad = "";
$entrenador = "";
$dias = [];

$errores = [];

//Inicializamos las arrays con los entrenadores y los dias validos

$entrenadores = ["laura", "sergio", "nuria"];
$diasValidos = ["lunes", "martes", "miercoles", "jueves", "viernes"];

// Recogemos los datos del formulario

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  //Recoleccion de datos
  $nombre = trim($_POST["nombre"] ?? "");
  $email = trim($_POST["email"] ?? "");
  $edad = trim($_POST["edad"] ?? "");
  $entrenador = trim($_POST["entrenador"] ?? "");
  $dias = ($_POST["dias"] ?? []);
  if (!is_array($dias)) {
    $dias = [];
  }

  //Validamos los datos

  //Validar el nombre
  $error = validarTexto($nombre, 2, 40, "nombre");
  if ($error !== null) {
    $errores["nombre"] = $error;
  }

  //validar el email
  $error = validarEmail($email);
  if ($error !== null) {
    $errores["email"] = $error;
  }

  //Validar la edad
  $error = validarEnteroRango($edad, 16, 80, "edad");
  if ($error !== null) {
    $errores["edad"] = $error;
  }

  //Validar el entrenador
  $error = validarOpcion($entrenador, $entrenadores, "entrenador");
  if ($error !== null) {
    $errores["entrenador"] = $error;
  }

  //Validar los dias
  $error = validarVarias($dias, $diasValidos, 3, "dias");
  if ($error !== null) {
    $errores["dias"] = $error;
  }
}


?>


<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Reserva entrenador</title>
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
  <h1>Reserva de entrenador Personal</h1>

  <?php if ($_SERVER["REQUEST_METHOD"] === "POST" && empty($errores)) : ?>

    <!-- Todo correcto: confirmación (sin formulario) -->
    <p>
      Reserva confirmada:
      <?= htmlspecialchars($nombre) ?> (<?= htmlspecialchars($edad) ?> años),
      <?= htmlspecialchars($email) ?> —
      entrenador/a <?= htmlspecialchars(ucfirst($entrenador)) ?>
      los días <?= htmlspecialchars(implode(", ", $dias)) ?>
    </p>
    <a href="entrenamiento.php">Hacer otra reserva</a>

  <?php else : ?>

    <!-- Mostramos el mensaje -->

    <?php if (!empty($errores)) : ?>
      <p class="error"> Revisa los campos en rojo </p>
    <?php endif; ?>

    <form action="" method="post">
      <p>
        <label for="nombre">Nombre</label>
        <input type="text" id="nombre" name="nombre" value="<?= htmlspecialchars($nombre) ?>" class="<?= isset($errores["nombre"]) ? "campo-error" : "" ?>">
        <span class="error"><?= htmlspecialchars($errores["nombre"] ?? "") ?></span>
      </p>

      <p>
        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="<?= htmlspecialchars($email) ?>" class="<?= isset($errores["email"]) ? "campo-error" : "" ?>">
        <span class="error"><?= htmlspecialchars($errores["email"] ?? "") ?></span>
      </p>

      <p>
        <label for="edad">Edad</label>
        <input type="number" id="edad" name="edad" value="<?= htmlspecialchars($edad) ?>" class="<?= isset($errores["edad"]) ? "campo-error" : "" ?>">
        <span class="error"><?= htmlspecialchars($errores["edad"] ?? "") ?></span>
      </p>

      <fieldset>
        <legend>Entrenadores</legend>
        <?php foreach ($entrenadores as $ent) : ?>
          <input type="radio" id="<?= $ent ?>" name="entrenador" value="<?= htmlspecialchars($ent) ?>" <?= $ent === $entrenador ? "checked" : "" ?>>
          <label for="<?= htmlspecialchars($ent) ?>"><?= htmlspecialchars($ent) ?></label>
        <?php endforeach; ?>
        <span class="error"><?= htmlspecialchars($errores["entrenador"] ?? "") ?></span>
      </fieldset>

      <fieldset>
        <legend>Dias</legend>
        <?php foreach ($diasValidos as $dia) : ?>
          <input type="checkbox" id="<?= $dia ?>" name="dias[]" value="<?= htmlspecialchars($dia) ?>" <?= in_array($dia, $dias, true) ? "checked" : "" ?>>
          <label for="<?= htmlspecialchars($dia) ?>"><?= htmlspecialchars($dia) ?></label>
        <?php endforeach; ?>
        <span class="error"><?= htmlspecialchars($errores["dias"] ?? "") ?></span>
      </fieldset>

      <p>
        <input type="submit" value="Reservar">
      </p>

    </form>
  <?php endif; ?>


</body>

</html>
<?php

//EXPERIMENTOS!!!!!!

//a) No marques ningún día. Después marca 4. ¿Qué error sale en cada caso?
// Respuesta: sin ningún día sale "Debes elegir al menos una opcion en el campo dias" (empty($valores)).
// Con 4 días sale "Puedes elegir como maximo 3 opciones en el campo dias" (count($valores) > $max).
// En los dos casos sale también el aviso "Revisa los campos en rojo" arriba, y el resto de campos
// conservan lo escrito (sticky).

//b) Con F12, cambia el value de un checkbox a domingo, márcalo y envía.
// Respuesta: sale "Hay una opcion no valida en el campo dias". El foreach de validarVarias recorre
// lo que ha enviado el usuario y "domingo" no está en $diasValidos: in_array(..., true) da false.
// Igual que con el select de boxeo: el HTML no limita nada, la lista blanca de PHP sí.

//c) Comenta el require_once y recarga sin enviar. Después envía. Luego prueba con include.
// Respuesta: sin enviar (GET) NO pasa nada: la página sale bien, porque las funciones solo se
// llaman dentro del if (POST) y en GET PHP se salta ese bloque.
// Al enviar (POST): "Fatal error: Uncaught Error: Call to undefined function validarTexto()".
// Es lo mismo que pasó con validarEntero: el error solo salta cuando se ejecuta esa línea.
// Con include "validaciones.php" funciona igual que con require_once, porque el archivo existe.
// La diferencia se ve si el archivo NO existe (por ejemplo, mal escrito: "validacion.php"):
//  - require_once: "Fatal error: Failed opening required 'validacion.php'" y la página se para
//    al momento, ni siquiera se ve el formulario.
//  - include: solo un "Warning: include(validacion.php): Failed to open stream" y la página sigue:
//    se ve el formulario, pero al enviar da el Fatal error de "undefined function".
// Para funciones que la página necesita, mejor require_once: si falta el archivo, falla en seguida
// y con un mensaje claro, en vez de fallar más tarde y más lejos.

//d) Escribe require_once "validaciones.php" dos veces. ¿Y si fueran require?
// Respuesta: con require_once dos veces no pasa nada: la segunda vez ve que ya está cargado y no
// lo vuelve a cargar. Todo funciona.
// Con require dos veces: "Fatal error: Cannot redeclare validarTexto()". El archivo se carga
// dos veces, intenta crear las mismas funciones otra vez, y en PHP no puede haber dos funciones
// con el mismo nombre. Por eso un archivo de funciones se carga con require_once.

//e) Quita el ?? "" de uno de los errores y envía con ese campo bien.
// Respuesta: sale "Warning: Undefined array key "nombre"" al lado del campo. Si el nombre está
// bien, la clave "nombre" no existe en $errores, y leer una clave que no existe da Warning.
// También sale en la primera visita (GET), porque $errores está vacío.
// Con ?? "" se imprime vacío y no hay aviso (el mismo truco que con $_POST).

//PREGUNTAS!!!!!!

//1) ¿Qué ventaja tiene $errores["edad"] frente a $errores[]?
// Respuesta: con $errores[] PHP pone la clave sola (0, 1, 2...) y no sabes de qué campo es cada error:
// solo puedes mostrarlos todos juntos en una lista. Con $errores["edad"] la clave es el campo,
// así que puedes preguntar por el error de un campo concreto: mostrarlo a su lado
// ($errores["edad"] ?? "") o marcarlo en rojo (isset($errores["edad"])).
// Además cada campo tiene como mucho un error, y empty($errores) y el foreach siguen funcionando igual.

//2) ¿Por qué la función devuelve null cuando no hay error, y no "" o true?
// Respuesta: porque null significa "no hay nada", y la función devuelve un texto (el error) o nada.
// Por eso el tipo es ?string: string o null. Con true no se podría poner ?string (true no es un
// texto) y mezclaría tipos. Con "" funcionaría, pero "" es un texto vacío, no la ausencia de error,
// y se confunde fácilmente. Con null la comprobación es clara y estricta: $error !== null.

//3) ¿Por qué con un checkbox x[] se usa ?? [] y no ?? ""? ¿Y por qué aquí sí se puede usar empty?
// Respuesta: porque un checkbox x[] llega como array (["lunes", "jueves"]), y si no marcan ninguno
// no llega nada. Con ?? [] la variable es siempre un array, que es lo que espera validarVarias
// (array $valores) y lo que necesitan in_array y count. Con ?? "" sería un texto y validarVarias
// daría TypeError (por eso también comprobamos is_array, por si lo manipulan).
// empty aquí sí es seguro porque el problema de empty era con el texto "0" (lo da por vacío).
// Con un array, empty solo es true si es [] (no hay ninguno marcado), que es justo lo que queremos.

?>

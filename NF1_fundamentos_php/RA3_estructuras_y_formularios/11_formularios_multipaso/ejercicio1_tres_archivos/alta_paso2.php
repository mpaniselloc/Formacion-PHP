<?php
//inlcuimos las validaciones

require_once "../../10_validar_datos/validaciones.php";

//Creamos una array para guardar los errores

$errores = [];

//Creamos un array con una lista de planes

$planes = ["basico", "premium", "total"];

// Recogemos y validamos los datos del paso 1 (nombre y email).
// El código está en validar_paso1.php para no repetirlo en alta_paso3.php.
// Va DESPUÉS de las funciones y de $errores = [], porque las usa.
require "validar_paso1.php";

?>
<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Alta de socio. Paso 2</title>
  <style>
    .error {
      color: red;
    }
  </style>
</head>

<body>
  <h1>Alta de socio. Paso 2</h1>

  <?php if (!empty($errores)) : ?>

    <ul class="error">
      <?php foreach ($errores as $error) : ?>
        <li><?= htmlspecialchars($error) ?></li>
      <?php endforeach ?>
    </ul>
    <a href="alta_paso1.php">Volver al paso 1</a>

  <?php else : ?>

    <p> Paso 2 de 3: Elige tu plan</p>

    <form action="alta_paso3.php" method="post">
      <input type="hidden" name="nombre" value="<?= htmlspecialchars($nombre) ?>">
      <input type="hidden" name="email" value="<?= htmlspecialchars($email) ?>">

      <!-- Los datos del paso 1 viajan en los hidden de arriba; el plan es el campo nuevo -->
      <label for="plan">Plan</label>
      <select name="plan" id="plan">
        <option value="">-- Elige un plan --</option>
        <?php foreach ($planes as $p) : ?>
          <option value="<?= htmlspecialchars($p) ?>"><?= ucfirst(htmlspecialchars($p)) ?></option>
        <?php endforeach ?>

      </select>
      <p>
        <button type="submit">Siguiente</button>
      </p>
    </form>

  <?php endif ?>
</body>

</html>
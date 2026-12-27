<?php
// [SERVIDOR] confirmar_socio.php
// Recibe por POST los datos de nuevo_socio.php, los valida con validarSocio()
// y responde con una de dos páginas:
//   - con errores: la lista de errores y un botón para volver a corregir;
//   - sin errores: los datos en campos de solo lectura con Confirmar / Cancelar.
require_once "funciones.php";

$titulo = "Confirmar socio";

// Datos que llegan de nuevo_socio.php (la contraseña sin trim)
$nombre = trim($_POST["nombre"] ?? "");
$edad = trim($_POST["edad"] ?? "");
$nick = trim($_POST["nick"] ?? "");
$password = $_POST["password"] ?? "";

// Array de errores: vacío si todo está bien
$errores = validarSocio($nombre, $edad, $nick, $password);

// Solo si la edad es válida tiene sentido calcular joven/senior
$tipo = empty($errores) ? tipoEdad((int) $edad) : "";

include "cabecera.php";
?>

<main>
  <h1>Confirmar socio</h1>

  <?php if (!empty($errores)) : ?>
    <!-- Caso A: hay errores → los mostramos y volvemos al alta con lo escrito -->
    <ul class="error">
      <?php foreach ($errores as $error) : ?>
        <li><?= $error ?></li>
      <?php endforeach; ?>
    </ul>

    <form action="nuevo_socio.php" method="post">
      <!-- hidden: los datos viajan de vuelta sin que el usuario los vea -->
      <input type="hidden" name="nombre" value="<?= htmlspecialchars($nombre) ?>">
      <input type="hidden" name="edad" value="<?= htmlspecialchars($edad) ?>">
      <input type="hidden" name="nick" value="<?= htmlspecialchars($nick) ?>">
      <input type="hidden" name="password" value="<?= htmlspecialchars($password) ?>">
      <button type="submit">Volver y corregir</button>
    </form>

  <?php else : ?>
    <!-- Caso B: todo bien → datos en campos readonly (se ven, no se editan y SÍ se envían) -->
    <form action="crear_socio.php" method="post">
      <div class="fila">
        <label for="nombre">Nombre</label>
        <input type="text" id="nombre" name="nombre" readonly value="<?= htmlspecialchars($nombre) ?>">
      </div>
      <div class="fila">
        <label for="edad">Edad <?= $tipo !== "" ? "($tipo)" : "" ?></label>
        <input type="text" id="edad" name="edad" readonly value="<?= htmlspecialchars($edad) ?>">
      </div>
      <div class="fila">
        <label for="nick">Nick</label>
        <input type="text" id="nick" name="nick" readonly value="<?= htmlspecialchars($nick) ?>">
      </div>
      <div class="fila">
        <label for="password">Contraseña</label>
        <input type="password" id="password" name="password" readonly value="<?= htmlspecialchars($password) ?>">
      </div>
      <div class="botones">
        <!-- Confirmar → envía a crear_socio.php (el action del form) -->
        <button type="submit">Confirmar</button>
        <!-- Cancelar → formaction: este botón envía los mismos datos a nuevo_socio.php -->
        <button type="submit" formaction="nuevo_socio.php">Cancelar</button>
      </div>
    </form>
  <?php endif; ?>
</main>
</body>

</html>
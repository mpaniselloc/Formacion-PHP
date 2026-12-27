<?php
// [SERVIDOR] crear_socio.php
// Recibe por POST los datos de confirmar_socio.php (al pulsar Confirmar).
// Vuelve a validarlos (los campos readonly se pueden cambiar con F12, así que
// el servidor no se fía) y responde con el mensaje de alta o con un error.
// Todavía no hay base de datos: el socio no se guarda en ningún sitio (NF3).
require_once "funciones.php";

$titulo = "Socio creado";

// Datos que llegan de confirmar_socio.php (la contraseña sin trim)
$nombre = trim($_POST["nombre"] ?? "");
$edad = trim($_POST["edad"] ?? "");
$nick = trim($_POST["nick"] ?? "");
$password = $_POST["password"] ?? "";

// Segunda validación: la misma función que en confirmar_socio.php
$errores = validarSocio($nombre, $edad, $nick, $password);

// "joven", "senior" o "" (solo si los datos son válidos)
$tipo = empty($errores) ? tipoEdad((int) $edad) : "";

include "cabecera.php";
?>

<main>
  <h1>Alta de socio</h1>

  <?php if (!empty($errores)) : ?>
    <!-- Alguien ha manipulado los datos (o ha entrado aquí directamente) -->
    <p class="error">Los datos no son válidos. Vuelve a rellenar el formulario.</p>
    <a href="nuevo_socio.php" class="enlace">Ir al alta de socio</a>

  <?php else : ?>
    <p class="ok">El socio <?= htmlspecialchars($nick) ?> se ha dado de alta correctamente</p>
    <p>Nombre: <?= htmlspecialchars($nombre) ?></p>
    <p>
      Edad: <?= (int) $edad ?>
      <?php if ($tipo === "joven") : ?>
        <img src="img/joven.svg" alt="joven" class="icono">
      <?php endif; ?>
    </p>
    <!-- La contraseña no se muestra nunca -->
  <?php endif; ?>

  <a href="index.php" class="enlace">Volver al inicio</a>
</main>
</body>

</html>

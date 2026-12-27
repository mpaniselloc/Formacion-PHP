<?php
// [SERVIDOR] acceso.php — formulario de ACCESO (pública)
// El navegador la pide por GET, a veces con un aviso en la URL:
//   ?error=1    → viene de validar.php (usuario o contraseña incorrectos)
//   ?caducada=1 → viene de comprobarSesion() (pasaron los 30 minutos)
//   ?salir=1    → viene de cerrar_sesion.php
// El servidor elige el aviso según el parámetro y responde con el formulario.
// El formulario NO se envía a sí mismo: lo envía por POST a validar.php.
// No incluye funciones.php: aquí no hace falta la sesión.

$titulo = "Acceso";

// Aviso que se muestra encima del formulario ("" = ninguno)
$aviso = "";

if (isset($_GET["caducada"])) {
  $aviso = "Tu sesión ha caducado. Debes iniciar sesión de nuevo";
} elseif (isset($_GET["error"])) {
  $aviso = "Usuario o contraseña incorrectos.";
} elseif (isset($_GET["salir"])) {
  $aviso = "Has cerrado sesion";
} else {
  $aviso = "";
}

include "cabecera.php";
?>

<main>

  <h1>ACCESO</h1>

  <?php if ($aviso !== "") : ?>
    <p class="error"><?= $aviso ?></p>
  <?php endif; ?>

  <form action="validar.php" method="post">
    <div class="fila">
      <label for="usuario"> Usuario </label>
      <input type="text" id="usuario" name="usuario" required>
    </div>

    <div class="fila">
      <label for="password">Contraseña</label>
      <input type="password" id="password" name="password" required>
    </div>

    <div class="botones">
      <button type="submit">Entrar</button>
    </div>


    <a href="nuevo_socio.php" class="enlace">Nuevo Socio</a>


  </form>

</main>

</body>

</html>
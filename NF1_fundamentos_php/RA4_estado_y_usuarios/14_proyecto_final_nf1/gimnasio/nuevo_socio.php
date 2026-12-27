<?php
// [SERVIDOR] nuevo_socio.php — formulario de alta de socio (pública)
// El navegador la pide:
//   - por GET, desde el enlace "Nuevo socio" de acceso.php → campos vacíos;
//   - por POST, desde Cancelar o "Volver y corregir" de confirmar_socio.php
//     → campos rellenos con lo que había escrito (sticky).
// El servidor no valida nada aquí: solo pinta el formulario, que se envía
// por POST a confirmar_socio.php. Cancelar es un enlace a acceso.php.
$titulo = "Alta de Socio";

// Sticky: cuando el usuario pulse "Cancelar" en confirmar_socio.php,
// volverá aquí con sus datos por POST. La primera vez no hay nada → "".

$nombre = $_POST["nombre"] ?? "";
$edad = $_POST["edad"] ?? "";
$nick = $_POST["nick"] ?? "";
$password = $_POST["password"] ?? "";

include "cabecera.php";

?>

<main>
  <h1>Alta Socio</h1>

  <form action="confirmar_socio.php" method="post">
    <div class="fila">
      <label for="nombre">Nombre</label>
      <input type="text" id="nombre" name="nombre" required value="<?= htmlspecialchars($nombre) ?>">
    </div>
    <div class="fila">
      <label for="edad">Edad</label>
      <input type="number" id="edad" name="edad" required value="<?= htmlspecialchars($edad) ?>">
    </div>
    <div class="fila">
      <label for="nick">Nick</label>
      <input type="text" id="nick" name="nick" maxlength="8" required value="<?= htmlspecialchars($nick) ?>">
    </div>
    <div class="fila">
      <label for="password">Password</label>
      <input type="password" id="password" name="password" maxlength="5" required value="<?= htmlspecialchars($password) ?>">
    </div>
    <div class="botones">
      <button type="submit">Aceptar</button>
      <a href="acceso.php" class="boton"> Cancelar</a>
    </div>

  </form>
</main>
</body>

</html>
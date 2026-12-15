<?php
// [VISTA] login.php — formulario de acceso.
// Recibe del controlador (método inicio()):
//   $titulo → el título de la pestaña ("Acceso")
//   $aviso  → el mensaje a mostrar ("" = ninguno; o error de login, o sesión caducada)
include __DIR__ . "/cabecera.php";   // la cabecera común (abre <html> y <body>)
?>

<main>
  <h1>Acceso socios</h1>

  <?php if ($aviso !== "") : /* solo si el controlador ha puesto un aviso */ ?>
    <p class="error"><?= $aviso ?></p> <?php /* en rojo (clase error del CSS) */ ?>
  <?php endif; ?>

  <?php /* Se envía al ROUTER con la acción validar → controlador->validar(). POST: la contraseña no va en la URL */ ?>
  <form action="index.php?accion=validar" method="post">

    <div class="fila"> <?php /* fila: etiqueta a la izquierda, campo a la derecha (CSS) */ ?>
      <label for="usuario">Usuario</label> <?php /* el for="usuario" la une al input con id="usuario" */ ?>
      <input type="text" id="usuario" name="usuario" required autofocus> <?php /* name="usuario" → $_POST["usuario"] */ ?>
    </div>

    <div class="fila">
      <label for="password">Contraseña</label>
      <input type="password" id="password" name="password" required> <?php /* type="password": se ve con puntos; name → $_POST["password"] */ ?>
    </div>

    <div class="botones">
      <button type="submit">Entrar</button> <?php /* envía el formulario */ ?>
    </div>

  </form>
</main>

</body> <?php /* la cabecera abrió <html> y <body>: aquí se cierran */ ?>
</html>

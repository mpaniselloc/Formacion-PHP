<?php
// [SERVIDOR] ----------------------------------------------------------
// zona_socio.php: página privada.
// Primero se comprueba la sesión (¿hay login? ¿ha caducado?). Si algo
// falla, comprobarSesion() redirige y hace exit: nada de lo de abajo se ejecuta.
// Si todo va bien, se responde con el HTML de bienvenida.
require_once "funciones_sesion.php";
comprobarSesion();
?>
<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <title>Zona de socio</title>
</head>

<body>
  <h1>¡Hola, <?= htmlspecialchars($_SESSION["nombre"]) ?>!</h1>

  <?php /* [SERVIDOR] date("H:i", $segundos) convierte los segundos guardados
           en el login en una hora legible. Comentario PHP: no llega al navegador. */ ?>
  <p>
    Usuario: <?= htmlspecialchars($_SESSION["usuario"]) ?> |
    Hora de inicio: <?= date("H:i", $_SESSION["inicio"]) ?>
  </p>
  <p>Tu sesión caduca en <?= minutosRestantes() ?> minutos.</p>

  <p><a href="logout.php">Cerrar sesión</a></p>
</body>

</html>

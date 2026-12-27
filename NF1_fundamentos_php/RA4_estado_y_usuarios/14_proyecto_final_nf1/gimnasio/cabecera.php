<?php
// [SERVIDOR] cabecera.php — cabecera común de FitZone
// No es una página: el navegador nunca la pide directamente. Las demás
// páginas la añaden con include "cabecera.php", y el servidor "pega" su
// contenido en ese punto antes de enviar la respuesta.
// Al estar pegada, usa las variables de la página que la incluye:
//   - $titulo → se define ANTES del include (si no, Warning: undefined variable);
//   - $_SESSION → solo existe si la página hizo session_start (funciones.php).
// Abre <html>, <head> y <body>; cada página cierra </main></body></html>.
?>
<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>FitZone <?= htmlspecialchars($titulo) ?></title>
  <link rel="stylesheet" href="css/estilos.css">
</head>

<body>
  <header class="cabecera">
    <div>
      <div class="logo">Fit<span>Zone</span></div>
      <div class="lema"> Tu gimnasio en línea</div>
    </div>

    <div class="info-usuario">
      <?php if (isset($_SESSION["usuario"])) : ?>
        usuario: <?= htmlspecialchars($_SESSION["usuario"]) ?> |
        hora de inicio: <?= date("H:i", $_SESSION["fecha"]) ?><br>
        <a href="cerrar_sesion.php">Cerrar sesión</a>
      <?php endif; ?>

    </div>

  </header>
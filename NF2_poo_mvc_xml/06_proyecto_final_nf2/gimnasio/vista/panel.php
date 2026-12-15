<?php
// [VISTA] panel.php — panel de gestión del administrador (ERP FitZone).
// La carga el controlador (método inicio()) cuando el usuario de la sesión es "admin".
// Recibe del controlador: $titulo ("ERP FitZone"), que usa la cabecera.
// No necesita datos del modelo: son 3 enlaces fijos.
include __DIR__ . "/cabecera.php";   // la cabecera común (abre <html> y <body>)
?>

<main class="ancho"> <?php /* "ancho": el <main> más ancho que el del login (CSS) */ ?>
  <h1>ERP FitZone</h1>

  <?php /* Los enlaces NO son funcionales (href="#" no va a ninguna parte): se completarán en NF3 */ ?>
  <nav class="panel"> <?php /* "panel": las 3 tarjetas en fila sobre fondo oscuro (CSS) */ ?>

    <a href="#"> <?php /* cada tarjeta es un enlace entero: icono + texto */ ?>
      <span class="icono-panel">👥</span> <?php /* el icono, grande y encima del texto (CSS) */ ?>
      Gestión de Socios
    </a>

    <a href="#">
      <span class="icono-panel">📦</span>
      Gestión de Productos
    </a>

    <a href="#">
      <span class="icono-panel">🧾</span>
      Gestión de Pedidos
    </a>

  </nav>
</main>

</body> <?php /* la cabecera abrió <html> y <body>: aquí se cierran */ ?>

</html>
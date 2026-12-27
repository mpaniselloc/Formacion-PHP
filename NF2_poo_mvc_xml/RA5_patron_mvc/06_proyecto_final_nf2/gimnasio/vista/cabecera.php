<?php
// [VISTA] cabecera.php — principio del HTML y cabecera común de FitZone.
// La incluyen login.php, panel.php y tienda.php. Usa $titulo (lo pone el controlador)
// y $_SESSION (si hay alguien conectado, muestra su nombre y la hora de inicio).
//
// Los comentarios de este archivo van dentro de <?php /* … */ ?\> para que sean de PHP:
// el servidor los quita y NO llegan al navegador (los <!-- --> de HTML sí llegarían).
?>
<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <title>FitZone · <?= htmlspecialchars($titulo) ?></title> <?php /* título de la pestaña: "FitZone · " + el $titulo del controlador */ ?>
  <link rel="stylesheet" href="css/estilos.css"> <?php /* ruta desde index.php (la usa el navegador), por eso sin ../ */ ?>
</head>

<body>
  <header class="cabecera">
    <div>
      <div class="logo">Fit<span>Zone</span></div> <?php /* el logo: "Zone" en naranja (el <span> lo colorea el CSS) */ ?>
      <div class="lema">Tu gimnasio en línea</div>
    </div>

    <div class="info-usuario">
      <?php if (isset($_SESSION["usuario"])) : /* solo si hay alguien conectado (en el login no se muestra) */ ?>
        usuario: <?= htmlspecialchars($_SESSION["usuario"]) ?> | <?php /* quién ha entrado: admin o socio */ ?>
        hora de inicio: <?= date("H:i", $_SESSION["fecha"]) ?><br> <?php /* el time() del login convertido en hora:minutos */ ?>
        <a href="index.php?accion=salir">Cerrar sesión</a> <?php /* va al router → controlador->salir() */ ?>
      <?php endif ?>
    </div>
  </header>

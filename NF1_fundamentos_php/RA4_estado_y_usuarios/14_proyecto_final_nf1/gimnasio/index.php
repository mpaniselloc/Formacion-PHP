<?php
// [SERVIDOR] index.php — página principal de FitZone (PRIVADA)
// El navegador la pide por GET y envía la cookie PHPSESSID (si la tiene).
// El servidor recupera la sesión y comprueba con comprobarSesion() que hay
// un usuario conectado y que no han pasado 30 minutos desde el login.
// Responde:
//   - sin sesión o caducada → 302 a acceso.php (la página no llega a enviarse);
//   - con sesión válida     → la página con la cabecera (usuario y hora) y la bienvenida.

// Funciones de FitZone (y session_start, que está dentro de funciones.php)
require_once "funciones.php";

// Primera línea útil de toda página privada: si no hay sesión, aquí termina (exit)
comprobarSesion();

// Título que usará cabecera.php en la pestaña del navegador
$titulo = "Inicio";

// Cabecera común: DOCTYPE, head con el CSS y el <header> de FitZone
include "cabecera.php";

?>

<main>
  <h1>Bienvenido/a a FitZone</h1>
</main>
</body>

</html>
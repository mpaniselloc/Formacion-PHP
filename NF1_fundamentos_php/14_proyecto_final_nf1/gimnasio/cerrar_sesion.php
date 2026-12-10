<?php
// [SERVIDOR] cerrar_sesion.php — cierra la sesión (solo PHP)
// El navegador lo pide por GET desde el enlace "Cerrar sesión" de la cabecera.
// El servidor vacía la sesión, borra la cookie PHPSESSID y el archivo de la
// sesión (cerrarSesion), y responde con un 302 a acceso.php?salir=1.

// funciones.php abre la sesión (hace falta para poder destruirla)
require_once "funciones.php";

cerrarSesion();
header("Location: acceso.php?salir=1");
exit;

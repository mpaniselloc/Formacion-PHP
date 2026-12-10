<?php
// [SERVIDOR] logout.php: no muestra nada. Cierra la sesión (datos, cookie y
// archivo) con la función reutilizable y responde con un 302 al login.
require_once "funciones_sesion.php";
cerrarSesion();
header("Location: login.php?salir=1");
exit;

<?php
session_start();                                      // abrir la sesión (para poder destruirla)
$_SESSION = [];                                       // 1. vaciar los datos
setcookie(session_name(), "", time() - 3600, "/");    // 2. borrar la cookie del navegador
session_destroy();                                    // 3. borrar el archivo del servidor
header("Location: login.php?salir=1");                // 4. al login, con el aviso
exit;

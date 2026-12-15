<?php
// [ENTRADA] index.php — punto de entrada de FitZone (el ROUTER).
// TODAS las peticiones pasan por aquí: el navegador nunca abre directamente
// un modelo, un controlador ni una vista.
//   index.php                 → controlador->inicio()   (login, panel o tienda)
//   index.php?accion=validar  → controlador->validar()  (recibe el formulario de login)
//   index.php?accion=salir    → controlador->salir()    (cierra la sesión)

session_start();   // abrimos (o recuperamos) la sesión: una sola vez, ANTES de enviar nada al navegador

require_once __DIR__ . "/controlador/GimnasioControlador.php";   // carga el controlador (y él carga los modelos)

$controlador = new GimnasioControlador();   // creamos el controlador (su constructor crea los dos modelos)
$accion = $_GET["accion"] ?? "";            // la acción que llega en la URL; si no hay ninguna, ""

if ($accion === "validar") {
  $controlador->validar();    // comprobar usuario y contraseña → redirige a index.php
} elseif ($accion === "salir") {
  $controlador->salir();      // borrar la sesión → redirige a index.php
} else {
  $controlador->inicio();     // cualquier otra cosa: el controlador decide qué vista toca
}

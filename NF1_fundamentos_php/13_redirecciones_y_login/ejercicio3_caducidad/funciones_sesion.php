<?php
// =====================================================================
// funciones_sesion.php — Funciones reutilizables para el login
// =====================================================================
// [SERVIDOR] Todo este archivo se ejecuta en el servidor. Solo tiene
// funciones: no muestra nada. Lo incluyen las páginas que lo necesitan
// con require_once. Los comentarios // de PHP NUNCA llegan al navegador.

session_start();

// Duración máxima de la sesión, en segundos, desde que se inicia sesión.
// 30 minutos = 30 * 60 = 1800 segundos.
// (const = una constante: un valor que no cambia en todo el programa)
const DURACION_SESION = 30 * 60;

/**
 * Inicia la sesión de un usuario después de comprobar su contraseña.
 * Se usa en login.php.
 *
 * - Cambia el identificador de sesión (contra la fijación de sesión).
 * - Guarda quién es y CUÁNDO ha entrado (time() = segundos desde 1970).
 */
function iniciarSesionUsuario(string $usuario, string $nombre): void
{
  session_regenerate_id(true);
  $_SESSION["usuario"] = $usuario;
  $_SESSION["nombre"] = $nombre;
  $_SESSION["inicio"] = time();   // momento del login, para la caducidad
}

/**
 * Comprueba si hay alguien conectado y si su sesión sigue vigente.
 * Se usa al principio de cada página privada.
 *
 * - Sin login               -> a login.php
 * - Pasados 30 min de login -> se cierra la sesión y a login.php?caducada=1
 * - Si todo bien            -> no hace nada y la página sigue
 */
function comprobarSesion(): void
{
  if (!isset($_SESSION["usuario"])) {
    header("Location: login.php");
    exit;
  }

  // ¿Cuántos segundos han pasado desde el login?
  $transcurrido = time() - $_SESSION["inicio"];

  if ($transcurrido > DURACION_SESION) {
    cerrarSesion();
    header("Location: login.php?caducada=1");
    exit;
  }
}

/**
 * Cierra la sesión del todo: datos, cookie y archivo del servidor.
 * Se usa en logout.php y cuando la sesión caduca.
 */
function cerrarSesion(): void
{
  $_SESSION = [];
  setcookie(session_name(), "", time() - 3600, "/");
  session_destroy();
}

/**
 * Minutos que le quedan a la sesión (para mostrarlo en pantalla).
 */
function minutosRestantes(): int
{
  $quedan = DURACION_SESION - (time() - $_SESSION["inicio"]);
  return (int) ceil($quedan / 60);   // ceil redondea hacia arriba: 29,2 -> 30
}

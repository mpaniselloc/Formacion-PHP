<?php
// [SERVIDOR] funciones.php — funciones reutilizables de FitZone.
// No muestra nada: solo define funciones. Lo incluyen las páginas que
// las necesitan con require_once. Estos comentarios son de PHP: el
// servidor los ignora y no llegan nunca al navegador.

//=========================================================
// Abrimos la sesión: si el navegador trae la cookie PHPSESSID,
// se recupera la sesión que ya tenía; si no, se crea una nueva.
//=========================================================
session_start();

// Duración máxima de la sesión desde el login: 30 minutos = 1800 segundos
const DURACION_SESION = 30 * 60;

/**
 * Inicia la sesión del usuario después de comprobar su contraseña.
 * Se usa en: validar.php (cuando el usuario y la contraseña son correctos).
 */
function iniciarSesion(string $usuario): void
{
  // Cambia el identificador de la sesión (evita la fijación de sesión)
  session_regenerate_id(true);
  // Guardamos quién es el usuario (la "pulsera")
  $_SESSION["usuario"] = $usuario;
  // Guardamos el momento del login (segundos desde 1970), para la caducidad
  // y para mostrar la hora de inicio
  $_SESSION["fecha"] = time();
}

/**
 * Comprueba que hay un usuario conectado y que su sesión no ha caducado.
 * Se usa en: index.php (y en cualquier página privada), en la primera línea.
 * Si algo falla, redirige a acceso.php y termina el script con exit.
 */
function comprobarSesion(): void
{
  // Si no hay usuario en la sesión (nadie ha hecho login), al formulario de acceso
  if (!isset($_SESSION["usuario"])) {
    header("Location: acceso.php");
    exit;
  }

  // Si desde el login han pasado más de 30 minutos, cerramos la sesión
  // y redirigimos al acceso con el aviso ?caducada=1
  if (time() - $_SESSION["fecha"] > DURACION_SESION) {
    cerrarSesion();
    header("Location: acceso.php?caducada=1");
    exit;
  }
}

/**
 * Cierra la sesión del todo: datos, cookie y archivo del servidor.
 * Se usa en: cerrar_sesion.php y en comprobarSesion() cuando la sesión caduca.
 */
function cerrarSesion(): void
{
  // Vaciamos los datos de la sesión
  $_SESSION = [];
  // Borramos la cookie PHPSESSID del navegador (con una fecha en el pasado)
  setcookie(session_name(), "", time() - 3600, "/");
  // Borramos el archivo de la sesión en el servidor
  session_destroy();
}


/**
 * Valida los datos del alta de socio.
 * Recibe los cuatro datos como texto (tal como llegan del formulario).
 * Devuelve un array con los errores (clave = campo); vacío si todo está bien.
 * Se usa en: confirmar_socio.php y crear_socio.php (segunda validación).
 */
function validarSocio(string $nombre, string $edad, string $nick, string $password): array
{
  $errores = [];
  // Si el nombre tiene menos de 2 caracteres o más de 40
  if (mb_strlen($nombre) < 2 || mb_strlen($nombre) > 40) {
    $errores["nombre"] = "El nombre debe tener entre 2 y 40 caracteres";
  }
  // Si la edad no es un número entero o está fuera del rango 14-99
  $edadNumero = filter_var($edad, FILTER_VALIDATE_INT);
  if ($edadNumero === false || $edadNumero < 14 || $edadNumero > 99) {
    $errores["edad"] = "La edad debe ser un número entero entre 14 y 99";
  }
  // Si el nick es vacio o tiene mas de 8 caracteres
  if ($nick === "" || mb_strlen($nick) > 8) {
    $errores["nick"] = "El nick es obligatorio y como máximo 8 caracteres";
  }
  // Si la contraseña no tiene exactamente 5 caracteres (ni menos ni más)
  if (strlen($password) !== 5) {
    $errores["password"] = "La contraseña debe tener exactamente 5 caracteres";
  }
  return $errores;
}

/**
 * Indica si el socio es joven (15 a 20 años) o senior (más de 60).
 * Devuelve "joven", "senior" o "" (ninguno de los dos).
 * Se usa en: confirmar_socio.php (texto junto a la edad) y crear_socio.php (icono).
 */
function tipoEdad(int $edad): string
{
  if ($edad >= 15 && $edad <= 20) {
    return "joven";
  } elseif ($edad > 60) {
    return "senior";
  }
  return "";
}

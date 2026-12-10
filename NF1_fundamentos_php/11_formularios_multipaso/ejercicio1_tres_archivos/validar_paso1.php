<?php
// validar_paso1.php
// Recoge y valida los datos del PASO 1 (nombre y email).
// Lo usan alta_paso2.php y alta_paso3.php con: require "validar_paso1.php";
//
// Importante:
// - NO imprime nada (no tiene HTML): solo deja preparadas $nombre, $email y $errores.
// - Antes de incluirlo, el archivo que lo usa tiene que haber hecho:
//     require_once "../../10_validar_datos/validaciones.php";   (las funciones)
//     $errores = [];                                         (el array de errores)
// - Como include/require "pega" el código en ese punto, las variables que se crean aquí
//   ($nombre, $email) y los errores que se añaden a $errores son las mismas del archivo que lo incluye.
// - No se cierra la etiqueta PHP al final: es un archivo solo de PHP.

// Recogemos los datos del paso 1 (en el paso 2 llegan del formulario; en el paso 3, de los hidden)
$nombre = trim($_POST["nombre"] ?? "");
$email = trim($_POST["email"] ?? "");

// Validar el nombre
$error = validarTexto($nombre, 2, 40, "nombre");
if ($error !== null) {
  $errores["nombre"] = $error;
}

// Validar el email
$error = validarEmail($email);
if ($error !== null) {
  $errores["email"] = $error;
}

<?php
// [SERVIDOR] validar.php — comprueba el usuario y la contraseña (solo PHP)
// El navegador lo pide por POST desde el formulario de acceso.php.
// El servidor compara el usuario y verifica la contraseña contra su hash.
// No muestra nada: SIEMPRE responde con una redirección 302:
//   - correcto   → inicia la sesión y va a index.php;
//   - incorrecto → vuelve a acceso.php?error=1.
//
// ======================================================================
// MECANISMOS DE AUTENTICACIÓN EN APLICACIONES WEB
// Autenticación = comprobar QUIÉN eres (esto: el login).
// Autorización  = decidir QUÉ puedes hacer (comprobarSesion en index.php).
//
// - Sesiones (el que usamos): tras el login, los datos del usuario se
//   guardan en el SERVIDOR (archivo sess_...). El navegador solo guarda
//   una cookie con un identificador aleatorio (PHPSESSID) y la envía en
//   cada petición. El usuario no puede ver ni cambiar los datos.
//   Inconveniente: si roban el identificador, pueden hacerse pasar por él.
// - Cookies con los datos: el usuario o la "sesión abierta" se guardan en
//   la propia cookie, en el NAVEGADOR. Es inseguro: el usuario puede
//   leerla y modificarla (F12). Solo vale para cosas sin importancia.
// - HTTP Basic / Digest: lo hace el propio navegador (sale su ventana de
//   usuario/contraseña) y los envía en una cabecera en cada petición.
//   Basic los manda solo codificados (base64), no cifrados: necesita HTTPS.
//   No permite un formulario propio ni cerrar sesión de forma sencilla.
// - Tokens (JWT): tras el login, el servidor entrega un token firmado que
//   el cliente envía en cada petición (cabecera Authorization). El servidor
//   no guarda nada. Se usa en APIs y aplicaciones móviles (NF4).
// - OAuth ("Iniciar sesión con Google"): otro servicio autentica al usuario
//   y nos da permiso para identificarlo, sin que veamos su contraseña.
//
// En FitZone usamos SESIONES porque es una web con formulario propio, los
// datos quedan en el servidor (seguros) y PHP lo trae hecho (session_start,
// $_SESSION). Además:
//   - la contraseña se guarda como hash (password_hash) y se comprueba con
//     password_verify: si alguien ve este archivo, no ve la contraseña;
//   - al entrar se regenera el id (session_regenerate_id) para evitar la
//     fijación de sesión (que un atacante nos haga usar un id que él conoce);
//   - la sesión caduca a los 30 minutos (comprobarSesion).
// ======================================================================

// funciones.php abre la sesión y trae iniciarSesion()
require_once "funciones.php";

// Único usuario permitido. El hash va con comillas SIMPLES: con dobles,
// PHP intentaría sustituir $2y, $10... como si fueran variables.
$usuarioValido = "admin";
$hashValido = '$2y$10$zKx/MQIco3Q/uBxpe2iSuOsSr8SC/sRWShaA/z3YbUsPVDt4dJvH2';

// Recogemos los valores enviados por POST (?? "" por si se abre sin formulario).
// La contraseña sin trim: un espacio puede formar parte de ella.
$usuario = trim($_POST["usuario"] ?? "");
$password = $_POST["password"] ?? "";

// Usuario idéntico Y contraseña que corresponde al hash

if ($usuario === $usuarioValido && password_verify($password, $hashValido)) {
  iniciarSesion($usuario);
  header("Location: index.php");
  exit;
} else {
  header("Location: acceso.php?error=1");
  exit;
}

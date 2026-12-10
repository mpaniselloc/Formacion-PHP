<?php
// [SERVIDOR] ----------------------------------------------------------
// login.php: muestra el formulario de acceso y, cuando se envía (POST),
// comprueba el usuario y la contraseña.
//   - Petición GET  -> el navegador pide la página; respondemos con el formulario.
//   - Petición POST -> llegan usuario y contraseña; si son correctos,
//                      iniciamos sesión y respondemos con un 302 a zona_socio.php.
// Estos comentarios están dentro del bloque PHP: el servidor los ignora
// y NO se envían al navegador (no se ven con Ctrl+U).

require_once "funciones_sesion.php";           // session_start + funciones
require_once "../ejercicio2_login/usuarios.php"; // $usuarios (los mismos socios del ejercicio 2)

// Si ya está conectado, a la zona privada
if (isset($_SESSION["usuario"])) {
  header("Location: zona_socio.php");
  exit;
}

$usuario = "";
$error = "";

// Avisos que llegan por la URL (la sesión ya no existe para guardar un flash)
$aviso = "";
if (isset($_GET["salir"])) {
  $aviso = "Has cerrado la sesión";
} elseif (isset($_GET["caducada"])) {
  $aviso = "Tu sesión ha caducado (30 minutos). Vuelve a entrar.";
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $usuario = trim($_POST["usuario"] ?? "");
  $password = $_POST["password"] ?? "";

  if ($usuario === "" || $password === "") {
    $error = "Escribe tu usuario y tu contraseña";
  } elseif (isset($usuarios[$usuario]) && password_verify($password, $usuarios[$usuario]["hash"])) {
    // La función hace: regenerate_id + guardar usuario, nombre e inicio
    iniciarSesionUsuario($usuario, $usuarios[$usuario]["nombre"]);
    header("Location: zona_socio.php");
    exit;
  } else {
    $error = "Usuario o contraseña incorrectos";
  }
}
// [FIN SERVIDOR] A partir de aquí, HTML que se envía al navegador.
?>
<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <title>Acceso socios</title>
  <style>
    .ok { color: green; font-weight: bold; }
    .error { color: red; }
  </style>
</head>

<body>
  <!-- [CLIENTE] Este comentario HTML SÍ llega al navegador: se ve con Ctrl+U.
       Por eso nunca se pone aquí nada que no deba ver el usuario. -->
  <h1>Acceso socios</h1>

  <?php if ($aviso !== "") : ?>
    <p class="ok"><?= htmlspecialchars($aviso) ?></p>
  <?php endif; ?>

  <?php if ($error !== "") : ?>
    <p class="error"><?= htmlspecialchars($error) ?></p>
  <?php endif; ?>

  <form method="post">
    <p>
      <label for="usuario">Usuario</label>
      <input type="text" name="usuario" id="usuario" value="<?= htmlspecialchars($usuario) ?>">
    </p>
    <p>
      <label for="password">Contraseña</label>
      <input type="password" name="password" id="password">
    </p>
    <button type="submit">Entrar</button>
  </form>
</body>

</html>

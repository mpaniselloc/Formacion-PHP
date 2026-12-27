<?php
session_start();

require_once "usuarios.php";


// Si la variable sesion ya esta iniciada, no hay porque mostrar el login y se redirige a la zona de socios
if (isset($_SESSION["usuario"])) {
  header("Location: zona_socio.php");
  exit;
}

//Inicializamos las variables
$usuario =  "";
$error = "";

//Avisamos de loguout. Cuando el usuario cierra la sesion se genera un mensaje 
$aviso = isset($_GET["salir"]) ? "Has cerrado la sesion" : "";

// Si los datos vienen por post
if ($_SERVER["REQUEST_METHOD"] === "POST") {
  //1. Recogemos los datos
  $usuario = trim($_POST["usuario"] ?? "");
  $password = $_POST["password"] ?? "";

  //2) Decidir
  //2.1 Si el usuario o la contraseña no se han introducido
  if ($usuario === "" || $password === "") {
    $error = "Escribe tu usuario y contraseña";
  } else if (isset($usuarios[$usuario]) && password_verify($password, $usuarios[$usuario]["hash"])) {
    //2.2Usuario correcto
    session_regenerate_id(true);
    $_SESSION["usuario"] = $usuario;
    $_SESSION["nombre"] = $usuarios[$usuario]["nombre"];

    header("Location: zona_socio.php");
    exit;
  } else {
    //2.3 Usuario incorrecto
    $error = "Usuario o contraseña incorrectos";
  }
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login</title>
  <style>
    .ok {
      color: green;
      font-weight: bold;
    }

    .error {
      color: red;
    }
  </style>
</head>

<body>
  <h1>Zona de socios</h1>
  <?php if ($aviso !== "") : ?>
    <p class="ok"><?= $aviso ?></p>
  <?php endif; ?>

  <?php if ($error !== "") : ?>
    <p class="error"><?= $error; ?></p>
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
<?php
//EXPERIMENTOS!!!!!! (de todo el ejercicio 2: login, proteger, zona_socio, logout)

//a) Sin haber hecho login, escribe a mano la URL de zona_socio.php. ¿Qué pasa?
// Respuesta: Te devuelve a login.php. zona_socio.php hace require_once "proteger.php",
// que no encuentra $_SESSION["usuario"] (no hay "pulsera") y hace header("Location:
// login.php") + exit. Comprobado: la respuesta es 302 con Location: login.php.

//b) Mira la cookie PHPSESSID en F12 antes y después de hacer login. ¿Es la misma? ¿Por qué?
// Respuesta: No, cambia. Al abrir login.php ya se crea una sesión (session_start), por
// ejemplo 4qm8ljkn...; al hacer login, session_regenerate_id(true) le da un id nuevo
// (jcjbq5vm...) y el servidor manda un Set-Cookie con él. El true borra el archivo del
// id viejo (comprobado: sess_4qm8ljkn... ya no existe). Así, si alguien conocía el id
// de antes del login (fijación de sesión), no le sirve para nada.

//c) Quita el exit; de proteger.php y entra sin login en zona_socio.php. ¿Qué ves?
// Respuesta: En el navegador parece que funciona (te lleva al login), pero en F12 -> Red,
// la respuesta del 302 lleva DENTRO la página privada entera, con Warnings:
//   <h1>Hola!!!! , Warning: Undefined array key "nombre" ...
//   <p> Tu usuario es: Warning: Undefined array key "usuario" ...
// header() no para el script: sin exit, PHP ejecuta y envía todo lo de debajo. Aquí
// solo se filtran Warnings, pero si la página mostrara datos privados (los de una
// base de datos), cualquiera los podría leer sin login. (Comprobado con una copia
// temporal sin el exit, ya borrada.)

//d) Haz login, cierra sesión y pulsa Atrás hasta la zona de socio. ¿Se ve? Recarga. ¿Y ahora?
// Respuesta: Depende del navegador: a veces enseña la copia que tenía guardada de la
// página (es solo una "foto", no se pide nada al servidor). PHP intenta evitarlo:
// cuando hay sesión envía Cache-Control: no-store (lo vimos en las cabeceras), que pide
// no guardar la página. En cuanto recargas, se hace una petición de verdad, proteger.php
// ve que no hay sesión y te manda al login.

//e) Con la sesión abierta, abre C:\xampp\tmp\sess_... ¿Hay alguna contraseña? ¿Qué hay?
// Respuesta: No hay ninguna contraseña (ni el hash). Solo lo que guardamos en el login:
//   usuario|s:3:"ana";nombre|s:10:"Ana López";
// (s:10 y no 9 porque la ó ocupa 2 bytes en UTF-8). La contraseña solo se usa un
// momento para password_verify y no se guarda en ningún sitio.

//f) Escribe pepe con la contraseña de Ana. ¿Qué mensaje sale? ¿Y con un usuario que no existe?
// Respuesta: Los dos dan "Usuario o contraseña incorrectos". La contraseña de Ana no
// encaja con el hash de Pepe (cada socio tiene el suyo). Y con un usuario inexistente
// sale el MISMO mensaje: así un atacante no puede averiguar qué usuarios existen.


//PREGUNTAS!!!!!!

//1) ¿Por qué se guarda el hash y no la contraseña? ¿Por qué no se puede comparar con ==?
// Respuesta: Si roban usuarios.php (o la base de datos), con el hash no pueden sacar la
// contraseña: solo probar candidatas una a una, y password_hash es lento a propósito.
// No se compara con == porque cada password_hash de la misma contraseña da un texto
// distinto (lleva una sal aleatoria). Solo password_verify sabe comprobarlo.

//2) ¿Por qué el mensaje de error es el mismo si falla el usuario o la contraseña?
// Respuesta: Para no dar pistas. Si dijera "ese usuario no existe", un atacante podría
// probar nombres hasta saber cuáles son reales, y luego atacar solo sus contraseñas.

//3) ¿Para qué sirve session_regenerate_id(true) y por qué justo en el login?
// Respuesta: Cambia el identificador de la sesión (conservando los datos) y borra el
// viejo. Evita la fijación de sesión: si un atacante consiguió que usaras un id que él
// conoce, al hacer login ese id deja de valer. Va en el login porque es el momento en
// que la sesión pasa a "valer más" (de anónima a conectada).

//4) ¿Por qué en el logout sí se usa session_destroy(), y en el alta (Parte 12) no?
// Respuesta: En el logout el usuario se va: hay que borrar TODO (datos, cookie y archivo).
// En el alta solo terminaba un proceso; el usuario seguía en la web y podía tener otras
// cosas en la sesión (la lista de entrenos, el login...), así que solo unset del alta.
?>

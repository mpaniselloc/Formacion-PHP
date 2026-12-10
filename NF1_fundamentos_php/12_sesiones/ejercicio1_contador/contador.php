<?php
session_start();

// Sumamos las visitas

// Si se pulsa el enlace de reiniciar contador, reiniciamos la sesion y la volvemos a iniciar
if (isset($_GET["reiniciar"])) {
  //unset elimina variables de la sesion, session_destroy elimina toda la sesion
  unset($_SESSION["visitas"]);
  unset($_SESSION["primeraVisita"]);
  header("Location: contador.php");   // le dice al navegador: "ve a contador.php"
  exit;                               // y aquí se acaba este archivo
}

if (isset($_SESSION["visitas"])) {
  $_SESSION["visitas"]++;
} else {
  $_SESSION["visitas"] = 1;
}

// Guardamos la hora de la PRIMERA visita.
// Solo si todavía no existe: en las visitas siguientes ya está guardada y no se toca,
// así que siempre muestra la hora de la primera vez (no la de ahora).
// date("H:i:s") = hora actual: H horas (00-23), i minutos, s segundos → por ejemplo 10:15:32
if (!isset($_SESSION["primeraVisita"])) {
  $_SESSION["primeraVisita"] = date("H:i:s");
}

?>
<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Contador</title>
</head>

<body>

  <h1>Contador de visitas</h1>
  <p> Has visitado esta pagina <?php echo $_SESSION["visitas"] . " veces" ?> </p>

  <!-- La hora guardada en la sesión la primera vez (no cambia al recargar) -->
  <p>Tu primera visita fue a las <?= htmlspecialchars($_SESSION["primeraVisita"]) ?></p>

  <!-- session_id() = el identificador de esta sesión: el mismo valor que la cookie PHPSESSID (F12 → Aplicación → Cookies) -->
  <p>Tu sesión: <?= htmlspecialchars(session_id()) ?></p>


  <p>
    <a href="otra_pagina.php">Ir a otra página</a> |
    <a href="contador.php?reiniciar=1">Reiniciar contador</a>
  </p>

</body>

</html>
<?php

//EXPERIMENTOS!!!!!!

//a) Recarga varias veces. Abre la página en una ventana de incógnito. ¿Qué número sale? ¿Y el identificador?
// Respuesta: en incógnito sale 1 y un identificador distinto. La ventana de incógnito no comparte
// cookies con la normal: llega sin cookie PHPSESSID, session_start() crea una sesión nueva (otra
// taquilla) y le da otra llave. Para el servidor es OTRO usuario. Si vuelves a la ventana normal,
// tu contador sigue donde estaba.

//b) F12 → Aplicación → Cookies. ¿Ves PHPSESSID? ¿Coincide con session_id()? Bórrala y recarga.
// Respuesta: sí, hay una cookie PHPSESSID y su valor es el mismo que "Tu sesión" (session_id()).
// Al borrarla y recargar, el navegador llega sin llave: PHP crea una sesión nueva, el contador vuelve
// a 1, la hora de primera visita es la de ahora y el identificador cambia. La sesión vieja sigue en
// el servidor, pero ya nadie tiene su llave (PHP la borrará cuando caduque).

//c) Abre con el Bloc de notas C:\xampp\tmp\sess_ + tu identificador. ¿Qué hay dentro?
// Respuesta: los datos de $_SESSION en texto, por ejemplo:
//   visitas|i:3;primeraVisita|s:8:"09:32:28";
// clave|tipo:valor → visitas es un int (i) que vale 3, primeraVisita es un string (s) de 8 caracteres.
// Está en el SERVIDOR: el navegador nunca recibe estos datos, solo el identificador.

//d) Comenta session_start() y recarga varias veces. ¿Qué pasa? ¿Y en otra_pagina.php?
// Respuesta: el contador se queda siempre en 1, la hora es siempre la de ahora y "Tu sesión" sale
// vacío. Sin session_start(), $_SESSION es un array normal que se crea vacío en cada petición
// y se pierde al terminar (no se lee ni se guarda en el archivo sess_). No sale ningún Warning
// porque usamos isset. otra_pagina.php (que sí tiene session_start) sigue mostrando el último valor
// que se guardó de verdad: lo que se "sumó" sin sesión no ha llegado a guardarse.

//e) echo str_repeat("x", 5000) antes de session_start(). ¿Qué error sale? ¿Y con un echo "hola" corto?
// Respuesta: "Warning: session_start(): Session cannot be started after headers have already been sent".
// Ya se ha empezado a enviar la página, y la cookie (que va en las cabeceras, antes del contenido)
// no se puede enviar. La sesión no se abre y el contador se comporta como en d).
// Con ?reiniciar=1 sale además "Cannot modify header information - headers already sent" en el
// header("Location..."): la redirección también va en las cabeceras y tampoco funciona.
// Con un echo "hola" corto, en XAMPP NO da error: XAMPP tiene output_buffering = 4096 y guarda los
// primeros 4096 caracteres antes de enviarlos, así que las cabeceras aún no han salido.
// En un servidor sin ese buffer sí fallaría. Regla: session_start() y header() antes de cualquier salida.

//f) Cierra todo el navegador y vuelve a abrir contador.php.
// Respuesta: normalmente vuelve a empezar en 1 con otro identificador: la cookie PHPSESSID dura hasta
// que se cierra el navegador (session.cookie_lifetime = 0). Ojo: si el navegador tiene activado
// "continuar donde lo dejaste", a veces guarda esas cookies y el contador sigue.
// Además, si pasan 24 minutos sin usarla (session.gc_maxlifetime = 1440 s), el servidor puede borrarla.

//PREGUNTAS!!!!!!

//1) ¿Dónde se guardan los datos de la sesión? ¿Y qué guarda el navegador?
// Respuesta: los datos, en el servidor (en XAMPP, un archivo C:\xampp\tmp\sess_identificador).
// El navegador solo guarda una cookie, PHPSESSID, con el identificador: la "llave" de la taquilla.
// La envía sola en cada petición, y con ella session_start() sabe qué archivo abrir.

//2) ¿Por qué session_start() tiene que ir antes de cualquier salida?
// Respuesta: porque tiene que enviar la cookie PHPSESSID, y las cookies van en las cabeceras de la
// respuesta, que se envían antes que el contenido. Si ya ha salido algo (un echo, HTML, una línea en
// blanco antes del <?php del principio), las cabeceras ya se han enviado y da "headers already sent".

//3) ¿Por qué en incógnito el contador empieza otra vez en 1?
// Respuesta: porque la ventana de incógnito no tiene las cookies de la ventana normal. Llega sin
// PHPSESSID, así que PHP crea una sesión nueva, con su propio $_SESSION vacío. Cada navegador
// (o ventana de incógnito) es un usuario distinto para el servidor.

//4) ¿Qué diferencia hay entre unset($_SESSION["visitas"]) y session_destroy()?
// Respuesta: unset borra solo ese dato de la sesión; todo lo demás (y el identificador) sigue igual.
// session_destroy() borra la sesión entera (el archivo del servidor): todos los datos. Además no vacía
// $_SESSION en la página actual (por eso se hace $_SESSION = [] antes). Para reiniciar el contador
// basta con unset; session_destroy es para cerrar sesión (logout), porque si el usuario estuviera
// conectado, también lo desconectaría.

?>

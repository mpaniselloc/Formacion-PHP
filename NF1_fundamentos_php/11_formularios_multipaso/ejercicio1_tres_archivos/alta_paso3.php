<?php

// Este es el último paso: vuelve a validar TODO (los hidden se pueden manipular con F12)

//Cargamos las funciones de validación
require_once "../../10_validar_datos/validaciones.php";

$errores = [];
$planes = ["basico", "premium", "total"];

//Cargamos validar_paso1: recoge y valida otra vez nombre y email (llegan de los hidden del paso 2)
require "validar_paso1.php";

//Ahora recogemos y validamos el plan.
//Usamos validarOpcion (Parte 10) en vez de repetir los if: comprueba vacío + lista blanca,
//y ya lleva el true en el in_array (comparación estricta).
$plan = trim($_POST["plan"] ?? "");

$error = validarOpcion($plan, $planes, "plan");
if ($error !== null) {
  $errores["plan"] = $error;
}

?>
<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Alta de socio · Paso 3</title>
  <style>
    .error {
      color: red;
    }
  </style>
</head>

<body>
  <h1>Alta de socio</h1>

  <?php if (!empty($errores)) : ?>

    <!-- Algo ha fallado (o han manipulado los hidden, o han abierto el paso 3 directamente) -->
    <ul class="error">
      <?php foreach ($errores as $error) : ?>
        <li><?= htmlspecialchars($error) ?></li>
      <?php endforeach; ?>
    </ul>
    <a href="alta_paso1.php">Empezar de nuevo</a>

  <?php else : ?>

    <!-- Todo correcto: confirmación con los datos de los 3 pasos -->
    <p>Paso 3 de 3: ¡hecho!</p>
    <p>
      Alta completada:
      <?= htmlspecialchars($nombre) ?> (<?= htmlspecialchars($email) ?>) —
      plan <?= htmlspecialchars(ucfirst($plan)) ?>
    </p>

  <?php endif; ?>
</body>

</html>
<?php

//EXPERIMENTOS!!!!!!

//a) En el paso 2, abre F12 y busca los hidden. ¿Se ven? ¿Puedes cambiarlos?
// Respuesta: sí. En la página no se ven, pero en F12 (Elementos) y en Ctrl+U aparecen tal cual:
// <input type="hidden" name="nombre" value="Marc"> y el del email. Con F12 se puede hacer doble
// clic en el value y cambiarlo, o borrar el input entero. hidden = no se muestra, NO es secreto.

//b) Cambia con F12 el email oculto a "marc@" y envía. ¿Qué dice el paso 3? ¿Y si no volviera a validar?
// Respuesta: el paso 3 dice "El email no es valido" y no da el alta, porque vuelve a validar todo
// (require "validar_paso1.php"). Si NO volviera a validar, mostraría "Alta completada: Marc (marc@)"
// y daría por bueno un email que nadie ha comprobado: en una web real se guardaría en la base de datos.
// El paso 2 validó el email que escribió el usuario, pero no el que llega después en el hidden.

//c) Borra con F12 el hidden del nombre y envía. ¿Qué pasa en el paso 3?
// Respuesta: sale "El campo nombre es obligatorio". Sin el input, el nombre no viaja (un formulario
// solo envía los campos que tiene dentro), $_POST["nombre"] no existe, el ?? "" lo deja en ""
// (sin Warning) y la validación lo frena.

//d) Abre directamente alta_paso3.php en el navegador. ¿Qué sale?
// Respuesta: los 3 errores (nombre, email y plan obligatorios) y el enlace "Empezar de nuevo".
// No llega nada por POST; gracias al ?? "" no hay Warnings y la validación hace el resto.
// Por eso aquí no hace falta el if (POST): esta página solo tiene sentido si llegan datos.

//e) Nombre con comillas: Marc "el fuerte". ¿Llega entero? ¿Y sin htmlspecialchars en el hidden?
// Respuesta: con htmlspecialchars llega entero: el hidden queda value="Marc &quot;el fuerte&quot;"
// y el paso 3 muestra Marc "el fuerte".
// Sin htmlspecialchars el hidden queda value="Marc "el fuerte"": la comilla de dentro CIERRA el
// atributo después de "Marc ", y lo demás (el fuerte"") son trozos sueltos que el navegador ignora.
// Al paso 3 solo llega "Marc" (el trim quita el espacio). El dato se pierde sin ningún error.

//PREGUNTAS!!!!!!

//1) ¿Por qué el paso 3 no "recuerda" el nombre si no va en un hidden?
// Respuesta: porque HTTP no tiene memoria: cada petición es nueva y PHP olvida las variables al
// terminar cada página. Además, un formulario solo envía los campos que tiene dentro. El paso 3 solo
// recibe lo que envía el formulario del paso 2; si el nombre no está en ese formulario (en un hidden),
// no llega.

//2) ¿Por qué hay que validar otra vez en el paso 3 si ya se validó en el paso 2?
// Respuesta: porque entre el paso 2 y el 3 los datos viajan en hidden, y se pueden cambiar con F12
// o enviando la petición con curl. Lo que validó el paso 2 no tiene por qué ser lo que llega al 3.
// El paso que da el alta (el que hace algo con los datos) tiene que validar todo lo que recibe.
// Con validar_paso1.php y las funciones de la Parte 10, es una sola línea.

//3) ¿Qué inconveniente tiene este sistema de 3 archivos si el usuario se equivoca en el paso 1?
// Respuesta: el error se detecta en el paso 2 (otro archivo), y ahí no está el formulario del paso 1:
// solo podemos mostrar el error y un enlace "Volver al paso 1", que abre el formulario VACÍO.
// El usuario pierde lo que había escrito, no ve el error al lado del campo, y no hay botón Atrás
// que conserve los datos. Por eso en 11-B se hace todo en un solo archivo (y en la Parte 12, con sesiones).

?>

<?php

// Creamos las variables y las inicializamos a vacio

$nombre = "";
$email = "";
$edad = "";
$clase = "";
$sesiones = "";

//Creamos un array para los errores
$errores = [];

//Creamos un array con las clases validas
$clasesValidas = ["yoga", "pilates", "spinning", "crossfit"];

//Comprobar si el formulario ha sido enviado
if ($_SERVER["REQUEST_METHOD"] === "POST") {
  //Recoger datos
  $nombre = trim($_POST["nombre"] ?? "");
  $email = trim($_POST["email"] ?? "");
  $edad = trim($_POST["edad"] ?? "");
  $clase = trim($_POST["clase"] ?? "");
  $sesiones = trim($_POST["sesiones"] ?? "");

  // Comprobamos nombre

  if ($nombre === "") {
    $errores[] = "El nombre es obligatorio";
  } else if (mb_strlen($nombre) < 2 || mb_strlen($nombre) > 40) {
    $errores[] = "El nombre debe contener entre 2 y 40 caracteres";
  }

  //Comprobamos el email
  if ($email === "") {
    $errores[] = "El email es obligatorio";
  } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errores[] = "Email invalido";
  }

  //Comprobamos la edad
  $rangoEdad = ["options" => ["min_range" => 14, "max_range" => 99]];

  if ($edad === "") {
    $errores[] = "La edad es obligatoria";
  } elseif (filter_var($edad, FILTER_VALIDATE_INT, $rangoEdad) === false) {
    $errores[] = "La edad debe ser un número entre 14 y 99";
  }

  // Comprobamos las clases
  if ($clase === "") {
    $errores[] = "Elige una clase";                     // la opción "-- Elige una clase --" tiene value=""
  } else if (!in_array($clase, $clasesValidas, true)) {
    $errores[] = "La clase elegida no existe";
  }

  //Comprobamos las sesiones
  $rangoSesiones = ["options" => ["min_range" => 1, "max_range" => 10]];
  if ($sesiones === "") {
    $errores[] = "Debes elegir almenos una sesion";
  } elseif (filter_var($sesiones, FILTER_VALIDATE_INT, $rangoSesiones) === false) {
    $errores[] = "El rango de sesiones valido debe estar entre 1 y 10";
  }
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Registro de socio</title>
</head>

<body>

  <h1>Registro de socio</h1>

  <?php if ($_SERVER["REQUEST_METHOD"] === "POST" && empty($errores)) : ?>
    <p> Registro Completado: <?= htmlspecialchars($nombre) . "(" . htmlspecialchars($edad) . "), " . htmlspecialchars($email) . " se apunta a : " . htmlspecialchars(ucfirst($clase)) . " con un total de " . htmlspecialchars($sesiones) . " sesiones." ?></p>
    <a href="registro.php">Registrar otro socio</a>

    <?php else:
    if (!empty($errores)): ?>
      <ul style="color: red">
        <?php foreach ($errores as $error): ?>
          <li><?= htmlspecialchars($error) ?></li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>


    <!-- for (en el label) apunta al id (en el campo); name es lo que lee PHP en $_POST -->
    <form action="" method="post">

      <p>
        <label for="nombre">Nombre</label>
        <input type="text" id="nombre" name="nombre" value="<?= htmlspecialchars($nombre) ?>">
      </p>
      <p>
        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="<?= htmlspecialchars($email) ?>">
      </p>
      <p>
        <label for="edad">Edad</label>
        <input type="number" id="edad" name="edad" value="<?= htmlspecialchars($edad) ?>">
      </p>
      <p>
        <label for="clase">Clase</label>
        <select id="clase" name="clase">
          <option value="">-- Elige una clase --</option>
          <!-- Creamos un foreach con el array de clases validas -->
          <?php foreach ($clasesValidas as $c) { ?>
            <option value="<?= htmlspecialchars($c) ?>" <?= $c === $clase ? "selected" : "" ?>><?= htmlspecialchars(ucfirst($c)) ?></option>
          <?php } ?>
        </select>
      </p>
      <p>
        <label for="sesiones">Sesiones</label>
        <input type="number" id="sesiones" name="sesiones" value="<?= htmlspecialchars($sesiones) ?>">
      </p>
      <p>
        <button type="submit">Registrarme</button>
      </p>

    </form>
  <?php endif; ?>





  <?php

  //EXPERIMENTOS!!!!!!

  //a) En la edad, prueba abc, 3.5, 13, 100 y 35. ¿Te deja el navegador enviarlos? Después abre F12, cambia el type="number" por type="text" y vuelve a probar. ¿Qué dice PHP ahora?
  // Respuesta: No me deja enviarlos. PHP dice: "La edad debe ser un número entre 14 y 99"
  // Matiz: con type="number" el navegador para "abc" (no deja escribir letras) y "3.5" (solo enteros, step="1").
  // Pero "13" y "100" SÍ los envía, porque el input no tiene min/max, y es PHP quien los rechaza.
  // Con type="text" el navegador ya no para nada: abc, 3.5, 13 y 100 llegan a PHP y los rechaza
  // filter_var (devuelve false). 35 pasa. Si el navegador no para, para PHP.

  //b) En el email, prueba marc@gym y marc@gym.com. Después, en F12, cambia el type="email" por type="text" y prueba marc@.
  // Respuesta: "marc@gym" el navegador lo DEJA pasar (le basta con algo@algo), pero PHP dice "Email invalido":
  // FILTER_VALIDATE_EMAIL exige un dominio con punto. "marc@gym.com" es válido para los dos.
  // Con type="text" y "marc@", el navegador no comprueba nada y PHP dice "Email invalido".
  // El navegador y PHP no validan igual: la que manda es la de PHP.

  //c) Con F12, cambia el value de una opción del desplegable a boxeo y envía. ¿Qué pasa? ¿Y si quitas el in_array?
  // Respuesta: con in_array sale "La clase elegida no existe": la lista blanca lo frena.
  // Sin in_array, el registro se completa con "Boxeo", una clase que no existe.
  // El select no limita nada: con F12 o curl se puede enviar cualquier valor. Solo la lista blanca lo garantiza.

  //d) Pon en el input de las sesiones min="1" max="10" y prueba 15. ¿Quién te para? Ahora bórralo con F12. ¿Quién te para ahora?
  // Respuesta: con min/max me para el NAVEGADOR ("el valor debe ser inferior o igual a 10") y no se envía.
  // Borrando min/max con F12, el 15 sí se envía y me para PHP: "El rango de sesiones valido debe estar entre 1 y 10".
  // min/max son comodidad para el usuario; la seguridad la pone PHP.

  //PREGUNTAS!!!!!!

  //1) ¿Por qué hay que validar en PHP aunque el HTML ya tenga required, type="email" o min/max?
  // Respuesta: porque la validación HTML ocurre en el navegador, y el navegador lo controla el usuario:
  // la puede quitar con F12 o saltársela enviando la petición con curl o Postman, sin formulario.
  // Además cada navegador valida a su manera (marc@gym pasa en el navegador y no en PHP).
  // HTML = comodidad (avisa rápido). PHP = seguridad (se ejecuta en el servidor y nadie lo puede tocar).

  //2) ¿Por qué se compara filter_var(...) === false y no !filter_var(...)?
  // Respuesta: porque filter_var no devuelve true/false. Si el dato es válido devuelve EL DATO
  // (el int, el email...), y si no, devuelve false. Si el dato válido es 0 (rango 0-10 y 0 sesiones),
  // devuelve int(0), y !0 es true: daría error con un valor correcto.
  // Con === false solo da error si de verdad devolvió false (0 === false es false: tipos distintos).

  //3) ¿Por qué dentro de un mismo campo se usa elseif, pero entre campos distintos if separados?
  // Respuesta: dentro de un campo (vacío, luego formato), si está vacío no tiene sentido mirar el formato:
  // con elseif sale como mucho UN error por campo, el más importante.
  // Entre campos, cada uno se tiene que comprobar SIEMPRE. Si fueran elseif, al fallar el nombre
  // ya no se miraría el email, y el usuario arreglaría los errores de uno en uno.
  // Con if separados ve TODOS los errores de golpe (5 con el formulario vacío).

  ?>

</body>

</html>
<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Normalizar</title>
</head>

<body>

  <?php

  //Imaginemos que stas variables entran en un formulario a lo loco
  $nombre   = "  mARC  ";
  $email    = "  Marc@GYM.com ";
  $clase    = "  pilates";
  $telefono = "666 55 44 33";
  $clases   = ["Yoga", "Pilates", "Spinning"];

  //Creamos una funciuon que deuvelva el nombre sin espacios y con solo la primera en mayusculas

  function normalizarNombre($nombre)
  {
    // mb_convert_case funciona con tildes y ñ ("ÍÑIGO" → "Íñigo"); ucfirst(strtolower()) no
    return mb_convert_case(trim($nombre), MB_CASE_TITLE);
  }



  //Creamos una funcion normalizarEmail con un parametro que devuelva el email sin espacio y todo en minusculas

  function normalizarEmail($texto)
  {
    return strtolower(trim($texto));
  }

  // Ahora creamos una function emailvalido con un parametro que devuelva true si el email contiene un @ y un .
  function emailValido($email)
  {
    return str_contains($email, "@") && str_contains($email, ".");
  }

  // Creamos una funcion para limpiar el numero de telefono con un parametro, que devuelva el telefono sin espacios y que devuelva true si tiene exactamente 9 caracteres

  function limpiarTelefono($numero)
  {
    $numero = str_replace(" ", "", $numero);
    return $numero;
  }

  function telefonoValido($numero)
  {
    return strlen($numero) === 9;
  }

  // Comprobamos con in_array si la clase (normalizarnombre) esta en $clases
  $claseLimpia = normalizarNombre($clase);
  if (in_array($claseLimpia, $clases)) {
    echo "<p>La clase $claseLimpia está disponible</p>";
  } else {
    echo "<p>La clase $claseLimpia no existe</p>";
  }

  //Muestra una ficha con los datos limpios y, para el email y el teléfono, "(válido)" o "(no válido)".

  $nombreLimpio = normalizarNombre($nombre);
  $emailLimpio = normalizarEmail($email);
  $telefonoLimpio = limpiarTelefono($telefono);

  echo "<p>Nombre: " . $nombreLimpio . "</p>";
  echo "<p>Email: " . $emailLimpio . (emailValido($emailLimpio) ? " (válido)" : " (no válido)") . "</p>";
  echo "<p>Teléfono: " . $telefonoLimpio . (telefonoValido($telefonoLimpio) ? " (válido)" : " (no válido)") . "</p>";

  ?>

</body>

</html>
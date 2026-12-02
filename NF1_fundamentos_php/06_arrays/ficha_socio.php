<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Ficha Socio</title>
</head>

<body>

  <?php
  //Creamos un array asociativo llamado socio

  $socio = [
    "nombre" => "Marc",
    "edad" => 36,
    "actividad" => "Baloncesto",
    "cuota" => 29.90,
    "activo" => true
  ];

  // Mostramos un h2 con el nombre del socio y debajo p por datos, usaremos concatenacion
  echo "<h2>" . $socio["nombre"] . "</h2>";
  echo "<p> Edad: " . $socio["edad"] . " años </p>";
  echo "<p> Actividad Favorita: " . $socio["actividad"] . "</p>";
  // number_format: 2 decimales, coma decimal y punto de miles → 29,90
  echo "<p> Cuota: " . number_format($socio["cuota"], 2, ",", ".") . " euros </p>";
  echo "<p> Socio Activo: " . ($socio["activo"] ? "Si" : "No") . "</p>";

  // Nuestro socio cumple 1 año, hay que sumarle +1 a la edad y añadir una nueva clave, telefono
  $socio["edad"]++;
  $socio["telefono"] = "666666666"; // Teléfono como TEXTO: un número con 0 delante o con +34 se estropearía

  // con un foreach mostraremos todos los datos dentro de un ul con li por dato

  ?>

  <ul>
    <?php
    foreach ($socio as $clave => $valor) {
      if ($clave === "activo") {
        echo "<li>Estado: " . ($valor ? "Socio Activo" : "Socio Inactivo") . "</li>";
      } elseif ($clave === "cuota") {
        echo "<li>cuota: " . number_format($valor, 2, ",", ".") . " euros</li>";
      } else {
        echo "<li>" . $clave . ": " . $valor . "</li>";
      }
      // Queremos que se muestre si es activo o no, no un 1 o 0

    }
    ?>
  </ul>

  <hr>

  <?php
  //Mostraremos el email sin haber creado la clave nunca, usaremos ??
  // El ?? solo sustituye el VALOR: la etiqueta "Email:" va fuera, para que salga siempre
  echo "<p>Email: " . ($socio["email"] ?? "no indicado") . "</p>";

  //Preguntas!!!!!  Para que salga si esta activo o no usaremos operador ternario.

  // Que pasa si escribes echo "hola $socio['nombre']"; -> Parse error (no se ejecuta nada del archivo).
  // Lo correcto: echo "hola {$socio['nombre']}"; (el $ DENTRO de las llaves)
  // ${socio['nombre']} funciona, pero está obsoleto desde PHP 8.2 (Deprecated)

  ?>



</body>

</html>
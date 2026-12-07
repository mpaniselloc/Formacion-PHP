<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Socios: Array de Arrays</title>
</head>

<body>

  <?php

  // Creamos un array con 4 socios, es decir un array de arrays o un array bidimensional
  // Cada socio tiene nombre,edad,cuota y activo
  $socios = [
    ["nombre" => "Marc", "edad" => 35, "cuota" => 30.50, "activo" => true],
    ["nombre" => "Ana", "edad" => 28, "cuota" => 32.00, "activo" => false],
    ["nombre" => "Javier", "edad" => 42, "cuota" => 30.50, "activo" => true],
    ["nombre" => "Silvia", "edad" => 22, "cuota" => 31.00, "activo" => true],
  ];

  // PASO 6 (añadido): un quinto socio con $socios[] = [...] ANTES de los foreach.
  // Es mayor de 60 (lo pedía el paso 1). No hay que tocar nada más: el foreach recorre los que haya.
  $socios[] = ["nombre" => "Pepe", "edad" => 65, "cuota" => 25.00, "activo" => true];

  // Acumuladores (añadido, paso 4): se crean ANTES del bucle, a 0
  $totalCuotas = 0;   // suma de las cuotas de los socios ACTIVOS
  $activos = 0;       // cuántos socios activos hay

  //Mostramos sin bucle la cuota anual de Javier, leyendo directamente la posicion, lo podemos hacer asi porque sabemos la posicion
  echo "<p> La cuota mensual de " . $socios[2]["nombre"] . " es de " . number_format($socios[2]["cuota"], 2, ",", ".") . "€</p>";

  //Que pasa si no sabemos la posicion? Vamos a mostrar todos los socios en una table de HTML con una cabecera th con los campos y tr con los valores, recorriendo el array con un foreach cogiendo los valores del mismo array
  //Creamos la cabecera de la tabla
  echo "<table border=\"1\">";
  echo "<tr>";
  // Recorremos la primera posicion del array para coger los nombres de las columnas
  foreach ($socios[0] as $clave => $valor) {
    echo "<th>" . $clave . "</th>";
  }
  echo "</tr>";
  //Recorremos el array para crear las filas
  // En cada vuelta, $valor es UN SOCIO ENTERO (un array asociativo)
  foreach ($socios as $clave => $valor) {
    echo "<tr>";
    //Recorremos el array para crear las celdas
    foreach ($valor as $clave2 => $valor2) {
      // (paso 3) Igual que en ficha_socio.php: algunas claves se muestran de forma especial
      if ($clave2 === "activo") {
        echo "<td>" . ($valor2 ? "Activo" : "Inactivo") . "</td>";   // true/false → texto
      } elseif ($clave2 === "cuota") {
        echo "<td>" . number_format($valor2, 2, ",", ".") . "€</td>"; // 30.5 → 30,50€
      } else {
        echo "<td>" . $valor2 . "</td>";
      }
    }
    echo "</tr>";

    // (añadido, paso 4) Acumuladores: DENTRO del foreach de socios, FUERA del de celdas
    // (si los pusiéramos en el foreach de celdas, se sumarían una vez por cada celda)
    if ($valor["activo"]) {
      $totalCuotas += $valor["cuota"];   // leemos la clave directamente
      $activos++;
    }
  }
  echo "</table>";

  // (añadido, paso 5) El resumen va FUERA del bucle: sale una sola vez
  echo "<p>Socios activos: " . $activos . ". Ingresos del mes: " . number_format($totalCuotas, 2, ",", ".") . "€</p>";

  // PREGUNTAS
  // 1) echo $socios[1]; → Warning: Array to string conversion (sale "Array").
  //    $socios[1] no es un dato: es el socio ENTERO (un array). Para un dato: $socios[1]["nombre"].
  //
  // 2) Si a un socio le falta la clave "cuota":
  //    - En la tabla, a esa fila le faltaría una celda y las columnas se descolocarían.
  //    - En $valor["cuota"] saldría Warning: Undefined array key "cuota".
  //    Se evita con ??  →  $valor["cuota"] ?? 0




  ?>

</body>

</html>
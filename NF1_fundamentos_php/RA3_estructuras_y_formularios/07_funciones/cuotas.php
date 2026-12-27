<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Cuotas</title>
</head>

<body>

  <?php

  //Crearemos una funcion llamada tieneDescuento que coja como parametro la edad, y devuelva true si el socio es joven (de 15 a 20, ambos incluidos) o senior (mas de 60), y false si no  con ternario

  function tieneDescuento($edad)
  {
    return ($edad >= 15 && $edad <= 20) || $edad > 60; // la comparación ya devuelve true o false
  }

  //Tambien la podemos hacer con if normal, la llamaremos tieneDescuentoIf

  function tieneDescuentoIf($edad)
  {
    if (($edad >= 15 && $edad <= 20) || ($edad > 60)) {
      return true;
    } else {
      return false;
    }
  }

  // Creamos otra funcion llamada calcularCuota que recoja 2 parmetros, el precio base y la edad y devuelva el descuento si tieneDescuento es true, o el precio base si no

  function calcularCuota($precioBase, $edad)
  {
    return (tieneDescuento($edad)) ? $precioBase - ($precioBase * 0.2) : $precioBase;
  }

  // Creamos un estado Socio que devuelva Activo o Inactivo

  function estadoSocio($estado)
  {
    return $estado ? "Activo" : "Inactivo";
  }

  // Crearemos una function llamada saludar que coja 2 parametros y devuelva un string con el texto Hola, y el nombre

  function saludar($nombre, $saludo = "Hola")
  {
    return $saludo . ", " . $nombre;
  }

  //Llamamos la funcion 2 veces
  echo "<p>" . saludar("Marc") . "</p>";
  echo "<hr>";
  echo "<p>" . saludar("Marc", "Buenos días") . "</p>";




  //Copiamos el array de socios de la parte 6 y muestra una tabla con Nombre, edad,Cuota,Estado. La cuota se calcula con CalcularCuota (30,$socio["edad"]) y se muestra con formatearPrecio del ejercicico anterior (Copiala)
  function formatearPrecio($precio)
  {
    return number_format($precio, 2, ",", ".") . " €";
  }
  //Array de socios
  $socios = [
    ["nombre" => "Marc", "edad" => 35, "cuota" => 30.50, "activo" => true],
    ["nombre" => "Ana", "edad" => 28, "cuota" => 32.00, "activo" => false],
    ["nombre" => "Javier", "edad" => 42, "cuota" => 30.50, "activo" => true],
    ["nombre" => "Silvia", "edad" => 16, "cuota" => 31.00, "activo" => true],
  ];

  echo "<table>";
  echo "<tr>";
  echo "<th>Nombre</th>";
  echo "<th>Edad</th>";
  echo "<th>Cuota</th>";
  echo "<th>Estado</th>";
  echo "</tr>";
  foreach ($socios as $socio) {
    echo "<tr>";
    echo "<td>" . $socio["nombre"] . "</td>";
    echo "<td>" . $socio["edad"] . "</td>";
    echo "<td>" . formatearPrecio(calcularCuota(30, $socio["edad"])) . "</td>";
    echo "<td>" . estadoSocio($socio["activo"]) . "</td>";
    echo "</tr>";
  }
  echo "</table>";


  ?>

</body>

</html>
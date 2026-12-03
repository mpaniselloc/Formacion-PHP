<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Precios</title>
</head>

<body>

  <?php

  //Creamos una funcion formatearPrecio ($precio) que devuelva con return y sin echo el precio con 2 decimales, como decimal y el simbolo €

  function formatearPrecio($precio)
  {
    return number_format($precio, 2, ",", ".") . " €";
  }

  //Creamos una funcion llamada calcular iva que devuelva el 21% del precio

  function calcularIva($precio)
  {
    return $precio * 0.21;
  }

  //Creamos una funcion calcularTotal ($precio) que devuelva el precio mas su iva. Usaremos calcularIva dentro de esta funcion, ya que una funcion puede llamar a otra

  function calcularTotal($precio)
  {
    return $precio + calcularIva($precio);
  }


  //Ahora supongamos que la cuota es de 30.50€. Usaremos 3 <p> llamando a las 3 funciones

  $precio = 30.5;

  echo "<p> Cuota: " . formatearPrecio($precio) . "</p>";
  echo "<p> IVA (21%): " . formatearPrecio(calcularIva($precio)) . "</p>";
  echo "<p> Total: " . formatearPrecio(calcularTotal($precio)) . "</p>";


  //EXPERIMENTO!!!! crea un resultado = formatearprecio y haz un vardump, despues cambia el return por u eco y repetimos el var dump
  $resultado = formatearPrecio($precio);
  var_dump($resultado);



  ?>

</body>

</html>
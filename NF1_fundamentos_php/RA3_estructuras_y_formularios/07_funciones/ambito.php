<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Ambito</title>
</head>

<body>

  <?php

  //Creamos una variable que precioBase que sea 30

  $precioBase = 30;

  //Ahora creamos una funcion sin parametros que devuelva el valor del precioBase, si lo hacemos, si Hacemos esto nos dara un warning ya que la funcion no puede leer una variable que esta fuera de la funcion

  function mostrarPrecio()
  {
    return "Precio: " . $precioBase . "€";
  }
  echo mostrarPrecio();
  echo "<hr>";

  //Arreglo A: creamos mostrarPrecioA($precio) que reciba precio por parametro
  function mostrarPrecioA($precio)
  {
    return "Precio: " . $precio . "€";
  }
  echo mostrarPrecioA($precioBase);

  echo "<hr>";
  //Arreglo B: Crear una constante y una funcion mostrarPrecioB sin parametros que lo muestre por pantalla 


  const PRECIO_BASE = 30;

  function mostrarPrecioB()
  {
    return "Precio: " . PRECIO_BASE . "€";
  }

  echo mostrarPrecioB();
  echo "<hr>";



  //EXPERIMENTO CON COPIAS: Creamos $sesiones = 3 y una funcion llamada sumarSesiones con parametro que haga sesiones++, sin return. La llamamos y hacemos echo de sesiones. Cuanto vale?
  //Si lo hacemos de esta forma: nos seguira dando 3 ya que las variables locales son copias, no apuntan a la misma variable.
  function sumarSesiones($sesiones)
  {
    $sesiones++;
  }

  $sesiones = 3;

  sumarSesiones($sesiones);

  echo $sesiones;

  echo "<hr>";
  //Para logarlo tendriamos que hacer

  function sumarSesionesB($sesiones)
  {
    return $sesiones + 1;
  }

  $sesiones = sumarSesionesB($sesiones);
  echo $sesiones;


  ?>

</body>

</html>
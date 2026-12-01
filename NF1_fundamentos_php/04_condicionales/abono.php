<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Abono</title>
</head>

<body>

  <?php
  $tipoAbono = "mensual";

  $precio = match ($tipoAbono) {
    "mensual" => 30,
    "trimestral" => 80,
    "anual" => 300,
    default => 0
  };

  echo "<p> El abono " . $tipoAbono . " cuesta " . $precio . "€</p>";


  /*
  Si quitamos el default y ponemos en tipoAbono semanal salta este error.
   Fatal error: Uncaught UnhandledMatchError: Unhandled match case 'semanal' in C:\xampp\htdocs\formacion-php\NF1_fundamentos_php\04_condicionales\abono.php:15 Stack trace: #0 {main} thrown in C:\xampp\htdocs\formacion-php\NF1_fundamentos_php\04_condicionales\abono.php on line 15
   Esto es porque match es exhaustivo. */


  ?>

</body>

</html>
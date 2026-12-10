<?php

//Necesitamos el archivo proteger para que revise si la sesion esta iniciada

require_once "proteger.php";
?>


<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
</head>

<body>
  <h1>Hola!!!! , <?= htmlspecialchars($_SESSION["nombre"]) ?></h1>
  <p> Tu usuario es: <?= htmlspecialchars($_SESSION["usuario"]) ?></p>

  <a href="logout.php">Cerrar sesión</a>

</body>

</html>
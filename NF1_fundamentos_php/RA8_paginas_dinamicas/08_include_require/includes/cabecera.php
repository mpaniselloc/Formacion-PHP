<?php
// CABECERA: desde el DOCTYPE hasta el menú. ABRE <html> y <body>, pero NO los cierra (los cierra pie.php)
// (Comentario PHP y no HTML: delante del <!DOCTYPE> no debe llegar NADA al navegador)
?>
<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <!-- $titulo lo crea cada página ANTES de incluir la cabecera -->
  <title><?= $titulo ?></title>
</head>

<body>

  <h1> Panigym!!</h1>

  <!-- Navegador con los enlaces a las paginas inicio y clases -->
  <nav>

    <a href="inicio.php">Inicio</a> |
    <a href="clases.php">Clases</a>

  </nav>

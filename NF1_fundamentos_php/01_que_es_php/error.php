<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Errores php</title>
</head>

<body>

  <?php
  //Los errores no dejan que el codigo se ejecute, por tanto el siguiente echo no se ejecutrara (Hay que quitar el ; del primer echo para ver el error)
  //Parse error: syntax error, unexpected token "echo", expecting "," or ";" in C:\xampp\htdocs\Repaso Examen Servidor\NF1_fundamentos_php\01_que_es_php\error.php on line 15
  // Este error nos indica que falta un ; al final de la linea anterior
  echo "<p>Esto echo no se vera en pantalla </p>";
  // Con un PARSE ERROR no se ejecuta nada del archivo
  echo "<p>Este echo no se vera en pantalla </p>";
  ?>

</body>

</html>
<?php
//Recogemos los datos para mostrarlos, el ?? es para evitar errores en caso de que el usuario no envie ningun dato
//EN este caso usamos post y en la url no aparece la informacion: http://localhost/formacion-php/NF1_fundamentos_php/RA3_estructuras_y_formularios/09_formularios_get_post/procesar.php
$nombre = $_POST["nombre"] ?? "";
$edad = $_POST["edad"] ?? "";

// La url en caso de ser GET ES: http://localhost/formacion-php/NF1_fundamentos_php/RA3_estructuras_y_formularios/09_formularios_get_post/procesar.php?nombre=marc&edad=123
//Es decir, se ve la informacion en la URL

// EXPERIMENTOS!!!!!!

// a) Con GET, cambia el nombre directamente en la URL y pulsa Intro. ¿Qué pasa?
// Se envían datos a procesar.php SIN pasar por el formulario: cualquiera puede mandar lo que quiera.
// Por eso los datos siempre se validan en el servidor.

// b) Quita el name del campo edad y envía. ¿Qué sale?
// Sin name, la edad NO viaja. Como usamos ??, no sale ningún Warning: la edad queda vacía ("Tienes  años").
// (Sin ?? saldría: Warning: Undefined array key "edad")

// c) Escribe <b>Marc</b> como nombre, primero sin htmlspecialchars y después con. ¿Qué diferencia ves?
// Sin htmlspecialchars el navegador INTERPRETA las etiquetas (Marc sale en negrita).
// Con htmlspecialchars se ve el texto <b>Marc</b> tal cual, sin interpretarlo.

// d) Abre procesar.php directamente, sin el formulario, primero sin ?? y después con.
// Sin ?? → Warning: Undefined array key (es un AVISO: la página sigue y se muestra). Con ?? → nada.
?>
<!DOCTYPE html>
<html lang="es">

<head>
  <!-- Sin el esqueleto HTML y el charset, las tildes y la ñ ("años") pueden salir mal -->
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Datos recibidos</title>
</head>

<body>

  <!-- Los mostramos: todo dato del usuario pasa por htmlspecialchars -->
  <p>Hola, <?= htmlspecialchars($nombre) ?>. Tienes <?= htmlspecialchars($edad) ?> años.</p>

  <!-- Volvemos a formulario.html para recoger los datos -->
  <p><a href="formulario.html">Volver al formulario</a></p>

</body>

</html>

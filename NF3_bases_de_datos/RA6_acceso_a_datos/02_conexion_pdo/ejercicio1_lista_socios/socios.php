<?php

//Creamos la conexion a la base de datos

try {
  $conexion = new mysqli("localhost", "root", "", "fitzone"); // servidor, usuario, contraseña, base de datos
  $conexion->set_charset("utf8mb4");                          // para que salgan bien las tildes y las ñ
} catch (mysqli_sql_exception $e) {                           // si falla la conexión, entra aquí
  error_log($e->getMessage());                                // el detalle del error, solo para el programador
  exit("No se puede acceder a los datos ahora mismo");        // mensaje para el usuario y fin del programa
}

$resultado = $conexion->query("SELECT nombre,edad,nick from socios ORDER BY edad ASC");
$socios = $resultado->fetch_all(MYSQLI_ASSOC);
$jovenes = 0;

foreach ($socios as $socio) {
  if ($socio["edad"] < 30) {
    $jovenes++;
  }
}

$pedidosTotales = $conexion->query("SELECT COUNT(*) AS total FROM pedidos");
$fila = $pedidosTotales->fetch_assoc();
$totalPedidos = $fila["total"];


?>

<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Socios FitZone</title>
</head>

<body>
  <h1>Socios de FitZone</h1>
  <table border=1>
    <tr>
      <th>Nombre</th>
      <th>Edad</th>
      <th>Nick</th>
      <th> Tipo </th>
    </tr>
    <?php foreach ($socios as $socio) : ?>
      <tr>
        <td><?= htmlspecialchars($socio["nombre"]) ?> </td>
        <td><?= htmlspecialchars($socio["edad"]) ?> </td>
        <td><?= htmlspecialchars($socio["nick"]) ?> </td>
        <td><?= $socio["edad"] < 30 ? "Joven" : "Senior"; ?> </td>
      </tr>
    <?php endforeach; ?>
  </table>
  <p> El numero de socios es <?= count($socios) ?>, <?php echo $jovenes ?> Jovenes</p>
  <p> El total de pedidos es: <?php echo $totalPedidos ?></p>

</body>

</html>

<?php
//EXPERIMENTOS!!!!!!

//a) Cambiar "fitzone" por "gimnasio" en la conexión
// Respuesta: el usuario solo ve "No se puede acceder a los datos ahora mismo".
// El error real (Unknown database 'gimnasio') queda en C:\xampp\apache\logs\error.log,
// porque lo hemos guardado con error_log().

//b) Quitar el try...catch y repetir el cambio
// Respuesta: Fatal error: Uncaught mysqli_sql_exception: Unknown database 'gimnasio' in C:\xampp\...
// "Uncaught" = nadie ha recogido la excepción. El usuario ve rutas y datos internos,
// y la página se queda a medias.

//c) Escribir mal la tabla (socio) con la consulta fuera del try
// Respuesta: Fatal error: Uncaught mysqli_sql_exception: Table 'fitzone.socio' doesn't exist
// El catch NO lo recoge: solo recoge los errores de lo que está DENTRO de su try.

//d) Quitar MYSQLI_ASSOC
// Respuesta: las claves pasan a ser números: [0] => Ana, [1] => 18, [2] => ana18.
// $socio["nombre"] ya no existe y sale "Undefined array key". Además, TODOS salen como
// "Joven": $socio["edad"] vale null, y null < 30 es verdadero.


//PREGUNTAS!!!!!!

//1) ¿Qué diferencia hay entre lo que devuelve query() y lo que devuelve fetch_all()?
// Respuesta: query() devuelve un objeto con el resultado (mysqli_result), que todavía no son
// los datos. fetch_all() saca de ese objeto todas las filas y las devuelve en un array.

//2) ¿Por qué no se muestra $e->getMessage() al usuario?
// Respuesta: porque enseña datos internos (nombres de tablas, usuario de la base de datos...)
// que ayudan a un atacante, y al usuario no le sirven. El detalle va al registro.

//3) ¿Qué devuelven fetch_all() y fetch_assoc() cuando no hay resultados?
// Respuesta: fetch_all() devuelve un array vacío [] y fetch_assoc() devuelve null.
// Con PDO: fetchAll() también da [], pero fetch() da false.

//4) La conexión y la consulta con PDO. ¿Qué partes de la página no cambian?
// Respuesta:
//   try {
//     $db = new PDO("mysql:host=localhost;dbname=fitzone;charset=utf8mb4", "root", "");
//   } catch (PDOException $e) {
//     error_log($e->getMessage());
//     exit("No se puede acceder a los datos ahora mismo");
//   }
//   $stmt = $db->query("SELECT nombre, edad, nick FROM socios ORDER BY edad ASC");
//   $socios = $stmt->fetchAll(PDO::FETCH_ASSOC);
// No cambian el SQL, el contador de jóvenes, el foreach ni la tabla HTML:
// en los dos casos $socios es el mismo array de filas.

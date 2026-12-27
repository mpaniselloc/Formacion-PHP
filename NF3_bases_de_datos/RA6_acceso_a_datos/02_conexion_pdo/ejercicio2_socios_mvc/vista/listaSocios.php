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
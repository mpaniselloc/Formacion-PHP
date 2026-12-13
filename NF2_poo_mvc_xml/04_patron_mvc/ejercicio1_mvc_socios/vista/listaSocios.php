<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <title>FitZone · <?= $titulo ?></title>
</head>

<body>
  <!-- [VISTA] listaSocios.php — muestra una lista de socios. -->
  <!-- No calcula nada: pinta $titulo y $socios, que le pasa el controlador. -->

  <nav>
    <a href="index.php?accion=listar">Todos</a> |
    <a href="index.php?accion=jovenes">Jóvenes</a> |
    <a href="index.php?accion=premium">Premium</a>
  </nav>

  <h1><?= $titulo ?></h1>

  <table border="1">
    <tr>
      <th>Nombre</th>
      <th>Edad</th>
      <th>Plan</th>
    </tr>
    <?php foreach ($socios as $socio) : ?>
      <tr>
        <td><?= htmlspecialchars($socio->getNombre()) ?></td>
        <td><?= htmlspecialchars($socio->getEdad()) ?></td>
        <td><?= htmlspecialchars($socio->getPlan()) ?></td>
      </tr>
    <?php endforeach ?>
  </table>

  <p>Total: <?php echo count($socios); ?></p>
</body>

</html>
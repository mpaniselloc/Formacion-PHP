<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <title><?= $titulo ?></title>
</head>

<body>
  <!-- [VISTA] listaProductos — pinta los productos que le pasa el controlador.
       Recibe del controlador: $titulo (texto) y $productos (los <producto> del XML). -->

  <!-- Menú: los enlaces van SIEMPRE a index.php, nunca a la vista -->
  <nav>
    <a href="index.php?accion=listar">Todos</a> |
    <a href="index.php?accion=promociones">En promoción</a>
  </nav>

  <h1><?= $titulo ?></h1>

  <?php if (count($productos) === 0) : ?>
    <!-- Si el modelo no ha devuelto nada, no pintamos una tabla vacía -->
    <p>No hay productos</p>

  <?php else : ?>
    <table border="1">
      <!-- Cabecera: fuera del foreach, se escribe UNA vez -->
      <tr>
        <th>Id</th>
        <th>Nombre</th>
        <th>Categoría</th>s
        <th>Precio</th>
        <th>Promoción</th>
      </tr>

      <!-- Una fila por cada producto -->
      <?php foreach ($productos as $producto) : ?>
        <tr>
          <!-- id es un ATRIBUTO de <producto id="1">: con corchetes -->
          <td><?= $producto["id"] ?></td>

          <!-- nombre y categoria son ELEMENTOS hijos: con flecha -->
          <td><?= htmlspecialchars($producto->nombre) ?></td>
          <td><?= htmlspecialchars($producto->categoria) ?></td>

          <!-- (float) para que number_format reciba un número: 29.90 → 29,90 -->
          <td><?= number_format((float) $producto->precio, 2, ",", ".") ?> €</td>

          <!-- (string) para comparar: sin él, === "si" es siempre false -->
          <?php if ((string) $producto->promocion === "si") : ?>
            <td>-30 % → <?= number_format((float) $producto->precio * 0.70, 2, ",", ".") ?> €</td>
          <?php else : ?>
            <td>Sin oferta</td>
          <?php endif; ?>
        </tr>
      <?php endforeach; ?>
    </table>

    <!-- count funciona con los dos: la raíz del XML (cuenta sus hijos) y el array de promociones -->
    <p>Total: <?= count($productos) ?> productos</p>
  <?php endif; ?>
</body>

</html>
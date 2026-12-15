<?php
// [VISTA] tienda.php — listado de productos del socio, generado dinámicamente desde el XML.
// La carga el controlador (método inicio()) cuando el usuario de la sesión NO es "admin".
// Recibe del controlador:
//   $titulo    → "Tienda FitZone" (lo usa la cabecera)
//   $productos → los productos que devuelve ProductoModelo->obtenerProductos()
//                (el objeto SimpleXML con los <producto>; foreach recorre sus hijos)
include __DIR__ . "/cabecera.php";   // la cabecera común (abre <html> y <body>)
?>

<main class="ancho">
  <h1>Tienda FitZone</h1>

  <?php if (count($productos) === 0) : /* si el modelo no ha devuelto nada… */ ?>
    <p>No hay productos</p>

  <?php else : ?>
    <?php foreach ($productos as $producto) : /* un recuadro por cada <producto> del XML */ ?>

      <div class="producto"> <?php /* imagen a la izquierda, datos a la derecha (CSS) */ ?>

        <img src="img/productos/<?= htmlspecialchars($producto->imagen) ?>"
          alt="<?= htmlspecialchars($producto->nombre) ?>"> <?php /* ruta desde index.php; el nombre del archivo sale del XML */ ?>

        <div class="datos">
          <p><strong>Nombre:</strong> <?= htmlspecialchars($producto->nombre) ?></p> <?php /* elemento hijo → flecha */ ?>
          <p><strong>Marca:</strong> <?= htmlspecialchars($producto->marca) ?></p>
          <p><strong>Categoría:</strong> <?= htmlspecialchars($producto->categoria) ?></p>
          <p><strong>Precio:</strong> <?= number_format((float) $producto->precio, 2, ",", ".") ?> €</p> <?php /* (float): number_format necesita un número */ ?>

          <?php if ((string) $producto->promocion === "si") : /* (string): sin él, === "si" siempre es false */ ?>
            <p class="promo">
              Promoción -30% → <?= number_format((float) $producto->precio * 0.70, 2, ",", ".") ?> €
            </p> <?php /* la marca de promoción que pide la práctica + el precio rebajado */ ?>
          <?php endif; ?>

          <form> <?php /* botón de compra: de momento no hace nada (se completará más adelante) */ ?>
            <button type="button">Comprar</button>
          </form>
        </div>

      </div>

    <?php endforeach; ?>
  <?php endif; ?>
</main>

</body> <?php /* la cabecera abrió <html> y <body>: aquí se cierran */ ?>
</html>

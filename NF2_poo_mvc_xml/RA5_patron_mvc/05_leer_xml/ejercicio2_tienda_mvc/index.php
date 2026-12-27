<?php
// [ENTRADA] index.php — el router: lee la acción y llama al método del controlador.
require_once __DIR__ . "/controlador/ProductoControlador.php";

$controlador = new ProductoControlador();
$accion = $_GET["accion"] ?? "listar";

// si $accion es "promociones" → $controlador->promociones();
// si no                       → $controlador->listar();
if ($accion === "promociones") {
  $controlador->promociones();
} else {
  $controlador->listar();
}


//PREGUNTAS!!!!!!

//1) ¿Qué parte del código del ejercicio 1 ha ido al modelo y cuál a la vista?
// Respuesta: al MODELO (ProductoModelo.php) ha ido todo lo que tiene que ver
// con los DATOS: la ruta del XML, comprobar que existe (file_exists), cargarlo
// con simplexml_load_file y el filtro de las promociones (foreach + if
// (string) ... === "si" + []). Sin un solo echo.
// A la VISTA (listaProductos.php) ha ido todo lo que se VE: la tabla, la
// cabecera, una fila por producto, el number_format con (float), el cálculo
// del -30 % para mostrarlo, el "Sin oferta" y el total con count().
// Lo nuevo, que en el ejercicio 1 no existía, es lo que los CONECTA: el
// controlador (pide los datos y carga la vista) e index.php (el router que
// decide qué método del controlador se ejecuta según ?accion=).
// Diferencia importante: en el ejercicio 1 contábamos con contadores ($total++)
// mientras recorríamos; aquí cada acción ya recibe su lista y basta con count().

//2) ¿Qué archivo tendrías que cambiar si los productos pasaran a estar en una
//   base de datos? ¿Y con la forma B?
// Respuesta: con la FORMA A (la nuestra) habría que cambiar el MODELO y también
// la VISTA. El modelo, porque en vez de simplexml_load_file haría una consulta
// a la base de datos. Y la vista, porque está escrita "en idioma XML":
// $producto["id"] (atributo), $producto->nombre (elemento), (string)
// $producto->promocion === "si"... Una base de datos devuelve otra cosa
// (normalmente arrays como $fila["nombre"]), así que la vista dejaría de
// funcionar. El controlador e index.php NO cambian.
// Con la FORMA B (una clase Producto), el modelo convertiría cada fila de la
// base de datos en un new Producto(...) y la vista seguiría usando
// $producto->getNombre(), $producto->estaEnPromocion()... exactamente igual.
// Solo cambiaría el MODELO. Esa es la ventaja de la forma B: la vista no sabe
// de dónde vienen los datos. La forma A es más corta, pero la vista depende
// del formato del XML.

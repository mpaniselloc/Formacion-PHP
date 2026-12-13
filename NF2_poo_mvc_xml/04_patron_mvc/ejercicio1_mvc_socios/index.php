<?php
// [ENTRADA] index.php — punto de entrada de la aplicación.
// Todas las peticiones pasan por aquí: lee la acción de la URL
// (index.php?accion=...) y llama al método del controlador que toca.
require_once "controlador/SocioControlador.php";

// 1) Creamos el controlador (y él, en su constructor, crea el modelo)
$controlador = new SocioControlador();

// 2) ¿Qué quiere hacer el usuario? Viene en la URL. Si no viene nada → "listar"
$accion = $_GET["accion"] ?? "listar";

// 3) Según la acción, llamamos a un método u otro del controlador
if ($accion === "jovenes") {
  $controlador->listarJovenes();
} elseif ($accion === "premium") {
  $controlador->listarPorPlan("premium");
} else {
  $controlador->listar();
}


//EXPERIMENTOS!!!!!!

//a) En el controlador, cambiar __DIR__ . "/../modelo/SocioModelo.php" por "../modelo/SocioModelo.php".
// Respuesta: la aplicación entera deja de funcionar:
//   Warning: require_once(../modelo/SocioModelo.php): Failed to open stream: No such file or directory
//   Fatal error: Uncaught Error: Failed opening required '../modelo/SocioModelo.php'
// Una ruta relativa se calcula desde el archivo que pidió el navegador
// (index.php), no desde el controlador. Desde la carpeta de index.php,
// "../modelo" sale FUERA del proyecto. Con __DIR__ (la carpeta del archivo
// donde está escrito el require) la ruta siempre es correcta.

//b) Abrir directamente vista/listaSocios.php en el navegador.
// Respuesta: sale la página rota, con avisos:
//   Warning: Undefined variable $titulo (en el <title> y en el <h1>)
//   Warning: Undefined variable $socios
//   Warning: foreach() argument must be of type array|object, null given
//   Fatal error: count(): Argument #1 ($value) must be of type Countable|array, null given
// La vista no tiene datos propios: $titulo y $socios los crea el
// controlador justo antes de hacer el require. Si nadie pasa por el
// controlador, esas variables no existen. Además, los enlaces del menú
// apuntarían a vista/index.php, que no existe. Por eso al navegador solo
// se le da index.php: las vistas nunca se abren directamente.

//c) En listar(), poner el require de la vista ANTES de $socios = ...
// Respuesta: se ve el título "Todos los socios" (porque $titulo sí se creó
// antes), pero la tabla sale vacía y aparecen los mismos avisos que en b):
//   Warning: Undefined variable $socios
//   Warning: foreach() argument must be of type array|object, null given
//   Fatal error: count(): ... null given
// El require pega la vista en ese punto y la ejecuta en ese momento:
// cuando la vista se ejecuta, $socios todavía no existe (se crea en la
// línea siguiente, cuando ya es tarde). Primero los datos, después la vista.

//d) index.php?accion=inventada
// Respuesta: se muestra la lista completa ("Todos los socios", Total: 5),
// sin errores. "inventada" no es "jovenes" ni "premium", así que entra en el
// else, que llama a listar(). El else hace de acción por defecto: cualquier
// acción desconocida (o ninguna, gracias al ?? "listar") muestra la lista.

//PREGUNTAS!!!!!!

//1) ¿Qué archivo tendrías que cambiar si los socios pasan a estar en un XML?
//   ¿Y si quieres que la tabla sea de otro color?
// Respuesta: si los datos pasan a un XML, solo cambia el MODELO
// (SocioModelo.php): su constructor leería el XML en vez de crear los socios
// a mano. El controlador, la vista e index.php no se tocan, porque siguen
// llamando a obtenerTodos(), obtenerJovenes()... igual que antes. Si cambia
// el color de la tabla, solo cambia la VISTA (listaSocios.php o su CSS): el
// modelo y el controlador no saben nada de colores. Esa es la ventaja de
// separar presentación y lógica.

//2) ¿Cómo le llegan los datos a la vista?
// Respuesta: el método del controlador pide los datos al modelo y los guarda
// en variables locales ($socios, $titulo). Después hace require de la vista
// DENTRO del mismo método. Como require pega la vista en ese punto, la vista
// puede usar esas variables como si fueran suyas. La vista nunca pide datos
// por su cuenta: solo pinta lo que el controlador le ha preparado.

//3) ¿Por qué todos los enlaces apuntan a index.php y no a la vista?
// Respuesta: porque index.php es el punto de entrada: es el que crea el
// controlador, lee la acción y hace que el controlador prepare los datos
// antes de cargar la vista. Si un enlace fuera directo a la vista, nadie
// prepararía $socios ni $titulo y la página saldría rota (experimento b).
// Así, toda petición pasa por el mismo camino: index → controlador →
// modelo → vista.

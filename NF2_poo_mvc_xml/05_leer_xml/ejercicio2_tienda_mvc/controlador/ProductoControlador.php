<?php
require_once __DIR__ . "/../modelo/ProductoModelo.php";
//Controlador para manejar los productos

class ProductoControlador
{
  private ProductoModelo $modelo; //Modelo de productoModelo para realizar las acciones necesarias.

  public function __construct() //Constructor del controlador que inicializa el modelo
  {
    $this->modelo = new ProductoModelo; //Instanciamos el modelo. Este modelo es un nuevo objeto de la clase ProductoModelo.
  }

  public function listar()
  { //Metodo para obtener todos los productos
    $titulo = "Todos los productos"; //Sring con el titulo que se enviara a la vista
    $productos = $this->modelo->mostrarProductos(); //Obtenemos todos los productos llamando al metodo mostrarProductos del modelo
    require __DIR__ . "/../vista/listaProductos.php";
  }

  public function promociones()
  {
    $titulo = "Productos en promoción"; //Sring con el titulo que se enviara a la vista
    $productos = $this->modelo->mostrarPromocion(); //Obtenemos todos los productos en promoción llamando al metodo mostrarPromocion del modelo
    require __DIR__ . "/../vista/listaProductos.php"; //Cargamos la vista
  }
}

<?php

class ProductoModelo
{

  // Creamos el archivo XML
  private $xmlFile = __DIR__ . '/productos.xml';

  //Creamos un método para mostrar los productos
  public function mostrarProductos()
  {
    if (file_exists($this->xmlFile)) { // SI el archivo existe
      $productos = simplexml_load_file($this->xmlFile); // En una variable llamada productos guardamos el archivo XML cargado
      return $productos; //Devolvemos el archivo
    } else {
      exit('Error al cargar los productos');
    }
  }


  public function mostrarPromocion()
  {
    $promociones = [];


    foreach ($this->mostrarProductos() as $producto) {
      if ((string)$producto->promocion === "si") {
        $promociones[] = $producto;
      }
    }
    return $promociones;
  }
}

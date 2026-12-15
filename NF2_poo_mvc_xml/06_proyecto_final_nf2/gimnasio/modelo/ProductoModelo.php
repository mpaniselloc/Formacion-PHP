<?php

//Clase para gestionar los productos

class ProductoModelo
{
  private $xmlFile = __DIR__ . '/datos/productos.xml';

  public function obtenerProductos() // funcion para cargar los productos
  {
    if (file_exists($this->xmlFile)) { // si existe el archivo
      $productos = simplexml_load_file($this->xmlFile); // cargamos el archivo
      return $productos; // devolvemos el archivo
    } else {
      exit("No se ha podido cargar los productos"); // si no existe el archivo
    }
  }
}

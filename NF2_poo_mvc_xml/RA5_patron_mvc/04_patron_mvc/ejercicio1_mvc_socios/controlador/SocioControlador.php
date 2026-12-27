<?php
// [CONTROLADOR] SocioControlador — recibe lo que pide el usuario,
// pide los datos al modelo y carga la vista para mostrarlos.
require_once __DIR__ . "/../modelo/SocioModelo.php";

class SocioControlador
{
  //atributo privado para guardar el modelo
  private SocioModelo $modelo;

  //Metodo constructor que crea el modelo
  public function __construct()
  {
    $this->modelo = new SocioModelo();
  }


  // Metodo para obtener los socios y listar
  public function listar()
  {
    $socios = $this->modelo->obtenerTodos();
    $titulo = "Todos los socios";
    require __DIR__ . "/../vista/listaSocios.php";
  }

  public function listarJovenes()
  {
    $socios = $this->modelo->obtenerJovenes();
    $titulo = "Socios jóvenes";
    require __DIR__ . "/../vista/listaSocios.php";
  }

  public function listarPorPlan($plan)
  {
    $socios = $this->modelo->obtenerPorPlan($plan);
    $titulo = "Socios del plan " . $plan;
    require __DIR__ . "/../vista/listaSocios.php";
  }
}

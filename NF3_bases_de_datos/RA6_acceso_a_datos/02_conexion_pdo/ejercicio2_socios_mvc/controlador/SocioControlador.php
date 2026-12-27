<?php

require_once __DIR__ . "/../modelo/SocioModelo.php";


class SocioControlador
{
  private $modelo;

  function __construct()
  {
    $this->modelo = new SocioModelo();
  }

  public function listar()
  {
    $socios = $this->modelo->obtenerSocios();
    $jovenes = $this->modelo->contarJovenes($socios);
    $totalPedidos = $this->modelo->contarPedidos();

    require __DIR__ . "/../vista/listaSocios.php";
  }
}

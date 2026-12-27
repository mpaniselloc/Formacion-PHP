<?php
require_once __DIR__ . "/Socio.php";



class SocioModelo
{
  //Creamos un array de socios
  private array $socios;


  public function __construct()
  {
    // Creamos 5 socios con new socio, que 2 sean jovenes (15-20) y 2 con plan premium
    $this->socios = [
      new Socio("Juan", 18, "premium"), //joven y premium
      new Socio("Maria", 20, "premium"), //joven y premium
      new Socio("Pedro", 22, "básico"), //no joven y basico
      new Socio("Luis", 25, "básico"),
      new Socio("Ana", 28, "básico"),
    ];
  }


  //funcion que devuelva todos los socios
  public function obtenerTodos(): array
  {
    return $this->socios;
  }


  //Metodo para obtener los socios jovenes

  public function obtenerJovenes(): array
  {
    $jovenes = [];
    foreach ($this->socios as $socio) {
      if ($socio->esJoven()) {
        $jovenes[] = $socio;
      }
    }
    return $jovenes;
  }

  //Metodo para obtener por el plan de los socios
  public function obtenerPorPlan(string $plan): array
  {
    $sociosPlan = [];
    foreach ($this->socios as $socio) {
      if ($socio->getPlan() === $plan) {
        $sociosPlan[] = $socio;
      }
    }
    return $sociosPlan;
  }
}

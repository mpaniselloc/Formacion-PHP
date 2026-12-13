<?php

class Socio
{
  private string $nombre;
  private int $edad;
  private string $plan;



  public function __construct(string $nombre, int $edad, string $plan = "basico")
  {
    $this->nombre = $nombre;
    $this->edad = $edad;
    $this->plan = $plan;
  }

  //getters

  public function getNombre(): string
  {
    return $this->nombre;
  }

  public function getEdad(): int
  {
    return $this->edad;
  }

  public function getPlan(): string
  {
    return $this->plan;
  }


  //Creamos un set para la edad con control de errores.

  public function setEdad(int $edad): bool
  {
    if ($edad < 14 || $edad > 99) {
      return false;
    } else {
      $this->edad = $edad;
      return true;
    }
  }


  //Reutilizamos presentarse, esJoven y mejorarPlan del ejercicio anterior
  public function presentarse(): string
  {
    return "Hola, soy " . $this->nombre . " y tengo " . $this->edad . " años. Mi plan es " . $this->plan . ".";
  }

  public function esJoven(): bool
  {

    if ($this->edad >= 15 && $this->edad <= 20) {
      return true;
    } else
      return false;
  }

  public function mejorarPlan(): void
  {
    $this->plan = "premium";
  }
}


//Creamos los socios

$ana = new Socio("Ana", 18);
$pepe = new Socio("Pepe", 65, "premium");

//Los mostramos en parrafos distintos con su presentacion
echo "<p>" . $ana->presentarse() . "</p>";
echo "<p>" . $pepe->presentarse() . "</p>";

// Intentamos acceder a una propiedad privada sin getter y nos daria error, para acceder a ella usariamos el getter
//echo $ana->edad; // Sin el getter nos daria error.
echo "<p>Edad de Ana: " . $ana->getEdad() . "</p>";
echo "<hr>";

//Intentaremos cambiar la edad con el setter mostrando errores en caso de que falle

//En este caso la edad no se puede cambiar por la condicion que tenemos en el setEdad(). Si ponemos 36 se cambiaria
if ($ana->setEdad(10)) {
  echo "Edad cambiada";
} else {
  echo "No se ha podido cambiar la edad";
}

//setEdad(10) devuelve false porque 10 no está entre 14 y 99, así que la edad no cambia y sigue en 18."
echo "<p> Edad de Ana: " . $ana->getEdad() . "</p>";


//EXPERIMENTOS!!!!!!

//a) echo $ana->edad;  y  $ana->edad = 50;
// Respuesta: los dos dan el mismo error fatal:
//   "Fatal error: Uncaught Error: Cannot access private property Socio::$edad"
// Una propiedad private no se puede LEER ni CAMBIAR desde fuera de la clase.
// Para leerla está getEdad() y para cambiarla setEdad(), que además la valida.
// (Con propiedades public de la Parte 01 las dos líneas funcionaban.)

//b) $x = new Socio();  (sin datos)
// Respuesta: "Fatal error: Uncaught ArgumentCountError: Too few arguments to
// function Socio::__construct(), 0 passed ... and at least 2 expected".
// El constructor exige nombre y edad (el plan no, porque tiene valor por
// defecto: por eso dice "at least 2"). Ya no se puede crear un socio a medias,
// como pasaba en la Parte 01 con new Socio() vacío.

//c) new Socio("Luis", "hola")  y  new Socio("Luis", "30")
// Respuesta:
//  - "hola": "Fatal error: Uncaught TypeError: Socio::__construct(): Argument #2
//    ($edad) must be of type int, string given". El tipo int del parámetro
//    protege: "hola" no se puede convertir en número.
//  - "30": funciona. PHP convierte el texto "30" en el número 30 (getEdad()
//    devuelve int(30)), porque es un texto que representa un entero.
// Por eso los datos de un formulario (siempre texto) se validan ANTES de
// crear el objeto.

//d) Escribir mal el constructor: __constructor
// Respuesta: no da error al hacer new Socio("Ana", 18), pero el objeto queda
// VACÍO: var_dump muestra las tres propiedades como "uninitialized". PHP solo
// ejecuta automáticamente un método que se llame exactamente __construct; el
// __constructor es para PHP un método normal que nadie llama, y los datos
// "Ana" y 18 se ignoran. En cuanto se usa una propiedad (getEdad, presentarse)
// sale: "Fatal error: Typed property Socio::$edad must not be accessed before
// initialization".

//PREGUNTAS!!!!!!

//1) ¿Qué ventaja tiene que edad sea private con setEdad(), frente a dejarla public?
// Respuesta: con public, cualquiera puede escribir $ana->edad = -5 y el objeto
// se queda con un dato imposible. Con private, la ÚNICA forma de cambiar la
// edad desde fuera es setEdad(), y setEdad() comprueba que esté entre 14 y 99
// antes de guardarla. Así el socio nunca tiene una edad incorrecta, y la regla
// está en un solo sitio (si cambia, se cambia solo en setEdad). Esto es la
// ENCAPSULACIÓN.

//2) ¿Por qué no hacemos un setNombre()?
// Respuesta: porque el nombre no debe cambiar después de crear el socio. Se da
// una sola vez en el constructor, y al ser private y no tener setter, desde
// fuera solo se puede LEER (getNombre), nunca cambiar. Sin setter = dato de
// solo lectura. Con el plan pasa algo parecido: no hay setPlan, solo cambia a
// través de mejorarPlan(), que es la única operación permitida.

//3) ¿Cuándo se ejecuta el constructor? ¿Hay que llamarlo a mano?
// Respuesta: se ejecuta solo, automáticamente, en el momento de hacer
// new Socio(...), con los datos que van entre los paréntesis. No hay que
// llamarlo a mano (nunca se escribe $ana->__construct()). Se ejecuta una vez
// por cada objeto que se crea.

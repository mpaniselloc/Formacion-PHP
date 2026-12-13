<?php

//Creamos la clase persona

class Persona
{
  protected string $nombre;
  protected int $edad;


  public function __construct(string $nombre, int $edad)
  {
    $this->nombre = $nombre;
    $this->edad = $edad;
  }

  //Getters de nombre y edad

  public function getNombre(): string
  {
    return $this->nombre;
  }

  public function getEdad(): int
  {
    return $this->edad;
  }

  public function presentarse(): string
  {
    return "Hola, soy " . $this->nombre . " y tengo " . $this->edad . " años";
  }
}


// Creamos la clase socio que hereda las propiedad de persona
class Socio extends Persona
{
  private string $plan;

  public function __construct(string $nombre, int $edad, string $plan = "basico")
  {
    parent::__construct($nombre, $edad);
    $this->plan = $plan;
  }


  //Creamos el getter de plan

  public function getPlan(): string
  {
    return $this->plan;
  }

  //Sobreescribimos el metodo preesentarse
  public function presentarse(): string
  {
    return parent::presentarse() . " Mi plan es " . $this->plan;
  }
}


//Creamos la clase Monitor que tambien hereda de Persona

class Monitor extends Persona
{

  //propiedad privada
  private string $especialidad;

  //constructor de Monitor

  public function __construct(string $nombre, int $edad, string $especialidad)
  {
    parent::__construct($nombre, $edad);
    $this->especialidad = $especialidad;
  }

  //Creamos el getter de especialidad

  public function getEspecialidad(): string
  {
    return $this->especialidad;
  }


  //Modificamos el metodo de presentarse

  public function presentarse(): string
  {
    return parent::presentarse() . " Soy monitor de " . $this->especialidad;
  }
}



// Vamos a crear un Array de Personas, en las cuales puede haber socios o monitores

$personas = [
  new Socio("Ana", 18, "premium"),
  new Socio("Pepe", 65),
  new Monitor("Luis", 30, "Spinning"),
  new Monitor("Marta", 41, "Pilates"),
];


//Hacemos un foreach generico de personas y luego usamos los presentamos, podemos ver el polimorfismo en accion.
echo "<h2> Presentaciones </h2>";
foreach ($personas as $persona) {
  echo "<p>" . $persona->presentarse() . "</p>";
}

// Ahora haremos un foreach pero usando instanceof, solo para que se muestren los monitores.
echo "<h2> Actividades de los monitores </h2>";

foreach ($personas as $persona) {
  if ($persona instanceof Monitor) {
    echo "<p> Clase de " . $persona->getEspecialidad() . " con " . $persona->getNombre() . "</p>";
  }
}


//EXPERIMENTOS!!!!!!

//a) Quitar parent::__construct del constructor de Monitor.
// Respuesta: los socios se presentan bien, pero al llegar a Luis sale:
//   "Fatal error: Uncaught Error: Typed property Persona::$nombre must not be
//   accessed before initialization"
// y la página se corta ahí. Como Monitor tiene SU PROPIO constructor, PHP ya
// no ejecuta el de Persona por su cuenta: si no lo llamamos con
// parent::__construct, nadie guarda el nombre ni la edad, y se quedan sin
// valor (uninitialized). La especialidad sí se guarda, porque esa la asigna
// el constructor de Monitor.

//b) Cambiar protected por private en las propiedades de Persona.
// Respuesta: en MI código todo sigue funcionando igual, porque las hijas no
// usan $this->nombre ni $this->edad: llaman a parent::presentarse(), y ese
// método es de Persona, que sí puede ver sus propiedades privadas. Pero si
// una hija usa directamente $this->nombre (lo probé en el presentarse de
// Monitor con "Soy " . $this->nombre), sale:
//   "Warning: Undefined property: Monitor::$nombre"
// y la frase queda "Soy , monitor de Spinning". Lo private es SOLO de la
// clase que lo declara: las hijas no lo ven. Con protected, sí.

//c) echo $personas[0]->nombre; desde fuera.
// Respuesta: "Fatal error: Uncaught Error: Cannot access protected property
// Socio::$nombre". protected funciona como private desde fuera: no se puede
// leer. Para eso está getNombre(). Fíjate en que dice "Socio::$nombre": el
// objeto es un Socio, aunque la propiedad la haya declarado Persona.

//d) Borrar el presentarse() de Monitor.
// Respuesta: no da ningún error. Los monitores se presentan con la versión
// del padre: "Hola, soy Luis y tengo 30 años", sin la especialidad. Si la
// hija no tiene el método, PHP lo busca en el padre y usa ese (herencia).
// Es lo mismo que pasaba con el método mal escrito "presentarte".

//PREGUNTAS!!!!!!

//1) ¿Qué ventaja tiene la herencia frente a escribir Socio y Monitor por separado?
// Respuesta: lo común (nombre, edad, constructor, getNombre, getEdad,
// presentarse) se escribe UNA sola vez, en Persona, y las dos hijas lo
// reciben. Si hay que cambiar algo común (por ejemplo la frase de
// presentarse), se cambia en un solo sitio y se aplica a socios y monitores.
// Además, como los dos SON Persona, se pueden guardar juntos en un array y
// tratar igual (polimorfismo).

//2) ¿Qué diferencia hay entre private y protected?
// Respuesta: desde fuera de la clase los dos son iguales: no se puede leer ni
// cambiar la propiedad. La diferencia está en las clases hijas: protected SÍ
// se puede usar en las hijas con $this->, private NO (solo en la clase que lo
// declara; en la hija da "Undefined property").

//3) ¿Para qué sirve parent::? Pon los dos usos que has visto.
// Respuesta: sirve para llamar a algo de la clase PADRE desde la hija.
//  - parent::__construct($nombre, $edad): ejecutar el constructor del padre
//    para que guarde nombre y edad.
//  - parent::presentarse(): usar la versión del padre de un método que la
//    hija ha sobrescrito, y añadirle su parte ("... Mi plan es premium").

//4) ¿Por qué el mismo $persona->presentarse() muestra cosas distintas?
// Respuesta: por el POLIMORFISMO. En el foreach, $persona es cada vez un
// objeto distinto; cuando es un Socio se ejecuta el presentarse() de Socio y
// cuando es un Monitor el de Monitor. PHP mira de qué clase es el objeto y
// usa SU versión del método. La línea es la misma, pero el objeto decide.

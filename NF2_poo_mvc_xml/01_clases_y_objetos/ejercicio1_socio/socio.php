<?php

class Socio
{
  public string $nombre = "";
  public int $edad = 0;
  public string $plan = "basico";

  public function presentartse(): string
  {
    return "Soy " . $this->nombre . " , tengo " . $this->edad . " años y mi plan es " . $this->plan;
  }

  public function esJoven(): bool
  {

    if ($this->edad >= 15 && $this->edad <= 20) {
      return true;
    } else
      return false;
  }

  public function cambiarPlan(): void
  {
    $this->plan = "premium";
  }
}


// Creamos ana
$ana = new Socio();
$ana->nombre = "Ana";
$ana->edad = 18;

//Creamos a Pepe
$pepe = new Socio();
$pepe->nombre = "Pepe";
$pepe->edad = 65;

echo "<p>" . $ana->presentartse() . "</p>";
echo "<p>" . $pepe->presentartse() . "</p>";


// Comprobamos si son jovenes
if ($ana->esJoven()) {
  echo "<p>" . $ana->nombre . " es joven</p>";
} else {
  echo "<p>" . $ana->nombre . " no es joven</p>";
}

if ($pepe->esJoven()) {
  echo "<p>" . $pepe->nombre . " es joven</p>";
} else {
  echo "<p>" . $pepe->nombre . " no es joven</p>";
}

//Mejoramos el plan de pepe
$pepe->cambiarPlan();

//Volvemos a mostrar su presentacion y la de ana tambien
echo "<p>" . $ana->presentartse() . "</p>";
echo "<p>" . $pepe->presentartse() . "</p>";


//EXPERIMENTOS!!!!!!

//a) Dentro de presentarse(), cambiar $this->nombre por $nombre.
// Respuesta: sale "Warning: Undefined variable $nombre" y la frase queda
// "Soy , tengo...". Dentro de un método, $nombre es una variable LOCAL del
// método (que no existe), no la propiedad del objeto. Las propiedades se
// usan siempre con $this->nombre.

//b) echo $ana->$nombre; (con $ después de la flecha)
// Respuesta: salen DOS avisos:
//   Warning: Undefined variable $nombre
//   Warning: Undefined property: Socio::$
// Con $, PHP cree que $nombre es una variable que contiene el NOMBRE de la
// propiedad. Como $nombre no existe (vale null), busca una propiedad sin
// nombre ("Socio::$"). Después de la flecha va el nombre SIN $: $ana->nombre.

//c) $ana->apellido = "López"; (una propiedad que no está en la clase)
// Respuesta: en XAMPP no sale nada y funciona (echo muestra "López"): PHP
// crea la propiedad en ese objeto solo ("propiedad dinámica"). Pero desde
// PHP 8.2 está desaconsejado: con todos los avisos activados sale
// "Deprecated: Creation of dynamic property Socio::$apellido is deprecated".
// XAMPP no lo muestra porque su php.ini oculta los avisos Deprecated
// (error_reporting = E_ALL & ~E_DEPRECATED). Además, solo Ana tendría
// apellido: Pepe no. Las propiedades se declaran SIEMPRE en la clase.

//d) $ana->saludar(); (un método que no existe)
// Respuesta: "Fatal error: Uncaught Error: Call to undefined method
// Socio::saludar()". Es un error fatal: el script se para ahí y no se
// ejecuta nada de lo que hay debajo. Con propiedades PHP solo avisa, pero
// un método que no existe detiene el programa.

//PREGUNTAS!!!!!!

//1) ¿Por qué al mejorar el plan de Pepe no cambia el de Ana?
// Respuesta: porque cada objeto tiene SUS PROPIAS propiedades. Al llamar a
// $pepe->mejorarPlan(), dentro del método $this es $pepe, así que
// $this->plan = "premium" solo cambia el plan de Pepe. Ana es otro objeto
// (#1, Pepe es #2) con su propio plan, que sigue en "básico".

//2) ¿Qué diferencia hay entre Socio y $ana?
// Respuesta: Socio es la CLASE: el molde que dice qué datos (nombre, edad,
// plan) y qué acciones (presentarse, esJoven...) tendrá cada socio, pero no
// es ningún socio. $ana es un OBJETO (una instancia) creado con new Socio():
// un socio concreto con sus propios datos. De una clase salen muchos objetos.

//3) ¿Qué ventaja tiene $ana->esJoven() frente a la función tipoEdad($edad) de NF1?
// Respuesta: el método está UNIDO a los datos: no hay que pasarle la edad,
// porque la coge del propio objeto con $this->edad, así que no se le puede
// pasar una edad equivocada. Todo lo que tiene que ver con el socio (datos
// y acciones) está junto en la clase Socio, y se lee como una pregunta al
// objeto: "¿Ana es joven?". Si cambia la regla, se cambia en un solo sitio.

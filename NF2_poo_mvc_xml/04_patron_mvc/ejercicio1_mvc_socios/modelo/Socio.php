<?php
// [MODELO] Socio.php — la clase que representa a UN socio del gimnasio.
// Forma parte del MODELO: guarda los datos de un socio y las reglas sobre
// ellos (por ejemplo, si es joven). No muestra nada ni sabe nada de HTML.
// La usa SocioModelo para crear la lista de socios, y la vista llama a sus
// getters para pintar cada fila de la tabla.

class Socio
{
  // Propiedades privadas: desde fuera solo se pueden leer con los getters
  private string $nombre;
  private int $edad;
  private string $plan;

  /**
   * Crea un socio con sus datos. El plan es opcional: si no se pasa, "básico".
   * Ejemplo: new Socio("Ana", 18, "premium")
   */
  public function __construct(string $nombre, int $edad, string $plan = "básico")
  {
    $this->nombre = $nombre;
    $this->edad = $edad;
    $this->plan = $plan;
  }

  // ---------- Getters: leer los datos desde fuera (la vista los usa) ----------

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

  // ---------- Setter: cambiar la edad solo si es válida ----------

  /**
   * Cambia la edad si está entre 14 y 99. Devuelve true si la ha cambiado
   * y false si el valor no era válido (en ese caso no cambia nada).
   */
  public function setEdad(int $edad): bool
  {
    if ($edad < 14 || $edad > 99) {
      return false;
    }
    $this->edad = $edad;
    return true;
  }

  // ---------- Reglas del socio ----------

  /**
   * Indica si el socio es joven (de 15 a 20 años, ambos incluidos).
   * La usa SocioModelo::obtenerJovenes() para filtrar la lista.
   */
  public function esJoven(): bool
  {
    return $this->edad >= 15 && $this->edad <= 20;
  }

  /**
   * Devuelve la frase de presentación del socio.
   */
  public function presentarse(): string
  {
    return "Hola, soy " . $this->nombre . " y tengo " . $this->edad . " años. Mi plan es " . $this->plan;
  }

  /**
   * Cambia el plan del socio a "premium".
   */
  public function mejorarPlan(): void
  {
    $this->plan = "premium";
  }
}

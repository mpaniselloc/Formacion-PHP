<?php

//Archivo de consultas a la base de datos

require_once __DIR__ . "/BaseDatos.php"; //Aqui tenemos la conexion a la base de datos.

class SocioModelo
{

  //Devuelve todos los socios, del más joven al más mayor
  function obtenerSocios(): array
  {
    $conexion = BaseDatos::conectar(); // pide la conexión a la clase BaseDatos
    $resultado = $conexion->query("SELECT nombre, edad, nick FROM socios ORDER BY edad ASC"); // hace la consulta y guarda la respuesta
    return $resultado->fetch_all(MYSQLI_ASSOC); // saca todas las filas y las devuelve en un array
  }

  //Cuenta cuántos socios tienen menos de 30 años
  function contarJovenes(array $socios): int // recibe los socios, así no repite la consulta
  {
    $contadorJovenes = 0; // el contador empieza en 0
    foreach ($socios as $socio) { // recorre los socios de uno en uno
      if ($socio["edad"] < 30) { // si este socio tiene menos de 30 años...
        $contadorJovenes++; // ...suma 1 al contador
      }
    }
    return $contadorJovenes; // al terminar el bucle, devuelve el total
  }

  //Cuenta cuántos pedidos hay en la tabla pedidos
  function contarPedidos(): int
  {
    $conexion = BaseDatos::conectar(); // pide la conexión (es la misma de antes, no abre otra)
    $resultado = $conexion->query("SELECT COUNT(*) as total FROM pedidos"); // cuenta los pedidos y llama "total" al resultado
    $total = $resultado->fetch_assoc(); // saca la única fila que hay: ["total" => 2]
    return $total["total"]; // de esa fila, devuelve solo el número
  }
}

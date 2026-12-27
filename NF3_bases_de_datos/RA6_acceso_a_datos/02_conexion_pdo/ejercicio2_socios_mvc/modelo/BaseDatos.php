<?php

class BaseDatos
{
  private static $conexion = null;


  public static function conectar()
  {
    if (self::$conexion === null) {
      try {
        self::$conexion = new mysqli("localhost", "root", "", "fitzone");
        self::$conexion->set_charset("utf8mb4");
      } catch (mysqli_sql_exception $e) {
        error_log($e->getMessage());
        exit("No se puede acceder a los datos ahora mismo");
      }
    }
    return self::$conexion;
  }
}

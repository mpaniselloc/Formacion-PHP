<?php

//Validaciones para el formulario!!!


function validarTexto(string $valor, int $min, int $max, string $campo): ?string
{

  //Si el valor es igual a vacio
  if ($valor === "") {
    return "El campo $campo es obligatorio";
  }
  //Si la longitud del valor es menor o mayor al rango permitido
  if (mb_strlen($valor) < $min || mb_strlen($valor) > $max) {
    return "El campo $campo debe tener entre $min y $max caracteres";
  }
  return null;
}

//funcion para validar el email
function validarEmail(string $email): ?string
{
  if ($email === "") {
    return "El email es obligatorio";
  }

  if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
    return "El email no es valido";
  }
  return null;
}

//funcion para validar un número entero en un rango determinado
function validarEnteroRango(string $valor, int $min, int $max, string $campo): ?string
{
  $rangoEntero = ["options" => ["min_range" => $min, "max_range" => $max]];

  if ($valor === "") {
    return "El campo $campo es obligatorio";
  }
  if (filter_var($valor, FILTER_VALIDATE_INT, $rangoEntero) === false) {
    return "El campo $campo debe ser un número entre $min y $max";
  }
  return null;
}

//funcion para validar Opciones seleccionadas
function validarOpcion(string $valor, array $permitidos, string $campo): ?string
{
  if ($valor === "") {
    return "Debes escoger una opcion en el campo $campo";
  }
  // Con el true se comprueba ademas del valor el tipo de dato, forma estricta
  if (!in_array($valor, $permitidos, true)) {
    return "Debes escoger una opcion valida en el campo $campo";
  }
  return null;
}

//funcion para validarVarias (checkbox)
function validarVarias(array $valores, array $permitidos, int $max, string $campo): ?string
{
  if (empty($valores)) {
    return "Debes elegir al menos una opcion en el campo $campo";
  }

  if (count($valores) > $max) {
    return "Puedes elegir como maximo $max opciones en el campo $campo";
  }

  //Verificamos que todas las opciones sean validas
  //Recorremos los valores que hay en permitidos
  foreach ($valores as $v) {
    // Si dentro del array valores no se encuentra un valor de los que hay en permitidos
    if (!in_array($v, $permitidos, true)) {
      return "Hay una opcion no valida en el campo $campo";
    }
  }
  return null;
}

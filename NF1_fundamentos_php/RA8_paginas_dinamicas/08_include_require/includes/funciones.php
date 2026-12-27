<?php

function formatearPrecio($precio)
{
  return number_format($precio, 2, ",", ".") . " €";
}

function calcularIva($precio)
{
  return $precio * 0.21;
}

function calcularTotal($precio)
{
  return $precio + calcularIva($precio);
}

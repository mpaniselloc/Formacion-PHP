<?php

//Usuario Modelo

class UsuarioModelo
{

  //creamos un array de usuarios

  private array $usuarios = [
    'admin' => '$2y$10$zKx/MQIco3Q/uBxpe2iSuOsSr8SC/sRWShaA/z3YbUsPVDt4dJvH2', //corresponde a fit2027
    'socio' => '$2y$10$iP25Oq/PM1xPHKQ9FpmXuOsiAoz0uZ2rALy6YeXNDpBb/HuF4Re6e',  //corresponde a socio123
  ];


  //Devuelve true si el usuario existe y la contraseña es la suya

  public function validarUsuario(string $usuario, string $password)
  {
    if (!isset($this->usuarios[$usuario])) {
      return false;
    } else {
      return password_verify($password, $this->usuarios[$usuario]);
    }
  }
}

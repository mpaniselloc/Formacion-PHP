<?php

// [CONTROLADOR] GimnasioControlador — gestiona el login, la sesión y decide qué vista se muestra.
// Pide los datos a los modelos y carga las vistas. No contiene HTML.

require_once __DIR__ . '/../modelo/UsuarioModelo.php';   // carga la clase UsuarioModelo (usuarios y contraseñas)
require_once __DIR__ . '/../modelo/ProductoModelo.php';  // carga la clase ProductoModelo (productos del XML)

class GimnasioControlador
{

  private usuarioModelo $usuarioModelo;    // el modelo de usuarios (se crea en el constructor)
  private ProductoModelo $productoModelo;  // el modelo de productos (se crea en el constructor)



  // Duracion maxima de la sesion: 30 minutos ( en segundos )
  const DURACION_SESION = 30 * 60;         // constante de la clase: se usa con self::DURACION_SESION


  //METODO CONSTRUCTOR
  public function __construct()
  {
    $this->usuarioModelo = new UsuarioModelo();    // creamos el objeto del modelo de usuarios
    $this->productoModelo = new ProductoModelo();  // creamos el objeto del modelo de productos
  }

  // metodo para validar (recibe el formulario de login: POST a index.php?accion=validar)

  public function validar()
  {
    $usuario = trim($_POST["usuario"] ?? "");  //cogemos el valor del post con trim para eliminar espacios en blanco
    $password = $_POST["password"] ?? ""; //cogemos el valor del post

    if ($this->usuarioModelo->validarUsuario($usuario, $password)) { //comprobamos que el usuario y la contraseña son correctos
      session_regenerate_id(true); //regenera el id de la sesion para evitar ataques de fijacion de sesion
      $_SESSION["usuario"] = $usuario;  // guardamos QUIÉN ha entrado (admin o socio)
      $_SESSION["fecha"] = time(); //guardamos la fecha de la sesion (segundos): para la caducidad y la hora de inicio
      header("Location: index.php"); //redirigimos al usuario a la pagina principal
    } else {
      header("Location: index.php?error=1"); //redirigimos al usuario a la pagina principal con error
    }
    exit; //finalizamos la ejecucion del script para evitar que se muestre contenido adicional
  }

  //Metodo inicio, decide que ve cada persona

  public function inicio()
  {

    $aviso = ""; // Mensaje para el login, lo dejamos vacio

    // 1) Nadie ha hecho login → formulario de acceso
    if (!isset($_SESSION["usuario"])) { //si no hay usuario en la sesion
      if (isset($_GET["error"])) { //si en la URL llega ?error=1 (viene de validar() con datos incorrectos)
        $aviso = "Usuario o contraseña incorrectos";
      }
      $titulo = "Acceso";                        // título que usará la cabecera
      require __DIR__ . "/../vista/login.php"; //mostramos la vista de login
      return;                                    // salimos del método: no se muestra nada más
    }

    // 2) Comprobamos si la sesion ha expirado (más de 30 min desde el login)
    if (time() - $_SESSION["fecha"] > self::DURACION_SESION) {  // segundos de ahora - segundos del login
      $this->borrarSesion();                     // cerramos la sesión (método privado de abajo)
      $aviso = "Tu sesión ha expirado";
      $titulo = "Acceso";
      require __DIR__ . "/../vista/login.php";   // volvemos al formulario, con el aviso
      return;                                    // salimos del método
    }

    // 3) Comprobamos si el usuario es admin → contenido distinto según quién entra

    if ($_SESSION["usuario"] === "admin") {
      $titulo = "ERP FitZone";                   // el admin no necesita datos del modelo
      require __DIR__ . "/../vista/panel.php";   // panel de gestión (ERP FitZone)
    } else {
      $productos = $this->productoModelo->obtenerProductos();  // el socio: primero pedimos los productos al modelo…
      $titulo = "Tienda FitZone";
      require __DIR__ . "/../vista/tienda.php";  // …y después cargamos la vista, que usa $productos y $titulo
    }
  }


  //Metodo para salir de la session (enlace index.php?accion=salir)
  public function salir()
  {
    $this->borrarSesion();          // borramos la sesión
    header("Location: index.php");  // volvemos a la página principal (saldrá el login)
    exit;                           // paramos aquí: después de un header, siempre exit
  }


  //Metodo para borrar la sesion, este es privado, solo se usa en esta clase
  private function borrarSesion()
  {
    $_SESSION = [];       // vaciamos los datos de la sesión
    session_destroy();    // borramos la sesión del servidor
  }
}

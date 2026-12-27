<?php
require_once __DIR__ . "/controlador/SocioControlador.php";
$controlador = new SocioControlador();

$accion = $_GET["accion"] ?? "listar";

switch ($accion) {
  case "listar":
    $controlador->listar();
    break;
  default:
    http_response_code(404);
    echo "Acción no encontrada";
}


//PREGUNTAS!!!!!!

//1) ¿Qué ventaja tiene que la conexión esté en su propia clase?
// Respuesta: que se escribe una sola vez y la usan todos los modelos. Si cambia la contraseña
// o el nombre de la base de datos, solo hay que tocar BaseDatos.php.

//2) ¿Cuántas conexiones se abren al cargar la página, si el modelo llama dos veces a conectar()? ¿Por qué?
// Respuesta: una sola. La primera vez, self::$conexion es null y se crea. La segunda ya no es
// null, así que no entra en el if y devuelve la misma. (Comprobado contando las conexiones de MariaDB.)

//3) ¿Qué diferencia hay entre self::$conexion y $this->conexion?
// Respuesta: self::$conexion es static: pertenece a la clase, hay una sola y se usa sin new.
// $this->conexion pertenece a cada objeto: cada new tendría la suya. Ojo: con self:: se escribe
// el $ de la propiedad, y con $this-> no.

//4) Si mañana se cambia a PDO, ¿qué archivos habría que tocar?
// Respuesta: solo los del modelo. BaseDatos.php (la conexión y la excepción) y SocioModelo.php
// (fetch_all -> fetchAll, fetch_assoc -> fetch). El controlador, la vista y el index no cambian.
// (Comprobado en una copia: el HTML que sale es idéntico.)

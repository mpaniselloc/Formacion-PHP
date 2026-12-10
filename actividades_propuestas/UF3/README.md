# Actividades propuestas · UF3 (bases de datos con PDO)

Actividades para practicar lo de **NF3**. Antes de empezar, importa `gimnasio.sql` en phpMyAdmin (crea la base de datos `gimnasio` con la tabla `socios` y unos datos).

## Actividad 1 · Conexión
En `conexion.php`, conecta con PDO a la base de datos `gimnasio` (usuario `root`, sin contraseña en XAMPP) dentro de un `try / catch`. Si falla, muestra *"Error de conexión"*. En `actividad1.php`, inclúyelo y muestra *"Conectado"*.

## Actividad 2 · Listar
En `actividad2.php`, muestra todos los socios en una tabla (id, nombre, email, plan, cuota), **ordenados por nombre**.

## Actividad 3 · Buscar
En `actividad3.php`, un formulario con un campo *nombre*. Al enviarlo, muestra los socios cuyo nombre **contiene** ese texto (`LIKE`), con una **consulta preparada**. Si no hay ninguno: *"No hay resultados"*.

## Actividad 4 · Insertar
En `actividad4.php`, un formulario para dar de alta un socio (nombre, email, plan, cuota). Valida que no haya campos vacíos y guarda con una **consulta preparada**. Muestra *"Socio añadido"* y el listado actualizado.

## Actividad 5 · Borrar
En `actividad5.php`, el listado con un botón **Borrar** en cada fila (formulario POST con el `id` en un `hidden`). Borra con consulta preparada y muestra cuántas filas se han borrado (`rowCount()`).

# Actividades propuestas · UF2 (clases, objetos y XML)

Actividades para practicar lo de **NF2**. El archivo `socios.xml` ya está hecho (son los datos).

## Actividad 1 · Una clase sencilla
Crea en `actividad1.php` la clase `Socio` con las propiedades `nombre`, `edad` y `plan`, un **constructor** y un método `presentarse()` que devuelva *"Soy Ana, tengo 25 años y tengo el plan premium"*. Crea dos socios y muestra su presentación.

## Actividad 2 · Getters, setters y validación
Añade a la clase (en `actividad2.php`) un `setEdad()` que **no** acepte edades menores de 14 (en ese caso no cambia la edad y devuelve `false`) y un `getEdad()`. Prueba con una edad válida y con una que no lo es.

## Actividad 3 · Listado desde XML
Con `simplexml_load_file("socios.xml")`, muestra **todos los socios** en una tabla: nombre, email, plan y cuota (con `€`).

## Actividad 4 · Filtrar por plan
Copia la actividad 3 en `actividad4.php` y añade un **desplegable** con los planes, **generado a partir del XML** (sin repetidos, con `array_unique`). Al elegir uno (formulario GET con botón *Filtrar*), solo salen los socios de ese plan. Con la opción *Todos*, salen todos. El desplegable recuerda la opción elegida.

## Actividad 5 · Totales
En `actividad5.php`, recorre el XML y muestra: número total de socios, suma de todas las cuotas y la **cuota media** (2 decimales).

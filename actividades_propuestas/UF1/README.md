# Actividades propuestas · UF1 (PHP básico y formularios)

Actividades cortas para practicar lo de **NF1**. Cada una en su archivo (ya creados, vacíos). Para probarlas: `http://localhost/formacion-php/actividades_propuestas/UF1/actividadN.php`.

## Actividad 1 · Bucle `for`
Muestra los números **pares del 2 al 20**, cada uno en un párrafo.

## Actividad 2 · Bucle `foreach`
Crea un array con los días que abre el gimnasio (`lunes` … `sábado`) y muéstralos en una **lista** (`<ul>`), con la primera letra en mayúscula.

## Actividad 3 · Bucle `while`
Un socio levanta 20 kg el primer día y cada semana sube 2,5 kg. Con un `while`, muestra semana a semana el peso hasta que llegue (o pase) de **40 kg**: *"Semana 1: 20 kg"*, *"Semana 2: 22,5 kg"*…

## Actividad 4 · Formulario con `if / else`
Un formulario pide la **edad**. Al enviarlo (POST, en la misma página):
- Menor de 16: *"Necesitas autorización de tus padres"*.
- Si no: *"Puedes apuntarte al gimnasio"*.

## Actividad 5 · Formulario con `if / elseif / else`
Un formulario pide el **peso (kg)** y la **altura (m)** y calcula el IMC = peso / (altura × altura), con 1 decimal. Muestra:
- Menos de 18,5: *"Bajo peso"* · de 18,5 a 24,9: *"Normal"* · de 25 a 29,9: *"Sobrepeso"* · 30 o más: *"Obesidad"*.

## Actividad 6 · App de cuota del gimnasio (dos archivos)
`formulario_cuota.html` envía por POST a `calcular_cuota.php`:
- **Nombre** del socio, **plan** (desplegable: básico 30 €/mes, premium 45 €/mes) y número de **meses** (1 a 12).

`calcular_cuota.php`:
- Si los meses no están entre 1 y 12, muestra un error y un enlace para volver.
- Descuento según los meses: **3 a 5 meses → 5 %**, **6 a 11 → 10 %**, **12 → 15 %**, menos de 3 → sin descuento.
- Muestra: nombre, plan, precio sin descuento, descuento aplicado, **total** y **precio por mes**, con `number_format` (2 decimales).
- Una **tabla** con cada mes (*Mes 1, Mes 2…*) y lo que se paga ese mes.
- Usa `htmlspecialchars` con el nombre.

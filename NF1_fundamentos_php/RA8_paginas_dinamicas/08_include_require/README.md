# NF1 · Parte 08 — `include` y `require`

Hasta ahora, cada archivo PHP era una isla. Si querías usar `formatearPrecio` en dos páginas, la **copiabas** en las dos. Con `include` y `require`, un archivo puede **traer el contenido de otro**.

---

## 1. El problema: copiar y pegar

En la Parte 07 copiaste `formatearPrecio` en `precios.php` **y** en `cuotas.php`. Ahora imagina una web con 20 páginas:

- La función está copiada **20 veces**. Si cambias el formato del precio, tienes que cambiarla en 20 archivos (y seguro que te olvidas de alguno).
- La **cabecera** (logo + menú) y el **pie** se repiten en las 20 páginas. Añadir un enlace al menú = editar 20 archivos.

**La solución:** escribirlo **una vez**, en su propio archivo, e **incluirlo** donde haga falta.

## 2. `include`: traer el contenido de otro archivo

Archivo `funciones.php`:

```php
<?php
function formatearPrecio($precio) {
    return number_format($precio, 2, ",", ".") . "€";
}
```

Archivo `tienda.php`:

```php
<?php
include "funciones.php";        // trae todo lo que hay en funciones.php

echo formatearPrecio(30.5);     // 30,50€ ✅ la función ya existe aquí
```

**Cómo funciona:** cuando PHP llega a la línea del `include`, es como si **copiara y pegara** el contenido de `funciones.php` **justo en ese sitio**. Pero tú solo lo escribes una vez.

> 📒
> - `include "archivo.php";` → pega aquí el contenido de ese archivo (y lo ejecuta).
> - Se escribe **una vez** en un archivo y se usa desde **todas** las páginas.
> - Si cambias el archivo incluido, cambian **todas** las páginas que lo incluyen.

### Los archivos incluidos comparten variables

Como el contenido se "pega" en ese sitio, el archivo incluido **ve las variables** creadas antes del `include`:

```php
// pagina.php
$titulo = "Clases";
include "cabecera.php";
```

```php
// cabecera.php
<h1><?= $titulo ?></h1>       ← usa $titulo de la página que lo incluye
```

`<?= $titulo ?>` es una forma corta de escribir `<?php echo $titulo; ?>`. Es muy útil dentro de HTML.

> 📒
> - El archivo incluido **ve las variables** de la página, porque se pega dentro de ella. (Esto es distinto de las funciones, que son habitaciones cerradas.)
> - `<?= $variable ?>` = `<?php echo $variable; ?>`. Atajo para mostrar algo dentro del HTML.

## 3. Rutas: dónde está el archivo

La ruta se escribe **desde la carpeta de la página** que hace el `include`:

```
08_include_require/
├── tienda.php
└── includes/
    ├── funciones.php
    ├── cabecera.php
    └── pie.php
```

```php
// desde tienda.php
include "includes/funciones.php";     // entra en la carpeta includes/
include "../otra_carpeta/algo.php";   // ../ = sube una carpeta
```

> 📒
> - Ruta **relativa**: desde la carpeta de la página. `carpeta/archivo.php` entra; `../archivo.php` sube.
> - Costumbre: los archivos que se incluyen, juntos en una carpeta `includes/`.

## 4. `include` frente a `require`: ¿qué pasa si el archivo no existe?

Hacen lo mismo. La diferencia está en qué pasa si **no encuentran** el archivo:

```php
include "includes/noexiste.php";
echo "¿Sigue?";
```

```
Warning: include(includes/noexiste.php): Failed to open stream: No such file or directory
¿Sigue?            ← la página SIGUE
```

```php
require "includes/noexiste.php";
echo "¿Sigue?";
```

```
Fatal error: Uncaught Error: Failed opening required 'includes/noexiste.php'
                   ← la página se PARA aquí
```

| | Si el archivo no existe | ¿Sigue la página? |
|---|---|---|
| `include` | **Warning** | ✅ Sí |
| `require` | **Fatal error** | ❌ No |

**¿Cuál uso?**
- `require` → para lo **imprescindible**: si falta `funciones.php`, la página no puede funcionar, así que mejor pararla que mostrar errores a medias.
- `include` → para lo **opcional**: si falta un banner de publicidad, la página puede seguir.

> 📒 `include` → si falta, **avisa y sigue** (Warning). `require` → si falta, **se para** (Fatal error). Para funciones y configuración: **`require`**.

## 5. `_once`: incluir solo una vez

Si un archivo con funciones se incluye **dos veces**, PHP intenta crear la misma función dos veces:

```
Fatal error: Cannot redeclare formatearPrecio() (previously declared in ...funciones.php:2)
```

Esto pasa más de lo que parece: `cabecera.php` incluye `funciones.php`, la página también lo incluye...

Con `require_once` (o `include_once`), PHP **recuerda** qué archivos ya ha incluido y **no repite**:

```php
require_once "includes/funciones.php";
require_once "includes/funciones.php";   // no hace nada: ya estaba incluido ✅
```

> 📒
> - Una función no se puede declarar dos veces → `Fatal error: Cannot redeclare`.
> - `require_once` / `include_once` → solo lo incluye la **primera** vez.
> - Regla práctica: **funciones y configuración → `require_once`**. Trozos de HTML (cabecera, pie) → `include` o `require`.

## 6. Resumen: las cuatro formas

| | Si falta el archivo | Si ya se incluyó |
|---|---|---|
| `include` | Warning, sigue | Lo incluye otra vez |
| `include_once` | Warning, sigue | No lo repite |
| `require` | Fatal error, se para | Lo incluye otra vez |
| `require_once` | Fatal error, se para | No lo repite |

> 📒 En las prácticas de NF1 y NF3: `require_once "funciones.php";` y `require_once "config.php";` arriba del todo. ⭐ **La conexión a la base de datos (NF3) se hace así**: un solo archivo, incluido en todas las páginas.

## ✏️ Ejercicios 08

Todos en esta carpeta (`08_include_require/`).

### Ejercicio 1 · `includes/funciones.php` + `tienda.php`

1. Crea la carpeta `includes/` y dentro el archivo `funciones.php`. Mueve allí (escríbelas de nuevo) tres funciones de la Parte 07: `formatearPrecio`, `calcularIva` y `calcularTotal`.
2. Crea `tienda.php` (fuera de `includes/`). Con `require_once`, incluye las funciones.
3. Crea un array con 3 productos de la tienda del gimnasio (`nombre` y `precio`) y muestra cada uno con su **precio con IVA** formateado: *"Batido de proteínas: 4,24€"*.
4. **Experimentos** (uno a uno, y después déjalo bien):
   - a) Cambia la ruta a `"includes/funcion.php"` (mal escrita) con `include`. ¿Qué sale? ¿Se ven los productos?
   - b) Lo mismo con `require`. ¿Qué cambia?
   - c) Pon **dos veces** `include "includes/funciones.php";`. ¿Qué error sale? Cámbialo a `require_once` dos veces: ¿y ahora?

**Preguntas:**
- ¿Cuál es la diferencia entre `include` y `require`? ¿Cuál usarías para `funciones.php` y por qué?
- Si ahora quieres el símbolo `€` delante del precio, ¿cuántos archivos tienes que tocar?

> **Conclusiones:**
> - `funciones.php` es una "caja de herramientas": empieza por `<?php`, solo tiene funciones y **no tiene HTML**.
> - a) Con `include` y la ruta mal escrita salen **dos** cosas: el `Warning: include(...): Failed to open stream` (y la página sigue) y, después, `Fatal error: Call to undefined function` en cuanto se usa una función que no se ha cargado. Por eso no se ven los productos: no es el Warning lo que para, es la llamada a la función.
> - b) Con `require` se para **en el primer mensaje**: `Fatal error: Failed opening required`. Más claro: dice directamente qué archivo falta.
> - c) Dos `include` del mismo archivo de funciones → `Fatal error: Cannot redeclare formatearPrecio()`. Con `require_once` dos veces, no pasa nada: la segunda vez no lo vuelve a cargar.
> - Para `funciones.php`: **`require_once`**. Es imprescindible (`require`) y así nunca se carga dos veces (`_once`).
> - Para poner el `€` delante, se toca **un solo archivo**: `includes/funciones.php`. Todas las páginas que lo incluyen cambian a la vez.
> - `include` y `require` no necesitan paréntesis: `require_once "includes/funciones.php";`.

### Ejercicio 2 · cabecera y pie compartidos

Una web con **dos páginas** que comparten la misma cabecera (con menú) y el mismo pie.

```
08_include_require/
├── inicio.php
├── clases.php
└── includes/
    ├── funciones.php
    ├── cabecera.php      ← nuevo
    └── pie.php           ← nuevo
```

1. `includes/cabecera.php`: todo el principio del HTML (`<!DOCTYPE html>`, `<html>`, `<head>` y la apertura del `<body>`), un `<h1>` con el nombre del gimnasio y un menú (`<nav>`) con enlaces a `inicio.php` y `clases.php`. El `<title>` de la pestaña debe usar una variable `$titulo`: `<title><?= $titulo ?></title>`.
2. `includes/pie.php`: un `<footer>` con *"© 2026 Gimnasio ..."* y el cierre (`</body></html>`).
3. `inicio.php`: crea `$titulo = "Inicio";`, incluye la cabecera, escribe un `<h2>` de bienvenida y un párrafo, e incluye el pie.
4. `clases.php`: crea `$titulo = "Clases";`, incluye las funciones y la cabecera, muestra una lista de clases con su precio usando `formatearPrecio`, e incluye el pie.
5. Navega entre las dos páginas con el menú y comprueba que el título de la pestaña cambia.

**Preguntas:**
- ¿Qué pasa si en `inicio.php` pones el `$titulo = ...` **después** del `include` de la cabecera? ¿Por qué?
- Añade un tercer enlace al menú (*Contacto*). ¿En cuántos archivos lo has tenido que escribir?
- Mira el código fuente de `inicio.php` en el navegador (Ctrl+U). ¿Se ve algún `include`? ¿Por qué?

> **Conclusiones:**
> - ❌ Si cabecera, pie y página tienen **cada uno** su `<!DOCTYPE>`, `<html>`, `<head>` y `<body>`, al incluirlos se pegan **tres documentos** uno dentro de otro. El navegador "más o menos" lo enseña, pero es HTML roto, y la pestaña muestra el **primer** `<title>` que encuentra (salía "Document" en vez de "Clases").
> - ✅ El HTML se **reparte**: la cabecera **abre** `<html>` y `<body>` sin cerrarlos; el pie tiene el `<footer>` y los **cierres**; las páginas, **solo su contenido**, sin `<!DOCTYPE>` ni `<body>`.
> - Orden en cada página: **1º** `$titulo`, **2º** `require_once` / `include` de la cabecera, **3º** el contenido, **4º** el pie.
> - Con `$titulo` **después** del `include` de la cabecera → `Warning: Undefined variable $titulo` dentro del `<title>`: la cabecera ya se ha ejecutado cuando la variable todavía no existe. Se ejecuta **de arriba abajo**.
> - Un enlace nuevo en el menú se escribe **una sola vez**, en `cabecera.php`, y aparece en **todas** las páginas.
> - Con Ctrl+U **no** se ve ningún `include`: PHP se ejecuta en el servidor y el navegador solo recibe el HTML ya juntado (Parte 01).
> - Delante de `<!DOCTYPE>` no debe llegar **nada** al navegador (ni un comentario HTML). Si quieres comentar la cabecera, usa un comentario **PHP**.
> - Comprobación rápida: Ctrl+U → **un solo** `<!DOCTYPE>` y **un solo** `<title>`.

---

## 🧭 Resumen de la Parte 08

| Quiero... | Escribo |
|---|---|
| Usar mis funciones en una página | `require_once "includes/funciones.php";` |
| La misma cabecera en todas las páginas | `$titulo = "..."; include "includes/cabecera.php";` |
| El mismo pie en todas | `include "includes/pie.php";` |
| Mostrar una variable dentro de HTML | `<?= $titulo ?>` |
| Subir una carpeta en la ruta | `"../includes/funciones.php"` |

> 📒 **Errores típicos con include:**
> - Ruta mal escrita → `Failed to open stream` (Warning con `include`, Fatal error con `require`).
> - Incluir dos veces un archivo de funciones → `Cannot redeclare`. Usa `require_once`.
> - Cabecera y pie con su propio `<!DOCTYPE>`/`<html>` → HTML duplicado.
> - Crear la variable (`$titulo`) **después** del `include` que la usa → `Undefined variable`.

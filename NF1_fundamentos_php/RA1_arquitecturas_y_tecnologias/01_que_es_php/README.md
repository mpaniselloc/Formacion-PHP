# NF1 · Parte 01 — ¿Qué es PHP?

## 1. Cliente y servidor

Cuando entras en una web intervienen dos ordenadores:

- **Cliente**: el navegador (Chrome, Firefox...). Es quien **pide** la página.
- **Servidor**: el ordenador donde está guardada la web. Es quien **responde**.

```
1. El cliente PIDE una página      →  (petición / request)
2. El servidor la PREPARA
3. El servidor la DEVUELVE          ←  (respuesta / response)
4. El navegador la MUESTRA
```

> 📒 **Petición (request)** = lo que pide el cliente. **Respuesta (response)** = lo que devuelve el servidor.

## 2. ¿Dónde entra PHP?

PHP es un lenguaje que se ejecuta **en el servidor**, en el paso 2. El servidor ejecuta el código PHP, y lo que ese código genera (normalmente HTML) es lo que se envía al navegador.

> 📒 **MUY IMPORTANTE (cae en examen):** el navegador **nunca** ve el código PHP. Solo recibe el resultado (HTML).
> Por eso con F12 o "Ver código fuente" (Ctrl+U) no aparece ni una línea de PHP.

## 3. ¿Por qué necesito XAMPP?

Un `.php` no se puede abrir con doble clic: hace falta un **servidor** que lo ejecute. XAMPP monta ese servidor en tu ordenador:

| Pieza | Para qué sirve |
|---|---|
| **Apache** | Servidor web: atiende las peticiones (tiene que estar en verde) |
| **PHP** | Ejecuta el código |
| **MySQL** | Base de datos (NF3) |

> 📒
> - Los archivos van dentro de `C:\xampp\htdocs\`
> - Se abren con `http://localhost/...`
> - `localhost` = "mi propio ordenador haciendo de servidor"

## 4. Etiquetas de PHP

```php
<?php
   // aquí va el código PHP
?>
```

Lo que está **fuera** de las etiquetas se envía tal cual (HTML). Lo que está **dentro** se ejecuta.

## 5. `echo`: escribir en la página

```php
<?php
echo "Hola mundo";
echo "<h1>Hola</h1>";   // también puede escribir etiquetas HTML
?>
```

> 📒
> - `echo` escribe texto en la respuesta que recibe el navegador.
> - Cada instrucción termina en **punto y coma `;`**.
> - El texto va entre comillas.

## 6. Comentarios

```php
// Comentario de una línea

/*
   Comentario de
   varias líneas
*/
```

| Tipo | Se escribe | ¿Lo ve el navegador? |
|---|---|---|
| Comentario PHP | `//` o `/* */` | ❌ NO (se queda en el servidor) |
| Comentario HTML | `<!-- -->` | ✅ SÍ (cualquiera lo lee con Ctrl+U) |

> 📒 Las notas internas (contraseñas, lógica, avisos) van **siempre en comentario PHP**. Un comentario HTML como "aquí se comprueba la contraseña" da pistas a un atacante.
> Costumbre: el comentario va **encima** de lo que explica.

## 7. Leer errores: el Parse error

Si falta un `;`, sale algo así:

```
Parse error: syntax error, unexpected token "echo", expecting "," or ";" ... on line 15
└── tipo ──┘               └─ lo que ENCONTRÓ ─┘  └─ lo que ESPERABA ─┘     └ dónde ┘
```

**¿Por qué marca la línea siguiente?** PHP no lee por líneas: los saltos de línea le dan igual. Solo el `;` marca el final de una instrucción. Sin él, PHP sigue leyendo y no se da cuenta del fallo hasta que **choca** con lo siguiente (el otro `echo`).

> 📒
> - Si el error dice "línea X" y en ella no ves nada raro → **mira la línea anterior** (`;`, comillas o `}` sin cerrar).
> - **Parse error** (error de sintaxis): PHP revisa el archivo entero **antes** de ejecutarlo. Si falla la "gramática", **no se ejecuta nada**, ni siquiera el HTML. Solo sale el error.

## ✏️ Ejercicios

Todos en esta carpeta (`01_que_es_php/`). Se abren con `http://localhost/<carpeta-del-proyecto>/NF1_fundamentos_php/RA1_arquitecturas_y_tecnologias/01_que_es_php/<archivo>.php`.

### Ejercicio 1 · `hola.php`

1. Crea el archivo `hola.php` (extensión **`.php`**, no `.html`).
2. Escribe el esqueleto HTML: `<!DOCTYPE html>`, `<html>`, `<head>` con un `<title>` y `<body>`.
3. Dentro del `<body>`, abre un bloque PHP con `<?php` y ciérralo con `?>`.
4. Dentro del bloque, usa **`echo`** para escribir un `<h1>` con tu nombre.
5. Ábrelo en el navegador y pulsa **Ctrl+U** (ver código fuente).

**Preguntas:** ¿aparece la palabra `echo`? ¿Aparece `<?php`? ¿Qué aparece en su lugar? ¿Por qué?

> **Conclusión:** en el código fuente no hay ni rastro de PHP, ni siquiera los comentarios largos `/* */`. El servidor solo envía el HTML resultante.

### Ejercicio 2 · `comentarios.php`

1. Esqueleto HTML.
2. Dentro del `<body>`, un **comentario HTML** con el texto `secreto visible` (fuera del bloque PHP).
3. Debajo, un bloque PHP con un **comentario PHP** que diga `secreto del servidor`.
4. En ese bloque, un `echo` con un `<p>` que diga *"Busca los secretos con Ctrl+U"*.

**Preguntas:** en la página, ¿se ve algún secreto? Con Ctrl+U, ¿cuál aparece y cuál no? Si quisieras dejar una nota del tipo *"aquí se comprueba la contraseña"*, ¿qué comentario usarías y por qué?

> **Conclusión:** solo llega el comentario HTML. Las notas internas van en comentario PHP, porque no salen del servidor y no dan pistas a un atacante.

### Ejercicio 3 · `error.php`

1. Esqueleto HTML.
2. Un bloque PHP con **dos** `echo`, cada uno con un `<p>` distinto.
3. **Quítale a propósito el `;` al primer `echo`.**
4. Ábrelo en el navegador.

**Preguntas:** ¿qué tipo de error sale? ¿En qué línea dice que está? ¿Coincide con la línea donde falta el `;`? Si no, ¿por qué?

> **Conclusión:** sale un *Parse error* en la línea **siguiente**, porque PHP no se da cuenta hasta que choca con el segundo `echo`. Con un Parse error no se ejecuta nada del archivo.

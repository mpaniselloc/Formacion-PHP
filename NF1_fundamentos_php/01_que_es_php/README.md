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

1. **`hola.php`**: página HTML con un bloque PHP que, con `echo`, muestre un `<h1>` con tu nombre. Mira con Ctrl+U si aparece `echo` o `<?php`.
2. **`comentarios.php`**: un comentario HTML (`secreto visible`) y uno PHP (`secreto del servidor`). ¿Cuál aparece con Ctrl+U?
3. **`error.php`**: dos `echo`, al primero quítale el `;`. ¿Qué error sale y en qué línea?

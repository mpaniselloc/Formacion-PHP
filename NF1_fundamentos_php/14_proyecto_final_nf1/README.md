# NF1 · Parte 14 — Proyecto final: "FitZone", la web del gimnasio

Este proyecto junta **todo NF1** y sigue **la misma estructura que la práctica de NF1** (acceso, sesión con caducidad, cabecera con `include`, registro en tres pantallas con confirmar/cancelar, funciones y comentarios de servidor). Cambia el tema (un gimnasio en vez de una biblioteca), pero si sabes hacer y **explicar** este proyecto, sabes hacer lo que pide el examen.

> No se usa nada que no hayamos visto. Lo que la práctica pide y no estaba en las partes 1–13 está en la **Parte 13-C** (caducidad, comentarios y mecanismos de autenticación).

## Qué hace la aplicación

```
            ┌──────────────── sin sesión ────────────────┐
            ▼                                            │
      acceso.php ──(POST)──▶ validar.php ──OK──▶ index.php ◀── (con sesión)
        │   "Nuevo socio"        │ mal                 │
        │                        └──▶ index.php        └─▶ cerrar_sesion.php ─▶ acceso.php
        ▼
   nuevo_socio.php ──Aceptar──▶ confirmar_socio.php ──Confirmar──▶ crear_socio.php
        ▲                              │
        └──────────── Cancelar ────────┘   (vuelve con los campos rellenos)
```

## Requisitos

**Generales**
- Todo el proyecto en la carpeta **`gimnasio/`**. La página principal es **`index.php`**.
- Todas las páginas tienen una **cabecera** con el nombre del gimnasio (**FitZone**, *"Tu gimnasio en línea"*) y sus colores, en un archivo aparte (`cabecera.php`) que se añade con **`include`**.
- Los estilos van en `css/estilos.css`. Todo **centrado y alineado** (etiquetas a la izquierda de los campos, botones debajo).
- Las funciones que se usen en varias páginas van en **`funciones.php`** (como mínimo una función, **comentada**: qué hace y dónde se usa).
- Cada archivo empieza con un comentario **`// [SERVIDOR]`** que explica qué pide el navegador, qué hace el servidor y qué responde. Los comentarios deben ser de PHP (no se ven en el navegador).
- En algún sitio (por ejemplo en `validar.php`), un comentario que **identifique y caracterice los mecanismos de autenticación** (sesiones, cookies, HTTP Basic, tokens…) y explique por qué usas sesiones.

**1 · Acceso y sesión**
- **`index.php`**: si **no hay sesión**, redirige a `acceso.php`. Si la hay: cabecera + *"Bienvenido/a a FitZone"*, y en la cabecera *"usuario: admin | hora de inicio: 17:38"* y un enlace *"Cerrar sesión"*.
- **`acceso.php`**: formulario **ACCESO** con usuario, contraseña, botón **Entrar** y un enlace **"Nuevo socio"** (`nuevo_socio.php`). Envía los datos a **`validar.php`**.
- **`validar.php`**: solo PHP.
  - Usuario permitido: **`admin`**, contraseña **`fit2027`** (guarda la contraseña como **hash** con `password_hash`, como en la Parte 13).
  - Si es correcto: `session_regenerate_id(true)`, guarda el usuario y la **hora de inicio** en la sesión y redirige a `index.php`.
  - Si no: redirige a `index.php` (que, al no haber sesión, mandará a `acceso.php`). Opcional: mostrar *"Usuario o contraseña incorrectos"* en `acceso.php` (con `?error=1`).
- La sesión **caduca a los 30 minutos** de haber iniciado sesión (Parte 13-C).
- **`cerrar_sesion.php`**: cierra la sesión del todo y vuelve a `acceso.php`.

**2 · Alta de socio (tres pantallas)**
- **`nuevo_socio.php`** — *"Alta de socio"*: nombre, edad, nick y contraseña. Botones **Aceptar** (va a `confirmar_socio.php`) y **Cancelar** (vuelve a `acceso.php`).

  | Campo | Reglas |
  |---|---|
  | Nombre | obligatorio, 2–40 caracteres |
  | Edad | entero de 14 a 99 |
  | Nick | obligatorio, **hasta 8** caracteres |
  | Contraseña | **exactamente 5** caracteres |

- **`confirmar_socio.php`** — *"Confirmar socio"*:
  - Valida los datos (reutiliza tus funciones de la Parte 10). Si hay errores, los muestra con un enlace/botón para volver a `nuevo_socio.php` con lo escrito.
  - Si están bien, los muestra **escritos en los campos** de un formulario de confirmación (de solo lectura, `readonly`). Junto a la edad: **"(joven)"** si tiene de **15 a 20** años, **"(senior)"** si tiene **más de 60**.
  - Botones **Confirmar** (va a `crear_socio.php`) y **Cancelar** (vuelve a `nuevo_socio.php` **con los campos rellenos** para corregirlos).
- **`crear_socio.php`**:
  - Vuelve a validar (los `hidden` se pueden manipular).
  - Muestra *"El socio **nick** se ha dado de alta correctamente"*, el **nombre**, la **edad** (si es joven, con el icono `img/joven.svg`) y un enlace **"Volver al inicio"**.
  - (No hay base de datos todavía: el socio no se guarda en ningún sitio. Eso llega en NF3.)

## Archivos

```
14_proyecto_final_nf1/gimnasio/
├── index.php             página principal (protegida)
├── cabecera.php          cabecera común (include)
├── funciones.php         funciones reutilizables
├── acceso.php            formulario de acceso
├── validar.php           comprueba usuario y contraseña (solo PHP)
├── cerrar_sesion.php     logout (solo PHP)
├── nuevo_socio.php       alta: formulario
├── confirmar_socio.php   alta: confirmación
├── crear_socio.php       alta: resultado
├── css/estilos.css       estilos
└── img/joven.svg         icono para los jóvenes (ya hecho)
```

Los archivos están creados **vacíos** (menos el icono). El proyecto se hace **paso a paso**:

| Paso | Qué | Partes que repasa |
|---|---|---|
| 1 | `cabecera.php`, `css/estilos.css` y un `index.php` que solo incluye la cabecera | 8 (include) |
| 2 | `funciones.php` (sesión: iniciar, comprobar con caducidad, cerrar), `acceso.php`, `validar.php` | 7, 12, 13 |
| 3 | `index.php` protegido con bienvenida, usuario y hora, y `cerrar_sesion.php` | 12, 13 |
| 4 | `nuevo_socio.php`: formulario con sticky (también al volver de Cancelar) | 9, 10 |
| 5 | `confirmar_socio.php`: validar, joven/senior, campos `readonly` + `hidden`, Confirmar/Cancelar | 4, 10, 11 |
| 6 | `crear_socio.php`: revalidar, mensaje, icono y enlace | 11 |
| 7 | Comentarios `[SERVIDOR]`, mecanismos de autenticación y repaso final | 13-C |

Para probarlo: `http://localhost/formacion-php/NF1_fundamentos_php/14_proyecto_final_nf1/gimnasio/`

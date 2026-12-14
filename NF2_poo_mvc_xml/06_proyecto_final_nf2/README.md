# NF2 · Proyecto final — FitZone en MVC

El proyecto final de NF2 junta **todo lo de NF2**: clases, constructor, visibilidad, el patrón **MVC** y la lectura de **XML**. Además, reutiliza lo de NF1: la cabecera con `include`, el login que envía los datos a un archivo PHP, las sesiones y la caducidad a los 30 minutos.

Tiene **la misma estructura que la práctica de NF2**, pero con el gimnasio **FitZone** en vez de la biblioteca:

| La práctica pide… | En FitZone |
|---|---|
| carpetas `modelo/`, `controlador/`, `vista/` + `index.php` | igual |
| el modelo **y** el controlador **como clases comentadas** | `UsuarioModelo`, `ProductoModelo` y `GimnasioControlador` |
| una cabecera con el nombre y los colores, incluida con `include` | `vista/cabecera.php` |
| el formulario envía los datos a un archivo PHP; si fallan, vuelve a `index.php`; si son correctos, redirige a `index.php` | `index.php?accion=validar` → el controlador → `header("Location: index.php")` |
| la sesión caduca a los 30 minutos | igual que en NF1 |
| un texto con el usuario y la hora de acceso | en la cabecera |
| **dos usuarios**, y el contenido **cambia según quién entra** | `admin` → panel; `socio` → tienda |
| admin: panel **"ERP …"** con Gestión de Clientes, Libros y Pedidos (enlaces **no funcionales**) | **"ERP FitZone"**: Gestión de Socios, Productos y Pedidos |
| user: listado **generado desde un XML** con título, autor, categoría, portada y un botón de compra | listado desde `productos.xml`: nombre, marca, categoría, imagen, precio y botón **Comprar** |
| si está en promoción, una imagen o texto **"-30%"** | **"Promoción -30%"** y el precio rebajado |

---

## 1. Las piezas del proyecto

```
06_proyecto_final_nf2/gimnasio/
├── index.php                          ← [ENTRADA] el router: ?accion=validar | salir | (nada)
├── modelo/
│   ├── datos/productos.xml            ← los datos de la tienda (ya hecho, 12 productos)
│   ├── UsuarioModelo.php              ← los 2 usuarios y la comprobación de la contraseña
│   └── ProductoModelo.php             ← lee el XML (forma A, como en la Parte 05)
├── controlador/
│   └── GimnasioControlador.php        ← la sesión, el login, el cierre y qué vista toca
├── vista/
│   ├── cabecera.php                   ← logo + usuario y hora de inicio (se incluye en todas)
│   ├── login.php                      ← el formulario de acceso
│   ├── panel.php                      ← ERP FitZone (admin)
│   └── tienda.php                     ← el listado de productos (socio)
├── css/estilos.css                    ← ya hecho
└── img/productos/producto_1.svg …     ← las 12 imágenes (ya hechas, proporción 2:3)
```

**Ya están hechos** (son "los assets", como los que da el profesor en la práctica): `productos.xml`, las imágenes y el CSS. **Los demás archivos están vacíos**: los escribes tú.

## 2. Cómo funciona: el recorrido de una visita

```
1) El navegador pide index.php (sin sesión)
      → controlador->inicio(): no hay usuario en la sesión → vista login.php

2) El formulario envía usuario y contraseña por POST a index.php?accion=validar
      → controlador->validar() → UsuarioModelo->validar($usuario, $password)
           ✗ incorrectos → header("Location: index.php?error=1")   (vuelve al login con aviso)
           ✓ correctos   → guarda $_SESSION["usuario"] y $_SESSION["fecha"]
                           → header("Location: index.php")

3) El navegador vuelve a pedir index.php (ya con sesión)
      → controlador->inicio():
           ¿han pasado más de 30 min?  → cierra la sesión → login con "sesión caducada"
           ¿es admin?                  → vista panel.php   (ERP FitZone)
           si no (socio)               → ProductoModelo->obtenerTodos() → vista tienda.php

4) Enlace "Cerrar sesión" → index.php?accion=salir
      → controlador->salir() → borra la sesión → header("Location: index.php")
```

> 📒 **Apunta:** en MVC, **el controlador decide qué vista toca** según la situación: sin sesión → login; `admin` → panel; `socio` → tienda. Así se cumple el requisito de que la aplicación **genere un contenido distinto según el usuario**.

## 3. Los usuarios

| Usuario | Contraseña | Ve |
|---|---|---|
| `admin` | `fit2027` | el panel **ERP FitZone** |
| `socio` | `socio123` | la **tienda** |

Como en NF1, la contraseña **no se guarda en claro**: se guarda su hash (`password_hash`) y se comprueba con `password_verify`. Los hashes que usarás en `UsuarioModelo.php` son:

```php
'admin' => '$2y$10$zKx/MQIco3Q/uBxpe2iSuOsSr8SC/sRWShaA/z3YbUsPVDt4dJvH2',   // fit2027
'socio' => '$2y$10$iP25Oq/PM1xPHKQ9FpmXuOsiAoz0uZ2rALy6YeXNDpBb/HuF4Re6e',   // socio123
```

(Van con **comillas simples**: con dobles, PHP intentaría leer `$2y`, `$10`… como variables.)

## 4. ⚠️ Dos cosas importantes de las sesiones en MVC

- **`session_start()` va en `index.php`, al principio**, antes de cualquier HTML. Como **todo** pasa por `index.php`, con una sola vez basta para todo el proyecto.
- **`header("Location: …")` solo funciona si todavía no se ha enviado nada al navegador** (ni HTML, ni un espacio antes de `<?php`). Por eso el controlador hace las redirecciones **antes** de cargar ninguna vista, y después de cada `header` va un **`exit`**.

---

## 📝 El proyecto, paso a paso

Se construye **de abajo arriba**, como los ejercicios de las Partes 04 y 05: primero el modelo, luego el controlador, luego las vistas y al final el router.

### Paso 1 · `modelo/UsuarioModelo.php`
- La clase `UsuarioModelo` con una propiedad **privada** `$usuarios`: un array asociativo `usuario => hash` con los dos usuarios del apartado 3.
- Un método `validar(string $usuario, string $password): bool`, que devuelve `true` si el usuario **existe** en el array **y** la contraseña corresponde a su hash (`password_verify`).
- Comentarios explicando la clase y el método (la práctica lo pide).

### Paso 2 · `modelo/ProductoModelo.php`
- Como en la Parte 05 (forma A): una propiedad privada con la ruta `__DIR__ . '/datos/productos.xml'`.
- `obtenerTodos()`: si el archivo existe, lo carga con `simplexml_load_file` y devuelve los productos; si no, devuelve un array vacío.

### Paso 3 · `controlador/GimnasioControlador.php`
La clase `GimnasioControlador`, que tiene los dos modelos como propiedades privadas (creados en el constructor) y estos métodos:
- `inicio()`: decide qué se ve (el punto 3 del recorrido):
  - sin usuario en la sesión → la vista `login.php`;
  - sesión de más de 30 minutos → borra la sesión y muestra `login.php` con el aviso *"Tu sesión ha caducado"*;
  - `admin` → la vista `panel.php`;
  - si no → pide los productos al modelo y carga `tienda.php`.
- `validar()`: recoge `$_POST["usuario"]` y `$_POST["password"]`, pregunta al `UsuarioModelo`:
  - correctos → `session_regenerate_id(true)`, guarda `usuario` y `fecha` (`time()`) en `$_SESSION` y redirige a `index.php`;
  - incorrectos → redirige a `index.php?error=1`.
- `salir()`: vacía la sesión, la destruye y redirige a `index.php`.

### Paso 4 · Las vistas
- **`cabecera.php`**: el principio del HTML (`<!DOCTYPE>`, `<head>` con el CSS) y la cabecera con el logo **FitZone** y, **si hay sesión**, *"usuario: … | hora de inicio: HH:MM"* y el enlace **Cerrar sesión** (`index.php?accion=salir`). Las demás vistas la cargan con `include`.
- **`login.php`**: el formulario (usuario y contraseña) que envía por **POST** a `index.php?accion=validar`, con el aviso si llega `?error=1` o si la sesión ha caducado.
- **`panel.php`**: el título **ERP FitZone** y tres enlaces **no funcionales** (`href="#"`): Gestión de Socios, Gestión de Productos y Gestión de Pedidos.
- **`tienda.php`**: un recuadro por producto con su **imagen** (`img/productos/…`), **nombre**, **marca**, **categoría**, **precio**, la marca **"Promoción -30%"** con el precio rebajado si está en promoción, y un botón **Comprar** (un formulario que de momento no hace nada).

### Paso 5 · `index.php`
- `session_start()`, el `require_once` del controlador y el objeto `GimnasioControlador`.
- Según `$_GET["accion"]`: `validar` → `validar()`; `salir` → `salir()`; cualquier otra cosa → `inicio()`.

**Para probarlo:** `http://localhost/formacion-php/NF2_poo_mvc_xml/06_proyecto_final_nf2/gimnasio/`

**Pruebas que tiene que pasar:**
1. Sin sesión → el formulario de acceso.
2. Usuario o contraseña incorrectos → vuelve al formulario con *"Usuario o contraseña incorrectos"*.
3. `admin` / `fit2027` → el panel **ERP FitZone**, con *"usuario: admin | hora de inicio: …"*.
4. `socio` / `socio123` → la tienda con **12 productos**, **5** de ellos con *"Promoción -30%"*.
5. **Cerrar sesión** → vuelve al formulario.
6. Pasados 30 minutos (o cambiando temporalmente la duración a 10 segundos) → *"Tu sesión ha caducado"*.

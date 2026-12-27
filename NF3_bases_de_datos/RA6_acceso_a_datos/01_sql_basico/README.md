# NF3 · Parte 01 — SQL básico

Hasta ahora los datos de nuestras aplicaciones estaban **escritos en el código** (arrays) o en un **archivo XML**. Los dos tienen un problema: **no se pueden modificar desde la aplicación** de forma cómoda y segura. Si un socio se da de alta, ¿dónde se guarda? Si cambia de plan, ¿cómo se actualiza?

Para eso existen las **bases de datos**. En NF3 la aplicación **guardará, leerá, cambiará y borrará** datos en una base de datos **MySQL/MariaDB**. Antes de hacerlo desde PHP, hay que saber hablar el idioma de las bases de datos: **SQL**.

---

## 1. Qué es una base de datos

Una **base de datos** es un almacén organizado de datos. Las que usaremos son **relacionales**: guardan los datos en **tablas**, como una hoja de cálculo.

```
Base de datos: fitzone
└── Tabla: socios
    ┌────┬────────┬──────┬────────┐
    │ id │ nombre │ edad │ nick   │   ← COLUMNAS (campos): qué dato se guarda
    ├────┼────────┼──────┼────────┤
    │ 1  │ Ana    │ 18   │ ana18  │   ← FILA (registro): un socio
    │ 2  │ Pepe   │ 65   │ pepe65 │
    └────┴────────┴──────┴────────┘
```

| Concepto | Qué es | Ejemplo |
|---|---|---|
| **Base de datos** | el almacén, con varias tablas | `fitzone` |
| **Tabla** | un tipo de dato (como una clase) | `socios`, `pedidos` |
| **Columna** (campo) | una característica, con un **tipo** | `nombre`, `edad` |
| **Fila** (registro) | un elemento concreto (como un objeto) | Ana, 18 años |
| **Clave primaria** | la columna que **identifica** cada fila: nunca se repite | `id` |

El programa que gestiona las bases de datos es el **servidor de bases de datos**. En XAMPP es **MariaDB** (compatible con MySQL): se arranca con el botón **Start** de *MySQL* en el panel de XAMPP.

> 📒 **Apunta:** base de datos → **tablas** → **columnas** (qué se guarda, con un tipo) y **filas** (cada registro). La **clave primaria** identifica cada fila y no se repite.

## 2. Cómo escribir SQL: phpMyAdmin

**SQL** (*Structured Query Language*) es el lenguaje para hablar con la base de datos. Para practicarlo, XAMPP trae **phpMyAdmin**, una web para gestionar las bases de datos:

1. Arranca **Apache** y **MySQL** en el panel de XAMPP.
2. Abre `http://localhost/phpmyadmin`.
3. Pestaña **SQL**: escribe las sentencias y pulsa **Continuar**.

Para ejecutar un archivo `.sql` entero: pestaña **Importar** → elegir el archivo → **Importar**.

**Reglas del SQL:**
- cada sentencia termina en **punto y coma** `;`;
- las palabras de SQL (`SELECT`, `FROM`…) se suelen escribir en **mayúsculas** (no es obligatorio, pero se leen mejor);
- los **textos** van entre **comillas simples**: `'Ana'`; los **números**, sin comillas: `18`;
- comentarios: `-- esto es un comentario`.

## 3. Crear la base de datos y una tabla

```sql
CREATE DATABASE fitzone CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci;
USE fitzone;                       -- a partir de aquí, trabajamos dentro de fitzone

CREATE TABLE socios (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(100) NOT NULL,
  edad INT NOT NULL,
  nick VARCHAR(10) NOT NULL UNIQUE,
  plan VARCHAR(20) NOT NULL DEFAULT 'básico'
);
```

- `utf8mb4` permite guardar **tildes, ñ y emojis**; `utf8mb4_spanish_ci` ordena como en español (la `ñ` después de la `n`).
- Cada columna: **nombre**, **tipo** y **restricciones** (opcionales).

**Los tipos más usados:**

| Tipo | Para | Ejemplo |
|---|---|---|
| `INT` | números enteros | `edad INT` |
| `DECIMAL(6,2)` | números con decimales exactos (precios): 6 cifras, 2 decimales | `precio DECIMAL(6,2)` → 9999,99 |
| `VARCHAR(n)` | texto de **hasta** `n` caracteres | `nombre VARCHAR(100)` |
| `DATE` | fecha `'AAAA-MM-DD'` | `fecha DATE` → `'2027-01-15'` |

**Las restricciones:**

| Restricción | Qué hace |
|---|---|
| `PRIMARY KEY` | clave primaria: identifica la fila, no se repite |
| `AUTO_INCREMENT` | el número lo pone la base de datos sola: 1, 2, 3… |
| `NOT NULL` | el dato es **obligatorio** |
| `UNIQUE` | no puede haber **dos filas con el mismo valor** (ideal para un nick) |
| `DEFAULT valor` | si no se indica el dato, se guarda este |

> 📒 **Apunta:** `CREATE TABLE nombre ( columna TIPO restricciones, … );`. El `id` casi siempre es `INT AUTO_INCREMENT PRIMARY KEY`. Un dato que no se puede repetir → `UNIQUE`.

## 4. Las 4 operaciones básicas: CRUD

Todo lo que una aplicación hace con los datos son 4 operaciones, con sus siglas en inglés **CRUD**:

| Operación | En español | Sentencia SQL |
|---|---|---|
| **C**reate | crear | `INSERT` |
| **R**ead | leer | `SELECT` |
| **U**pdate | actualizar | `UPDATE` |
| **D**elete | borrar | `DELETE` |

### INSERT · añadir filas
```sql
INSERT INTO socios (nombre, edad, nick, plan) VALUES ('Ana', 18, 'ana18', 'premium');

-- sin el plan: se guarda el DEFAULT ('básico'). Y varias filas a la vez:
INSERT INTO socios (nombre, edad, nick) VALUES ('Pepe', 65, 'pepe65'), ('Luis', 30, 'luis');
```
El `id` **no se escribe**: lo pone `AUTO_INCREMENT`.

### SELECT · leer
```sql
SELECT * FROM socios;                                          -- todas las columnas, todas las filas
SELECT nombre, edad FROM socios;                               -- solo esas columnas
SELECT nombre, edad FROM socios WHERE edad < 40;               -- solo las filas que cumplen la condición
SELECT nombre, edad FROM socios WHERE edad < 40 ORDER BY edad DESC;   -- ordenadas (DESC = de mayor a menor)
SELECT * FROM socios WHERE nick = 'ana18';                     -- buscar uno concreto
SELECT COUNT(*) AS total FROM socios;                          -- cuántas filas hay
```

| Parte | Para qué |
|---|---|
| `WHERE` | filtrar filas: `=`, `<>` (distinto), `<`, `>`, `<=`, `>=`, `AND`, `OR` |
| `ORDER BY columna` | ordenar (`ASC` de menor a mayor, por defecto; `DESC` al revés) |
| `LIMIT n` | como máximo `n` filas |
| `COUNT(*)` | contar filas |

### UPDATE · cambiar datos
```sql
UPDATE socios SET plan = 'premium' WHERE id = 2;
UPDATE socios SET edad = 31, plan = 'premium' WHERE nick = 'luis';   -- varias columnas a la vez
```

### DELETE · borrar filas
```sql
DELETE FROM socios WHERE nick = 'luis';
```

> ⚠️ **¡Cuidado!** `UPDATE` y `DELETE` **sin `WHERE`** afectan a **todas las filas** de la tabla. `DELETE FROM socios;` borra **todos** los socios, sin preguntar y sin papelera. Antes de un `UPDATE` o `DELETE`, haz el `SELECT` con el mismo `WHERE` para ver qué filas vas a tocar.

> 📒 **Apunta:** **CRUD** = `INSERT` (crear) · `SELECT` (leer) · `UPDATE` (actualizar) · `DELETE` (borrar). **`UPDATE` y `DELETE` siempre con `WHERE`.**

## 5. Detalles que conviene saber

- **El `id` de una fila borrada no se reutiliza.** Si borras el socio 3, el siguiente será el 4 (o más). Es normal: un `id` identifica para siempre a una fila, aunque ya no exista.
- **`UNIQUE` sí da error:** insertar un nick repetido → `#1062 - Duplicate entry 'ana18' for key 'nick'`. La fila **no** se guarda.
- **⚠️ La configuración de XAMPP es "permisiva"** (no usa el *modo estricto* de MySQL). Con un dato incorrecto **no siempre da error**: lo "arregla" y guarda otra cosa, con solo un aviso (*warning*):
  - un texto en una columna `INT` (`'hola'`) → guarda **`0`**;
  - un texto más largo que el `VARCHAR` → lo **corta**;
  - falta un dato `NOT NULL` sin `DEFAULT` → guarda un valor vacío (`0` o `''`).

  Por eso **la aplicación tiene que validar los datos antes de guardarlos** (lo aprendiste en NF1): la base de datos no siempre te protege.
- **`DROP`** borra una tabla o una base de datos **entera** (`DROP TABLE socios;`, `DROP DATABASE fitzone;`). Úsalo con mucho cuidado.

---

## 📝 Ejercicio 1 · La base de datos de FitZone

Carpeta: `ejercicio1_fitzone_sql/`. Escribe las sentencias en **`fitzone.sql`** y ejecútalas en **phpMyAdmin** (pestaña *SQL*, copiando y pegando, o pestaña *Importar* con el archivo).

Es la base de datos que usará el proyecto final de NF3: dos tablas, **socios** y **pedidos**, como pide la práctica (con la biblioteca: usuarios y pedidos).

1. Crea la base de datos **`fitzone`** (con `utf8mb4` y `utf8mb4_spanish_ci`) y entra en ella con `USE`.
2. Crea la tabla **`socios`**:
   - `id`: entero, clave primaria, autoincremental;
   - `nombre`: texto de hasta 100, obligatorio;
   - `edad`: entero, obligatorio;
   - `nick`: texto de hasta 10, obligatorio y **único**;
   - `contrasena`: texto de hasta 255, obligatorio (de momento guardaremos la contraseña tal cual; en la Parte 06 aprenderás a guardarla **cifrada**).
3. Crea la tabla **`pedidos`**:
   - `id`: entero, clave primaria, autoincremental;
   - `producto`: texto de hasta 255, obligatorio;
   - `codigo`: texto de hasta 13, obligatorio (el código del producto);
   - `fecha`: fecha, obligatoria;
   - `usuario`: texto de hasta 10, obligatorio (el nick del socio que hace el pedido).
4. Inserta **4 socios** (con una sola sentencia o con varias): `Ana` (18, `ana18`), `Pepe` (65, `pepe65`), `Luis` (30, `luis`) y `Marta` (41, `marta`). Contraseña `1234` para todos.
5. Inserta **3 pedidos**: dos de `ana18` y uno de `luis`, con productos de la tienda (por ejemplo `'Proteína whey vainilla 1 kg'`, código `'FZ0001'`) y fechas de 2026.
6. Escribe estas consultas (`SELECT`):
   - a) todos los socios;
   - b) el nombre y la edad de los socios **menores de 40**, del más joven al más mayor;
   - c) los pedidos de `ana18`;
   - d) cuántos socios hay (con `COUNT`).
7. **Actualiza** la edad de Luis a 31 (búscalo por su nick).
8. **Borra** el pedido de Luis (búscalo por el `usuario`).
9. Comprueba con un `SELECT * FROM pedidos;` que solo quedan los 2 de Ana.

**Experimentos** (te los respondo yo en comentarios `--` al final de `fitzone.sql`, como siempre):
- a) Inserta otro socio con el nick `ana18`. ¿Qué pasa?
- b) Inserta un socio con la edad `'hola'`. ¿Da error? ¿Qué se guarda? (Después bórralo.)
- c) Inserta un socio con el nick `'nickdemasiadolargo'` (más de 10). ¿Qué se guarda? (Después bórralo.)
- d) Borra a Marta e inserta un socio nuevo. ¿Qué `id` le toca?

**Preguntas:**
1. ¿Para qué sirve la clave primaria? ¿Por qué el `id` no lo escribimos nosotros?
2. ¿Por qué el nick es `UNIQUE` y el nombre no?
3. ¿Qué pasaría con `DELETE FROM pedidos;` sin `WHERE`?
4. Si la base de datos "arregla" los datos incorrectos sin dar error (experimentos b y c), ¿quién tiene que comprobarlos?

### ✅ Conclusiones

El ejercicio se resolvió con los nicks `ana18`, `pepe65`, `luis26` y `marta40`, y Luis pasó de 26 a 27 años.

**Errores que salieron al hacerlo:**

| Error | Qué pasa | Cómo se arregla |
|---|---|---|
| Una coma después de la última columna del `CREATE TABLE` | `#1064`, error de sintaxis | La última línea no lleva coma |
| Un texto sin comillas | MariaDB cree que es el nombre de una columna | Los textos, entre comillas simples: `'ana18'` |
| Buscar a Luis por su nombre: `WHERE nick = 'Luis'` | **No hay error**, pero cambian 0 filas | Usar el nick: `'luis26'` |
| Escribir mal una columna: `usuaario` | `#1054 - Unknown column` | Copiar el nombre exacto de la columna |

**Experimentos:**

| Prueba | Resultado |
|---|---|
| Nick repetido (`ana18`) | Error `#1062 - Duplicate entry`. No se guarda |
| Edad `'hola'` | Solo un aviso. Se guarda **0** |
| Nick de más de 10 letras | Solo un aviso. Se guarda **cortado**: `nickdemasi` |
| Borrar a Marta (id 4) e insertar otro socio | No recibe el 4: los `id` no se reutilizan |

> 📒 **Apunta:** que no salga un error **no significa** que esté bien. Mira siempre **cuántas filas** han cambiado, y valida los datos en PHP antes de guardarlos.

> 📒 **Apunta:** un `INSERT` que falla también gasta un número de `AUTO_INCREMENT`. Los huecos en los `id` son normales.

### 🧭 El ejercicio explicado paso a paso

**Paso 1 · Crear la base de datos y entrar en ella.**

```sql
CREATE DATABASE fitzone CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci;
USE fitzone;
```

`utf8mb4` admite tildes, eñes y emojis. La segunda parte ordena y compara los textos según las reglas del español. Sin `USE`, las tablas no sabrían a qué base de datos van.

**Paso 2 · Crear las tablas.**

```sql
CREATE TABLE socios (
  id int AUTO_INCREMENT PRIMARY KEY,
  nombre varchar(100) NOT NULL,
  edad int NOT NULL,
  nick varchar(10) NOT NULL UNIQUE,
  password varchar(255) NOT NULL
);
```

| Trozo | Qué significa |
|---|---|
| `int` | Número entero |
| `varchar(100)` | Texto de hasta 100 caracteres |
| `AUTO_INCREMENT` | La base de datos pone el número sola |
| `PRIMARY KEY` | Identifica la fila: única y nunca nula |
| `NOT NULL` | Es obligatorio |
| `UNIQUE` | No se puede repetir |

`password` tiene 255 caracteres porque más adelante guardaremos un hash, que es largo. En `pedidos`, la columna `usuario` guarda el nick del socio: así sabemos de quién es cada pedido.

**Paso 3 · Insertar.** Se escriben los nombres de las columnas y después los valores, en el **mismo orden**. El `id` no se pone. Con comas se insertan varias filas a la vez.

**Paso 4 · Leer.**

```sql
SELECT nombre, edad FROM socios WHERE edad < 40 ORDER BY edad ASC;
```

Se lee así: «dame **estas columnas**, de **esta tabla**, solo las filas que **cumplan esto**, en **este orden**». `SELECT COUNT(*)` no devuelve las filas, sino **cuántas** hay.

**Paso 5 · Cambiar y borrar.**

```sql
UPDATE socios SET edad = 27 WHERE nick = 'luis26';
DELETE FROM pedidos WHERE usuario = 'luis26';
SELECT * FROM pedidos;
```

El `WHERE` busca por una columna que identifica a **una** persona. El último `SELECT` comprueba el resultado.

**El recorrido de los datos:**

| Momento | Socios | Pedidos |
|---|---|---|
| Después de `CREATE TABLE` | 0 | 0 |
| Después de `INSERT` | 4 | 3 |
| Después de `UPDATE` | 4 (Luis, 27 años) | 3 |
| Después de `DELETE` | 4 | 2 (los de Ana) |

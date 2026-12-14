# Formación PHP · Desarrollo web en entorno servidor

Curso práctico de **PHP para desarrollo web en el servidor**, organizado en cuatro módulos progresivos: desde los fundamentos del lenguaje hasta la programación orientada a objetos, el patrón MVC, el acceso a bases de datos y los servicios web.

Cada lección combina **teoría explicada paso a paso**, **ejercicios guiados**, **experimentos** para provocar y entender los errores más habituales, y **preguntas de repaso**. Cada módulo termina con un **proyecto final** que integra todo lo aprendido en una aplicación web completa.

| | |
|---|---|
| **Nivel** | Básico → intermedio |
| **Requisitos previos** | HTML básico. No se necesita experiencia previa con PHP ni con otros lenguajes de programación. |
| **Tecnologías** | PHP 8.2 · Apache (XAMPP) · MySQL/MariaDB · XML · JSON · REST · SOAP |
| **Idioma** | Español |

---

## 🎯 Qué aprenderás

- Escribir **aplicaciones web dinámicas** con PHP: formularios, validación de datos, sesiones y control de acceso.
- Estructurar el código con **programación orientada a objetos**: clases, encapsulación y herencia.
- **Separar la lógica de la presentación** con el patrón **Modelo-Vista-Controlador (MVC)**.
- Leer y generar contenido a partir de **archivos XML**.
- Trabajar con **bases de datos** de forma segura mediante **PDO** y consultas preparadas.
- Proteger las credenciales de los usuarios con **hash de contraseñas**.
- Crear y consumir **servicios web REST y SOAP** e intercambiar datos en **JSON**.

---

## 📚 Contenido del curso

### Módulo 1 · Fundamentos de PHP — [`NF1_fundamentos_php`](NF1_fundamentos_php)
El lenguaje desde cero y las bases de toda aplicación web: recibir datos, validarlos y recordar al usuario entre páginas.

| # | Lección |
|---|---|
| 01 | Qué es PHP y cómo funciona en el servidor |
| 02 | Variables y tipos de datos |
| 03 | Operadores |
| 04 | Estructuras condicionales |
| 05 | Bucles |
| 06 | Arrays |
| 07 | Funciones |
| 08 | Inclusión de archivos (`include` / `require`) |
| 09 | Formularios: `GET` y `POST` |
| 10 | Validación de datos |
| 11 | Formularios en varios pasos |
| 12 | Sesiones |
| 13 | Redirecciones y sistema de login |
| 🏁 | **Proyecto final:** área privada de un gimnasio con login, caducidad de sesión y alta de socios en tres pasos |

### Módulo 2 · Programación orientada a objetos, MVC y XML — [`NF2_poo_mvc_xml`](NF2_poo_mvc_xml)
Del código en un solo archivo a una aplicación organizada en capas.

| # | Lección |
|---|---|
| 01 | Clases y objetos |
| 02 | Constructor y visibilidad (encapsulación) |
| 03 | Herencia y polimorfismo |
| 04 | El patrón Modelo-Vista-Controlador |
| 05 | Lectura de archivos XML con SimpleXML |
| 🏁 | **Proyecto final:** aplicación MVC con dos perfiles de usuario: un panel de gestión para el administrador y una tienda generada desde XML para los socios |

### Módulo 3 · Bases de datos — [`NF3_bases_de_datos`](NF3_bases_de_datos) *(en preparación)*
Persistencia de datos con MySQL/MariaDB.

| # | Lección |
|---|---|
| 01 | SQL básico |
| 02 | Conexión con PDO |
| 03 | Configuración externa con archivos `.ini` |
| 04 | Consultas preparadas |
| 05 | Operaciones CRUD |
| 06 | Almacenamiento seguro de contraseñas |
| 🏁 | **Proyecto final** |

### Módulo 4 · Servicios web — [`NF4_servicios_web`](NF4_servicios_web) *(en preparación)*
Comunicación entre aplicaciones.

| # | Lección |
|---|---|
| 01 | JSON |
| 02 | Qué es REST |
| 03 | Servidor REST |
| 04 | Cliente REST |
| 05 | Qué es SOAP |
| 06 | Servidor y cliente SOAP |
| 🏁 | **Proyecto final** |

### Actividades de práctica — [`actividades_propuestas`](actividades_propuestas)
Ejercicios cortos e independientes para reforzar cada módulo, con los archivos de partida y los datos necesarios ya preparados.

---

## 🧭 Cómo está organizada cada lección

Cada carpeta de lección contiene un `README.md` con:

1. **Teoría**, explicada paso a paso, con ejemplos cortos.
2. **📒 Notas clave**: los conceptos esenciales, resumidos para repasar.
3. **📝 Ejercicios**, con el enunciado completo y la URL para probarlos.
4. **Experimentos**: pequeños cambios para provocar errores reales y aprender a interpretarlos.
5. **Preguntas** de comprensión.
6. **✅ Conclusiones** y **🧭 solución explicada paso a paso** de cada ejercicio.

El código de cada ejercicio está en su propia subcarpeta, junto a su lección.

---

## 🚀 Puesta en marcha

1. Instala **[XAMPP](https://www.apachefriends.org/)** (incluye Apache, PHP y MariaDB) y arranca **Apache** desde su panel de control. Para el Módulo 3, arranca también **MySQL**.
2. Clona el repositorio dentro de la carpeta `htdocs` de XAMPP:
   ```bash
   cd C:\xampp\htdocs
   git clone https://github.com/mpaniselloc/Formacion-PHP.git formacion-php
   ```
3. Abre cualquier ejercicio en el navegador:
   ```
   http://localhost/formacion-php/<módulo>/<lección>/<ejercicio>/
   ```
   Por ejemplo, el proyecto final del Módulo 1:
   `http://localhost/formacion-php/NF1_fundamentos_php/14_proyecto_final_nf1/gimnasio/`

> Los archivos PHP **no se pueden abrir con doble clic**: tienen que pasar por el servidor (`http://localhost/...`) para que PHP los ejecute.

---

## 📄 Apuntes en PDF

Cada módulo incluye un PDF con todas sus lecciones, listo para leer o imprimir:

| Módulo | PDF |
|---|---|
| Módulo 1 | [`NF1_fundamentos_php_apuntes.pdf`](NF1_fundamentos_php/NF1_fundamentos_php_apuntes.pdf) |
| Módulo 2 | [`NF2_poo_mvc_xml_apuntes.pdf`](NF2_poo_mvc_xml/NF2_poo_mvc_xml_apuntes.pdf) |
| Actividades | [`actividades_propuestas_apuntes.pdf`](actividades_propuestas/actividades_propuestas_apuntes.pdf) |

Los PDF se generan a partir de los `README.md` con el script incluido en [`herramientas`](herramientas) (requiere Node.js y Microsoft Edge o Google Chrome):

```bash
node herramientas/generar-pdf.js NF1_fundamentos_php
```

---

## 📁 Estructura del repositorio

```
formacion-php/
├── NF1_fundamentos_php/      Módulo 1 · lecciones 01–13 + proyecto final
├── NF2_poo_mvc_xml/          Módulo 2 · lecciones 01–05 + proyecto final
├── NF3_bases_de_datos/       Módulo 3 · lecciones 01–06 + proyecto final
├── NF4_servicios_web/        Módulo 4 · lecciones 01–06 + proyecto final
├── actividades_propuestas/   Ejercicios de práctica por módulo
└── herramientas/             Script de generación de los PDF
```

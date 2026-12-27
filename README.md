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
- Trabajar con **bases de datos** de forma segura mediante **MySQLi**, **PDO** y consultas preparadas.
- Proteger las credenciales de los usuarios con **hash de contraseñas**.
- Crear y consumir **servicios web REST y SOAP** e intercambiar datos en **JSON**.

---

## 📚 Contenido del curso

Dentro de cada módulo, las lecciones están agrupadas en carpetas por **resultado de aprendizaje (RA)**:

| RA | Contenido | Carpeta |
|---|---|---|
| RA1 | Arquitecturas y tecnologías web | [`NF1/RA1`](NF1_fundamentos_php/RA1_arquitecturas_y_tecnologias) |
| RA2 | PHP integrado en HTML | [`NF1/RA2`](NF1_fundamentos_php/RA2_php_integrado_en_html) |
| RA3 | Estructuras de programación y formularios | [`NF1/RA3`](NF1_fundamentos_php/RA3_estructuras_y_formularios) |
| RA4 | Clases, estado y usuarios | [`NF1/RA4`](NF1_fundamentos_php/RA4_estado_y_usuarios) · [`NF2/RA4`](NF2_poo_mvc_xml/RA4_clases_y_objetos) |
| RA5 | Patrón MVC | [`NF2/RA5`](NF2_poo_mvc_xml/RA5_patron_mvc) |
| RA6 | Acceso a datos, seguridad e integridad | [`NF3/RA6`](NF3_bases_de_datos/RA6_acceso_a_datos) |
| RA7 | Servicios web reutilizables | [`NF4/RA7`](NF4_servicios_web/RA7_servicios_web) |
| RA8 | Páginas dinámicas e interactivas | [`NF1/RA8`](NF1_fundamentos_php/RA8_paginas_dinamicas) · [`NF4/RA8`](NF4_servicios_web/RA8_paginas_dinamicas) |
| RA9 | Aplicaciones web híbridas | [`NF4/RA9`](NF4_servicios_web/RA9_aplicaciones_hibridas) |

### Módulo 1 · Fundamentos de PHP — [`NF1_fundamentos_php`](NF1_fundamentos_php)
El lenguaje desde cero y las bases de toda aplicación web: recibir datos, validarlos y recordar al usuario entre páginas.

| # | Lección | RA |
|---|---|---|
| 01 | Qué es PHP y cómo funciona en el servidor | RA1 |
| 02 | Variables y tipos de datos | RA2 |
| 03 | Operadores | RA2 |
| 04 | Estructuras condicionales | RA3 |
| 05 | Bucles | RA3 |
| 06 | Arrays | RA3 |
| 07 | Funciones | RA3 |
| 08 | Inclusión de archivos (`include` / `require`) | RA8 |
| 09 | Formularios: `GET` y `POST` | RA3 |
| 10 | Validación de datos | RA3 |
| 11 | Formularios en varios pasos | RA3 |
| 12 | Sesiones | RA4 |
| 13 | Redirecciones y sistema de login | RA4 |
| 🏁 | **Proyecto final:** área privada de un gimnasio con login, caducidad de sesión y alta de socios en tres pasos | RA4 |

### Módulo 2 · Programación orientada a objetos, MVC y XML — [`NF2_poo_mvc_xml`](NF2_poo_mvc_xml)
Del código en un solo archivo a una aplicación organizada en capas.

| # | Lección | RA |
|---|---|---|
| 01 | Clases y objetos | RA4 |
| 02 | Constructor y visibilidad (encapsulación) | RA4 |
| 03 | Herencia y polimorfismo | RA4 |
| 04 | El patrón Modelo-Vista-Controlador | RA5 |
| 05 | Lectura de archivos XML con SimpleXML | RA5 |
| 🏁 | **Proyecto final:** aplicación MVC con dos perfiles de usuario: un panel de gestión para el administrador y una tienda generada desde XML para los socios | RA5 |

### Módulo 3 · Bases de datos — [`NF3_bases_de_datos`](NF3_bases_de_datos) *(en preparación)*
Persistencia de datos con MySQL/MariaDB.

| # | Lección | RA |
|---|---|---|
| 01 | SQL básico | RA6 |
| 02 | Conexión desde PHP: MySQLi y PDO | RA6 |
| 03 | Configuración externa con archivos `.ini` | RA6 |
| 04 | Consultas preparadas | RA6 |
| 05 | Operaciones CRUD | RA6 |
| 06 | Almacenamiento seguro de contraseñas | RA6 |
| 🏁 | **Proyecto final** | RA6 |

### Módulo 4 · Servicios web — [`NF4_servicios_web`](NF4_servicios_web) *(en preparación)*
Comunicación entre aplicaciones.

| # | Lección | RA |
|---|---|---|
| 01 | JSON | RA7 |
| 02 | Qué es REST | RA7 |
| 03 | Servidor REST | RA7 |
| 04 | Cliente REST | RA7 |
| 05 | Qué es SOAP | RA7 |
| 06 | Servidor y cliente SOAP | RA7 |
| 07 | Páginas interactivas: `fetch` y DOM | RA8 |
| 08 | Integración de datos locales y externos | RA9 |
| 🏁 | **Proyecto final** | RA9 |

### Repaso para el examen — [`repaso`](repaso)
468 preguntas organizadas por RA (tipo test, cortas, de código, tipo examen y cuatro simulacros completos), con su solucionario explicado.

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
   http://localhost/formacion-php/<módulo>/<RA>/<lección>/<ejercicio>/
   ```
   Por ejemplo, el proyecto final del Módulo 1:
   `http://localhost/formacion-php/NF1_fundamentos_php/RA4_estado_y_usuarios/14_proyecto_final_nf1/gimnasio/`

> Los archivos PHP **no se pueden abrir con doble clic**: tienen que pasar por el servidor (`http://localhost/...`) para que PHP los ejecute.

---

## 📄 Apuntes en PDF

Cada módulo incluye un PDF con todas sus lecciones, listo para leer o imprimir:

| Módulo | PDF |
|---|---|
| Módulo 1 | [`NF1_fundamentos_php_apuntes.pdf`](NF1_fundamentos_php/NF1_fundamentos_php_apuntes.pdf) |
| Módulo 2 | [`NF2_poo_mvc_xml_apuntes.pdf`](NF2_poo_mvc_xml/NF2_poo_mvc_xml_apuntes.pdf) |
| Módulo 3 (en preparación) | [`NF3_bases_de_datos_apuntes.pdf`](NF3_bases_de_datos/NF3_bases_de_datos_apuntes.pdf) |
| Repaso: preguntas | [`repaso_preguntas.pdf`](repaso/preguntas/repaso_preguntas.pdf) |
| Repaso: solucionario | [`repaso_solucionario.pdf`](repaso/solucionario/repaso_solucionario.pdf) |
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
├── NF4_servicios_web/        Módulo 4 · lecciones 01–08 + proyecto final
├── repaso/                   Preguntas por RA y solucionario
├── actividades_propuestas/   Ejercicios de práctica por módulo
└── herramientas/             Script de generación de los PDF
```

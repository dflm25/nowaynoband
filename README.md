# NO WAY NO — sitio oficial

Sitio web oficial de la banda **NO WAY NO**. Es la casa de la banda en internet: el lugar donde se escucha su música, se encuentran sus fechas en vivo y se la contrata.

## Para qué existe el sitio

Cada parte de la página apunta a una de estas cuatro cosas:

1. **Que la gente escuche la música.** El sitio abre con el lanzamiento más reciente, **MUTACIÓN**, y un botón «Escuchar ahora» que lleva a Spotify, Apple Music, YouTube Music o Deezer.
2. **Que la gente vaya a los conciertos.** Las próximas fechas aparecen con ciudad, lugar, enlace a boletas y su estado: disponible, entrada libre, agotado o cancelado.
3. **Que promotores y medios contacten a la banda.** El booking está siempre a un clic: en el menú, al final del inicio y en el pie de página.
4. **Que se entienda quién es NO WAY NO.** La identidad visual es oscura, industrial y de afiche de gira, con el rojo de la marca. Junto con los integrantes, los videos y las fotos, cuenta qué es la banda antes de leer una línea.

### Qué ve el visitante

La página de inicio es un solo recorrido, en este orden:

| Sección | Qué muestra |
|---|---|
| **Portada** | El lanzamiento destacado (MUTACIÓN) a pantalla completa, con «Escuchar ahora» y un adelanto de audio opcional. |
| **Música** | La discografía: álbumes, EP y sencillos, del más reciente al más antiguo. Cada uno tiene su página con plataformas y créditos. |
| **Banda** | La historia de la banda y los integrantes con foto y rol. La grilla se ajusta a cuántos sean. |
| **En vivo** | Próximos conciertos con enlace a boletas. Los ya pasados desaparecen solos. |
| **Videos** | Los videoclips. YouTube solo carga cuando alguien presiona reproducir, así la página sigue rápida y sin rastreo. |
| **Fotos** | Galería editorial en mosaico. |
| **Booking** | Contacto para contrataciones y prensa. |

Además hay páginas de cada lanzamiento (`/musica/nombre`), noticias si la banda quiere publicarlas, y páginas de búsqueda y 404 con la misma estética.

### Quién lo maneja y cómo

El equipo de la banda actualiza **todo desde el panel de WordPress, sin tocar código**:

- **Lanzamientos, conciertos, integrantes y videos** tienen cada uno su propio menú en el panel. Se llenan como un formulario y el sitio se actualiza solo.
- **Textos, fotos y orden de las secciones del inicio** se editan directamente sobre la página «Inicio», con el editor de bloques.
- **El logo** se sube una vez y aparece en todo el sitio.

Ver [Primer contenido](#primer-contenido) para la puesta en marcha.

### Principios del sitio

- **La marca manda:**
  - Solo el logo oficial, nunca versiones recreadas.
  - Paleta negro `#000`, rojo `#EA2423` y blanco `#FFF`.
  - Tipografías Barlow Condensed, Inter e IBM Plex Mono.
- **Accesible:** el contraste cumple WCAG 2.2 AA en todas partes; por eso los botones rojos llevan texto negro. Todo funciona con teclado. Si el visitante tiene «reducir movimiento» activado en su sistema, el sitio no anima nada.
- **Rápido y respetuoso:** no hay audio ni video automático ni scroll secuestrado, y no se cargan servicios externos hasta que el visitante los pide. Las tipografías van en el propio sitio, sin Google Fonts.
- **Funciona igual en celular y computador.**

---

## Cómo está construido

WordPress 7.1 en español de Colombia (`es_CO`). El repositorio contiene el WordPress completo, así que se clona en un servidor y funciona. Lo propio del proyecto está en dos carpetas:

| Carpeta | Qué es |
|---|---|
| [`wp-content/themes/nowayno/`](wp-content/themes/nowayno/) | **Tema No Way No: el diseño.** Sistema visual (`theme.json`), plantillas, las secciones del inicio como patrones y los estilos. |
| [`wp-content/plugins/nowayno-core/`](wp-content/plugins/nowayno-core/) | **Plugin No Way No Core: el contenido.** Lanzamientos, conciertos, integrantes y videos, más los bloques que los muestran: Lanzamiento destacado, Conciertos, Videoclips y Logo de la marca. |

El contenido vive en el plugin y no en el tema, para que la discografía, las fechas y los integrantes sigan ahí aunque algún día cambie el diseño. El resto de archivos (`wp-admin/`, `wp-includes/`, `wp-*.php`, `twentytwentyfive`) es WordPress sin modificar y **no se edita**.

## Montar el sitio en un servidor

Requisitos:
- PHP 7.4+ (recomendado 8.3)
- MySQL 8.0+ o MariaDB 10.6+
- Apache o Nginx

Pasos:

1. **Clona el repositorio** en la carpeta pública del servidor:
   ```sh
   git clone <url-del-repo> .
   ```
2. **Crea el `.env`** con las credenciales. `wp-config.php` ya viene en el repo y las lee de ahí:
   ```sh
   cp .env.example ../.env    # un nivel arriba de la carpeta pública: no se puede abrir desde internet
   ```
   - Llena `DB_NAME`, `DB_USER`, `DB_PASSWORD` y `DB_HOST`.
   - Genera las claves con el comando de `php` que trae `.env.example`.
   - Si el `.env` queda dentro de la carpeta pública, el servidor web debe bloquear los archivos que empiezan con punto.

   El `.env` nunca va en git. Sin él, el sitio responde «Site not configured».
3. **Base de datos y medios**, según el caso:
   - **Sitio nuevo:** abre el dominio y sigue el instalador de WordPress.
   - **Copia de un sitio existente:** importa el volcado `.sql` y sube `wp-content/uploads/` por SFTP o rsync. Ninguno de los dos está en git.
4. **Activa** el plugin **No Way No Core** y luego el tema **No Way No**, en ese orden.
5. **Enlaces permanentes:** en Ajustes → Enlaces permanentes elige «Nombre de la entrada» y guarda.

Para actualizar después: `git pull`. El servidor no necesita Node, porque la carpeta `build/` del plugin va compilada en el repositorio.

## Primer contenido

1. **Logo:** en Apariencia → Editor → Patrones → Cabecera, selecciona el bloque «Logo de la marca» y sube el **archivo oficial**: el símbolo circular en la cabecera y el logo completo en el pie.
2. **Favicon:** en Ajustes → Generales → Icono del sitio, sube el símbolo circular.
3. **Inicio:**
   - Crea una página «Inicio» y elige el patrón **Página de inicio**.
   - En Ajustes → Lectura, márcala como portada (página estática).
4. **Música:** carga los lanzamientos y marca MUTACIÓN como «Destacado en la portada».
5. **Banda, conciertos y videos:** cárgalos en sus menús. Los integrantes se ordenan con el campo «Orden».
6. **Booking y redes:** cambia `booking@example.com` en la sección de booking y en el pie, y agrega las redes sociales en el pie.

## Desarrollo

**Tema:** no tiene compilación, se editan los archivos directamente. Dónde está cada cosa:
- **Diseño base:** colores, tipografías y espaciados en [`theme.json`](wp-content/themes/nowayno/theme.json).
- **Secciones del inicio:** en [`patterns/`](wp-content/themes/nowayno/patterns/).
- **Estilos por bloque:** en [`assets/css/blocks/`](wp-content/themes/nowayno/assets/css/blocks/).

Las plantillas no llevan texto; todo el texto va en patrones para poder traducirlo.

**Plugin:**

```sh
cd wp-content/plugins/nowayno-core
npm install
npm run start        # compila al guardar
npm run build        # compilación final: subir build/ en el mismo commit
npm run lint:js && npm run lint:css
```

**Vista previa sin base de datos**, con WordPress Playground:

```sh
npx @wp-playground/cli server \
  --mount=wp-content/themes/nowayno:/wordpress/wp-content/themes/nowayno \
  --mount=wp-content/plugins/nowayno-core:/wordpress/wp-content/plugins/nowayno-core
```

**Traducciones:** los textos del código están en inglés y se traducen a `es_CO`. Los archivos `.po` son la fuente de verdad: `themes/nowayno/languages/es_CO.po` para el tema y `plugins/nowayno-core/languages/nowayno-core-es_CO.po` para el plugin. Después de editar uno, regenera con WP-CLI: `wp i18n make-mo`, `make-php` y, en el plugin, `make-json`.

## Qué no está en git

Definido en [`.gitignore`](.gitignore):
- `.env`: credenciales de la base de datos y claves. Cada entorno crea el suyo desde [`.env.example`](.env.example). `wp-config.php` **sí** está en git, porque no tiene secretos.
- `.htaccess`: lo crea cada servidor.
- `wp-content/uploads/`: las fotos, portadas y audios subidos desde el panel. Se respaldan junto con la base de datos.
- Cachés, logs y `node_modules/`.

## Licencia

GPLv2 o posterior, como WordPress. Las tipografías usan la SIL Open Font License 1.1 (`wp-content/themes/nowayno/assets/fonts/*/OFL.txt`).

# Contexto para Claude

Lee esto antes de investigar. Actualízalo cuando confirmes algo nuevo del servidor.

## Proyecto
- Tema de bloques WordPress para luishenaoai.online: Meta Ads para negocios de custom closets en USA.
- Dominio final desde el 25 nov 2026: https://closetleadgen.com (sigue en el sitio WP que antes era el staging, carpeta `navajowhite-whale-731377.hostingersite.com`, `blog_public`=0 hasta el lanzamiento). El dominio temporal y luishenaoai.online redirigen 301 al nuevo (`functions.php` + redirección de Hostinger). El dominio se conectó con el conector de Hostinger (dominio parqueado + SSL); `.github/workflows/wp-domain.yml` cambia las URLs de la base con backup y no corre si el dominio nuevo no sirve HTTPS.
- Diseño y efectos en el tema; el contenido vive en páginas de WordPress armadas con los patterns de `/patterns`.
- Estilo de escritura del usuario: nunca usar "—" en textos.
- "HF" siempre es Higgsfield (generación de imágenes), nunca Hugging Face. El secret `HF_TOKEN` = `KEY_ID:KEY_SECRET` de Higgsfield, lo usa `wound-images.yml` (rama `claude/nifty-ritchie-137g4z`).

## Deploy
- Push a `main` → `.github/workflows/deploy.yml` → rsync por SSH de esta carpeta a `THEME_PATH`. Solo toca el tema.
- Secrets del repo: `SSH_HOST`, `SSH_PORT`, `SSH_USER`, `SSH_KEY`, `THEME_PATH`. No se pueden leer, solo usar dentro de Actions.
- Run 1 falló, run 2 (v0.1.1, 2026-10-20) pasó: el deploy funciona.

## Límites del entorno cloud de Claude
- Salida a internet solo por proxy HTTPS: no hay SSH directo a Hostinger desde la sesión.
- Todo lo que necesite el servidor se hace con un workflow de GitHub Actions que use los secrets de SSH, y se lee el log con las herramientas de GitHub.
- `.github/workflows/wp-info.yml`: inventario de solo lectura (WP-CLI, plugins, páginas, usuarios, plantillas editadas). Corre al hacer push de ese archivo a una rama `claude/**` o a mano.
- El modo Auto bloquea workflows que lean o escriban producción aunque Luis lo apruebe en el chat. Pídele cambiar a "Accept edits" para aprobar ese push.
- Cloud: el push va por la Claude GitHub App (ya instalada en HegoFx/luishenao-theme). Si da 403, revisar esa instalación.
- El proxy no deja abrir el sitio desde la sesión (si Luis agrega el dominio en Network access del entorno, usar el Chromium local). Para verlo: `.github/workflows/screenshots.yml` corre tras cada publicación o a mano con inputs `pages` y `devices` (ej. `home` y `mob`) para correr solo eso; sube capturas + log a la rama `screenshots` (`git fetch origin screenshots`).
- `.github/workflows/wp-media.yml`: backup de la base en `~/backups` (fuera de public_html; `wp db export` falla, usa `mariadb-dump`), reemplaza URLs del tema .jpg→.webp y regenera medios. Ya se corrió el 2026-10-20.
- Hostinger a veces tarda en responder SSH: los workflows reintentan `ssh-keyscan`.

## Bilingüe (Polylang 3.9, configurado 2026-10-20)
- Español por defecto en `/` (locale es_MX), inglés en `/en/` (en_US). `.github/workflows/wp-i18n.yml` + `.github/scripts/i18n-setup.php` lo configuran (idempotente, con backup).
- Páginas: Inicio (1) ↔ Home (10, portada /en/), Blog (2, /blog/) ↔ Blog (11, /en/articles/), Sobre mí (5) ↔ About (12). Polylang free no comparte slugs entre idiomas: por eso `/en/articles/`.
- El tema traduce lo que Polylang free no puede en un tema de bloques (`functions.php`, `lh_is_en()`): en inglés usa `parts/header-en.html` y `footer-en.html`, los patterns `luishenao/en-*` en vez de `luishenao/*` y prueba primero las plantillas `templates/en-*.html`.
- Al cambiar un texto del tema, cambia también su gemelo en inglés. Selector de idioma: shortcode `[lh_lang]` en la nav.
- El inglés no es traducción literal: Colombia se presenta como ventaja. CTA único: "Agenda una llamada" #agendar / "Book a call" #book (sin "20 minutos", decisión de Luis 24 nov 2026), con "Cómo funciona" como botón secundario en el hero.
- Pendiente: calendario de GHL real (`calendar` en `inc/offer.php`).

## Oferta (v7, refresh 2026-11)
- Fuente: contexto v7 y registro v3 en la carpeta local "lead-gen-custom-closets" de Luis. Nombre: "Sistema de Estimates para Custom Closets", método "Closet Ads System".
- `inc/offer.php`: `lh_offer()` es la única fuente de precio por cupos (tiers 499/699/799, `spots_taken`), mínimos, contacto, reels, línea legal y URL de condiciones. Vacío = se muestra `[CONFIRM]`. `lh_pricing()` calcula el precio vigente; lo usan patterns, `inc/seo.php` y llms.txt.
- Lenguaje: "homeowners prefiltrados", nunca prometer estimates agendados ni ventas. Los 60 días cuentan desde que los anuncios salen al aire. Mínimo 3 meses, después mes a mes con aviso de 30 días.
- Landing: una sola acción (agendar). WhatsApp, correo e Instagram solo en la página de gracias (`[lh_contacto]`).
- Páginas de condiciones: `condiciones-garantias` ↔ `guarantee-terms` (texto legal pendiente de revisión de abogado [CONFIRM]).
- Dominio: closetleadgen.com (comprado en Hostinger el 25 nov 2026).

## Tracking (`docs/tracking.md`)
- Conversiones de Google Ads y Meta salen de GHL (gclid / CAPI), no del sitio. GA4 y etiqueta base de Ads con Site Kit; Meta Pixel por código (falta el ID).
- `assets/js/track.js`: guarda gclid/gbraid/wbraid/fbclid/UTM en la cookie `lh_attr` (90 días, último clic) y los agrega a iframes y enlaces de GHL (incluye `data-src` de LiteSpeed) y a inputs ocultos. Probado en Chromium local con páginas de prueba.
- Las políticas de privacidad ya mencionan Google y esa cookie.

## SEO y GEO (tema, sin plugin)
- `inc/seo.php`: `lh_seo()` es la única fuente de datos del negocio por idioma (títulos, descripciones, precio, oferta). Alimenta títulos, meta description, canonical, Open Graph/Twitter, JSON-LD y `/llms.txt`. Si cambia el precio o la oferta, se cambia ahí.
- Meta description: el extracto de la página manda; si no tiene, usa el texto de `lh_seo()`.
- FAQPage del JSON-LD se arma con los bloques Detalles de la página (coincide con lo visible).
- `.github/workflows/seo-check.yml` revisa las páginas públicas tras cada deploy (necesita User-Agent de navegador: Hostinger da 403 a clientes desconocidos).
- El staging tenía un `llms.txt` físico de otra plantilla ("Glamora"); se movió a `~/backups` con `wp-cleanup.yml`. Revisar lo mismo en producción.
- Checklist de lanzamiento en luishenaoai.online: `blog_public`=1, verificar que el `robots.txt` no bloquee a Googlebot (el del staging lo pone Hostinger), sitemap `/wp-sitemap.xml`, Search Console con los dos idiomas, que la protección anti-bots de Hostinger no bloquee GPTBot/ClaudeBot/PerplexityBot, y que no haya `llms.txt` físico.

## Contenido en código
- `content/pages/<es|en>/*.txt` y `content/posts/<es|en>/*.txt`: front matter + sintaxis simple (## títulos, - listas, | tablas, ?? pregunta FAQ, !cta). `build_content.py` los pasa a bloques (rechaza "—").
- `content-sync.php` (vía `wp-content.yml`, corre tras cada deploy) publica eso más Inicio/Home armados con los patterns de la landing (desde el 24 nov 2026 la landing ES la home; `clientes-para-negocios-de-closets` ↔ `custom-closet-leads` redirigen 301 a `/` y `/en/` desde `functions.php`). Guarda `_lh_sync_hash`: si alguien editó la página en WordPress, la omite.
- Orden de workflows: deploy → contenido → capturas y revisión SEO.
- Los artículos ES y EN no son traducciones entre sí (keywords distintas). Investigación y criterio de quick wins: `docs/seo-geo.md`.

## Imágenes
- Tema: solo WebP en `assets/img`, cada una al ancho en que se muestra (hero/panorámica 1920, retrato 1200, tarjetas del rod 900).
- Videos cortos del tema en `assets/video` (MP4 H.264 sin audio, 270x480, 4 s, <120 KB) con póster WebP del mismo nombre en `assets/img`. Fuente: biblioteca de b-roll de Luis (solo lectura).
- Uploads: `functions.php` convierte JPG/PNG a WebP calidad 80 y genera solo thumbnail, 768 y 1536; originales >1920 se reducen a 1920.
- El contenido del Home vive en la página "Inicio" de la base: cambiar un pattern no cambia esa página.

## Servidor (confirmado con wp-info, 2026-10-20)
- Hostinger, PHP 8.2.34, MariaDB 11.8, WP-CLI 2.12.0 en `wp` (el workflow usa `--path` al WP root).
- WP root: `~/domains/navajowhite-whale-731377.hostingersite.com/public_html`.
- WordPress 7.1.3, permalinks `/%postname%/`, portada estática: página 1 "Inicio" (`inicio-lh`), entradas en página 2 "Blog".
- Páginas: Inicio (1), Blog (2), Sobre mí (5). 1 entrada, 2 medios.
- Temas: `luishenao` 0.1.1 activo, `twentytwentyfive` inactivo. No hay plantillas editadas en el Editor del sitio.
- Plugins: `litespeed-cache` inactivo; must-use de Hostinger: `hostinger-preview-domain`, `hostinger-auto-updates`.
- Usuarios: solo el admin (ID 1).
- OJO: la llave SSH de deploy es de cuenta, no de sitio. Alcanza también `henaoconversion.com` y `luishenaoai.online` (producción). Cualquier workflow nuevo debe apuntar explícitamente al WP root del staging.

- Hostinger Connector (conector de claude.ai, activo desde 2026-11-25): lista sitios y dominios, DNS, SSL, redirecciones y archivos. Cuenta de este sitio: usuario `u281733138`. No toca la base de WordPress: eso sigue por workflows.
- Con `blog_public`=0 WordPress no genera `/wp-sitemap.xml` (404 esperado); aparece al activar la indexación.

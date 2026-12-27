# Contexto para Claude

Lee esto antes de investigar. Actualízalo cuando confirmes algo nuevo del servidor.

## Proyecto
- Tema de bloques WordPress para luishenaoai.online: Meta Ads para negocios de custom closets en USA.
- Dominio final desde el 25 nov 2026: https://closetleadgen.com (sigue en el sitio WP que antes era el staging, carpeta `navajowhite-whale-731377.hostingersite.com`, `blog_public`=0 hasta el lanzamiento). El dominio temporal y luishenaoai.online redirigen 301 al nuevo (`functions.php` + redirección de Hostinger). El dominio se conectó con el conector de Hostinger (dominio parqueado + SSL); `.github/workflows/wp-domain.yml` cambia las URLs de la base con backup y no corre si el dominio nuevo no sirve HTTPS.
- Diseño y efectos en el tema; el contenido vive en páginas de WordPress armadas con los patterns de `/patterns`.
- Estilo de escritura del usuario: nunca usar "—" en textos.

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
- El inglés no es traducción literal: Colombia se presenta como ventaja. CTA único: "Agenda una llamada corta" #agendar / "Book a short call" #book (sin duración en números), sin botón secundario.
- Formulario del cierre (27 dic 2026): propio de WordPress (`inc/form.php`, `assets/js/form.js`), sin calendario porque Luis no tiene acceso a GHL. Campos: nombre, negocio, correo, teléfono, ciudad. Guarda cada envío en el menú "Leads" (tipo privado `lh_lead`) y avisa por `wp_mail` al correo de administrador (Ajustes > Generales), sin mostrarlo en la página. Antispam: campo trampa, tiempo mínimo, límite por IP. Gracias en `/gracias/` y `/en/thank-you/`. CTA actual: "Solicita una llamada corta" / "Request a short call" (los anchors `#agendar`/`#book` se mantienen). Para volver a GHL: llenar `form` o `calendar` en `inc/offer.php` y el cierre usa el iframe.

## Oferta (v9, copy v2 aprobado por Luis 2026-12-18)
- Fuente: copy-landing_ES_v2 / EN_v2 (30 nov 2026) en la carpeta local "lead-gen-custom-closets/04-landing" de Luis, con el precio corregido: USD 699 al mes (registro de decisiones v16, 11 dic 2026), no 499. Mecanismo: "Estimates Flow" (nunca "Closet Ads System" ni "Closet Ads Lab"). Nombre de la oferta: "Sistema de Estimates para Custom Closets".
- `inc/offer.php`: `lh_offer()` es la única fuente de precio (un solo precio de fundador USD 699, sin escalera; `regular_price` USD 999 solo como contraste visible junto al precio, decisión del 21 dic 2026), cierre sin fecha: tarifa de fundador solo para los primeros `spots_total` (5) negocios (ya no se muestra contador "Quedan X"), pauta USD 1,200, 17 homeowners en 60 días, 21 días, 20 millas, mínimo 3 meses (renueva por 3 más, sin mes a mes), 4 anuncios al mes. `lh_f()` reemplaza `{price}`, `{budget}`, `{guar_home}`, etc. en los textos de los patterns, `inc/seo.php` y llms.txt. Datos vacíos de contacto, videos, calendario o notas se OCULTAN; el formulario vacío muestra un aviso `[CONFIRM]`.
- Un solo CTA: formulario "Solicita una llamada corta" / "Request a short call" en `#agendar` / `#book` (`cta-final`); todos los botones y la FAQ llevan ahí. `form` y `calendar` en offer.php son URLs de GHL; si solo hay `form`, el paso al calendario lo encadena GHL (redirección o mensaje del formulario) [CONFIRM cómo]. Sin WhatsApp en ninguna página.
- Garantías v9 (anuncios en vivo en 21 días o primer mes de vuelta; 17 homeowners prefiltrados en 60 días con pauta USD 1,200 o tercer mes de servicio gratis; cuenta, anuncios y contactos del cliente). Las condiciones en lenguaje simple viven en `condiciones-garantias` ↔ `guarantee-terms`; sin revisión de abogado (decisión de Luis).
- SMS y herramientas de agenda/seguimiento los paga el cliente directo a GHL. Lenguaje: "homeowners prefiltrados", nunca prometer estimates agendados ni ventas.
- Pendientes [CONFIRM] de Luis: cómo factura GHL esas herramientas, qué permite exportar la plataforma, aviso de seguimiento automático, tiempo real del registro de SMS (`sms_note`), que "Estimates Flow" no lo use otra empresa, enlaces de los 5 videos y `proof_intro`, correo de contacto, URL del formulario y del calendario, texto de consentimiento, Instagram.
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

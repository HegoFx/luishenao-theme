<?php
/**
 * Title: Home · Lo que recibes y bonos
 * Slug: luishenao/home-piloto
 * Categories: lh-home, lh-secciones
 * Description: Los 8 entregables del copy v2, los bonos y lo que no incluye. El precio vive en landing-precio.
 */
$lh_items = array(
	'Sabes antes de manejar hasta allá: si está en tu zona, qué presupuesto tiene y qué producto quiere.',
	'Te llega un aviso en el momento en que un homeowner agenda.',
	'Cada homeowner recibe seguimiento rápido hasta que el estimate queda en tu calendario.',
	'Cada propuesta que mandas tiene recordatorios, para que ninguna se olvide.',
	'Tu agenda queda conectada a tu Google Calendar, con recordatorios automáticos para el homeowner.',
	'Cada homeowner aparece en un tablero simple por etapa, así siempre ves en qué va cada uno.',
	'Reviso los números cada 7 a 10 días y te mando un reporte mensual en palabras claras.',
	'{ads} anuncios nuevos cada mes, con ángulos frescos. Lo que no funciona se apaga.',
);
$lh_icons = array( 'mini-check', 'mini-mail', 'mini-cal', 'mini-quote', 'mini-cal', 'mini-board', 'mini-report', 'mini-ads' );
?>
<!-- wp:group {"tagName":"section","align":"full","anchor":"oferta","className":"lh-sec lh-pilot"} -->
<section id="oferta" class="wp-block-group alignfull lh-sec lh-pilot"><!-- wp:group {"className":"lh-wrap"} -->
<div class="wp-block-group lh-wrap"><!-- wp:group {"className":"lh-split-head"} -->
<div class="wp-block-group lh-split-head"><!-- wp:group -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"is-style-label lh-r"} -->
<p class="is-style-label lh-r">Lo que recibes</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"className":"lh-title lh-r-mask"} -->
<h2 class="wp-block-heading lh-title lh-r-mask">Lo que <em>recibes.</em></h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:image {"sizeSlug":"full","className":"lh-ph lh-r-img lh-head-photo"} -->
<figure class="wp-block-image size-full lh-ph lh-r-img lh-head-photo"><img src="<?php echo lh_img( 'closet-rod.webp' ); ?>" alt="Barra de closet a la medida con ganchos"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"lh-gains-grid lh-get"} -->
<div class="wp-block-group lh-gains-grid lh-get"><?php foreach ( $lh_items as $i => $g ) : ?><!-- wp:group {"className":"lh-card lh-gain lh-r-card"} -->
<div class="wp-block-group lh-card lh-gain lh-r-card"><!-- wp:html -->
<?php echo lh_ui( $lh_icons[ $i ] ?? '' ); ?>
<!-- /wp:html -->

<!-- wp:paragraph {"className":"is-style-label"} -->
<p class="is-style-label"><?php printf( '%02d', $i + 1 ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php echo esc_html( lh_f( $g ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><?php endforeach; ?></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"lh-intro lh-r lh-close"} -->
<p class="lh-intro lh-r lh-close">Cuando ese aviso te llegue al celular en plena obra, ¿qué es lo primero que harías con él?</p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"lh-pilot-grid"} -->
<div class="wp-block-group lh-pilot-grid"><!-- wp:group {"className":"lh-card lh-r-card lh-bonus"} -->
<div class="wp-block-group lh-card lh-r-card lh-bonus"><!-- wp:paragraph {"className":"is-style-label"} -->
<p class="is-style-label">También incluido</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Bonos incluidos en tu tarifa</h3>
<!-- /wp:heading -->

<!-- wp:list {"className":"lh-checks"} -->
<ul class="wp-block-list lh-checks"><!-- wp:list-item -->
<li>Una página web de una sola página para tu negocio.</li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><?php echo lh_f( 'Ajuste de tu perfil de Google Maps (solo los primeros {spots_total} negocios).' ); ?></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li>Tu tablero de clientes (CRM) incluido el primer año.</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"lh-card lh-r-card"} -->
<div class="wp-block-group lh-card lh-r-card"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">No incluye</h3>
<!-- /wp:heading -->

<!-- wp:list {"className":"lh-checks is-no"} -->
<ul class="wp-block-list lh-checks is-no"><!-- wp:list-item -->
<li>SEO ni blog</li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li>Google Ads</li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li>Contenido orgánico en redes</li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li>Dominio y hosting: los pagas tú</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

<?php
/**
 * Title: Home · Causa raíz y mecanismo
 * Slug: luishenao/home-como
 * Categories: lh-home, lh-secciones
 * Description: Por qué sigue pasando, qué cambia y el mecanismo Estimates Flow (copy v2).
 */
$lh_steps = array(
	array( '01', 'Tu presupuesto llega a tu zona', 'Los anuncios se muestran a homeowners de tu zona, y un formulario corto pregunta producto y presupuesto antes de que lleguen a ti.' ),
	array( '02', 'Anuncios nuevos cada mes', '{ads} anuncios nuevos al mes (2 imágenes, 1 carrusel, 1 video), con ángulos frescos. Lo que no funciona se apaga.' ),
	array( '03', 'Cada dólar medido hasta el estimate', 'Reviso los números cada 7 a 10 días y te mando un reporte mensual en palabras claras.' ),
);
?>
<!-- wp:group {"tagName":"section","align":"full","anchor":"como","className":"lh-sec lh-how"} -->
<section id="como" class="wp-block-group alignfull lh-sec lh-how"><!-- wp:group {"className":"lh-wrap"} -->
<div class="wp-block-group lh-wrap"><!-- wp:group {"className":"lh-how-intro"} -->
<div class="wp-block-group lh-how-intro"><!-- wp:paragraph {"className":"is-style-label lh-r"} -->
<p class="is-style-label lh-r"><?php echo lh_f( '{mechanism}' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"className":"lh-title lh-r-mask"} -->
<h2 class="wp-block-heading lh-title lh-r-mask">Por qué sigue <em>pasando.</em></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"lh-r"} -->
<p class="lh-r">Los anuncios genéricos le hablan a todo el mundo. No filtran. Entonces pagas por curiosos y te llegan homeowners que nunca iban a agendar.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"lh-r"} -->
<p class="lh-r">Lo que cambia es quién llega a ti. Homeowners que viven en tu zona, te dicen qué producto quieren y su presupuesto, y están listos para hablar de un estimate.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"lh-r"} -->
<p class="lh-r"><?php echo lh_f( 'Yo le llamo {mechanism}: mido cada dólar hasta que el estimate queda agendado y pruebo ángulos nuevos cada mes.' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"lh-r lh-close"} -->
<p class="lh-r lh-close">Eso es lo que casi nadie hace, ¿cierto?</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"lh-how-grid"} -->
<div class="wp-block-group lh-how-grid"><!-- wp:group {"className":"lh-how-stage"} -->
<div class="wp-block-group lh-how-stage"><!-- wp:html -->
<?php echo lh_ui( 'stage' ); ?>
<!-- /wp:html --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"lh-stack"} -->
<div class="wp-block-group lh-stack"><?php foreach ( $lh_steps as $lh_i => $s ) : ?><!-- wp:group {"className":"lh-step"} -->
<div class="wp-block-group lh-step"><!-- wp:group {"className":"lh-step-row"} -->
<div class="wp-block-group lh-step-row"><!-- wp:paragraph {"className":"is-style-label"} -->
<p class="is-style-label">Paso</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"lh-n"} -->
<p class="lh-n"><?php echo esc_html( $s[0] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group -->
<div class="wp-block-group"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php echo esc_html( $s[1] ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo esc_html( lh_f( $s[2] ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:html -->
<div class="lh-ui lh-step-scene" aria-hidden="true"><div class="lh-ui-win"><?php echo lh_ui( 'scene-' . ( $lh_i + 1 ) ); ?></div></div>
<!-- /wp:html --></div>
<!-- /wp:group --><?php endforeach; ?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

<?php
/**
 * Title: Home · Causa raíz y mecanismo
 * Slug: luishenao/home-como
 * Categories: lh-home, lh-secciones
 * Description: Por qué sigue pasando, qué cambia y el mecanismo Estimates Flow (copy v2).
 */
$lh_steps = array(
	array( '01', 'Tu presupuesto llega a tu zona', 'Los anuncios les salen solo a personas de tu zona, y un formulario corto les pregunta qué quieren y cuánto piensan gastar antes de llegar a ti.' ),
	array( '02', 'Anuncios nuevos cada mes', '{ads} anuncios nuevos al mes (2 imágenes, 1 carrusel, 1 video), con ángulos frescos. Lo que no funciona se apaga.' ),
	array( '03', 'Sabes a dónde va cada dólar', 'Reviso los números cada 7 a 10 días y te mando un reporte mensual en palabras claras.' ),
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
<p class="lh-r">Los anuncios genéricos le hablan a todo el mundo, y terminas pagando por curiosos que nunca iban a agendar.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"lh-r"} -->
<p class="lh-r">Lo que cambia es quién llega a ti: gente que vive en tu zona, te cuenta qué quiere y cuánto tiene, y está lista para hablar de un estimate.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"lh-r"} -->
<p class="lh-r"><?php echo lh_f( 'Yo le llamo {mechanism}: cuido cada dólar hasta que la visita queda agendada y pruebo anuncios nuevos cada mes.' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"lh-r lh-close"} -->
<p class="lh-r lh-close">Eso es lo que casi nadie hace, ¿cierto?</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"lh-how-grid"} -->
<div class="wp-block-group lh-how-grid"><!-- wp:group {"className":"lh-how-stage"} -->
<div class="wp-block-group lh-how-stage"><!-- wp:html -->
<figure class="lh-how-photo lh-r-img" data-scene="1"><img class="lh-how-img is-on" src="<?php echo lh_img( 'paso-zona.webp' ); ?>" alt="Celular en un showroom de closets mostrando un mapa de la zona" loading="lazy" decoding="async" width="1200" height="675"><img class="lh-how-img" src="<?php echo lh_img( 'paso-anuncios.webp' ); ?>" alt="Aro de luz y celular grabando un cajón de closet" loading="lazy" decoding="async" width="1200" height="675"><img class="lh-how-img" src="<?php echo lh_img( 'paso-numeros.webp' ); ?>" alt="Escritorio con calculadora y libreta de números" loading="lazy" decoding="async" width="1200" height="675"></figure>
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
</div>
<!-- /wp:group --><?php endforeach; ?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

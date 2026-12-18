<?php
/**
 * Title: Landing · Precio y cupos
 * Slug: luishenao/landing-precio
 * Categories: lh-home, lh-secciones
 * Description: Una sola tarifa de fundador y cupos reales (inc/offer.php, spots_taken). Nunca contador falso ni escalera.
 */
$lh_o = lh_offer();
$lh_p = lh_pricing();
?>
<!-- wp:group {"tagName":"section","align":"full","anchor":"precio","className":"lh-sec lh-pilot lh-pricing"} -->
<section id="precio" class="wp-block-group alignfull lh-sec lh-pilot lh-pricing"><!-- wp:group {"className":"lh-wrap"} -->
<div class="wp-block-group lh-wrap"><!-- wp:paragraph {"className":"is-style-label lh-r"} -->
<p class="is-style-label lh-r">Tu inversión</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"className":"lh-title lh-r-mask"} -->
<h2 class="wp-block-heading lh-title lh-r-mask">Tu <em>inversión.</em></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"lh-intro lh-r"} -->
<p class="lh-intro lh-r">Un flujo constante de homeowners prefiltrados en tu zona, seguimiento automático, tu agenda y tu tablero, anuncios nuevos cada mes y las garantías de arriba.</p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"lh-pilot-grid"} -->
<div class="wp-block-group lh-pilot-grid"><!-- wp:group {"className":"lh-card lh-price lh-r-card"} -->
<div class="wp-block-group lh-card lh-price lh-r-card"><!-- wp:paragraph {"className":"is-style-label"} -->
<p class="is-style-label">Tarifa de fundador · por mes</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"lh-amt"} -->
<p class="lh-amt"><?php echo esc_html( lh_usd( $lh_p['tier']['price'] ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php echo lh_f( 'Tarifa de fundador para los primeros {spots_total} negocios.' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:html -->
<div class="lh-spots"><p><strong><?php echo esc_html( lh_f( 'Quedan {spots_left} de {spots_total} cupos de fundador' ) ); ?></strong></p><div class="lh-spots-bar" aria-hidden="true"><?php for ( $i = 0; $i < $lh_p['size']; $i++ ) : ?><span<?php echo $i < $lh_p['size'] - $lh_p['left'] ? ' class="is-taken"' : ''; ?>></span><?php endfor; ?></div></div>
<!-- /wp:html -->

<!-- wp:paragraph {"className":"lh-tip"} -->
<p class="lh-tip">Tu tarifa se mantiene igual mientras estés activo.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"className":"lh-full"} -->
<div class="wp-block-buttons lh-full"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#agendar">Agenda una llamada corta →</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"lh-card lh-r-card"} -->
<div class="wp-block-group lh-card lh-r-card"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">El acuerdo, en claro</h3>
<!-- /wp:heading -->

<!-- wp:list {"className":"lh-dash"} -->
<ul class="wp-block-list lh-dash"><!-- wp:list-item -->
<li><?php echo lh_f( 'Acuerdo: {months} meses para arrancar. El mes 1 lo construyo y lo lanzo. Los meses 2 y 3 lo validamos. Después se renueva por {months} meses más. No hay mes a mes.' ); ?></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><?php echo lh_f( 'Pauta: {budget} al mes. Va directo a Meta desde tu propia cuenta de anuncios, nunca pasa por mí.' ); ?></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li>Mensajes: las herramientas de automatización que agendan tus citas y le dan seguimiento a tus propuestas tienen costos de uso, como los mensajes de texto. Esos los pagas tú directo a la plataforma.</li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><?php echo lh_f( 'Exclusividad: trabajo con un solo negocio de closets por zona. Mientras tu suscripción esté activa, no trabajo con otro negocio de closets dentro de {zone} millas del tuyo. Si dos zonas se cruzan, se queda con ella quien arrancó primero. Si cancelas, la zona se libera. El siguiente entra a lista de espera.' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:paragraph {"className":"lh-tip"} -->
<p class="lh-tip">¿Es mucho? ¿Comparado con qué? Piensa en lo que significa un proyecto terminado más para tu negocio.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

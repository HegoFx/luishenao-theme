<?php
/**
 * Title: Landing · Las 3 garantías
 * Slug: luishenao/landing-garantias
 * Categories: lh-home, lh-secciones
 * Description: Las 3 garantías del copy v2 con sus remedios y la frase legal. Plazos y cifras salen de inc/offer.php.
 */
$lh_o = lh_offer();
$lh_g = array(
	array( 'Anuncios en vivo en {impl_days} días, o te devuelvo tu primer mes', 'Si tus anuncios no están en vivo en {impl_days} días, te devuelvo tu primer mes ({price}) y quedas libre del mínimo de {months} meses. Los {impl_days} días empiezan a contar cuando me entregas tus accesos y la información que necesito, incluidos los datos de tu negocio para registrar tus mensajes de texto. Solo devuelvo lo que me pagaste a mí. Si tu lanzamiento está por salir y necesito unos días más, te lo pido y tú decides.' ),
	array( '{guar_home} homeowners prefiltrados en {guar_days} días', 'Tus {guar_days} días empiezan a contar desde el día en que tus anuncios salen al aire, con la pauta de {budget} al mes activa. Si en ese tiempo te llegan menos de {guar_home} homeowners prefiltrados, tu tercer mes de servicio es gratis. La pauta no está incluida en ese mes; esa parte la pones tú. Cuenta los homeowners que te llegan a ti, no cómo optimiza Meta.' ),
	array( 'Tu cuenta, tus anuncios, tus contactos', 'Tu cuenta de anuncios y tus creativos son tuyos. Tus contactos se pueden exportar. El primer año tu CRM va incluido y puedes seguir usándolo aunque canceles. Te llevas tus contactos, tus anuncios, tus creativos y la plantilla de automatizaciones. Pasado el año, la plataforma la pagas tú o lo arreglas conmigo.' ),
);
?>
<!-- wp:group {"tagName":"section","align":"full","anchor":"garantias","className":"lh-sec lh-dark lh-guarantees"} -->
<section id="garantias" class="wp-block-group alignfull lh-sec lh-dark lh-guarantees"><!-- wp:group {"className":"lh-wrap"} -->
<div class="wp-block-group lh-wrap"><!-- wp:paragraph {"className":"is-style-label lh-r"} -->
<p class="is-style-label lh-r">Garantías</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"className":"lh-title lh-r-mask"} -->
<h2 class="wp-block-heading lh-title lh-r-mask">Prefiero cargar yo con el riesgo <em>que pedirte que lo cargues tú.</em></h2>
<!-- /wp:heading -->

<!-- wp:html -->
<?php echo lh_ui( 'timeline' ); ?>
<!-- /wp:html -->

<!-- wp:group {"className":"lh-three"} -->
<div class="wp-block-group lh-three"><?php foreach ( $lh_g as $i => $g ) : ?><!-- wp:group {"className":"lh-card lh-guarantee lh-r-card"} -->
<div class="wp-block-group lh-card lh-guarantee lh-r-card"><!-- wp:paragraph {"className":"lh-n"} -->
<p class="lh-n"><?php echo (int) $i + 1; ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php echo esc_html( lh_f( $g[0] ) ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo esc_html( lh_f( $g[1] ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><?php endforeach; ?></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"lh-intro lh-r lh-close"} -->
<p class="lh-intro lh-r lh-close">¿Justo, no?</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"lh-fine lh-r"} -->
<p class="lh-fine lh-r"><?php echo esc_html( $lh_o['legal']['es'] ); ?> <a href="<?php echo esc_url( $lh_o['terms_url']['es'] ); ?>">Ver las condiciones completas →</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

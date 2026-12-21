<?php
/**
 * Title: Landing · Prueba breve
 * Slug: luishenao/landing-prueba
 * Categories: lh-secciones
 * Description: Línea de base y, si hay enlaces en inc/offer.php, los videos de análisis de anuncios. Sin testimonios inventados.
 */
$lh_o = lh_offer();
$lh_vids = array_values( array_filter( $lh_o['videos'] ) );
$lh_intro = $lh_o['proof_intro']['es'];
?>
<!-- wp:group {"tagName":"section","align":"full","anchor":"prueba","className":"lh-sec lh-dark lh-proof"} -->
<section id="prueba" class="wp-block-group alignfull lh-sec lh-dark lh-proof"><!-- wp:group {"className":"lh-wrap"} -->
<div class="wp-block-group lh-wrap"><!-- wp:heading {"className":"lh-title lh-r-mask"} -->
<h2 class="wp-block-heading lh-title lh-r-mask">Desde Colombia. <em>Enfocado en negocios de custom closets en EE. UU.</em></h2>
<!-- /wp:heading -->

<!-- wp:html -->
<?php if ( $lh_vids && $lh_intro ) : ?><p class="lh-intro lh-r"><?php echo esc_html( $lh_intro ); ?></p><?php endif; ?>
<!-- /wp:html -->

<!-- wp:html -->
<?php if ( $lh_vids ) : ?><div class="lh-car" role="region" aria-label="Análisis de anuncio"><div class="lh-car-track"><?php foreach ( $lh_vids as $i => $url ) : ?><figure class="lh-car-slide"><iframe src="<?php echo esc_url( trailingslashit( strtok( $url, '?' ) ) . 'embed' ); ?>" title="Análisis de anuncio <?php echo (int) $i + 1; ?>" loading="lazy" scrolling="no" allowfullscreen></iframe><button type="button" class="lh-car-pick" tabindex="-1" aria-label="Ver video <?php echo (int) $i + 1; ?>"></button></figure><?php endforeach; ?></div><div class="lh-car-nav"><button type="button" class="lh-car-arrow" data-dir="-1" aria-label="Video anterior">&#8592;</button><div class="lh-car-dots"><?php foreach ( $lh_vids as $i => $url ) : ?><button type="button" aria-label="Ir al video <?php echo (int) $i + 1; ?>"></button><?php endforeach; ?></div><button type="button" class="lh-car-arrow" data-dir="1" aria-label="Video siguiente">&#8594;</button></div></div><?php endif; ?>
<!-- /wp:html --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

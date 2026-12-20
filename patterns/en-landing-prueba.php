<?php
/**
 * Title: Landing EN · Prueba breve
 * Slug: luishenao/en-landing-prueba
 * Categories: lh-secciones
 * Description: Línea de base y, si hay enlaces en inc/offer.php, los videos de análisis de anuncios. Sin testimonios inventados.
 */
$lh_o = lh_offer();
$lh_vids = array_values( array_filter( $lh_o['videos'] ) );
$lh_intro = $lh_o['proof_intro']['en'];
?>
<!-- wp:group {"tagName":"section","align":"full","anchor":"proof","className":"lh-sec lh-dark lh-proof"} -->
<section id="proof" class="wp-block-group alignfull lh-sec lh-dark lh-proof"><!-- wp:group {"className":"lh-wrap"} -->
<div class="wp-block-group lh-wrap"><!-- wp:heading {"className":"lh-title lh-r-mask"} -->
<h2 class="wp-block-heading lh-title lh-r-mask">Based in Colombia. <em>Focused on US custom closet businesses.</em></h2>
<!-- /wp:heading -->

<!-- wp:html -->
<?php if ( $lh_vids && $lh_intro ) : ?><p class="lh-intro lh-r"><?php echo esc_html( $lh_intro ); ?></p><?php endif; ?>
<!-- /wp:html -->

<!-- wp:html -->
<?php if ( $lh_vids ) : ?><div class="lh-car" role="region" aria-label="Ad breakdown"><div class="lh-car-track"><?php foreach ( $lh_vids as $i => $url ) : ?><figure class="lh-car-slide"><iframe src="<?php echo esc_url( trailingslashit( strtok( $url, '?' ) ) . 'embed' ); ?>" title="Ad breakdown <?php echo (int) $i + 1; ?>" loading="lazy" scrolling="no" allowfullscreen></iframe><button type="button" class="lh-car-pick" tabindex="-1" aria-label="Show video <?php echo (int) $i + 1; ?>"></button></figure><?php endforeach; ?></div><div class="lh-car-nav"><button type="button" class="lh-car-arrow" data-dir="-1" aria-label="Previous video">&#8592;</button><div class="lh-car-dots"><?php foreach ( $lh_vids as $i => $url ) : ?><button type="button" aria-label="Go to video <?php echo (int) $i + 1; ?>"></button><?php endforeach; ?></div><button type="button" class="lh-car-arrow" data-dir="1" aria-label="Next video">&#8594;</button></div></div><?php endif; ?>
<!-- /wp:html --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

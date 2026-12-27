<?php
/**
 * Title: Home EN · Causa raíz y mecanismo
 * Slug: luishenao/en-home-como
 * Categories: lh-home, lh-secciones
 * Description: Por qué sigue pasando, qué cambia y el mecanismo Estimates Flow (copy v2).
 */
$lh_steps = array(
	array( '01', 'Your budget reaches your zone', 'Ads show to homeowners in your zone, and a short form asks for product and budget before they reach you.' ),
	array( '02', 'New ads every month', '{ads} new ads a month (2 images, 1 carousel, 1 video), with fresh angles. What doesn\'t work gets turned off.' ),
	array( '03', 'Every dollar tracked to the estimate', 'I check the numbers every 7 to 10 days and send you a monthly report in plain language.' ),
);
?>
<!-- wp:group {"tagName":"section","align":"full","anchor":"how","className":"lh-sec lh-how"} -->
<section id="how" class="wp-block-group alignfull lh-sec lh-how"><!-- wp:group {"className":"lh-wrap"} -->
<div class="wp-block-group lh-wrap"><!-- wp:group {"className":"lh-how-intro"} -->
<div class="wp-block-group lh-how-intro"><!-- wp:paragraph {"className":"is-style-label lh-r"} -->
<p class="is-style-label lh-r"><?php echo lh_f( '{mechanism}' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"className":"lh-title lh-r-mask"} -->
<h2 class="wp-block-heading lh-title lh-r-mask">Why it keeps <em>happening.</em></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"lh-r"} -->
<p class="lh-r">Generic ads talk to everybody. They don't filter. So you pay for curiosity and get homeowners who were never going to book.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"lh-r"} -->
<p class="lh-r">What changes is who reaches you. Homeowners who live in your zone, tell you the product they want and their budget, and are ready to talk about an estimate.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"lh-r"} -->
<p class="lh-r"><?php echo lh_f( 'I call it the {mechanism}: I measure every dollar until the estimate is booked, and I test new angles every month.' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"lh-r lh-close"} -->
<p class="lh-r lh-close">That's the part most people skip, right?</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"lh-how-grid"} -->
<div class="wp-block-group lh-how-grid"><!-- wp:group {"className":"lh-how-stage"} -->
<div class="wp-block-group lh-how-stage"><!-- wp:html -->
<?php echo lh_ui( 'stage', 'en' ); ?>
<!-- /wp:html --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"lh-stack"} -->
<div class="wp-block-group lh-stack"><?php foreach ( $lh_steps as $lh_i => $s ) : ?><!-- wp:group {"className":"lh-step"} -->
<div class="wp-block-group lh-step"><!-- wp:group {"className":"lh-step-row"} -->
<div class="wp-block-group lh-step-row"><!-- wp:paragraph {"className":"is-style-label"} -->
<p class="is-style-label">Step</p>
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
<div class="lh-ui lh-step-scene" aria-hidden="true"><div class="lh-ui-win"><?php echo lh_ui( 'scene-' . ( $lh_i + 1 ), 'en' ); ?></div></div>
<!-- /wp:html --></div>
<!-- /wp:group --><?php endforeach; ?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

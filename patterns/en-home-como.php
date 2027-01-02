<?php
/**
 * Title: Home EN · Causa raíz y mecanismo
 * Slug: luishenao/en-home-como
 * Categories: lh-home, lh-secciones
 * Description: Por qué sigue pasando, qué cambia y el mecanismo Estimates Flow (copy v2).
 */
$lh_steps = array(
	array( '01', 'Your budget reaches your zone', 'Ads only show to people in your area, and a short form asks what they want and what they plan to spend before they reach you.' ),
	array( '02', 'New ads every month', '{ads} new ads a month (2 images, 1 carousel, 1 video), with fresh angles. What doesn\'t work gets turned off.' ),
	array( '03', 'You know where every dollar goes', 'I check the numbers every 7 to 10 days and send you a monthly report in plain language.' ),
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
<p class="lh-r">Generic ads talk to everybody, so you end up paying for browsers who were never going to book.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"lh-r"} -->
<p class="lh-r">What changes is who reaches you: people who live in your area, tell you what they want and what they can spend, and are ready to talk about an estimate.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"lh-r"} -->
<p class="lh-r"><?php echo lh_f( 'I call it the {mechanism}: I watch every dollar until the visit is booked, and I test new ads every month.' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"lh-r lh-close"} -->
<p class="lh-r lh-close">That's the part most people skip, right?</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"lh-how-grid"} -->
<div class="wp-block-group lh-how-grid"><!-- wp:group {"className":"lh-how-stage"} -->
<div class="wp-block-group lh-how-stage"><!-- wp:html -->
<figure class="lh-how-photo lh-r-img" data-scene="1"><img class="lh-how-img is-on" src="<?php echo lh_img( 'paso-zona.webp' ); ?>" alt="Phone in a closet showroom showing a local area map" loading="lazy" decoding="async" width="1200" height="675"><img class="lh-how-img" src="<?php echo lh_img( 'paso-anuncios.webp' ); ?>" alt="Ring light and phone filming a closet drawer" loading="lazy" decoding="async" width="1200" height="675"><img class="lh-how-img" src="<?php echo lh_img( 'paso-numeros.webp' ); ?>" alt="Desk with calculator and notebook of numbers" loading="lazy" decoding="async" width="1200" height="675"></figure>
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
</div>
<!-- /wp:group --><?php endforeach; ?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

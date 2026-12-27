<?php
/**
 * Title: Landing EN · Las 3 garantías
 * Slug: luishenao/en-landing-garantias
 * Categories: lh-home, lh-secciones
 * Description: Las 3 garantías del copy v2 con sus remedios y la frase legal. Plazos y cifras salen de inc/offer.php.
 */
$lh_o = lh_offer();
$lh_g = array(
	array( 'Ads live in {impl_days} days, or your first month back', 'If your ads aren\'t live in {impl_days} days, I refund your first month ({price}) and you\'re free of the {months}-month minimum. The {impl_days} days start counting when you hand me your access and the information I need, including your business details so your text messages can be registered. I refund only what you paid me. If your launch is about to go out and I need a few more days, I\'ll ask you, and you decide.' ),
	array( '{guar_home} pre-qualified homeowners in {guar_days} days', 'Your {guar_days} days start counting from the day your ads go live, with the {budget} monthly ad budget active. If fewer than {guar_home} pre-qualified homeowners reach you in that time, your third month of service is free. The ad budget is not included in that month; that part is yours. This counts homeowners delivered to you, not how Meta optimizes.' ),
	array( 'Your account, your ads, your contacts', 'Your ad account and your creatives are yours. Your contacts can be exported. The first year your CRM is included and you can keep using it even if you cancel. You take your contacts, your ads, your creatives and the automation template. After year one, you pay for the platform or arrange it with me.' ),
);
?>
<!-- wp:group {"tagName":"section","align":"full","anchor":"guarantees","className":"lh-sec lh-dark lh-guarantees"} -->
<section id="guarantees" class="wp-block-group alignfull lh-sec lh-dark lh-guarantees"><!-- wp:group {"className":"lh-wrap"} -->
<div class="wp-block-group lh-wrap"><!-- wp:paragraph {"className":"is-style-label lh-r"} -->
<p class="is-style-label lh-r">Guarantees</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"className":"lh-title lh-r-mask"} -->
<h2 class="wp-block-heading lh-title lh-r-mask">I'd rather carry the risk <em>than ask you to.</em></h2>
<!-- /wp:heading -->

<!-- wp:html -->
<?php echo lh_ui( 'timeline', 'en' ); ?>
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
<p class="lh-intro lh-r lh-close">Fair enough?</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"lh-fine lh-r"} -->
<p class="lh-fine lh-r"><?php echo esc_html( $lh_o['legal']['en'] ); ?> <a href="<?php echo esc_url( $lh_o['terms_url']['en'] ); ?>">See the full terms →</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

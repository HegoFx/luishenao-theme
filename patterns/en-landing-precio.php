<?php
/**
 * Title: Landing EN · Precio y cupos
 * Slug: luishenao/en-landing-precio
 * Categories: lh-home, lh-secciones
 * Description: Una sola tarifa de fundador y cupos reales (inc/offer.php, spots_taken). Nunca contador falso ni escalera.
 */
$lh_o = lh_offer();
$lh_p = lh_pricing();
?>
<!-- wp:group {"tagName":"section","align":"full","anchor":"price","className":"lh-sec lh-pilot lh-pricing"} -->
<section id="price" class="wp-block-group alignfull lh-sec lh-pilot lh-pricing"><!-- wp:group {"className":"lh-wrap"} -->
<div class="wp-block-group lh-wrap"><!-- wp:paragraph {"className":"is-style-label lh-r"} -->
<p class="is-style-label lh-r">Your investment</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"className":"lh-title lh-r-mask"} -->
<h2 class="wp-block-heading lh-title lh-r-mask">Your <em>investment.</em></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"lh-intro lh-r"} -->
<p class="lh-intro lh-r">A steady flow of pre-qualified homeowners in your zone, automatic follow-up, your calendar and your board, new ads every month, and the guarantees above.</p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"lh-pilot-grid"} -->
<div class="wp-block-group lh-pilot-grid"><!-- wp:group {"className":"lh-card lh-price lh-r-card"} -->
<div class="wp-block-group lh-card lh-price lh-r-card"><!-- wp:paragraph {"className":"is-style-label"} -->
<p class="is-style-label">Founder rate · per month</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"lh-amt"} -->
<p class="lh-amt"><?php echo esc_html( lh_usd( $lh_p['tier']['price'] ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php echo lh_f( 'Founder rate for the first {spots_total} businesses.' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:html -->
<div class="lh-spots"><p><strong><?php echo esc_html( lh_f( '{spots_left} of {spots_total} founder spots left' ) ); ?></strong></p><div class="lh-spots-bar" aria-hidden="true"><?php for ( $i = 0; $i < $lh_p['size']; $i++ ) : ?><span<?php echo $i < $lh_p['size'] - $lh_p['left'] ? ' class="is-taken"' : ''; ?>></span><?php endfor; ?></div></div>
<!-- /wp:html -->

<!-- wp:paragraph {"className":"lh-tip"} -->
<p class="lh-tip">Your rate stays the same while you're active.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"className":"lh-full"} -->
<div class="wp-block-buttons lh-full"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#book">Book a short call →</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"lh-card lh-r-card"} -->
<div class="wp-block-group lh-card lh-r-card"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">The agreement, plainly</h3>
<!-- /wp:heading -->

<!-- wp:list {"className":"lh-dash"} -->
<ul class="wp-block-list lh-dash"><!-- wp:list-item -->
<li><?php echo lh_f( 'Agreement: {months} months to start. Month 1 I build and launch. Months 2 and 3 we validate. After that it renews for {months} more months. No month-to-month.' ); ?></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><?php echo lh_f( 'Ad budget: {budget} a month. It goes straight to Meta from your own ad account, never through me.' ); ?></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li>Messages: the automation tools that schedule your appointments and follow up on your proposals have usage costs, like text messages. You pay those directly to the platform.</li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><?php echo lh_f( 'Exclusivity: I work with one closet business per zone. While your subscription is active, I don\'t work with another closet business within {zone} miles of yours. If two zones overlap, whoever started first keeps it. If you cancel, the zone opens up. Next in line goes on a waiting list.' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:paragraph {"className":"lh-tip"} -->
<p class="lh-tip">Too much? Compared to what? Think about what one more finished project means to your business.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

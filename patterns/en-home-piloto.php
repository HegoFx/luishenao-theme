<?php
/**
 * Title: Home EN · Lo que recibes y bonos
 * Slug: luishenao/en-home-piloto
 * Categories: lh-home, lh-secciones
 * Description: Los 8 entregables del copy v2, los bonos y lo que no incluye. El precio vive en landing-precio.
 */
$lh_items = array(
	'You know before you drive over: is it in your zone, what\'s the budget, what product.',
	'You get an alert the moment a homeowner books.',
	'Every homeowner gets a quick follow-up until the estimate is on your calendar.',
	'Every quote you send gets reminders, so none is forgotten.',
	'Your calendar is connected to your Google Calendar, with automatic reminders for the homeowner.',
	'Every homeowner sits on a simple board by stage, so you always see where each one is.',
	'I check the numbers every 7 to 10 days and send you a monthly report in plain language.',
	'{ads} new ads every month, with fresh angles. What doesn\'t work gets turned off.',
);
$lh_icons = array( 'mini-check', 'mini-mail', 'mini-cal', 'mini-quote', 'mini-cal', 'mini-board', 'mini-report', 'mini-ads' );
?>
<!-- wp:group {"tagName":"section","align":"full","anchor":"offer","className":"lh-sec lh-pilot"} -->
<section id="offer" class="wp-block-group alignfull lh-sec lh-pilot"><!-- wp:group {"className":"lh-wrap"} -->
<div class="wp-block-group lh-wrap"><!-- wp:group {"className":"lh-split-head"} -->
<div class="wp-block-group lh-split-head"><!-- wp:group -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"is-style-label lh-r"} -->
<p class="is-style-label lh-r">What you get</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"className":"lh-title lh-r-mask"} -->
<h2 class="wp-block-heading lh-title lh-r-mask">What you <em>get.</em></h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:image {"sizeSlug":"full","className":"lh-ph lh-r-img lh-head-photo"} -->
<figure class="wp-block-image size-full lh-ph lh-r-img lh-head-photo"><img src="<?php echo lh_img( 'closet-rod.webp' ); ?>" alt="Custom closet rod with hangers"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"lh-gains-grid lh-get"} -->
<div class="wp-block-group lh-gains-grid lh-get"><?php foreach ( $lh_items as $i => $g ) : ?><!-- wp:group {"className":"lh-card lh-gain lh-r-card"} -->
<div class="wp-block-group lh-card lh-gain lh-r-card"><!-- wp:html -->
<?php echo lh_ui( $lh_icons[ $i ] ?? '', 'en' ); ?>
<!-- /wp:html -->

<!-- wp:paragraph {"className":"is-style-label"} -->
<p class="is-style-label"><?php printf( '%02d', $i + 1 ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php echo esc_html( lh_f( $g ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><?php endforeach; ?></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"lh-intro lh-r lh-close"} -->
<p class="lh-intro lh-r lh-close">When that alert lands on your phone at a job site, what's the first thing you'd do with it?</p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"lh-pilot-grid"} -->
<div class="wp-block-group lh-pilot-grid"><!-- wp:group {"className":"lh-card lh-r-card lh-bonus"} -->
<div class="wp-block-group lh-card lh-r-card lh-bonus"><!-- wp:paragraph {"className":"is-style-label"} -->
<p class="is-style-label">Also included</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Bonuses included in your rate</h3>
<!-- /wp:heading -->

<!-- wp:list {"className":"lh-checks"} -->
<ul class="wp-block-list lh-checks"><!-- wp:list-item -->
<li>One-page website for your business.</li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><?php echo lh_f( 'Google Maps profile tune-up (first {spots_total} businesses only).' ); ?></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li>Your customer board (CRM) included for the first year.</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"lh-card lh-r-card"} -->
<div class="wp-block-group lh-card lh-r-card"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Not included</h3>
<!-- /wp:heading -->

<!-- wp:list {"className":"lh-checks is-no"} -->
<ul class="wp-block-list lh-checks is-no"><!-- wp:list-item -->
<li>SEO or blog</li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li>Google Ads</li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li>Organic social content</li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li>Domain and hosting: paid by you</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

<?php
/**
 * Title: Home EN · Quién soy
 * Slug: luishenao/en-home-por-que
 * Categories: lh-home, lh-secciones
 * Description: Retrato, historia breve, cómo trabajo y párrafo Avión (copy v2). Instagram solo si hay URL en inc/offer.php.
 */
$lh_o = lh_offer();
$lh_diffs = array(
	array( 'I measure before I invest', 'Every dollar is tracked from the ad to the booked estimate.' ),
	array( 'New ads every month', 'Different angles, formats and visuals.' ),
	array( 'Direct contact', 'You talk to me, not an account manager.' ),
	array( 'Bilingual', 'English and Spanish.' ),
	array( 'Everything is yours', 'Ad account, creatives and CRM.' ),
);
?>
<!-- wp:group {"tagName":"section","align":"full","anchor":"about","className":"lh-sec lh-why"} -->
<section id="about" class="wp-block-group alignfull lh-sec lh-why"><!-- wp:group {"className":"lh-wrap lh-why-grid"} -->
<div class="wp-block-group lh-wrap lh-why-grid"><!-- wp:image {"sizeSlug":"large","className":"lh-ph lh-r-img lh-why-img"} -->
<figure class="wp-block-image size-large lh-ph lh-r-img lh-why-img"><img src="<?php echo lh_img( 'luis-retrato-2.webp' ); ?>" alt="Portrait of Luis Henao"/></figure>
<!-- /wp:image -->

<!-- wp:group -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"is-style-label lh-r"} -->
<p class="is-style-label lh-r">Based in Colombia · Focused on US custom closet businesses</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"className":"lh-title lh-r-mask"} -->
<h2 class="wp-block-heading lh-title lh-r-mask">Hi, I'm <em>Luis.</em></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"lh-r"} -->
<p class="lh-r">I've worked in digital marketing since 2020, running ads from the start, plus SEO, analytics, content and websites, including a global project with a team at Zebra Technologies. For the last 2 years I've run Meta Ads mainly for an agency in Florida, bringing in leads, booked appointments and new clients every month. I also designed and managed 10+ web projects in the past year.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"lh-r"} -->
<p class="lh-r">That mix is why I do this differently. Most people stop at the click. I look at the whole path: the ad, the page, the message and the follow-up, because that's where leads get lost.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"lh-r"} -->
<p class="lh-r">Now I focus on one niche: independent custom closet businesses in the US.</p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"lh-diffs"} -->
<div class="wp-block-group lh-diffs"><?php foreach ( $lh_diffs as $i => $d ) : ?><!-- wp:group {"className":"lh-diff lh-r"} -->
<div class="wp-block-group lh-diff lh-r"><!-- wp:paragraph {"className":"is-style-label"} -->
<p class="is-style-label"><?php printf( '%02d', $i + 1 ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group -->
<div class="wp-block-group"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php echo esc_html( $d[0] ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo esc_html( $d[1] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><?php endforeach; ?></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"lh-r"} -->
<p class="lh-r">I take a limited number of businesses at a time so each one gets real attention.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"lh-r"} -->
<p class="lh-r">If you've been burned by an agency before, you're right to be careful. That's exactly why the guarantees exist and why the first step is a short call, not a commitment.</p>
<!-- /wp:paragraph -->

<!-- wp:html -->
<?php if ( $lh_o['instagram'] ) : ?><p class="lh-r lh-ig"><a href="<?php echo esc_url( $lh_o['instagram'] ); ?>" target="_blank" rel="noopener">Follow me on Instagram</a></p><?php endif; ?>
<!-- /wp:html --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

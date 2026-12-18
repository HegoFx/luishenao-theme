<?php
/**
 * Title: Final CTA with form
 * Slug: luishenao/en-cta-final
 * Categories: lh-home, lh-secciones
 * Description: Cierre maestro y formulario "Agenda una llamada corta" (GHL): la única acción de conversión. URLs en inc/offer.php.
 */
$lh_o = lh_offer();
?>
<!-- wp:group {"tagName":"section","align":"full","anchor":"book","className":"lh-sec lh-dark lh-final"} -->
<section id="book" class="wp-block-group alignfull lh-sec lh-dark lh-final"><!-- wp:group {"className":"lh-wrap lh-final-grid"} -->
<div class="wp-block-group lh-wrap lh-final-grid"><!-- wp:group -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"is-style-label lh-r"} -->
<p class="is-style-label lh-r">Book a short call</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"className":"lh-title lh-r-mask"} -->
<h2 class="wp-block-heading lh-title lh-r-mask">Let's find a <em>time.</em></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"lh-r"} -->
<p class="lh-r">If you're tired of estimates that come in streaks, price-shoppers and leads that don't answer, this is what I fix.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"lh-r"} -->
<p class="lh-r">Remember that Monday with the calendar already full of homeowners who told you their zone, their product and their budget?</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"lh-r"} -->
<p class="lh-r"><?php echo lh_f( '{impl_days} days to go live or your first month back, and {guar_home} pre-qualified homeowners in {guar_days} days with the {budget} ad budget.' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"lh-r"} -->
<p class="lh-r">Book a short call this week, or next week if that fits better.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"lh-r lh-ask"} -->
<p class="lh-r lh-ask">Which day works better for you?</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"lh-form lh-cal lh-r-card"} -->
<div class="wp-block-group lh-form lh-cal lh-r-card"><!-- wp:html -->
<?php if ( $lh_o['form'] ) : ?><iframe class="lh-cal-frame" src="<?php echo esc_url( $lh_o['form'] ); ?>" title="Book a short call" loading="lazy" scrolling="yes"></iframe>
<?php elseif ( $lh_o['calendar'] ) : ?><iframe class="lh-cal-frame" src="<?php echo esc_url( $lh_o['calendar'] ); ?>" title="Book a short call" loading="lazy" scrolling="yes"></iframe>
<?php else : ?><p class="lh-ph-note">[CONFIRM] The GoHighLevel form goes here (URL in inc/offer.php, key form). After you submit, the calendar appears.</p><div class="lh-mock-form" aria-hidden="true"><label>Name</label><div class="f"></div><label>Email</label><div class="f"></div><label>Phone</label><div class="f"></div><label>Business name</label><div class="f"></div><label>City</label><div class="f"></div><label>How much you invest in advertising today</label><div class="f"></div><span class="lh-mock-btn">Book a short call</span></div><?php endif; ?>
<p class="lh-consent"><?php echo esc_html( $lh_o['consent']['en'] ? $lh_o['consent']['en'] : 'By submitting you agree to be contacted by phone, text message or email about your call.' ); ?> <a href="/en/privacy-policy/">Privacy policy</a></p>
<!-- /wp:html --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

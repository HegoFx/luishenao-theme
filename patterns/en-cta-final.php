<?php
/**
 * Title: Final CTA with form
 * Slug: luishenao/en-cta-final
 * Categories: lh-home, lh-secciones
 * Description: Cierre maestro y formulario propio (guarda el envío y avisa por correo). Con URL de GHL en inc/offer.php usa el iframe de GHL.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","anchor":"book","className":"lh-sec lh-dark lh-final"} -->
<section id="book" class="wp-block-group alignfull lh-sec lh-dark lh-final"><!-- wp:group {"className":"lh-wrap lh-final-grid"} -->
<div class="wp-block-group lh-wrap lh-final-grid"><!-- wp:group -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"is-style-label lh-r"} -->
<p class="is-style-label lh-r">Request a short call</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"className":"lh-title lh-r-mask"} -->
<h2 class="wp-block-heading lh-title lh-r-mask">Tell me about your <em>business.</em></h2>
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
<p class="lh-r">Leave your details and I'll write to you to set up a short call.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"lh-r lh-ask"} -->
<p class="lh-r lh-ask">Shall we talk this week?</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"lh-form lh-cal lh-r-card"} -->
<div class="wp-block-group lh-form lh-cal lh-r-card"><!-- wp:html -->
<?php echo lh_lead_slot( true ); ?>
<!-- /wp:html --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

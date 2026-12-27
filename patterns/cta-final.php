<?php
/**
 * Title: CTA final con formulario
 * Slug: luishenao/cta-final
 * Categories: lh-home, lh-secciones
 * Description: Cierre maestro y formulario propio (guarda el envío y avisa por correo). Con URL de GHL en inc/offer.php usa el iframe de GHL.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","anchor":"agendar","className":"lh-sec lh-dark lh-final"} -->
<section id="agendar" class="wp-block-group alignfull lh-sec lh-dark lh-final"><!-- wp:group {"className":"lh-wrap lh-final-grid"} -->
<div class="wp-block-group lh-wrap lh-final-grid"><!-- wp:group -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"is-style-label lh-r"} -->
<p class="is-style-label lh-r">Solicita una llamada corta</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"className":"lh-title lh-r-mask"} -->
<h2 class="wp-block-heading lh-title lh-r-mask">Cuéntame de tu <em>negocio.</em></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"lh-r"} -->
<p class="lh-r">Si estás cansado de estimates que llegan por rachas, de gente que solo compara precios y de leads que no contestan, eso es lo que arreglo.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"lh-r"} -->
<p class="lh-r">¿Te acuerdas de ese lunes con el calendario ya lleno de homeowners que te dijeron su zona, su producto y su presupuesto?</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"lh-r"} -->
<p class="lh-r"><?php echo lh_f( '{impl_days} días para estar activo o te devuelvo tu primer mes, y {guar_home} homeowners prefiltrados en {guar_days} días con la pauta de {budget}.' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"lh-r"} -->
<p class="lh-r">Déjame tus datos y te escribo para acordar una llamada corta.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"lh-r lh-ask"} -->
<p class="lh-r lh-ask">¿Hablamos esta semana?</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"lh-form lh-cal lh-r-card"} -->
<div class="wp-block-group lh-form lh-cal lh-r-card"><!-- wp:html -->
<?php echo lh_lead_slot( false ); ?>
<!-- /wp:html --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

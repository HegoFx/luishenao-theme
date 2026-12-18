<?php
/**
 * Title: CTA final con formulario
 * Slug: luishenao/cta-final
 * Categories: lh-home, lh-secciones
 * Description: Cierre maestro y formulario "Agenda una llamada corta" (GHL): la única acción de conversión. URLs en inc/offer.php.
 */
$lh_o = lh_offer();
?>
<!-- wp:group {"tagName":"section","align":"full","anchor":"agendar","className":"lh-sec lh-dark lh-final"} -->
<section id="agendar" class="wp-block-group alignfull lh-sec lh-dark lh-final"><!-- wp:group {"className":"lh-wrap lh-final-grid"} -->
<div class="wp-block-group lh-wrap lh-final-grid"><!-- wp:group -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"is-style-label lh-r"} -->
<p class="is-style-label lh-r">Agenda una llamada corta</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"className":"lh-title lh-r-mask"} -->
<h2 class="wp-block-heading lh-title lh-r-mask">Busquemos una <em>hora.</em></h2>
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
<p class="lh-r">Agenda una llamada corta esta semana, o la próxima si te queda mejor.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"lh-r lh-ask"} -->
<p class="lh-r lh-ask">¿Qué día te queda mejor?</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"lh-form lh-cal lh-r-card"} -->
<div class="wp-block-group lh-form lh-cal lh-r-card"><!-- wp:html -->
<?php if ( $lh_o['form'] ) : ?><iframe class="lh-cal-frame" src="<?php echo esc_url( $lh_o['form'] ); ?>" title="Agenda una llamada corta" loading="lazy" scrolling="yes"></iframe>
<?php elseif ( $lh_o['calendar'] ) : ?><iframe class="lh-cal-frame" src="<?php echo esc_url( $lh_o['calendar'] ); ?>" title="Agenda una llamada corta" loading="lazy" scrolling="yes"></iframe>
<?php else : ?><p class="lh-ph-note">[CONFIRM] Aquí va el formulario de GoHighLevel (URL en inc/offer.php, clave form). Al enviarlo aparece el calendario.</p><div class="lh-mock-form" aria-hidden="true"><label>Nombre</label><div class="f"></div><label>Correo</label><div class="f"></div><label>Teléfono</label><div class="f"></div><label>Nombre del negocio</label><div class="f"></div><label>Ciudad</label><div class="f"></div><label>Cuánto inviertes hoy en publicidad</label><div class="f"></div><span class="lh-mock-btn">Agenda una llamada corta</span></div><?php endif; ?>
<p class="lh-consent"><?php echo esc_html( $lh_o['consent']['es'] ? $lh_o['consent']['es'] : 'Al enviar aceptas que te contacte por teléfono, mensaje de texto o correo sobre tu llamada.' ); ?> <a href="/politica-privacidad/">Política de privacidad</a></p>
<!-- /wp:html --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

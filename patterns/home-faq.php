<?php
/**
 * Title: Preguntas frecuentes
 * Slug: luishenao/faq
 * Categories: lh-home, lh-secciones
 * Description: Las 11 preguntas del copy v2 (cadena de eliminación). Cada respuesta cierra con un enlace al formulario.
 */
$lh_o   = lh_offer();
$lh_sms = $lh_o['sms_note']['es'] ? ' ' . $lh_o['sms_note']['es'] : '';
$lh_go  = '#agendar';
$lh_faq = array(
	array( '¿Cómo funciona y en qué se diferencia de lo que ya probé?', 'Los homeowners llenan un formulario corto antes de llegar a ti: zona, producto y presupuesto. Luego el sistema les da seguimiento automático hasta que el estimate queda agendado, y yo mido cada dólar hasta ahí. Los anuncios genéricos le hablan a todo el mundo. Este le habla a homeowners de tu zona. ¿Tiene sentido?', 'por eso también te responden más rápido quienes sí están listos.' ),
	array( '¿Con quién voy a hablar?', 'Conmigo. Trabajo solo, así que hablas directo conmigo. Sin account manager en el medio.', 'por eso mismo tomo pocos negocios a la vez.' ),
	array( '¿Qué cubren los {price} y cuánto dura el acuerdo?', 'Cubren el sistema, el seguimiento, tu agenda y tu tablero, {ads} anuncios nuevos al mes (2 imágenes, 1 carrusel, 1 video), revisión de números cada 7 a 10 días y un reporte mensual. El acuerdo es de {months} meses para arrancar y luego se renueva por {months} más. Sin mes a mes y sin descuentos.', 'la tarifa de fundador es solo para los primeros {spots_total} negocios.' ),
	array( '¿Quién paga la pauta y cuánto es?', 'La pagas tú, directo a Meta, desde tu propia cuenta de anuncios. La pauta es de {budget} al mes. Nunca pasa por mí.', 'los detalles los vemos en la llamada, según tu zona.' ),
	array( '¿Hay algún cargo extra por las automatizaciones?', 'Sí. Las herramientas que agendan tus citas y le dan seguimiento a tus propuestas tienen costos de uso, como los mensajes de texto. Esos los pagas tú directo a la plataforma.', null ),
	array( '¿El seguimiento es automático y cuándo arranca?', 'Sí. Después de hasta 6 mensajes en 7 días, si el homeowner no ha respondido, te lo pasa a ti. Espera tu sistema completo funcionando en unos {impl_days} días. Eso es lo que busco, no la garantía: la garantía es anuncios en vivo en {impl_days} días. El registro de tus mensajes de texto con las operadoras toma más o menos una semana hábil.' . $lh_sms . '', null ),
	array( '¿Qué es un homeowner prefiltrado?', 'Alguien que es dueño de la casa, vive en tu zona, llenó el formulario completo con el producto y el presupuesto para instalarlo, y cuyo teléfono y correo son válidos (el teléfono recibe el mensaje y el correo no rebota). El presupuesto mínimo se define contigo por producto.', null ),
	array( '¿De quién es el CRM?', 'Tuyo, el primer año, aunque canceles. Te llevas tus contactos, anuncios, creativos y la plantilla de automatizaciones. Ver garantía 3.', null ),
	array( '¿Cuándo veo resultados?', 'Las primeras semanas el sistema está aprendiendo. Reviso los números cada 7 a 10 días y ajusto.', null ),
	array( '¿Trabajas con franquicias o con mis competidores?', 'Con franquicias no. Y con otro negocio de closets a menos de {zone} millas del tuyo, tampoco mientras estés activo.', null ),
	array( '¿Y si no funciona?', 'Para eso son las garantías. Si tus anuncios no están en vivo en {impl_days} días, te devuelvo tu primer mes. Si te llegan menos de {guar_home} homeowners prefiltrados en {guar_days} días, tu tercer mes de servicio es gratis. Las condiciones están en la sección de garantías.', null ),
);
?>
<!-- wp:group {"tagName":"section","align":"full","anchor":"faq","className":"lh-sec lh-faq"} -->
<section id="faq" class="wp-block-group alignfull lh-sec lh-faq"><!-- wp:group {"className":"lh-wrap lh-faq-grid"} -->
<div class="wp-block-group lh-wrap lh-faq-grid"><!-- wp:group -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"is-style-label lh-r"} -->
<p class="is-style-label lh-r">Preguntas frecuentes</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"className":"lh-title lh-r-mask"} -->
<h2 class="wp-block-heading lh-title lh-r-mask">Lo que me preguntan <em>los dueños.</em></h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"lh-faq-list"} -->
<div class="wp-block-group lh-faq-list"><?php foreach ( $lh_faq as $q ) : ?><!-- wp:details {"className":"lh-r"} -->
<details class="wp-block-details lh-r"><summary><?php echo esc_html( lh_f( $q[0] ) ); ?></summary><!-- wp:paragraph -->
<p><?php echo esc_html( lh_f( $q[1] ) ); ?><?php if ( $q[2] ) : ?> Por cierto, <?php echo esc_html( lh_f( $q[2] ) ); ?><?php endif; ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"lh-faq-go"} -->
<p class="lh-faq-go"><a href="<?php echo esc_attr( $lh_go ); ?>">¿Listo? Solicita una llamada corta</a></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details --><?php endforeach; ?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

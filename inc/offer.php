<?php
/**
 * OFERTA v9 (copy v2, dic 2026): única fuente de datos variables (precio, cupos, plazos, contacto, calendario).
 * Lo usan los patterns, seo.php (JSON-LD y llms.txt) y la página de gracias.
 *
 * Un solo precio de fundador (sin escalera), cupos reales. Para cambiar cupos: edita 'spots_taken'
 * y haz push (con todos los cupos tomados el precio pasa solo al valor regular; el cierre no tiene fecha); el deploy vuelve a armar las páginas (content-sync). Un valor vacío ('') en contacto,
 * videos o calendario OCULTA ese bloque; nunca se inventa un dato.
 */

function lh_offer() {
	return array(
		'mechanism'    => 'Estimates Flow',
		// Precio de fundador al mes. Registro de decisiones v16 (11 dic 2026): USD 699.
		'price'        => 699,
		// Valor regular (solo como contraste, NO es una escalera). Decisión de Luis, 21 dic 2026: USD 999.
		'regular_price' => 999,
		'spots_total'  => 5,
		// Clientes activos HOY. Se edita a mano. Nunca un contador falso.
		'spots_taken'  => 0,
		'min_spend'    => 1200, // pauta al mes, directo a Meta
		'min_months'   => 3,
		'homeowners'   => 17,   // homeowners prefiltrados garantizados
		'guar_days'    => 60,
		'impl_days'    => 21,
		'zone_miles'   => 20,
		'ads_per_month' => 4,

		// Todo botón de la landing lleva al cierre (#agendar / #book). Hoy es el formulario propio de WordPress (inc/form.php):
		// guarda cada envío (menú Leads) y avisa al correo del administrador del sitio.
		// Para pasar a GoHighLevel basta llenar una URL: 'form' manda; si está vacío se usa 'calendar'; si ambos están vacíos, el formulario propio.
		'form'         => '', // src del iframe del formulario de GHL
		'calendar'     => '', // src del iframe del calendario de GHL
		'consent'      => array( 'es' => '', 'en' => '' ), // [CONFIRM] texto de consentimiento; vacío = texto neutro

		// Contacto: vacío = no se muestra. Sin WhatsApp en ninguna página.
		'email'        => '', // [CONFIRM] correo de contacto (gracias y footer)
		'instagram'    => '', // https://instagram.com/usuario (enlace de texto en "Quién soy" y footer)

		// Prueba breve: introducción y enlaces a los 5 videos de análisis de anuncios. Vacío = oculto. [CONFIRM]
		'proof_intro'  => array( 'es' => '', 'en' => '' ),
		'videos'       => array(
			'https://www.instagram.com/reel/DdrqYniKZeL/',
			'https://www.instagram.com/reel/DfasYehK00z/',
			'https://www.instagram.com/reel/DfR7nyvKkji/',
			'https://www.instagram.com/reel/DevOOU2qM-0/',
			'https://www.instagram.com/reel/DedQE4IqKgt/',
		), // Videos Ad Rescue, en el orden en que los mandó Luis (18 dic 2026). Sin marca ni pie por video. [CONFIRM]

		// Nota sobre el registro de SMS con las operadoras (FAQ 6). Vacío = no se muestra. [CONFIRM]
		'sms_note'     => array( 'es' => '', 'en' => '' ),

		// Frase legal. Sin revisión de abogado (decisión de Luis).
		'legal'        => array(
			'es' => 'No se garantizan ventas ni ingresos. Las garantías aplican según las condiciones escritas en esta página.',
			'en' => 'No sales or revenue are guaranteed. The guarantees apply under the conditions written on this page.',
		),
		'terms_url'    => array( 'es' => '/condiciones-garantias/', 'en' => '/en/guarantee-terms/' ),
	);
}

/**
 * Precio vigente y cupos. Una sola tarifa de fundador.
 */
function lh_pricing() {
	$o    = lh_offer();
	$left = max( 0, $o['spots_total'] - $o['spots_taken'] );
	// Cierre sin fecha: cuando se llenan los cupos, la tarifa de fundador se retira y queda el valor regular.
	$open = $left > 0;
	return array(
		'tier'    => array( 'price' => $open ? $o['price'] : $o['regular_price'] ),
		'size'    => $o['spots_total'],
		'left'    => $left,
		'founder' => $open,
	);
}

/** $1,200 */
function lh_usd( $n ) {
	return '$' . number_format( (float) $n );
}

/** Variables de texto: {price}, {budget}, {guar_home}, {guar_days}, {impl_days}, {months}, {zone}, {spots_total}, {spots_left}, {mechanism}. */
function lh_vars() {
	$o = lh_offer();
	$p = lh_pricing();
	return array(
		'{price}'       => lh_usd( $o['price'] ),
		'{regular}'     => lh_usd( $o['regular_price'] ),
		'{budget}'      => lh_usd( $o['min_spend'] ),
		'{guar_home}'   => (string) $o['homeowners'],
		'{guar_days}'   => (string) $o['guar_days'],
		'{impl_days}'   => (string) $o['impl_days'],
		'{months}'      => (string) $o['min_months'],
		'{zone}'        => (string) $o['zone_miles'],
		'{spots_total}' => (string) $o['spots_total'],
		'{spots_left}'  => (string) $p['left'],
		'{ads}'         => (string) $o['ads_per_month'],
		'{mechanism}'   => $o['mechanism'],
	);
}

/** Reemplaza las variables en un texto (sin escapar). */
function lh_f( $s ) {
	return strtr( $s, lh_vars() );
}

/** Placeholder visible para datos pendientes (solo staging; no usar en datos que deben ocultarse). */
function lh_confirm( $label ) {
	return '<span class="lh-confirm">[CONFIRM] ' . esc_html( $label ) . '</span>';
}

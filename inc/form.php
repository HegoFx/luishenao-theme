<?php
/**
 * Formulario propio del cierre (#agendar / #book): reemplaza al de GoHighLevel mientras no haya uno.
 *
 * - Guarda cada envío en WordPress (menú "Leads" del panel, tipo de contenido privado `lh_lead`).
 * - Avisa por correo al administrador del sitio (Ajustes > Generales). El correo no se imprime en la página.
 * - Antispam sin servicios externos: campo trampa, tiempo mínimo en pantalla, límite por IP y duplicados.
 * - Atribución de anuncios (gclid, fbclid, UTM): track.js llena los campos ocultos desde la cookie `lh_attr`.
 * - Para volver a GoHighLevel: llena 'form' o 'calendar' en inc/offer.php y el cierre usa el iframe en vez de este formulario.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const LH_LEAD_ATTR = array( 'gclid', 'gbraid', 'wbraid', 'fbclid', 'msclkid', 'utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content' );

add_action( 'init', function () {
	register_post_type( 'lh_lead', array(
		'labels'              => array( 'name' => 'Leads', 'singular_name' => 'Lead', 'menu_name' => 'Leads', 'all_items' => 'Todos los leads', 'search_items' => 'Buscar leads', 'not_found' => 'Todavía no hay envíos.' ),
		'public'              => false,
		'show_ui'             => true,
		'show_in_rest'        => false,
		'exclude_from_search' => true,
		'menu_position'       => 25,
		'menu_icon'           => 'dashicons-email-alt',
		'supports'            => array( 'title' ),
		'capability_type'     => 'post',
		'capabilities'        => array( 'create_posts' => 'do_not_allow' ),
		'map_meta_cap'        => true,
	) );
} );

/** Textos del formulario por idioma (una sola fuente para el HTML y los mensajes del JS). */
function lh_lead_text( $en ) {
	return $en ? array(
		'title'    => 'Request a short call',
		'name'     => 'Your name', 'company' => 'Business name', 'email' => 'Email', 'phone' => 'Phone', 'city' => 'City and state',
		'send'     => 'Request a short call',
		'sending'  => 'Sending…',
		'consent'  => 'By submitting you agree that I contact you by phone or email about your request.',
		'privacy'  => 'Privacy policy', 'privacy_url' => '/en/privacy-policy/',
		'thanks'   => '/en/thank-you/',
		'err_req'  => 'Please fill in every field with a valid email and phone number.',
		'err_send' => 'Something went wrong and your message did not go through. Please try again in a minute.',
		'err_rate' => 'Too many tries. Please wait a bit and try again.',
	) : array(
		'title'    => 'Solicita una llamada corta',
		'name'     => 'Tu nombre', 'company' => 'Nombre de tu negocio', 'email' => 'Correo', 'phone' => 'Teléfono', 'city' => 'Ciudad y estado',
		'send'     => 'Solicita una llamada corta',
		'sending'  => 'Enviando…',
		'consent'  => 'Al enviar aceptas que te contacte por teléfono o correo sobre tu solicitud.',
		'privacy'  => 'Política de privacidad', 'privacy_url' => '/politica-privacidad/',
		'thanks'   => '/gracias/',
		'err_req'  => 'Llena todos los campos con un correo y un teléfono válidos.',
		'err_send' => 'Algo falló y tu mensaje no salió. Intenta de nuevo en un minuto.',
		'err_rate' => 'Demasiados intentos. Espera un momento y vuelve a intentar.',
	);
}

/** HTML del formulario. Se hornea en la página al publicar el contenido, así que no lleva nonce ni nada por visitante. */
function lh_lead_form( $en = false ) {
	$t     = lh_lead_text( $en );
	$f     = function ( $id, $label, $type, $auto ) {
		return '<p class="lh-field"><label for="lh-' . $id . '">' . esc_html( $label ) . '</label><input id="lh-' . $id . '" name="' . $id . '" type="' . $type . '" autocomplete="' . $auto . '" required maxlength="120"' . ( 'tel' === $type ? ' inputmode="tel" minlength="7"' : '' ) . '></p>';
	};
	$h  = '<form class="lh-cf" method="post" action="' . esc_url( admin_url( 'admin-post.php', 'relative' ) ) . '" novalidate'
		. ' data-thanks="' . esc_attr( $t['thanks'] ) . '" data-sending="' . esc_attr( $t['sending'] ) . '"'
		. ' data-err-req="' . esc_attr( $t['err_req'] ) . '" data-err-send="' . esc_attr( $t['err_send'] ) . '" data-err-rate="' . esc_attr( $t['err_rate'] ) . '">';
	$h .= '<input type="hidden" name="action" value="lh_lead"><input type="hidden" name="lang" value="' . ( $en ? 'en' : 'es' ) . '"><input type="hidden" name="lh_e" value="">';
	foreach ( LH_LEAD_ATTR as $k ) {
		$h .= '<input type="hidden" name="' . $k . '" value="">';
	}
	$h .= '<p class="lh-hp" aria-hidden="true"><label>Website <input type="text" name="lh_site" tabindex="-1" autocomplete="off"></label></p>';
	$h .= $f( 'name', $t['name'], 'text', 'name' ) . $f( 'company', $t['company'], 'text', 'organization' ) . $f( 'email', $t['email'], 'email', 'email' )
		. $f( 'phone', $t['phone'], 'tel', 'tel' ) . $f( 'city', $t['city'], 'text', 'address-level2' );
	$h .= '<p class="lh-form-msg" role="alert" hidden></p>';
	$h .= '<button type="submit" class="lh-cf-btn">' . esc_html( $t['send'] ) . ' →</button>';
	$h .= '</form>';
	return $h . lh_lead_consent( $en );
}

/** Aviso de consentimiento y enlace a privacidad; va bajo el formulario propio o el iframe de GHL. */
function lh_lead_consent( $en ) {
	$t    = lh_lead_text( $en );
	$o    = lh_offer();
	$cons = $o['consent'][ $en ? 'en' : 'es' ] ? $o['consent'][ $en ? 'en' : 'es' ] : $t['consent'];
	return '<p class="lh-consent">' . esc_html( $cons ) . ' <a href="' . esc_url( $t['privacy_url'] ) . '">' . esc_html( $t['privacy'] ) . '</a></p>';
}

/**
 * Cuerpo del cierre: iframe de GHL si hay URL (form, luego calendar); si no, el formulario propio.
 */
function lh_lead_slot( $en = false ) {
	$o     = lh_offer();
	$title = lh_lead_text( $en )['title'];
	foreach ( array( 'form', 'calendar' ) as $k ) {
		if ( $o[ $k ] ) {
			return '<iframe class="lh-cal-frame" src="' . esc_url( $o[ $k ] ) . '" title="' . esc_attr( $title ) . '" loading="lazy" scrolling="yes"></iframe>' . lh_lead_consent( $en );
		}
	}
	return lh_lead_form( $en );
}

/** Valida y limpia. Devuelve array( datos, error|null ). Función pura: no toca la base. */
function lh_lead_clean( $in ) {
	$s = function ( $k, $max = 120 ) use ( $in ) {
		return isset( $in[ $k ] ) && is_scalar( $in[ $k ] ) ? mb_substr( trim( preg_replace( '/[\x00-\x1F\x7F]+/u', ' ', (string) $in[ $k ] ) ), 0, $max ) : '';
	};
	$d = array(
		'name'    => $s( 'name' ), 'company' => $s( 'company' ), 'email' => strtolower( $s( 'email', 254 ) ),
		'phone'   => $s( 'phone', 40 ), 'city' => $s( 'city' ), 'lang' => ( 'en' === $s( 'lang', 2 ) ) ? 'en' : 'es',
	);
	foreach ( LH_LEAD_ATTR as $k ) {
		$d[ $k ] = $s( $k, 255 );
	}
	$digits = strlen( preg_replace( '/\D+/', '', $d['phone'] ) );
	if ( '' === $d['name'] || '' === $d['company'] || '' === $d['city'] || ! filter_var( $d['email'], FILTER_VALIDATE_EMAIL ) || $digits < 7 || $digits > 15 || preg_match( '#https?://|www\.#i', $d['name'] . $d['company'] . $d['city'] ) ) {
		return array( $d, 'req' );
	}
	return array( $d, null );
}

function lh_lead_reply( $ok, $code, $d ) {
	$t = lh_lead_text( 'en' === ( $d['lang'] ?? 'es' ) );
	if ( isset( $_POST['lh_ajax'] ) ) {
		wp_send_json( $ok ? array( 'ok' => true, 'url' => $t['thanks'] ) : array( 'ok' => false, 'code' => $code ), $ok ? 200 : ( 'rate' === $code ? 429 : 400 ) );
	}
	$ref = wp_get_referer();
	wp_safe_redirect( $ok ? home_url( $t['thanks'] ) : ( $ref ? $ref : home_url( '/' ) ) . '#' . ( 'en' === $d['lang'] ? 'book' : 'agendar' ) );
	exit;
}

function lh_lead_handle() {
	list( $d, $err ) = lh_lead_clean( wp_unslash( $_POST ) );

	// Antispam. Un bot recibe un "ok" falso para que no insista: no se guarda ni se avisa.
	$elapsed = isset( $_POST['lh_e'] ) ? (float) $_POST['lh_e'] : 0;
	if ( ! empty( $_POST['lh_site'] ) || $elapsed < 2 ) {
		lh_lead_reply( true, '', $d );
	}
	if ( $err ) {
		lh_lead_reply( false, $err, $d );
	}
	$ip   = md5( ( $_SERVER['REMOTE_ADDR'] ?? '' ) . wp_salt() );
	$hits = (int) get_transient( "lh_lead_ip_$ip" );
	$all  = (int) get_transient( 'lh_lead_all' );
	if ( $hits >= 5 || $all >= 60 ) {
		lh_lead_reply( false, 'rate', $d );
	}
	set_transient( "lh_lead_ip_$ip", $hits + 1, HOUR_IN_SECONDS );
	set_transient( 'lh_lead_all', $all + 1, HOUR_IN_SECONDS );
	if ( get_transient( 'lh_lead_dup_' . md5( $d['email'] ) ) ) {
		lh_lead_reply( true, '', $d ); // mismo correo hace minutos: doble clic, no se duplica
	}
	set_transient( 'lh_lead_dup_' . md5( $d['email'] ), 1, 10 * MINUTE_IN_SECONDS );

	$id = wp_insert_post( array(
		'post_type'   => 'lh_lead',
		'post_status' => 'private',
		'post_title'  => $d['name'] . ' · ' . $d['company'],
	), true );
	if ( is_wp_error( $id ) || ! $id ) {
		error_log( 'lh_lead: no se pudo guardar el envío' );
		lh_lead_reply( false, 'send', $d );
	}
	$referer = wp_get_referer();
	foreach ( $d as $k => $v ) {
		if ( '' !== $v ) {
			update_post_meta( $id, "_lh_$k", $v );
		}
	}
	update_post_meta( $id, '_lh_page', $referer ? $referer : '' );

	$sent = lh_lead_notify( $id, $d, $referer );
	update_post_meta( $id, '_lh_mail', $sent ? 'sent' : 'failed' );
	if ( ! $sent ) {
		error_log( 'lh_lead: el aviso por correo del lead ' . $id . ' no salió (el envío quedó guardado)' );
	}
	do_action( 'lh_lead_saved', $id, $d );
	lh_lead_reply( true, '', $d );
}
add_action( 'admin_post_nopriv_lh_lead', 'lh_lead_handle' );
add_action( 'admin_post_lh_lead', 'lh_lead_handle' );

/** Correo al administrador del sitio. Responder al correo reenvía directo al lead. */
function lh_lead_notify( $id, $d, $referer = '' ) {
	$to   = get_option( 'admin_email' );
	$line = function ( $label, $v ) {
		return $v ? "$label: $v\n" : '';
	};
	$body  = "Nuevo lead desde el formulario del sitio.\n\n";
	$body .= $line( 'Nombre', $d['name'] ) . $line( 'Negocio', $d['company'] ) . $line( 'Correo', $d['email'] ) . $line( 'Teléfono', $d['phone'] )
		. $line( 'Ciudad', $d['city'] ) . $line( 'Idioma de la página', 'en' === $d['lang'] ? 'Inglés' : 'Español' ) . $line( 'Página', $referer );
	$attr = '';
	foreach ( LH_LEAD_ATTR as $k ) {
		$attr .= $line( $k, $d[ $k ] );
	}
	if ( $attr ) {
		$body .= "\nDe qué anuncio llegó:\n$attr";
	}
	$body .= "\nGuardado en WordPress: " . admin_url( "post.php?post=$id&action=edit" ) . "\n";
	$headers = array( 'Content-Type: text/plain; charset=UTF-8', 'Reply-To: ' . $d['name'] . ' <' . $d['email'] . '>' );
	return wp_mail( $to, 'Nuevo lead: ' . $d['name'] . ' (' . $d['company'] . ', ' . $d['city'] . ')', $body, $headers );
}

/* Si wp_mail falla, deja el motivo en el registro de errores. */
add_action( 'wp_mail_failed', function ( $e ) {
	error_log( 'lh_lead wp_mail_failed: ' . $e->get_error_message() );
} );

/* Remitente claro: el dominio del propio sitio. */
add_filter( 'wp_mail_from_name', function ( $n ) {
	return 'wordpress' === strtolower( $n ) ? get_bloginfo( 'name' ) : $n;
} );

/* ---------- Panel: lista y ficha de solo lectura ---------- */
add_filter( 'manage_lh_lead_posts_columns', function () {
	return array( 'cb' => '<input type="checkbox">', 'title' => 'Lead', 'lh_email' => 'Correo', 'lh_phone' => 'Teléfono', 'lh_city' => 'Ciudad', 'lh_lang' => 'Idioma', 'lh_mail' => 'Aviso por correo', 'date' => 'Fecha' );
} );
add_action( 'manage_lh_lead_posts_custom_column', function ( $col, $id ) {
	$k = str_replace( 'lh_', '', $col );
	$v = get_post_meta( $id, "_lh_$k", true );
	if ( 'mail' === $k ) {
		echo 'sent' === $v ? 'Enviado' : ( 'failed' === $v ? '<strong style="color:#b32d2e">No salió</strong>' : '-' );
	} elseif ( 'lang' === $k ) {
		echo 'en' === $v ? 'EN' : 'ES';
	} else {
		echo esc_html( $v );
	}
}, 10, 2 );
add_action( 'add_meta_boxes_lh_lead', function () {
	add_meta_box( 'lh_lead_data', 'Datos del envío', function ( $p ) {
		$rows = array( 'name' => 'Nombre', 'company' => 'Negocio', 'email' => 'Correo', 'phone' => 'Teléfono', 'city' => 'Ciudad', 'lang' => 'Idioma', 'page' => 'Página', 'mail' => 'Aviso por correo' );
		foreach ( LH_LEAD_ATTR as $k ) {
			$rows[ $k ] = $k;
		}
		echo '<table class="widefat striped"><tbody>';
		foreach ( $rows as $k => $label ) {
			$v = get_post_meta( $p->ID, "_lh_$k", true );
			if ( '' !== $v ) {
				echo '<tr><th style="width:180px">' . esc_html( $label ) . '</th><td>' . esc_html( $v ) . '</td></tr>';
			}
		}
		echo '</tbody></table>';
	}, 'lh_lead', 'normal', 'high' );
} );

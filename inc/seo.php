<?php
/**
 * SEO and GEO (generative engine optimization), without an SEO plugin.
 *
 * One source of truth for the business facts (lh_seo()), in both languages, feeds:
 * document titles, meta descriptions, canonical, Open Graph / Twitter, JSON-LD and /llms.txt.
 * Page excerpts override the default descriptions, so they stay editable in WordPress.
 * Indexing itself is WordPress's call: on staging "Discourage search engines" stays on.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Business facts and default copy for the current language (or the one asked for).
 */
function lh_seo( $lang = null ) {
	$en = $lang ? 'en' === $lang : lh_is_en();
	return $en ? array(
		'lang'        => 'en',
		'locale'      => 'en_US',
		'home_title'  => 'Meta Ads for Custom Closet Companies in the US | Luis Henao',
		'home_desc'   => lh_f( 'Custom Closet Estimate System: pre-qualified homeowners in your zone, one closet business per zone, 3 guarantees in writing. Founder rate {price}/mo.' ),
		'blog_title'  => 'Blog: ideas to sell more closets | Luis Henao',
		'blog_desc'   => 'What I learn running Meta Ads for custom closet companies in the US. No fluff, just numbers.',
		'job'         => 'Meta Ads specialist for custom closet companies',
		'service'     => 'Meta Ads lead generation for custom closet companies',
		'service_desc' => 'Custom Closet Estimate System: Meta Ads for independent custom closet companies in the US, shown only to homeowners in the service area. Homeowners share area, budget, product and style before booking an estimate on the owner’s calendar.',
		'offer'       => lh_f( '{mechanism}: pre-qualified homeowners in your zone (a short form asks for product and budget first), automatic follow-up until the estimate is booked, an alert when a homeowner books, a board by stage, reminders on every quote, a calendar connected to Google Calendar, {ads} new ads a month (2 images, 1 carousel, 1 video), numbers reviewed every 7 to 10 days and a monthly report. Bonuses: one-page website, Google Maps profile tune-up (first {spots_total} businesses) and the CRM included the first year. {months}-month agreement that renews for {months} more, no month-to-month. Ad budget ({budget}/mo) is paid by the client directly to Meta; usage costs of the automation tools (like text messages) are paid directly to the platform. One closet business per zone ({zone} miles). Guarantees: ads live in {impl_days} days or the first month back; {guar_home} pre-qualified homeowners within {guar_days} days of ads going live, with the {budget} ad budget active, or the third month of service free; the ad account, creatives and contacts belong to the client. No sales or revenue are guaranteed. Full terms on the Guarantee Terms page.' ),
		'og_image'    => 'og-en.jpg',
	) : array(
		'lang'        => 'es',
		'locale'      => 'es_MX',
		'home_title'  => 'Meta Ads para negocios de custom closets en USA | Luis Henao',
		'home_desc'   => lh_f( 'Sistema de Estimates para Custom Closets: homeowners prefiltrados de tu zona, un solo negocio de closets por zona, 3 garantías por escrito. Tarifa de fundador {price}/mes.' ),
		'blog_title'  => 'Blog: ideas para vender más closets | Luis Henao',
		'blog_desc'   => 'Lo que aprendo corriendo Meta Ads para negocios de custom closets en USA. Sin humo, con números.',
		'job'         => 'Especialista en Meta Ads para negocios de custom closets',
		'service'     => 'Generación de leads con Meta Ads para negocios de custom closets',
		'service_desc' => 'Sistema de Estimates para Custom Closets: Meta Ads para negocios independientes de custom closets en USA, solo para homeowners de su zona. Los homeowners dicen zona, presupuesto, producto y estilo antes de agendar el estimate en el calendario del dueño.',
		'offer'       => lh_f( '{mechanism}: homeowners prefiltrados de tu zona (un formulario corto pregunta producto y presupuesto antes), seguimiento automático hasta agendar el estimate, aviso cuando un homeowner agenda, tablero por etapa, recordatorios en cada propuesta, agenda conectada a Google Calendar, {ads} anuncios nuevos al mes (2 imágenes, 1 carrusel, 1 video), revisión de números cada 7 a 10 días y reporte mensual. Bonos: página web de una sola página, ajuste del perfil de Google Maps (primeros {spots_total} negocios) y el CRM incluido el primer año. Acuerdo de {months} meses que se renueva por {months} más, sin mes a mes. La pauta ({budget}/mes) la paga el cliente directo a Meta; los costos de uso de las herramientas de automatización (como los mensajes de texto) se pagan directo a la plataforma. Un solo negocio de closets por zona ({zone} millas). Garantías: anuncios en vivo en {impl_days} días o se devuelve el primer mes; {guar_home} homeowners prefiltrados en {guar_days} días desde que salen los anuncios, con la pauta de {budget} activa, o el tercer mes de servicio gratis; la cuenta de anuncios, los creativos y los contactos son del cliente. No se garantizan ventas ni ingresos. Condiciones completas en la página Condiciones de las garantías.' ),
		'og_image'    => 'og-es.jpg',
	);
}

/** URL of the home page in a language (Polylang aware). */
function lh_home_url( $lang = null ) {
	$lang = $lang ?: lh_seo()['lang'];
	return function_exists( 'pll_home_url' ) ? pll_home_url( $lang ) : home_url( '/' );
}

/** Canonical URL of the current view, or '' when there isn't a meaningful one. */
function lh_canonical() {
	if ( is_front_page() ) {
		return lh_home_url();
	}
	if ( is_singular() ) {
		return wp_get_canonical_url() ?: get_permalink();
	}
	if ( is_home() ) {
		$id = (int) get_option( 'page_for_posts' );
		$url = $id ? get_permalink( function_exists( 'pll_get_post' ) ? ( pll_get_post( $id ) ?: $id ) : $id ) : home_url( '/' );
		$paged = (int) get_query_var( 'paged' );
		return $paged > 1 ? trailingslashit( $url ) . user_trailingslashit( "page/$paged", 'paged' ) : $url;
	}
	if ( is_category() || is_tag() || is_tax() ) {
		$link = get_term_link( get_queried_object() );
		return is_wp_error( $link ) ? '' : $link;
	}
	return '';
}

/** Meta description: the page's own excerpt when it has one, else the defaults above. */
function lh_description() {
	$s = lh_seo();
	if ( is_front_page() ) {
		$id = (int) get_queried_object_id();
		return $id && has_excerpt( $id ) ? get_the_excerpt( $id ) : $s['home_desc'];
	}
	if ( is_home() ) {
		return $s['blog_desc'];
	}
	if ( is_singular() ) {
		$post = get_queried_object();
		$text = has_excerpt( $post ) ? $post->post_excerpt : wp_strip_all_tags( strip_shortcodes( excerpt_remove_blocks( $post->post_content ) ) );
		$text = trim( preg_replace( '/\s+/', ' ', $text ) );
		// Google shows about 155 characters: cut on a word boundary only when longer.
		return mb_strlen( $text ) > 158 ? rtrim( mb_substr( $text, 0, mb_strrpos( mb_substr( $text, 0, 155 ), ' ' ) ), ',;:' ) . '…' : $text;
	}
	if ( is_category() || is_tag() ) {
		return wp_strip_all_tags( term_description() );
	}
	return '';
}

// Titles: "Page | Luis Henao", with a keyword title on the home and the blog.
add_filter( 'document_title_separator', fn() => '|' );
add_filter( 'pre_get_document_title', function ( $title ) {
	if ( is_front_page() ) {
		return lh_seo()['home_title'];
	}
	if ( is_home() && ! is_paged() ) {
		return lh_seo()['blog_title'];
	}
	// Posts can carry a shorter title for Google than their H1 (set by content-sync from seo_title).
	if ( is_singular() && ( $seo = get_post_meta( get_queried_object_id(), '_lh_seo_title', true ) ) ) {
		return $seo;
	}
	return $title;
} );
add_filter( 'document_title_parts', function ( $parts ) {
	unset( $parts['tagline'] );
	$parts['site'] = 'Luis Henao';
	return $parts;
} );

// Core prints the canonical only on singular views; the theme covers the rest.
add_action( 'wp_head', function () {
	if ( ! is_singular() && ( $url = lh_canonical() ) ) {
		printf( '<link rel="canonical" href="%s">' . "\n", esc_url( $url ) );
	}
}, 1 );

// Description, Open Graph and Twitter.
add_action( 'wp_head', function () {
	$s     = lh_seo();
	$desc  = lh_description();
	$url   = lh_canonical();
	$title = wp_get_document_title();
	$img   = get_theme_file_uri( 'assets/img/' . $s['og_image'] );
	$img_w = 1200;
	$img_h = 630;
	if ( is_singular() && ! is_front_page() && has_post_thumbnail() ) {
		$src = wp_get_attachment_image_src( get_post_thumbnail_id(), '1536x1536' );
		if ( $src ) {
			list( $img, $img_w, $img_h ) = $src;
		}
	}
	$tags = array(
		array( 'name', 'description', $desc ),
		array( 'property', 'og:type', is_singular( 'post' ) ? 'article' : 'website' ),
		array( 'property', 'og:site_name', 'Luis Henao' ),
		array( 'property', 'og:locale', $s['locale'] ),
		array( 'property', 'og:locale:alternate', lh_seo( 'en' === $s['lang'] ? 'es' : 'en' )['locale'] ),
		array( 'property', 'og:title', $title ),
		array( 'property', 'og:description', $desc ),
		array( 'property', 'og:url', $url ),
		array( 'property', 'og:image', $img ),
		array( 'property', 'og:image:width', $img_w ),
		array( 'property', 'og:image:height', $img_h ),
		array( 'name', 'twitter:card', 'summary_large_image' ),
	);
	if ( is_singular( 'post' ) ) {
		$tags[] = array( 'property', 'article:published_time', get_the_date( 'c' ) );
		$tags[] = array( 'property', 'article:modified_time', get_the_modified_date( 'c' ) );
	}
	foreach ( $tags as $t ) {
		if ( '' !== (string) $t[2] ) {
			printf( '<meta %s="%s" content="%s">' . "\n", $t[0], esc_attr( $t[1] ), esc_attr( $t[2] ) );
		}
	}
}, 2 );

// Thank-you pages are only for people who just applied: keep them out of search results and sitemaps.
const LH_NOINDEX_PAGES = array( 'gracias', 'thank-you' );
add_filter( 'wp_robots', function ( $robots ) {
	if ( is_page( LH_NOINDEX_PAGES ) ) {
		$robots['noindex'] = true;
		if ( empty( $robots['nofollow'] ) ) {
			$robots['follow'] = true;
		}
	}
	return $robots;
} );
add_filter( 'wp_sitemaps_posts_query_args', function ( $args, $post_type ) {
	if ( 'page' === $post_type ) {
		$ids = get_posts( array( 'post_type' => 'page', 'post_name__in' => LH_NOINDEX_PAGES, 'fields' => 'ids', 'numberposts' => -1, 'lang' => '' ) );
		$args['post__not_in'] = array_merge( $args['post__not_in'] ?? array(), $ids );
	}
	return $args;
}, 10, 2 );

// x-default for visitors in other languages: the English site.
add_filter( 'pll_rel_hreflang_attributes', function ( $hreflangs ) {
	if ( isset( $hreflangs['en'] ) && ! isset( $hreflangs['x-default'] ) ) {
		$hreflangs['x-default'] = $hreflangs['en'];
	}
	return $hreflangs;
} );

/**
 * FAQ pairs read from the page's own Details blocks, so the schema always matches what's on the page.
 */
function lh_faq_from_blocks( $blocks ) {
	$out = array();
	foreach ( $blocks as $b ) {
		if ( 'core/details' === $b['blockName'] ) {
			$html = render_block( $b );
			if ( preg_match( '#<summary[^>]*>(.*?)</summary>(.*)</details>#s', $html, $m ) ) {
				$q = trim( wp_strip_all_tags( $m[1] ) );
				$a = trim( wp_strip_all_tags( preg_replace( '#<p class="lh-faq-go">.*?</p>#s', '', $m[2] ) ) );
				if ( $q && $a ) {
					$out[] = array( $q, $a );
				}
			}
		} elseif ( ! empty( $b['innerBlocks'] ) ) {
			$out = array_merge( $out, lh_faq_from_blocks( $b['innerBlocks'] ) );
		}
	}
	return $out;
}

/**
 * JSON-LD graph: who Luis is, what he sells, the site and the current page.
 * Written for search engines and for AI answer engines, which lean on explicit entities.
 */
function lh_schema() {
	$s       = lh_seo();
	$home    = lh_home_url();
	$person  = $home . '#person';
	$service = $home . '#service';
	$site    = $home . '#website';
	$url     = lh_canonical() ?: $home;
	$states  = array( 'Florida', 'Texas', 'Arizona' );

	$graph = array(
		array(
			'@type'         => 'Person',
			'@id'           => $person,
			'name'          => 'Luis Henao',
			'jobTitle'      => $s['job'],
			'image'         => get_theme_file_uri( 'assets/img/luis-retrato.webp' ),
			'url'           => $home,
			'knowsLanguage' => array( 'es', 'en' ),
			'homeLocation'  => array( '@type' => 'Country', 'name' => 'Colombia' ),
			'knowsAbout'    => array( 'Meta Ads', 'Facebook Ads', 'Instagram Ads', 'Lead generation', 'Lead qualification', 'GoHighLevel', 'Custom closets', 'Home improvement marketing' ),
		),
		array(
			'@type'             => 'Service',
			'@id'               => $service,
			'name'              => $s['service'],
			'serviceType'       => 'Meta Ads lead generation',
			'description'       => $s['service_desc'],
			'provider'          => array( '@id' => $person ),
			'audience'          => array( '@type' => 'BusinessAudience', 'audienceType' => 'Independent custom closet companies' ),
			'areaServed'        => array_map( fn( $st ) => array( '@type' => 'State', 'name' => $st, 'containedInPlace' => array( '@type' => 'Country', 'name' => 'United States' ) ), $states ),
			'availableLanguage' => array( 'es', 'en' ),
			'offers'            => array(
				'@type'              => 'Offer',
				'name'               => 'en' === $s['lang'] ? 'Custom Closet Estimate System (founder price)' : 'Sistema de Estimates para Custom Closets (precio de fundador)',
				'description'        => $s['offer'],
				'price'              => (string) lh_pricing()['tier']['price'],
				'priceCurrency'      => 'USD',
				'priceSpecification' => array( '@type' => 'UnitPriceSpecification', 'price' => (string) lh_pricing()['tier']['price'], 'priceCurrency' => 'USD', 'unitText' => 'MONTH', 'referenceQuantity' => array( '@type' => 'QuantitativeValue', 'value' => 1, 'unitCode' => 'MON' ) ),
				'url'                => $home . ( 'en' === $s['lang'] ? '#price' : '#precio' ),
			),
		),
		array(
			'@type'      => 'WebSite',
			'@id'        => $site,
			'url'        => $home,
			'name'       => 'Luis Henao',
			'inLanguage' => $s['lang'],
			'publisher'  => array( '@id' => $person ),
		),
	);

	$page = array(
		'@type'       => is_home() ? 'CollectionPage' : ( is_page( array( 'about', 'sobre-mi' ) ) ? 'AboutPage' : 'WebPage' ),
		'@id'         => $url . '#webpage',
		'url'         => $url,
		'name'        => wp_get_document_title(),
		'description' => lh_description(),
		'inLanguage'  => $s['lang'],
		'isPartOf'    => array( '@id' => $site ),
	);
	if ( is_front_page() ) {
		$page['about']      = array( '@id' => $service );
		$page['mainEntity'] = array( '@id' => $service );
	}

	if ( is_singular() ) {
		$post = get_queried_object();
		$faq  = lh_faq_from_blocks( parse_blocks( $post->post_content ) );
		if ( $faq ) {
			$graph[] = array(
				'@type'      => 'FAQPage',
				'@id'        => $url . '#faq',
				'inLanguage' => $s['lang'],
				'isPartOf'   => array( '@id' => $url . '#webpage' ),
				'mainEntity' => array_map( fn( $qa ) => array(
					'@type'          => 'Question',
					'name'           => $qa[0],
					'acceptedAnswer' => array( '@type' => 'Answer', 'text' => $qa[1] ),
				), $faq ),
			);
		}
		if ( ! is_front_page() ) {
			$crumbs = array( array( 'en' === $s['lang'] ? 'Home' : 'Inicio', $home ) );
			if ( is_singular( 'post' ) ) {
				$blog_id = (int) get_option( 'page_for_posts' );
				$blog_id = function_exists( 'pll_get_post' ) ? ( pll_get_post( $blog_id ) ?: $blog_id ) : $blog_id;
				if ( $blog_id ) {
					$crumbs[] = array( 'Blog', get_permalink( $blog_id ) );
				}
			}
			$crumbs[]           = array( get_the_title( $post ), $url );
			$page['breadcrumb'] = array( '@id' => $url . '#breadcrumb' );
			$graph[]            = array(
				'@type'           => 'BreadcrumbList',
				'@id'             => $url . '#breadcrumb',
				'itemListElement' => array_map( fn( $c, $i ) => array( '@type' => 'ListItem', 'position' => $i + 1, 'name' => $c[0], 'item' => $c[1] ), $crumbs, array_keys( $crumbs ) ),
			);
		}
		if ( is_singular( 'post' ) ) {
			$article = array(
				'@type'            => 'BlogPosting',
				'@id'              => $url . '#article',
				'headline'         => get_the_title( $post ),
				'description'      => lh_description(),
				'datePublished'    => get_the_date( 'c', $post ),
				'dateModified'     => get_the_modified_date( 'c', $post ),
				'inLanguage'       => $s['lang'],
				'author'           => array( '@id' => $person ),
				'publisher'        => array( '@id' => $person ),
				'mainEntityOfPage' => array( '@id' => $url . '#webpage' ),
			);
			if ( has_post_thumbnail( $post ) ) {
				$article['image'] = wp_get_attachment_image_url( get_post_thumbnail_id( $post ), '1536x1536' );
			}
			$graph[] = $article;
		}
	}
	$graph[] = $page;

	return array( '@context' => 'https://schema.org', '@graph' => $graph );
}

add_action( 'wp_head', function () {
	if ( is_404() || is_search() ) {
		return;
	}
	echo '<script type="application/ld+json">' . wp_json_encode( lh_schema(), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . "</script>\n";
}, 3 );

/**
 * /llms.txt: a plain summary of the business for AI assistants (llmstxt.org format), both languages.
 */
function lh_llms_txt() {
	$es   = lh_seo( 'es' );
	$en   = lh_seo( 'en' );
	$h_es = lh_home_url( 'es' );
	$h_en = lh_home_url( 'en' );
	$page = function ( $slug, $lang ) {
		$p = get_page_by_path( $slug );
		if ( $p && function_exists( 'pll_get_post' ) ) {
			$p = get_post( pll_get_post( $p->ID, $lang ) ?: $p->ID );
		}
		return $p ? get_permalink( $p ) : '';
	};
	$blog_es = get_permalink( (int) get_option( 'page_for_posts' ) );
	$blog_en = function_exists( 'pll_get_post' ) ? get_permalink( pll_get_post( (int) get_option( 'page_for_posts' ), 'en' ) ) : '';
	$about_es = $page( 'sobre-mi', 'es' );
	$about_en = $page( 'sobre-mi', 'en' );
	// The sales page is now the home page; the old landing URLs redirect there.
	$landing_es = '';
	$landing_en = '';
	$articles   = function ( $lang, $heading ) {
		$posts = get_posts( array( 'post_type' => 'post', 'numberposts' => 20, 'lang' => $lang ) );
		if ( ! $posts ) {
			return array();
		}
		$out = array( '', "### $heading", '' );
		foreach ( $posts as $p ) {
			$out[] = '- [' . get_the_title( $p ) . '](' . get_permalink( $p ) . '): ' . wp_strip_all_tags( get_the_excerpt( $p ) );
		}
		return $out;
	};

	$lines = array(
		'# Luis Henao',
		'',
		'> ' . $en['service_desc'] . ' Bilingual (English and Spanish), based in Colombia and working on US hours. Serves Florida, Texas and Arizona.',
		'',
		'## Offer',
		'',
		'- ' . $en['offer'],
		'- Founder rate: ' . lh_usd( lh_pricing()['tier']['price'] ) . ' a month for the first ' . lh_offer()['spots_total'] . ' businesses only (regular value ' . lh_usd( lh_offer()['regular_price'] ) . ' a month). No end date, no ladder. The rate stays the same while the subscription stays active.',
		'- No guaranteed sales or revenue. Guarantees apply under the conditions described.',
		'- Best fit: independent custom closet businesses in the US with finished projects, able to spend ' . lh_usd( lh_offer()['min_spend'] ) . '/mo or more on ads. Not for national franchises.',
		'- One action: request a short call (short form with name, business, email, phone and city; Luis then writes back).',
		'',
		'## English',
		'',
		"- [Home]($h_en): Meta Ads for custom closet companies in the US",
	);
	if ( $blog_en ) {
		$lines[] = "- [Blog]($blog_en): ideas to sell more closets";
	}
	if ( $about_en ) {
		$lines[] = "- [About]($about_en)";
	}
	if ( $landing_en ) {
		$lines[] = "- [Leads for custom closet companies]($landing_en): the offer, guarantees and price";
	}
	$lines = array_merge( $lines, $articles( 'en', 'Articles' ) );
	$lines = array_merge( $lines, array(
		'',
		'## Español',
		'',
		'> ' . $es['service_desc'],
		'',
		"- [Inicio]($h_es): Meta Ads para negocios de custom closets en USA",
		"- [Blog]($blog_es): ideas para vender más closets",
	) );
	if ( $about_es ) {
		$lines[] = "- [Sobre mí]($about_es)";
	}
	if ( $landing_es ) {
		$lines[] = "- [Clientes para negocios de custom closets]($landing_es): la oferta, comparada con Angi, Thumbtack y los referidos";
	}
	$lines = array_merge( $lines, $articles( 'es', 'Artículos' ) );
	return implode( "\n", $lines ) . "\n";
}

add_action( 'parse_request', function ( $wp ) {
	$path = trim( (string) wp_parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH ), '/' );
	if ( 'llms.txt' !== $path ) {
		return;
	}
	status_header( 200 );
	header( 'Content-Type: text/plain; charset=utf-8' );
	header( 'X-Robots-Tag: noindex' );
	echo lh_llms_txt(); // phpcs:ignore WordPress.Security.EscapeOutput -- plain text built from trusted strings.
	exit;
}, 0 );

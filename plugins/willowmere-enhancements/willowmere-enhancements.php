<?php
/**
 * Plugin Name: Willowmere Gardens enhancements
 * Description: A search description, a concept-site label and clean, licensed gallery photos in place of the repeated watermarked one. Built by Taje Thomas.
 * Version: 2.1.1
 * Author: Taje Thomas
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
define( 'TAJE_SITE_DESC', 'Willowmere Gardens: hire a private garden lawn for weddings, parties and family events, with easy booking enquiries and a referral programme. A concept site. Designed and Developed by Tajé Pierre André Thomas.' );
define( 'TAJE_SITE_IMG', '' );

/* ---- Shared portfolio polish: search description + concept label ---- */
if ( ! function_exists( 'taje_polish_meta' ) ) {
	function taje_polish_desc() {
		$d = TAJE_SITE_DESC;
		if ( is_singular() && ! is_front_page() ) {
			$p = get_queried_object();
			$t = '';
			if ( $p && ! empty( $p->post_excerpt ) ) {
				$t = $p->post_excerpt;
			} elseif ( $p && ! empty( $p->post_content ) ) {
				$t = $p->post_content;
			}
			$t = trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( strip_shortcodes( $t ) ) ) );
			if ( strlen( $t ) > 60 ) {
				$d = wp_html_excerpt( $t, 155, '…' );
			}
		}
		return $d;
	}
	function taje_polish_meta() {
		if ( is_admin() ) {
			return;
		}
		$d     = esc_attr( taje_polish_desc() );
		$title = esc_attr( wp_get_document_title() );
		echo "\n" . '<meta name="description" content="' . esc_attr( $d ) . '">' . "\n";
		echo '<meta property="og:title" content="' . esc_attr( $title ) . '">' . "\n" . '<meta property="og:description" content="' . esc_attr( $d ) . '">' . "\n";
		echo '<meta property="og:type" content="website">' . "\n" . '<meta property="og:site_name" content="' . esc_attr( get_bloginfo( 'name' ) ) . "\">\n";
		if ( TAJE_SITE_IMG ) {
			echo '<meta property="og:image" content="' . esc_url( home_url( TAJE_SITE_IMG ) ) . "\">\n<meta name=\"twitter:card\" content=\"summary_large_image\">\n";
		}
	}
	add_action( 'wp_head', 'taje_polish_meta', 1 );

	function taje_polish_label() {
		if ( is_admin() ) {
			return;
		}
		echo '<div class="taje-concept-note" role="note"><span>Concept site</span> Designed and Developed by Tajé Pierre André Thomas as a portfolio piece. Names, prices and orders are samples; nothing here is a real business or takes real payments.</div>';
		echo '<style>.taje-concept-note{background:#14141a;color:#ececf1;font:500 13px/1.5 system-ui,-apple-system,"Segoe UI",sans-serif;text-align:center;padding:12px 16px;margin:0}.taje-concept-note span{display:inline-block;background:#ececf1;color:#14141a;font-weight:700;letter-spacing:.04em;text-transform:uppercase;font-size:11px;padding:2px 8px;border-radius:999px;margin-right:6px}</style>';
	// Dropdown parents that link to "#": point them at their first sub-page so tapping them goes somewhere.
		echo '<script>document.querySelectorAll(\'li.menu-item-has-children > a[href="#"]\').forEach(function(a){var s=a.parentNode.querySelector(".sub-menu a[href]:not([href=\\"#\\"])");if(s){a.setAttribute("href",s.getAttribute("href"));}});</script>';
	}
	add_action( 'wp_footer', 'taje_polish_label', 99 );

	// Status of the one-time clean-ups (counts only), for checking the changes went through.
	add_action(
		'template_redirect',
		function () {
			if ( ! isset( $_GET['taje_polish_report'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only query value used for display; nothing is saved.
				return;
			}
			global $wpdb;
			$rows = $wpdb->get_results( "SELECT option_name, option_value FROM {$wpdb->options} WHERE option_name LIKE 'taje\\_%\\_v1'", ARRAY_A );
			wp_send_json(
				array(
					'site'   => get_bloginfo( 'name' ),
					'polish' => '1.0.0',
					'runs'   => $rows,
				)
			);
		}
	);
}

/* ---- Gallery: swap the repeated watermarked stock photo for two different licensed photos ---- */
if ( ! defined( 'TAJE_WM_ASSETS' ) ) {
	define( 'TAJE_WM_ASSETS', plugin_dir_url( __FILE__ ) . 'willowmere-assets/' );
}
function taje_wm_fix_html( $html ) {
	if ( stripos( $html, '<html' ) === false ) {
		return $html;
	}
	// Gallery photos: the old site showed one watermarked Dreamstime photo twice (once directly,
	// once as the stand-in for a missing upload). Each slot now gets its own licensed photo.
	$map = array(
		'chippers-green-lawn-feature' => array( 'wm-garden-lawn.jpg', 'A wide garden lawn framed by tall trees and flowering shrubs' ),
		'78426893'                    => array( 'wm-marquee-lawn.jpg', 'A large white marquee on a striped lawn with guests' ),
	);
	// Leave the before/after slider alone: it draws its own scenes.
	$keep = array();
	$html = preg_replace_callback(
		'#<div class="wm-ba">.*?</div>#s',
		function ( $m ) use ( &$keep ) {
			$keep[] = $m[0];
			return '<!--taje-wm-keep-' . ( count( $keep ) - 1 ) . '-->';
		},
		$html
	);
	$html = preg_replace_callback(
		'/<img\b[^>]*>/i',
		function ( $m ) use ( $map ) {
			$tag = $m[0];
			foreach ( $map as $needle => $p ) {
				if ( strpos( $tag, $needle ) === false ) {
					continue;
				}
				$tag = preg_replace( '/\s(srcset|sizes|data-srcset|data-sizes|data-src)="[^"]*"/i', '', $tag );
				$tag = preg_replace( '/\ssrc="[^"]*"/i', ' src="' . esc_url( TAJE_WM_ASSETS . $p[0] ) . '"', $tag );
				if ( preg_match( '/\salt="[^"]*"/i', $tag ) ) {
					$tag = preg_replace( '/\salt="[^"]*"/i', ' alt="' . esc_attr( $p[1] ) . '"', $tag );
				} else {
					$tag = str_replace( '<img', '<img alt="' . esc_attr( $p[1] ) . '"', $tag );
				}
				break;
			}
			return $tag;
		},
		$html
	);
	foreach ( $keep as $i => $block ) {
		$html = str_replace( '<!--taje-wm-keep-' . $i . '-->', $block, $html );
	}
	// The footer script's fallback photo and any CSS background still pointing at the watermarked file.
	$old  = '/wp-content/uploads/2023/01/landscape-grass-field-green-environment-public-park-use-as-natural-background-backdrop-78426893.jpg';
	$new  = wp_make_link_relative( TAJE_WM_ASSETS . 'wm-garden-lawn.jpg' );
	$html = str_replace( array( $old, str_replace( '/', '\\/', $old ) ), array( $new, str_replace( '/', '\\/', $new ) ), $html );
	// Gallery wording left over from the old lawn-care version of the site.
	$copy = array(
		'A look at lawns and gardens we care for across Kingston, St Andrew and beyond.' => 'A look at the lawn, from an open green to a full event set-up.',
		'Estate lawn · weekly mowing'               => 'The lawn · open and level',
		'Estate lawn &middot; weekly mowing'        => 'The lawn &middot; open and level',
		'Park field · aeration &amp; reseed'        => 'Room for a marquee and guests',
		'Park field &middot; aeration &amp; reseed' => 'Room for a marquee and guests',
		'Park field · aeration & reseed'            => 'Room for a marquee and guests',
		'Weed &amp; feed · 6 weeks later'           => 'Soft, well-kept grass',
		'Weed &amp; feed &middot; 6 weeks later'    => 'Soft, well-kept grass',
		'Weed & feed · 6 weeks later'               => 'Soft, well-kept grass',
		'Every visit ends with photos so you can see exactly what was done, even when you are not home.' => 'Drag the slider to see the lawn empty and fully set up for an event.',
		// The badge said 4.9 while the reviews average 4.7 (5, 5 and 4 stars).
		'Rated 4.9 by local guests'                 => 'Rated 4.7 by local guests',
		// The footer credit, in the wording Taje chose.
		'Built by <strong>Taje Thomas</strong>'     => 'Designed and Developed by <strong>Tajé Pierre André Thomas</strong>',
		'Built by Taje Thomas'                      => 'Designed and Developed by Tajé Pierre André Thomas',
		// The third gallery photo is a close view of the grass, not a set-up.
		'Set up for a celebration'                  => 'Soft, level grass underfoot',
		// Name the PayPal test deposit that the booking enquiry offers once it is sent.
		'A deposit secures your booking, and the balance is due before your event.' => 'A 25% deposit secures your booking. You can pay it with PayPal’s test sandbox (no real money) right after you send your enquiry, and the balance is due before your event.',
	);
	// Web fonts swapping in late moved the whole hero down; keep the first paint's fonts instead.
	$html = preg_replace( '#(fonts\.googleapis\.com/css2?\?[^"\']*?)display=swap#', '$1display=optional', $html );
	// The logo link had no readable name for screen readers.
	$html = preg_replace( '/<a class="brand"(?![^>]*aria-label)/', '<a class="brand" aria-label="Willowmere Gardens home"', $html );
	return strtr( $html, $copy );
}
add_action(
	'template_redirect',
	function () {
		if ( is_admin() || wp_doing_ajax() || is_feed() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) ) {
			return;
		}
		ob_start( 'taje_wm_fix_html' );
	},
	0
);

/* ---- Home hero: keep the subtitle readable on phones (light text on the dark green hero) ---- */
add_action(
	'wp_footer',
	function () {
		if ( ! is_front_page() ) {
			return;
		}
		echo '<script>(function(){var h=document.querySelector("main h1");if(!h)return;var p=h.nextElementSibling;if(!p||p.tagName!=="P")return;var c=getComputedStyle(h).color.match(/\\d+/g);if(!c)return;var l=(0.2126*c[0]+0.7152*c[1]+0.0722*c[2])/255;if(l<0.7)return;p.style.color="rgba(255,255,255,.92)";p.style.textShadow="0 1px 2px rgba(0,0,0,.35)";var e=h.previousElementSibling;if(e&&e.tagName==="P"){e.style.setProperty("color","#ffd6de","important");e.style.setProperty("background","rgba(255,255,255,.12)","important");}})();</script>';
	},
	98
);

/* ---- A+ pass: readable section labels and a steadier page while it loads ---- */
add_action(
	'wp_head',
	function () {
		if ( is_admin() ) {
			return;
		}
		echo '<style>'
	// Pink section labels: darker text so they pass contrast on the pale pink pill.
		. '.pw-eyebrow{color:#9b2c45!important}'
	// Reserve space for the before/after scenes and gallery photos so nothing jumps as images arrive.
		. '.wm-ba{aspect-ratio:4/3;min-height:220px}'
		. 'main figure img{aspect-ratio:4/3;width:100%;height:auto;object-fit:cover}'
		. '</style>' . "\n";
	},
	99
);

<?php
/**
 * Plugin Name: Willowmere Gardens — Refresh
 * Description: Light visual refresh (type scale, buttons, cards, contrast, mobile tap targets) layered over the existing design, and a repair for the broken before/after slider using self-contained SVG scenes. Keeps the green colour scheme and every feature. Loads late so it wins the cascade; touches no existing files.
 * Version: 1.0
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ---- Self-contained SVG scenes for the before/after slider ---- */
function wm_refresh_empty_svg() {
	return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 520" preserveAspectRatio="xMidYMid slice">'
	. '<defs>'
	. '<linearGradient id="wmsky" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#bfe3cf"/><stop offset="1" stop-color="#eaf5ee"/></linearGradient>'
	. '<linearGradient id="wmgr" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#3a8a56"/><stop offset="1" stop-color="#184a2d"/></linearGradient>'
	. '</defs>'
	. '<rect width="800" height="520" fill="url(#wmsky)"/>'
	. '<circle cx="662" cy="104" r="44" fill="#fff6d8" opacity=".9"/>'
	. '<path d="M0 300 Q400 252 800 300 L800 520 L0 520 Z" fill="url(#wmgr)"/>'
	. '<ellipse cx="150" cy="330" rx="90" ry="24" fill="#2f7d4f" opacity=".45"/>'
	. '<ellipse cx="560" cy="360" rx="120" ry="28" fill="#2f7d4f" opacity=".4"/>'
	. '<rect x="96" y="246" width="9" height="58" rx="3" fill="#6b4a2b"/>'
	. '<circle cx="100" cy="232" r="38" fill="#2f7d4f"/><circle cx="124" cy="244" r="24" fill="#3a8a56"/>'
	. '</svg>';
}
function wm_refresh_setup_svg() {
	$lights = '';
	$xs     = array( 120, 200, 285, 375, 465, 555, 640 );
	$ys     = array( 104, 90, 80, 76, 80, 90, 104 );
	$count  = count( $xs );
	for ( $i = 0; $i < $count; $i++ ) {
		$lights .= '<circle cx="' . $xs[ $i ] . '" cy="' . $ys[ $i ] . '" r="5" fill="#fff2b8"/>';
	}
	$tables = '';
	$tx     = array( 150, 250, 585 );
	$ty     = array( 430, 398, 420 );
	$count  = count( $tx );
	for ( $i = 0; $i < $count; $i++ ) {
		$tables .= '<ellipse cx="' . $tx[ $i ] . '" cy="' . $ty[ $i ] . '" rx="30" ry="11" fill="#ffffff" opacity=".95"/>'
		. '<ellipse cx="' . $tx[ $i ] . '" cy="' . $ty[ $i ] . '" rx="30" ry="11" fill="none" stroke="#d8c7a8"/>'
		. '<circle cx="' . ( $tx[ $i ] - 26 ) . '" cy="' . $ty[ $i ] . '" r="5" fill="#eef3ec"/>'
		. '<circle cx="' . ( $tx[ $i ] + 26 ) . '" cy="' . $ty[ $i ] . '" r="5" fill="#eef3ec"/>';
	}
	return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 520" preserveAspectRatio="xMidYMid slice">'
	. '<defs>'
	. '<linearGradient id="wmsky2" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#bfe3cf"/><stop offset="1" stop-color="#eaf5ee"/></linearGradient>'
	. '<linearGradient id="wmgr2" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#3a8a56"/><stop offset="1" stop-color="#184a2d"/></linearGradient>'
	. '</defs>'
	. '<rect width="800" height="520" fill="url(#wmsky2)"/>'
	. '<path d="M60 118 Q400 58 740 118" fill="none" stroke="#cdecd8" stroke-width="2"/>'
	. $lights
	. '<path d="M0 300 Q400 252 800 300 L800 520 L0 520 Z" fill="url(#wmgr2)"/>'
		/* marquee */
	. '<path d="M300 300 L400 206 L500 300 Z" fill="#ffffff"/>'
	. '<path d="M300 300 q12 14 25 0 q12 14 25 0 q12 14 25 0 q12 14 25 0 q12 14 25 0 q12 14 25 0 q12 14 25 0 q12 14 25 0" fill="#ffffff"/>'
	. '<rect x="312" y="300" width="176" height="92" fill="#f7f4ec"/>'
	. '<rect x="312" y="300" width="176" height="92" fill="none" stroke="#d8c7a8"/>'
	. '<rect x="312" y="300" width="7" height="92" fill="#e4d8b6"/><rect x="481" y="300" width="7" height="92" fill="#e4d8b6"/>'
	. '<rect x="392" y="330" width="16" height="62" fill="#eadfbf"/>'
	. $tables
	. '</svg>';
}

/* ---- Head: fonts (safety) + refined CSS, loaded late ---- */
add_action(
	'wp_head',
	function () {
		echo '<link rel="preconnect" href="https://fonts.googleapis.com">' . "\n";
		echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>' . "\n";
		echo '<link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=Inter:wght@400;500;600;700&display=optional" rel="stylesheet">' . "\n"; // phpcs:ignore WordPress.WP.EnqueuedResources.NonEnqueuedStylesheet -- printed right after the preconnect hints so the fonts start loading early.
		?>
<style id="wm-refresh">
:root{--wm-green:#184a2d;--wm-green2:#2f7d4f;--wm-ink:#1f2937;--wm-cream:#f5f2ea;}
.wm-ba{overflow:hidden;border-radius:18px;}
.wm-ba img{width:100%;height:100%;object-fit:cover;display:block;}
/* Buttons: consistent rounded pills, touch-friendly, hover lift */
.wp-block-button__link,.wp-block-button a,.pw-btn,a.pw-btn,.button,button.pw-btn{
	border-radius:999px!important;font-weight:600!important;letter-spacing:.2px;
	min-height:50px;display:inline-flex;align-items:center;justify-content:center;
	padding:.75rem 1.6rem!important;transition:transform .15s ease,box-shadow .15s ease,background-color .15s ease;
}
.wp-block-button__link:hover,.pw-btn:hover,.button:hover{transform:translateY(-2px);box-shadow:0 10px 22px rgba(24,74,45,.22);}
/* Card polish: consistent border + hover lift across the host/service cards */
.pw-card,.wm-card,.wp-block-column.has-background{
	border:1px solid #e6ece7!important;border-radius:16px!important;
	transition:transform .18s ease,box-shadow .18s ease,border-color .18s ease;
}
.pw-card:hover,.wm-card:hover,.wp-block-column.has-background:hover{
	transform:translateY(-4px);box-shadow:0 16px 34px rgba(24,74,45,.12);border-color:#cfe0d4!important;
}
/* (No blanket paragraph recolour: the theme already reads well on light sections,
	and a global darken made the dark hero's subtitle hard to read.) */
/* Headline: tighten the serif display slightly */
h1,h2,.pw-h1,.pw-h2{letter-spacing:-.01em;}
/* Eyebrow pills stay legible */
.pw-eyebrow,.pw-pill{letter-spacing:.14em;}
/* Mobile: bigger tap targets, comfortable spacing */
@media (max-width:1024px){
	.wp-block-button__link,.pw-btn,.button{min-height:52px;width:auto;}
	.primary-menu-ul a,.nav-ul a,nav a{min-height:44px;display:flex;align-items:center;}
	.wm-ba{border-radius:14px;}
}
</style>
		<?php
	},
	999
);

/* ---- Footer: repair the broken before/after slider images ---- */
add_action(
	'wp_footer',
	function () {
		$empty = 'data:image/svg+xml,' . rawurlencode( wm_refresh_empty_svg() );
		$setup = 'data:image/svg+xml,' . rawurlencode( wm_refresh_setup_svg() );
		?>
<script>
(function(){
	var EMPTY = <?php echo wp_json_encode( $empty ); ?>;
	var SETUP = <?php echo wp_json_encode( $setup ); ?>;
	var PHOTO = <?php echo wp_json_encode( home_url( '/wp-content/uploads/2023/01/landscape-grass-field-green-environment-public-park-use-as-natural-background-backdrop-78426893.jpg' ) ); ?>;
	var MISS = /chippers-green-lawn-feature/i;
	function fixImgs(){
	/* Before/after slider -> self-contained SVG scenes */
	document.querySelectorAll('.wm-ba img').forEach(function(im){
		var broken = (im.naturalWidth===0) || MISS.test(im.src||'');
		if(!broken) return;
		var alt = (im.alt||'').toLowerCase();
		var isSetup = alt.indexOf('set')>-1 && alt.indexOf('empty')===-1;
		im.src = isSetup ? SETUP : EMPTY;
		im.removeAttribute('srcset');
		im.style.objectFit='cover'; im.style.width='100%'; im.style.height='100%';
	});
	/* Any other reference to the missing upload (e.g. the gallery) -> a working lawn photo */
	document.querySelectorAll('img').forEach(function(im){
		if(im.closest('.wm-ba')) return;
		if(MISS.test(im.src||'') || MISS.test(im.getAttribute('src')||'')){
		im.src = PHOTO; im.removeAttribute('srcset');
		}
	});
	}
	if(document.readyState!=='loading'){ fixImgs(); } else { document.addEventListener('DOMContentLoaded', fixImgs); }
	window.addEventListener('load', fixImgs);
})();
</script>
		<?php
	},
	99
);

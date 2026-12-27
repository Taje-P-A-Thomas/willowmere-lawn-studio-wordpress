<?php
/**
 * Plugin Name: Willowmere Lawn Studio
 * Description: Hire the lawn as an event venue - packages, an instant hire quote, booking enquiries, a referral programme with a 15% split, a reviews wall and a before/after look.
 * Version: 2.0
 * Author: Taje Thomas
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
const WM_REF_RATE = 0.15;
const WM_SERVICES = array(
	'wedding'   => array( 'Weddings & receptions', 150000, 'Open green for the ceremony, a marquee for dinner and room to dance under the stars.', 'M12 21s-6-4.4-6-9a4 4 0 0 1 6-3.5A4 4 0 0 1 18 12c0 4.6-6 9-6 9z' ),
	'party'     => array( 'Birthdays & celebrations', 55000, 'Space for games, a bouncy castle, cake tables and a crowd of every age.', 'M5 21v-7h14v7M4 21h16M8 10V7m4 3V6m4 4V7M8 13a4 4 0 0 1 8 0' ),
	'family'    => array( 'Family gatherings', 35000, 'Reunions, christenings and Sunday get-togethers on a lawn that fits everyone.', 'M9 11a3 3 0 1 0 0-6 3 3 0 0 0 0 6zM3 20a6 6 0 0 1 12 0M17 11a3 3 0 1 0 0-6M15 20a6 6 0 0 1 6-6' ),
	'picnic'    => array( 'Picnics & day hire', 22000, 'Lay out blankets, set up a few chairs and have the green to yourselves for the day.', 'M4 11h16l-2 9H6zM7 11l5-7 5 7M12 4v7' ),
	'shoot'     => array( 'Photo & video shoots', 28000, 'A clean, green backdrop for engagements, brands and music videos.', 'M3 7h4l2-3h6l2 3h4v12H3zM12 16a4 4 0 1 0 0-8 4 4 0 0 0 0 8z' ),
	'corporate' => array( 'Corporate & community', 70000, 'Team days, launches and fundraisers with parking and power on hand.', 'M4 20h16M6 20V9h5v11M13 20V5h5v15M8 12h1m-1 3h1m7-6h1m-1 3h1m-1 3h1' ),
);
const WM_SIZES    = array(
	'small'  => array( 'Up to 30 guests', 1 ),
	'medium' => array( '30-75 guests', 1.4 ),
	'large'  => array( '75-150 guests', 1.9 ),
	'xl'     => array( '150+ guests', 2.6 ),
);
const WM_FREQ     = array(
	'half'    => array( 'Half day (4 hours)', 1 ),
	'full'    => array( 'Full day (8 hours)', 1.6 ),
	'weekend' => array( 'Full weekend', 2.4 ),
);
const WM_ADDONS   = array(
	'marquee'   => array( 'Marquee / tent', 35000 ),
	'furniture' => array( 'Tables & chairs', 18000 ),
	'lighting'  => array( 'Festoon lighting', 12000 ),
	'power'     => array( 'Generator & power', 15000 ),
	'parking'   => array( 'Parking marshal', 8000 ),
	'cleanup'   => array( 'Post-event cleanup', 10000 ),
);
function wm_icon( $path ) {
	return '<div class="pw-icon"><svg viewBox="0 0 24 24"><path d="' . esc_attr( $path ) . '"/></svg></div>';
}
add_shortcode(
	'wm_services',
	function () {
		$h = '<div class="wm-grid">';
		foreach ( WM_SERVICES as $k => $s ) {
			$h .= '<div class="wm-svc pw-reveal">' . wm_icon( $s[3] ) . '<h3>' . esc_html( $s[0] ) . '</h3><p>' . esc_html( $s[2] ) . '</p><span class="wm-from">From J$' . number_format( $s[1] ) . '</span></div>';
		}
		return $h . '</div>';
	}
);
add_shortcode(
	'wm_quote',
	function () {
		$h = '<div class="wm-calc" id="wm-calc"><div class="wm-calc-form"><h4>1. Your event</h4><div class="wm-opts">';
		$i = 0;
		foreach ( WM_SERVICES as $k => $s ) {
			$h .= '<label class="wm-opt"><input type="radio" name="wm_type" value="' . $k . '" data-b="' . $s[1] . '"' . ( $i++ === 0 ? ' checked' : '' ) . '><span>' . esc_html( $s[0] ) . '</span></label>';
		}
		$h .= '</div><h4>2. Guests</h4><div class="wm-opts">';
		$i  = 0;
		foreach ( WM_SIZES as $k => $s ) {
			$h .= '<label class="wm-opt"><input type="radio" name="wm_size" value="' . $k . '" data-m="' . $s[1] . '"' . ( $i++ === 0 ? ' checked' : '' ) . '><span>' . esc_html( $s[0] ) . '</span></label>';
		}
		$h .= '</div><h4>3. How long?</h4><div class="wm-opts">';
		$i  = 0;
		foreach ( WM_FREQ as $k => $f ) {
			$h .= '<label class="wm-opt"><input type="radio" name="wm_len" value="' . $k . '" data-l="' . $f[1] . '"' . ( $i++ === 1 ? ' checked' : '' ) . '><span>' . esc_html( $f[0] ) . '</span></label>';
		}
		$h .= '</div><h4>4. Add-ons</h4><div class="wm-opts">';
		foreach ( WM_ADDONS as $k => $a ) {
			$h .= '<label class="wm-opt"><input type="checkbox" name="wm_add" value="' . $k . '" data-p="' . $a[1] . '" data-n="' . esc_attr( $a[0] ) . '"><span>' . esc_html( $a[0] ) . ' · J$' . number_format( $a[1] ) . '</span></label>';
		}
		$h .= '</div></div><div class="wm-total" aria-live="polite"><small>Estimated hire</small><div class="wm-price">J$0</div><span class="wm-save"></span><ul></ul><p style="margin:0;font-size:.85rem;color:rgba(255,255,255,.7)">A guide price. We confirm the final quote and a date hold once we have talked it through. No payment until the date is agreed.</p><a class="wp-block-button__link wm-book" href="' . esc_url( home_url( '/book-now/' ) ) . '">Enquire about this date</a></div></div>';
		return $h;
	}
); add_action(
	'wp_footer',
	function () { ?>
<script>
(function(){
	var c=document.getElementById('wm-calc');
	if(c){
	var fmt=function(n){return 'J$'+(Math.round(n/100)*100).toLocaleString('en-US')};
	function run(){
		var t=+(c.querySelector('[name=wm_type]:checked')||{dataset:{b:0}}).dataset.b,
			m=+(c.querySelector('[name=wm_size]:checked')||{dataset:{m:1}}).dataset.m,
			l=+(c.querySelector('[name=wm_len]:checked')||{dataset:{l:1}}).dataset.l,
			ul=c.querySelector('.wm-total ul'),add=0,names=[];
		ul.innerHTML='';
		var base=t*m*l;
		var li0=document.createElement('li');li0.innerHTML='<span></span><b></b>';li0.firstChild.textContent='Lawn hire';li0.lastChild.textContent=fmt(base);ul.appendChild(li0);
		c.querySelectorAll('[name=wm_add]:checked').forEach(function(x){var p=+x.dataset.p;add+=p;names.push(x.value);var li=document.createElement('li');li.innerHTML='<span></span><b></b>';li.firstChild.textContent=x.dataset.n;li.lastChild.textContent=fmt(p);ul.appendChild(li)});
		var tot=base+add;
		c.querySelector('.wm-price').textContent=fmt(tot);
		c.querySelector('.wm-save').textContent='';
		var a=c.querySelector('.wm-book');
		a.href=a.href.split('?')[0]+'?type='+c.querySelector('[name=wm_type]:checked').value+'&size='+c.querySelector('[name=wm_size]:checked').value+'&len='+c.querySelector('[name=wm_len]:checked').value+'&add='+names.join(',')+'#book';
	}
	c.addEventListener('change',run);run();
	}
	document.querySelectorAll('.wm-ba').forEach(function(b){var r=b.querySelector('input'),bf=b.querySelector('.wm-before'),h=b.querySelector('.wm-handle');function s(){var v=r.value;bf.style.clipPath='inset(0 '+(100-v)+'% 0 0)';h.style.left=v+'%'}r.addEventListener('input',s);s()});
})();
</script>
			<?php
	},
	100
);
add_shortcode(
	'wm_ba',
	function ( $a ) {
		$a   = shortcode_atts( array( 'img' => '/wp-content/uploads/2023/01/chippers-green-lawn-feature.jpg' ), $a );
		$src = esc_url( home_url( $a['img'] ) );
		return '<div class="wm-ba"><img src="' . $src . '" alt="The lawn set for an event"><img class="wm-before" src="' . $src . '" alt="" aria-hidden="true"><span class="wm-tag l">Empty</span><span class="wm-tag r">Set up</span><div class="wm-handle"></div><input type="range" min="0" max="100" value="50" aria-label="Drag to compare the lawn empty and set up"></div>';
	}
);
add_action(
	'init',
	function () {
		register_post_type(
			'wm_booking',
			array(
				'labels'          => array(
					'name'          => 'Booking enquiries',
					'singular_name' => 'Enquiry',
					'menu_name'     => 'Bookings',
				),
				'public'          => false,
				'show_ui'         => true,
				'menu_icon'       => 'dashicons-calendar-alt',
				'supports'        => array( 'title', 'editor' ),
				'capability_type' => 'post',
				'capabilities'    => array( 'create_posts' => 'do_not_allow' ),
				'map_meta_cap'    => true,
			)
		);
		register_post_type(
			'wm_review',
			array(
				'labels'       => array(
					'name'          => 'Guest reviews',
					'singular_name' => 'Review',
					'menu_name'     => 'Reviews',
				),
				'public'       => false,
				'show_ui'      => true,
				'show_in_rest' => true,
				'menu_icon'    => 'dashicons-star-filled',
				'supports'     => array( 'title', 'editor', 'custom-fields' ),
			)
		);
		register_post_type(
			'wm_referral',
			array(
				'labels'          => array(
					'name'          => 'Referrals',
					'singular_name' => 'Referral',
					'menu_name'     => 'Referrals',
				),
				'public'          => false,
				'show_ui'         => true,
				'menu_icon'       => 'dashicons-groups',
				'supports'        => array( 'title', 'editor' ),
				'capability_type' => 'post',
				'capabilities'    => array( 'create_posts' => 'do_not_allow' ),
				'map_meta_cap'    => true,
			)
		);
		foreach ( array(
			'wm_rating' => 'integer',
			'wm_town'   => 'string',
			'wm_event'  => 'string',
		) as $k => $t ) {
			register_post_meta(
				'wm_review',
				$k,
				array(
					'type'          => $t,
					'single'        => true,
					'show_in_rest'  => true,
					'auth_callback' => function () {
						return current_user_can( 'edit_posts' );
					},
				)
			);

		}
	}
);
add_filter(
	'manage_wm_booking_posts_columns',
	function ( $c ) {
		return array(
			'cb'         => $c['cb'],
			'title'      => 'Enquiry',
			'wm_date'    => 'Event date',
			'wm_contact' => 'Contact',
			'wm_ref'     => 'Referred by',
			'date'       => 'Received',
		);
	}
);
add_action(
	'manage_wm_booking_posts_custom_column',
	function ( $col, $id ) {
		if ( $col === 'wm_date' ) {
			echo esc_html( get_post_meta( $id, 'wm_date', true ) . ' ' . get_post_meta( $id, 'wm_slot', true ) );
		}
		if ( $col === 'wm_contact' ) {
			echo esc_html( get_post_meta( $id, 'wm_email', true ) . ' ' . get_post_meta( $id, 'wm_phone', true ) );
		}
		if ( $col === 'wm_ref' ) {
			echo esc_html( get_post_meta( $id, 'wm_refname', true ) );

		}
	},
	10,
	2
);
add_shortcode(
	'wm_booking',
	function () {
		$msg = isset( $_GET['wm_sent'] ) ? '<div class="wm-ok"><strong>Thanks, your enquiry is in!</strong> We will call or WhatsApp you within one business day to talk through the date and hold it.</div>' : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only query value used for display; nothing is saved.
		if ( isset( $_GET['wm_err'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only query value used for display; nothing is saved.
			$msg = '<div class="wm-err">Please add your name, a valid email, and the date you have in mind.</div>';
		}
		$pre  = array_filter( explode( ',', sanitize_text_field( wp_unslash( $_GET['add'] ?? '' ) ) ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only query value used for display; nothing is saved.
		$type = sanitize_key( $_GET['type'] ?? 'wedding' ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only query value used for display; nothing is saved.
		$size = sanitize_key( $_GET['size'] ?? 'medium' ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only query value used for display; nothing is saved.
		$len  = sanitize_key( $_GET['len'] ?? 'full' ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only query value used for display; nothing is saved.
		$ty   = '';
		foreach ( WM_SERVICES as $k => $s ) {
			$ty .= '<option value="' . $k . '"' . selected( $type, $k, false ) . '>' . esc_html( $s[0] ) . '</option>';
		}
		$sz = '';
		foreach ( WM_SIZES as $k => $s ) {
			$sz .= '<option value="' . $k . '"' . selected( $size, $k, false ) . '>' . esc_html( $s[0] ) . '</option>';
		}
		$ln = '';
		foreach ( WM_FREQ as $k => $f ) {
			$ln .= '<option value="' . $k . '"' . selected( $len, $k, false ) . '>' . esc_html( $f[0] ) . '</option>';
		}
		$add = '';
		foreach ( WM_ADDONS as $k => $a ) {
			$add .= '<label class="wm-opt"><input type="checkbox" name="wm_add[]" value="' . $k . '"' . ( in_array( $k, $pre, true ) ? ' checked' : '' ) . '><span>' . esc_html( $a[0] ) . '</span></label>';
		}
		return $msg . '<form class="wm-form" method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '">' . wp_nonce_field( 'wm_booking', '_wmn', true, false ) . '<input type="hidden" name="action" value="wm_booking"><label class="wm-hp">Leave empty<input type="text" name="wm_web" tabindex="-1" autocomplete="off"></label><label>Your name<input type="text" name="wm_name" required></label><label>Email<input type="email" name="wm_email" required></label><label>Phone / WhatsApp<input type="tel" name="wm_phone"></label><label>Parish<select name="wm_parish"><option>Kingston</option><option>St Andrew</option><option>St Catherine</option><option>St James</option><option>Manchester</option><option>Clarendon</option><option>St Ann</option><option>Other</option></select></label><label>Event<select name="wm_type">' . $ty . '</select></label><label>Guests<select name="wm_size">' . $sz . '</select></label><label>Preferred date<input type="date" name="wm_date" required min="' . esc_attr( current_time( 'Y-m-d' ) ) . '"></label><label>Time window<select name="wm_slot"><option>Morning</option><option>Afternoon</option><option>Evening</option><option>All day</option></select></label><label>How long?<select name="wm_len">' . $ln . '</select></label><label>Referral code (optional)<input type="text" name="wm_refcode" placeholder="If someone sent you"></label><div class="full"><span style="font-weight:600;font-size:.9rem;color:#123524;display:block;margin-bottom:8px">Add-ons</span><div class="wm-opts">' . $add . '</div></div><label class="full">Notes<textarea name="wm_notes" rows="3" placeholder="What are you planning? Anything we should know about parking, power or numbers…"></textarea></label><div class="full"><button type="submit">Send my enquiry</button></div></form>';
	}
);
$wm_booking = function () {
	$back = remove_query_arg( array( 'wm_sent', 'wm_err', 'add', 'type', 'size', 'len' ), ( wp_get_referer() ? wp_get_referer() : home_url( '/book-now/' ) ) );
	if ( ! isset( $_POST['_wmn'] ) || ! wp_verify_nonce( $_POST['_wmn'], 'wm_booking' ) || ! empty( $_POST['wm_web'] ) ) {
		wp_safe_redirect( $back );
		exit;
	}
	$f = array();
	foreach ( array( 'name', 'phone', 'parish', 'date', 'slot', 'type', 'size', 'len', 'refcode' ) as $k ) {
		$f[ $k ] = sanitize_text_field( wp_unslash( $_POST[ 'wm_' . $k ] ?? '' ) );
	}
	$f['email'] = sanitize_email( wp_unslash( $_POST['wm_email'] ?? '' ) );
	$f['notes'] = sanitize_textarea_field( wp_unslash( $_POST['wm_notes'] ?? '' ) );
	$adds       = array_values( array_intersect( array_map( 'sanitize_key', (array) ( $_POST['wm_add'] ?? array() ) ), array_keys( WM_ADDONS ) ) );
	if ( ! $f['name'] || ! is_email( $f['email'] ) || ! $f['date'] ) {
		wp_safe_redirect( add_query_arg( 'wm_err', 1, $back ) . '#book' );
		exit;
	}
	$ev       = isset( WM_SERVICES[ $f['type'] ] ) ? WM_SERVICES[ $f['type'] ][0] : $f['type'];
	$addnames = implode(
		', ',
		array_map(
			function ( $k ) {
				return WM_ADDONS[ $k ][0];
			},
			$adds
		)
	);
	$addnames = $addnames ? $addnames : 'None';
	$id       = wp_insert_post(
		array(
			'post_type'    => 'wm_booking',
			'post_status'  => 'private',
			'post_title'   => $f['name'] . ' - ' . $f['date'],
			'post_content' => "Event: $ev\nGuests: {$f['size']} - {$f['len']}\nParish: {$f['parish']}\nAdd-ons: $addnames\nReferral code: {$f['refcode']}\n\n{$f['notes']}",
		)
	);
	if ( $id ) {
		foreach ( array( 'date', 'slot', 'email', 'phone', 'parish' ) as $k ) {
			update_post_meta( $id, 'wm_' . $k, $f[ $k ] );
		}
		if ( $f['refcode'] ) {
			update_post_meta( $id, 'wm_refname', $f['refcode'] );

		}
	}
	wp_mail( get_option( 'admin_email' ), 'New booking enquiry: ' . $f['name'] . ' (' . $f['date'] . ')', "Name: {$f['name']}\nEmail: {$f['email']}\nPhone: {$f['phone']}\nParish: {$f['parish']}\nEvent: $ev\nGuests: {$f['size']}\nHow long: {$f['len']}\nDate: {$f['date']} {$f['slot']}\nAdd-ons: $addnames\nReferred by: {$f['refcode']}\n\n{$f['notes']}", array( 'Reply-To: ' . $f['name'] . ' <' . $f['email'] . '>' ) );
	wp_safe_redirect( add_query_arg( 'wm_sent', 1, $back ) . '#book' );
	exit;
};
add_action( 'admin_post_wm_booking', $wm_booking );
add_action( 'admin_post_nopriv_wm_booking', $wm_booking );
add_shortcode(
	'wm_referral',
	function () {
		$msg = isset( $_GET['wm_ref'] ) ? '<div class="wm-ok"><strong>Thank you!</strong> We have your referral. If your friend books, we will be in touch to arrange your 15%.</div>' : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only query value used for display; nothing is saved.
		if ( isset( $_GET['wm_referr'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only query value used for display; nothing is saved.
			$msg = '<div class="wm-err">Please add your name and email, and your friend\'s name.</div>';
		}
		return '<div class="wm-refbox"><div class="wm-ref-note"><h3>Refer a friend, earn 15%</h3><p>Know someone planning a wedding, party or shoot? Send them our way. When they host at Willowmere, you get <strong>15% of their booking</strong> as a thank-you. Fill this in, or just tell them to put your name in the referral box when they enquire.</p></div>' . $msg . '<form class="wm-form" method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '">' . wp_nonce_field( 'wm_referral', '_wmf', true, false ) . '<input type="hidden" name="action" value="wm_referral"><label class="wm-hp">Leave empty<input type="text" name="wm_web" tabindex="-1" autocomplete="off"></label><label>Your name<input type="text" name="wm_name" required></label><label>Your email<input type="email" name="wm_email" required></label><label>Your phone / WhatsApp<input type="tel" name="wm_phone"></label><label>How should we pay you?<select name="wm_pay"><option>Bank transfer</option><option>Cash</option><option>Other / tell us</option></select></label><label class="full">Who are you referring?<input type="text" name="wm_friend" required placeholder="Their name"></label><label class="full">Their contact (if you have it)<input type="text" name="wm_friendc" placeholder="Phone or email"></label><label class="full">Anything about their event?<textarea name="wm_notes" rows="2" placeholder="Wedding in March, about 80 people…"></textarea></label><div class="full"><button type="submit">Send my referral</button></div></form></div>';
	}
);
$wm_referral = function () {
	$back = remove_query_arg( array( 'wm_ref', 'wm_referr' ), ( wp_get_referer() ? wp_get_referer() : home_url( '/' ) ) );
	if ( ! isset( $_POST['_wmf'] ) || ! wp_verify_nonce( $_POST['_wmf'], 'wm_referral' ) || ! empty( $_POST['wm_web'] ) ) {
		wp_safe_redirect( $back );
		exit;
	}
	$name    = sanitize_text_field( wp_unslash( $_POST['wm_name'] ?? '' ) );
	$email   = sanitize_email( wp_unslash( $_POST['wm_email'] ?? '' ) );
	$phone   = sanitize_text_field( wp_unslash( $_POST['wm_phone'] ?? '' ) );
	$pay     = sanitize_text_field( wp_unslash( $_POST['wm_pay'] ?? '' ) );
	$friend  = sanitize_text_field( wp_unslash( $_POST['wm_friend'] ?? '' ) );
	$friendc = sanitize_text_field( wp_unslash( $_POST['wm_friendc'] ?? '' ) );
	$notes   = sanitize_textarea_field( wp_unslash( $_POST['wm_notes'] ?? '' ) );
	if ( ! $name || ! is_email( $email ) || ! $friend ) {
		wp_safe_redirect( add_query_arg( 'wm_referr', 1, $back ) . '#refer' );
		exit;
	}
	$id = wp_insert_post(
		array(
			'post_type'    => 'wm_referral',
			'post_status'  => 'private',
			'post_title'   => $name . ' -> ' . $friend,
			'post_content' => "Referrer: $name ($email, $phone)\nPay by: $pay\n\nReferring: $friend\nTheir contact: $friendc\n\n$notes",
		)
	);
	if ( $id ) {
		update_post_meta( $id, 'wm_email', $email );
		update_post_meta( $id, 'wm_phone', $phone );
		update_post_meta( $id, 'wm_friend', $friend );
	}
	wp_mail( get_option( 'admin_email' ), 'New referral from ' . $name, "Referrer: $name\nEmail: $email\nPhone: $phone\nPay by: $pay\n\nReferring: $friend\nTheir contact: $friendc\nSplit: 15% of their confirmed booking\n\n$notes", array( 'Reply-To: ' . $name . ' <' . $email . '>' ) );
	wp_safe_redirect( add_query_arg( 'wm_ref', 1, $back ) . '#refer' );
	exit;
};
add_action( 'admin_post_wm_referral', $wm_referral );
add_action( 'admin_post_nopriv_wm_referral', $wm_referral );
add_shortcode(
	'wm_reviews',
	function ( $a ) {
		$a    = shortcode_atts(
			array(
				'limit' => 30,
				'form'  => 'yes',
			),
			$a
		);
		$q    = get_posts(
			array(
				'post_type'   => 'wm_review',
				'post_status' => 'publish',
				'numberposts' => (int) $a['limit'],
			)
		);
		$wall = '';
		foreach ( $q as $r ) {
			$n     = (int) get_post_meta( $r->ID, 'wm_rating', true );
			$n     = max( 1, min( 5, $n ? $n : 5 ) );
			$wall .= '<div class="pw-quote"><p class="pw-stars">' . str_repeat( '★', $n ) . str_repeat( '☆', 5 - $n ) . '</p><p class="pw-q">“' . esc_html( wp_strip_all_tags( $r->post_content ) ) . '”</p><p class="pw-who">' . esc_html( $r->post_title ) . '<span>' . esc_html( trim( get_post_meta( $r->ID, 'wm_event', true ) . ' · ' . get_post_meta( $r->ID, 'wm_town', true ), ' ·' ) ) . '</span></p></div>';
		}
		$all = get_posts(
			array(
				'post_type'   => 'wm_review',
				'post_status' => 'publish',
				'numberposts' => -1,
				'fields'      => 'ids',
			)
		);
		$tot = 0;
		foreach ( $all as $rid ) {
			$stars = (int) get_post_meta( $rid, 'wm_rating', true );
			$tot  += max( 1, min( 5, $stars ? $stars : 5 ) );
		}
		$h = $q ? '<div class="wm-avg"><b>' . number_format( $tot / max( 1, count( $all ) ), 1 ) . '</b><div><span>★★★★★</span><div style="color:#5B6776;font-size:.9rem">from ' . count( $all ) . ' reviews</div></div></div><div class="wm-reviews">' . $wall . '</div>' : '';
		if ( $a['form'] !== 'yes' ) {
			return $h;
		}
		$msg   = isset( $_GET['wm_rev'] ) ? '<div class="wm-ok"><strong>Thank you!</strong> Your review will appear once our team has checked it.</div>' : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only query value used for display; nothing is saved.
		$stars = ''; for ( $i = 5; $i >= 1; $i-- ) {
			$stars .= '<input type="radio" id="wms' . $i . '" name="wm_rating" value="' . $i . '"' . ( $i === 5 ? ' checked' : '' ) . '><label for="wms' . $i . '" title="' . $i . ' stars">★</label>';
		}
		$opts = '';
		foreach ( WM_SERVICES as $s ) {
			$opts .= '<option>' . esc_html( $s[0] ) . '</option>';
		}
		return $h . '<div id="review" style="max-width:760px;margin:40px auto 0"><h3 style="text-align:center;margin-bottom:16px">Leave a review</h3>' . $msg . '<form class="wm-form" method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '">' . wp_nonce_field( 'wm_review', '_wmr', true, false ) . '<input type="hidden" name="action" value="wm_review"><label class="wm-hp">Leave empty<input type="text" name="wm_web" tabindex="-1" autocomplete="off"></label><label>Your name<input type="text" name="wm_name" required></label><label>Town<input type="text" name="wm_town"></label><label>Event<select name="wm_event">' . $opts . '</select></label><div><span style="font-weight:600;font-size:.9rem;color:#123524">Rating</span><div class="wm-stars-in">' . $stars . '</div></div><label class="full">Your review<textarea name="wm_text" rows="3" required></textarea></label><div class="full"><button type="submit">Submit review</button></div></form></div>';
	}
);
$wm_review = function () {
	$back = remove_query_arg( 'wm_rev', ( wp_get_referer() ? wp_get_referer() : home_url( '/reviews/' ) ) );
	if ( ! isset( $_POST['_wmr'] ) || ! wp_verify_nonce( $_POST['_wmr'], 'wm_review' ) || ! empty( $_POST['wm_web'] ) ) {
		wp_safe_redirect( $back );
		exit;
	}
	$name = sanitize_text_field( wp_unslash( $_POST['wm_name'] ?? '' ) );
	$text = sanitize_textarea_field( wp_unslash( $_POST['wm_text'] ?? '' ) );
	if ( $name && $text ) {
		$id = wp_insert_post(
			array(
				'post_type'    => 'wm_review',
				'post_status'  => 'pending',
				'post_title'   => $name,
				'post_content' => $text,
			)
		);
		if ( $id ) {
			update_post_meta( $id, 'wm_rating', max( 1, min( 5, absint( $_POST['wm_rating'] ?? 5 ) ) ) );
			update_post_meta( $id, 'wm_town', sanitize_text_field( wp_unslash( $_POST['wm_town'] ?? '' ) ) );
			update_post_meta( $id, 'wm_event', sanitize_text_field( wp_unslash( $_POST['wm_event'] ?? '' ) ) );
		}
		wp_mail( get_option( 'admin_email' ), 'New review waiting for approval', "$name wrote:\n\n$text\n\nApprove it under Reviews in the dashboard." );
	}
	wp_safe_redirect( add_query_arg( 'wm_rev', 1, $back ) . '#review' );
	exit;
};
add_action( 'admin_post_wm_review', $wm_review );
add_action( 'admin_post_nopriv_wm_review', $wm_review );
add_shortcode(
	'wm_contact',
	function () {
		$msg = isset( $_GET['wm_msg'] ) ? '<div class="wm-ok"><strong>Message sent!</strong> We usually reply the same day.</div>' : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only query value used for display; nothing is saved.
		return '<div id="msg">' . $msg . '<form class="wm-form" method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '">' . wp_nonce_field( 'wm_contact', '_wmc', true, false ) . '<input type="hidden" name="action" value="wm_contact"><label class="wm-hp">Leave empty<input type="text" name="wm_web" tabindex="-1" autocomplete="off"></label><label>Your name<input type="text" name="wm_name" required></label><label>Email<input type="email" name="wm_email" required></label><label class="full">Phone (optional)<input type="tel" name="wm_phone"></label><label class="full">Message<textarea name="wm_text" rows="5" required></textarea></label><div class="full"><button type="submit">Send message</button></div></form></div>';
	}
);
$wm_contact = function () {
	$back = remove_query_arg( 'wm_msg', ( wp_get_referer() ? wp_get_referer() : home_url( '/contact-us/' ) ) );
	if ( ! isset( $_POST['_wmc'] ) || ! wp_verify_nonce( $_POST['_wmc'], 'wm_contact' ) || ! empty( $_POST['wm_web'] ) ) {
		wp_safe_redirect( $back );
		exit;
	}
	$name  = sanitize_text_field( wp_unslash( $_POST['wm_name'] ?? '' ) );
	$email = sanitize_email( wp_unslash( $_POST['wm_email'] ?? '' ) );
	$phone = sanitize_text_field( wp_unslash( $_POST['wm_phone'] ?? '' ) );
	$text  = sanitize_textarea_field( wp_unslash( $_POST['wm_text'] ?? '' ) );
	if ( $name && is_email( $email ) && $text ) {
		$id = wp_insert_post(
			array(
				'post_type'    => 'wm_booking',
				'post_status'  => 'private',
				'post_title'   => 'Message: ' . $name,
				'post_content' => $text,
			)
		);
		if ( $id ) {
			update_post_meta( $id, 'wm_email', $email );
			update_post_meta( $id, 'wm_phone', $phone );
		}
		wp_mail( get_option( 'admin_email' ), 'New message from ' . $name, "$name ($email, $phone) wrote:\n\n$text", array( 'Reply-To: ' . $name . ' <' . $email . '>' ) );
	}
	wp_safe_redirect( add_query_arg( 'wm_msg', 1, $back ) . '#msg' );
	exit;
};
add_action( 'admin_post_wm_contact', $wm_contact );
add_action( 'admin_post_nopriv_wm_contact', $wm_contact );
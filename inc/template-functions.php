<?php
/**
 * Functions which enhance the theme by hooking into WordPress
 *
 * @package IZM_2026
 */

/**
 * Uključuje ili isključuje informativne bannere o aktivnom predlošku.
 * Postavite na false kad tema bude gotova za produkciju.
 */
if ( ! defined( 'IZM_PRIKAZI_INFO_PREDLOSAKA' ) ) {
	define( 'IZM_PRIKAZI_INFO_PREDLOSAKA', true );
}

/**
 * Prikazuje banner na ekranu s nazivom i opisom aktivnog predloška.
 * Namijenjeno studentima u učilištu — pomaže prepoznati koji file treba uređivati.
 *
 * @param string $naziv_datoteke Naziv PHP datoteke predloška (npr. "index.php").
 * @param string $opis           Kratki opis kada se predložak koristi.
 * @param bool   $samo_jednom    Ako je true, banner se prikaže samo jednom po učitavanju stranice.
 */
function izm_prikazi_info_predloska( $naziv_datoteke, $opis, $samo_jednom = false ) {
	if ( ! IZM_PRIKAZI_INFO_PREDLOSAKA ) {
		return;
	}

	static $prikazano = array();

	if ( $samo_jednom ) {
		if ( isset( $prikazano[ $naziv_datoteke ] ) ) {
			return;
		}
		$prikazano[ $naziv_datoteke ] = true;
	}
	?>
	<div class="izm-predlozak-info alert alert-info" role="status">
		<p class="izm-predlozak-naslov mb-1">
			<strong><?php esc_html_e( 'Aktivni predložak:', 'izm' ); ?></strong>
			<code><?php echo esc_html( $naziv_datoteke ); ?></code>
		</p>
		<p class="izm-predlozak-opis mb-0"><?php echo esc_html( $opis ); ?></p>
	</div>
	<?php
}

/**
 * Adds custom classes to the array of body classes.
 *
 * @param array $classes Classes for the body element.
 * @return array
 */
function izm_body_classes( $classes ) {
	// Adds a class of hfeed to non-singular pages.
	if ( ! is_singular() ) {
		$classes[] = 'hfeed';
	}

	// Adds a class of no-sidebar when there is no sidebar present.
	if ( ! is_active_sidebar( 'sidebar-1' ) ) {
		$classes[] = 'no-sidebar';
	}

	return $classes;
}
add_filter( 'body_class', 'izm_body_classes' );

/**
 * Add a pingback url auto-discovery header for single posts, pages, or attachments.
 */
function izm_pingback_header() {
	if ( is_singular() && pings_open() ) {
		printf( '<link rel="pingback" href="%s">', esc_url( get_bloginfo( 'pingback_url' ) ) );
	}
}
add_action( 'wp_head', 'izm_pingback_header' );

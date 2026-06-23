<?php
/**
 * sidebar.php — Bočna traka (sidebar)
 *
 * OPIS:
 * Prikazuje widget područje registrirano u functions.php pod
 * nazivom "sidebar-1". Tipično sadrži tražilicu, kategorije,
 * nedavne članke ili prilagođene widgete.
 *
 * KADA SE KORISTI:
 * - Kad predložak pozove get_sidebar() (npr. search.php)
 * - Samo ako je u bočnoj traci dodan barem jedan widget
 *
 * ŠTO UREĐIVATI:
 * HTML oko widgeta; same widgete dodajete u WP adminu:
 * Izgled → Widgeti → Sidebar
 *
 * KORISNE WORDPRESS FUNKCIJE ZA BOČNU TRAKU:
 *
 * --- Provjera ima li widgeta ---
 * <?php if ( is_active_sidebar( 'sidebar-1' ) ) : ?>
 *     <?php dynamic_sidebar( 'sidebar-1' ); ?>
 * <?php endif; ?>
 *
 * --- Učitavanje bočne trake iz drugog predloška ---
 * <?php get_sidebar(); ?>
 *
 * --- Ručni prikaz tražilice (bez widgeta) ---
 * <?php get_search_form(); ?>
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package IZM_2024
 */

if ( ! is_active_sidebar( 'sidebar-1' ) ) {
	return;
}
?>

<aside id="secondary" class="widget-area">

	<?php izm_prikazi_info_predloska( 'sidebar.php', 'Bočna traka — prikazuje widgete (tražilica, kategorije, itd.).' ); ?>

	<?php dynamic_sidebar( 'sidebar-1' ); ?>
</aside><!-- #secondary -->

<?php
/**
 * 404.php — Predložak za stranicu koja ne postoji
 *
 * OPIS:
 * Prikazuje poruku o grešci kad posjetitelj otvori URL koji ne
 * postoji na web stranici (pogrešna adresa, obrisan sadržaj).
 *
 * KADA SE KORISTI:
 * - Automatski kad WordPress ne pronađe traženi sadržaj
 * - HTTP status kod: 404 Not Found
 *
 * ŠTO UREĐIVATI:
 * Poruku za korisnika, poveznicu na početnu stranicu i obrazac
 * za pretragu kako bi korisnik mogao nastaviti pregledavanje.
 *
 * KORISNE WORDPRESS FUNKCIJE ZA 404 STRANICU:
 *
 * --- Obrazac za pretragu ---
 * <?php get_search_form(); ?>
 *
 * --- Poveznica na početnu stranicu ---
 * <a href="<?php echo esc_url( home_url( '/' ) ); ?>">Povratak na početnu</a>
 *
 * --- Naziv stranice ---
 * <?php bloginfo( 'name' ); ?>
 *
 * @link https://codex.wordpress.org/Creating_an_Error_404_Page
 *
 * @package IZM_2026
 */

get_header();
?>

	<main id="primary" class="site-main">

		<?php izm_prikazi_info_predloska( '404.php', 'Predložak za grešku 404 — stranica nije pronađena.' ); ?>

		<section class="error-404 not-found">
			<header class="page-header">
				<h1 class="page-title"><?php esc_html_e( 'Ups! Ta stranica ne postoji.', 'izm' ); ?></h1>
			</header><!-- .page-header -->

			<div class="page-content">
				<p><?php esc_html_e( 'Čini se da tražena stranica ne postoji. Pokušajte pretražiti ili se vratite na početnu.', 'izm' ); ?></p>
				<?php get_search_form(); ?>
			</div>
		</section>

	</main><!-- #main -->

<?php
get_footer();

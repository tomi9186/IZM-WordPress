<?php
/**
 * page.php — Predložak za statičke stranice
 *
 * OPIS:
 * Prikazuje pojedinačne WordPress stranice (Pages), npr. "O nama",
 * "Kontakt", "Usluge". Za razliku od članaka, stranice nemaju datum
 * ni kategorije po defaultu.
 *
 * KADA SE KORISTI:
 * - Svaka statička stranica (Page) u WordPressu
 * - Može se nadjačati stranicama s prilagođenim predloškom (Template Name)
 *
 * ŠTO UREĐIVATI:
 * Strukturu glavnog sadržaja; za izgled same stranice uredite
 * template-parts/content-page.php
 *
 * KORISNE WORDPRESS FUNKCIJE ZA STRANICU:
 *
 * --- Osnovna petlja (uvijek jedna stranica) ---
 * <?php while ( have_posts() ) : the_post(); ?>
 *     <?php get_template_part( 'template-parts/content', 'page' ); ?>
 * <?php endwhile; ?>
 *
 * --- Učitavanje dijelova predloška ---
 * <?php get_header(); ?>  — zaglavlje
 * <?php get_footer(); ?>  — podnožje
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package IZM_2026
 */

get_header();
?>

	<main id="primary" class="site-main">

		<?php izm_prikazi_info_predloska( 'page.php', 'Predložak za statičke stranice (npr. O nama, Kontakt).' ); ?>

		<?php
		while ( have_posts() ) :
			the_post();

			get_template_part( 'template-parts/content', 'page' );

		endwhile;
		?>

	</main><!-- #main -->

<?php
get_footer();

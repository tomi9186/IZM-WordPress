<?php
/**
 * single.php — Predložak za pojedinačni članak
 *
 * OPIS:
 * Prikazuje jedan članak (post) u cijelosti — s naslovom, sadržajem,
 * autorom, datumom, kategorijama i komentarima.
 *
 * KADA SE KORISTI:
 * - Kad posjetitelj otvori bilo koji pojedinačni blog članak
 * - URL oblika: vase-stranice.com/naslov-clanka/
 *
 * ŠTO UREĐIVATI:
 * Strukturu oko članka; za sam izgled članka uredite
 * template-parts/content.php
 *
 * KORISNE WORDPRESS FUNKCIJE ZA POJEDINAČNI ČLANAK:
 *
 * --- Osnovna petlja (uvijek jedan članak) ---
 * <?php while ( have_posts() ) : the_post(); ?>
 *     <?php get_template_part( 'template-parts/content', get_post_type() ); ?>
 * <?php endwhile; ?>
 *
 * --- Učitavanje komentara (dodajte u content.php) ---
 * <?php comments_template(); ?>
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#single-post
 *
 * @package IZM_2026
 */

get_header();
?>

	<main id="primary" class="site-main">

		<?php izm_prikazi_info_predloska( 'single.php', 'Predložak za prikaz jednog blog članka u cijelosti.' ); ?>

		<?php
		while ( have_posts() ) :
			the_post();

			get_template_part( 'template-parts/content', get_post_type() );

		endwhile;
		?>

	</main><!-- #main -->

<?php
get_footer();

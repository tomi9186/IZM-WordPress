<?php
/**
 * index.php — Glavni (zadani) predložak teme
 *
 * OPIS:
 * Ovo je najopćenitiji predložak u WordPress temi i jedan od dva obavezna
 * filea (drugi je style.css). WordPress ga koristi kao rezervu kad nijedan
 * specifičniji predložak ne odgovara upitu.
 *
 * KADA SE KORISTI:
 * - Početna stranica bloga (ako ne postoji home.php)
 * - Prikaz liste članaka kad nema archive.php za određeni tip sadržaja
 * - Bilo koji upit za koji ne postoji poseban predložak
 *
 * ŠTO UREĐIVATI:
 * Ovdje postavite HTML strukturu glavnog sadržaja i pozovite odgovarajući
 * template-part (content.php) za svaki članak u petlji.
 *
 * KORISNE WORDPRESS FUNKCIJE ZA PETLJU ČLANAKA:
 *
 * --- Osnovna petlja ---
 * <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
 *     <?php get_template_part( 'template-parts/content', get_post_type() ); ?>
 * <?php endwhile; endif; ?>
 *
 * --- Naslov blog stranice ---
 * <?php single_post_title( '<h1>', '</h1>' ); ?>
 *
 * --- Navigacija između stranica (stariji / noviji članci) ---
 * <?php the_posts_navigation(); ?>
 *
 * --- Kad nema objava ---
 * <?php get_template_part( 'template-parts/content', 'none' ); ?>
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package IZM_2024
 */

get_header();
?>

	<main id="primary" class="site-main">

		<?php izm_prikazi_info_predloska( 'index.php', 'Glavni predložak — koristi se kad nema specifičnijeg predloška (npr. lista članaka na blogu).' ); ?>

		<?php
		if ( have_posts() ) :

			if ( is_home() && ! is_front_page() ) :
				?>
				<header>
					<h1 class="page-title screen-reader-text"><?php single_post_title(); ?></h1>
				</header>
				<?php
			endif;

			/* Petlja kroz sve pronađene objave */
			while ( have_posts() ) :
				the_post();

				/*
				 * Učitava template-part za prikaz sadržaja.
				 * Za članke (post) koristi: template-parts/content.php
				 */
				get_template_part( 'template-parts/content', get_post_type() );

			endwhile;

			the_posts_navigation();

		else :

			/* Nema objava — prikaži poruku "ništa nije pronađeno" */
			get_template_part( 'template-parts/content', 'none' );

		endif;
		?>

	</main><!-- #main -->

<?php
get_footer();

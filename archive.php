<?php
/**
 * archive.php — Predložak za arhive
 *
 * OPIS:
 * Prikazuje listu objava grupiranih po kategoriji, oznaci (tagu),
 * autoru, datumu ili prilagođenom tipu sadržaja.
 *
 * KADA SE KORISTI:
 * - Stranica kategorije (npr. /category/novosti/)
 * - Stranica oznake (npr. /tag/tehnologija/)
 * - Arhiva po datumu (npr. /2024/06/)
 * - Arhiva autora
 *
 * ŠTO UREĐIVATI:
 * Zaglavlje arhive i petlju članaka; za izgled svakog članka u listi
 * uredite template-parts/content-loop.php
 *
 * KORISNE WORDPRESS FUNKCIJE ZA ARHIVU:
 *
 * --- Naslov i opis arhive (kategorija, oznaka, datum…) ---
 * <?php the_archive_title( '<h1 class="page-title">', '</h1>' ); ?>
 * <?php the_archive_description( '<div class="archive-description">', '</div>' ); ?>
 *
 * --- Petlja članaka u arhivi ---
 * <?php while ( have_posts() ) : the_post(); ?>
 *     <?php get_template_part( 'template-parts/content-loop', get_post_type() ); ?>
 * <?php endwhile; ?>
 *
 * --- Navigacija između stranica arhive ---
 * <?php the_posts_navigation(); ?>
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package IZM_2024
 */

get_header();
?>

	<main id="primary" class="site-main">

		<?php izm_prikazi_info_predloska( 'archive.php', 'Predložak za arhive — lista članaka po kategoriji, oznaci, datumu ili autoru.' ); ?>

		<?php if ( have_posts() ) : ?>

			<header class="page-header">
				<?php
				the_archive_title( '<h1 class="page-title">', '</h1>' );
				the_archive_description( '<div class="archive-description">', '</div>' );
				?>
			</header><!-- .page-header -->

			<?php
			while ( have_posts() ) :
				the_post();

				get_template_part( 'template-parts/content-loop', get_post_type() );

			endwhile;

			the_posts_navigation();

		else :

			get_template_part( 'template-parts/content', 'none' );

		endif;
		?>

	</main><!-- #main -->

<?php
get_footer();

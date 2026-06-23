<?php
/**
 * search.php — Predložak za rezultate pretrage
 *
 * OPIS:
 * Prikazuje rezultate pretrage kad korisnik upiše pojam u
 * tražilicu na web stranici.
 *
 * KADA SE KORISTI:
 * - URL oblika: vase-stranice.com/?s=trazeni-pojam
 * - Kad korisnik pošalje obrazac za pretragu
 *
 * ŠTO UREĐIVATI:
 * Naslov s traženim pojmom i petlju rezultata; za izgled svakog
 * rezultata uredite template-parts/content-search.php
 *
 * KORISNE WORDPRESS FUNKCIJE ZA PRETRAGU:
 *
 * --- Prikaz traženog pojma ---
 * <?php echo esc_html( get_search_query() ); ?>
 *
 * --- Obrazac za novu pretragu ---
 * <?php get_search_form(); ?>
 *
 * --- Petlja rezultata ---
 * <?php while ( have_posts() ) : the_post(); ?>
 *     <?php get_template_part( 'template-parts/content', 'search' ); ?>
 * <?php endwhile; ?>
 *
 * --- Bočna traka ---
 * <?php get_sidebar(); ?>
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#search-result
 *
 * @package IZM_2026
 */

get_header();
?>

	<main id="primary" class="site-main">

		<?php izm_prikazi_info_predloska( 'search.php', 'Predložak za rezultate pretrage — prikazuje članke koji odgovaraju upisanom pojmu.' ); ?>

		<?php if ( have_posts() ) : ?>

			<header class="page-header">
				<h1 class="page-title">
					<?php
					printf(
						/* translators: %s: search query. */
						esc_html__( 'Rezultati pretrage za: %s', 'izm' ),
						'<span>' . get_search_query() . '</span>'
					);
					?>
				</h1>
			</header><!-- .page-header -->

			<?php
			while ( have_posts() ) :
				the_post();

				get_template_part( 'template-parts/content', 'search' );

			endwhile;

			the_posts_navigation();

		else :

			get_template_part( 'template-parts/content', 'none' );

		endif;
		?>

	</main><!-- #main -->

<?php
get_sidebar();
get_footer();

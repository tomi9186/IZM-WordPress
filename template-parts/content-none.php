<?php
/**
 * template-parts/content-none.php — Predložak kad nema sadržaja
 *
 * OPIS:
 * Prikazuje poruku kad WordPress ne pronađe nijedan članak ili stranicu
 * koja odgovara upitu (prazan blog, prazna pretraga, prazna arhiva).
 *
 * KADA SE KORISTI:
 * - Na index.php kad nema objava
 * - Na archive.php kad arhiva nema članaka
 * - Na search.php kad pretraga nema rezultata
 *
 * KORISNE WORDPRESS FUNKCIJE:
 *
 * --- Provjera konteksta (koji tip prazne stranice) ---
 * is_home()    — prazna početna / blog stranica
 * is_search()  — pretraga bez rezultata
 * is_archive() — prazna arhiva (kategorija, oznaka…)
 *
 * --- Obrazac za pretragu ---
 * <?php get_search_form(); ?>
 *
 * --- Poveznica za dodavanje prvog članka (samo za ulogirane autore) ---
 * <?php if ( current_user_can( 'publish_posts' ) ) : ?>
 *     <a href="<?php echo esc_url( admin_url( 'post-new.php' ) ); ?>">Dodaj prvi članak</a>
 * <?php endif; ?>
 *
 * --- Poveznica na početnu stranicu ---
 * <a href="<?php echo esc_url( home_url( '/' ) ); ?>">Povratak na početnu</a>
 *
 * --- Zadnji traženi pojam (kod prazne pretrage) ---
 * <?php echo esc_html( get_search_query() ); ?>
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package IZM_2024
 */

izm_prikazi_info_predloska(
	'template-parts/content-none.php',
	'Predložak — poruka kad nema pronađenog sadržaja (prazan blog ili pretraga bez rezultata).'
);
?>

<section class="no-results not-found">
	<header class="page-header">
		<h1 class="page-title"><?php esc_html_e( 'Ništa nije pronađeno', 'izm' ); ?></h1>
	</header><!-- .page-header -->

	<div class="page-content">
		<?php
		if ( is_home() && current_user_can( 'publish_posts' ) ) :

			printf(
				'<p>' . wp_kses(
					/* translators: 1: link to WP admin new post page. */
					__( 'Spremni objaviti prvi članak? <a href="%1$s">Krenite ovdje</a>.', 'izm' ),
					array(
						'a' => array(
							'href' => array(),
						),
					)
				) . '</p>',
				esc_url( admin_url( 'post-new.php' ) )
			);

		elseif ( is_search() ) :
			?>

			<p><?php esc_html_e( 'Nažalost, nijedan rezultat ne odgovara vašoj pretrazi. Pokušajte s drugim pojmovima.', 'izm' ); ?></p>
			<?php
			get_search_form();

		else :
			?>

			<p><?php esc_html_e( 'Čini se da ne možemo pronaći ono što tražite. Pokušajte pretražiti stranicu.', 'izm' ); ?></p>
			<?php
			get_search_form();

		endif;
		?>
	</div><!-- .page-content -->
</section><!-- .no-results -->

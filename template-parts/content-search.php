<?php
/**
 * template-parts/content-search.php — Predložak za rezultat pretrage
 *
 * OPIS:
 * Prikazuje jedan rezultat pretrage — naslov s poveznicom, meta podatke
 * i kratki izvadak (excerpt) teksta koji sadrži traženi pojam.
 *
 * KADA SE KORISTI:
 * - Učitava ga search.php za svaki pronađeni članak u petlji
 *
 * KORISNE WORDPRESS FUNKCIJE ZA REZULTAT PRETRAGE:
 *
 * --- Osnovno ---
 * Naslov:            <?php the_title(); ?>
 * Naslov s linkom:   <?php the_title( sprintf( '<h2><a href="%s">', esc_url( get_permalink() ) ), '</a></h2>' ); ?>
 * Kratki opis:       <?php the_excerpt(); ?>
 * Link:              <?php the_permalink(); ?>
 * ID:                <?php the_ID(); ?>
 * Tip sadržaja:      <?php echo esc_html( get_post_type() ); ?>
 *
 * --- HTML atributi ---
 * <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
 *
 * --- Meta podaci (za članke) ---
 * <?php if ( 'post' === get_post_type() ) : ?>
 *     <?php the_date(); ?> — <?php the_author(); ?>
 * <?php endif; ?>
 *
 * --- Istaknuta fotografija ---
 * <?php if ( has_post_thumbnail() ) : ?>
 *     <a href="<?php the_permalink(); ?>"><?php the_post_thumbnail( 'thumbnail' ); ?></a>
 * <?php endif; ?>
 *
 * --- Poveznica na cijeli sadržaj ---
 * <a href="<?php echo esc_url( get_permalink() ); ?>">Pogledaj rezultat &rarr;</a>
 *
 * --- Traženi pojam (iz URL-a) ---
 * <?php echo esc_html( get_search_query() ); ?>
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package IZM_2024
 */

izm_prikazi_info_predloska(
	'template-parts/content-search.php',
	'Predložak — prikaz jednog rezultata pretrage.',
	true
);
?>

<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
	<header class="entry-header">
		<?php the_title( sprintf( '<h2 class="entry-title"><a href="%s" rel="bookmark">', esc_url( get_permalink() ) ), '</a></h2>' ); ?>

		<?php if ( 'post' === get_post_type() ) : ?>
		<div class="entry-meta">
			<?php
			izm_posted_on();
			izm_posted_by();
			?>
		</div><!-- .entry-meta -->
		<?php endif; ?>
	</header><!-- .entry-header -->

	<?php izm_post_thumbnail(); ?>

	<div class="entry-summary">
		<?php the_excerpt(); ?>
	</div><!-- .entry-summary -->

	<footer class="entry-footer">
		<?php izm_entry_footer(); ?>
	</footer><!-- .entry-footer -->
</article><!-- #post-<?php the_ID(); ?> -->

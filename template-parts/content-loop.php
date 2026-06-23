<?php
/**
 * template-parts/content-loop.php — Predložak za članak u arhivi
 *
 * OPIS:
 * Određuje skraćeni prikaz članka unutar liste (petlje) na arhivskim
 * stranicama. Obično prikazuje naslov, datum, kratki opis i poveznicu
 * na cijeli članak — ne cijeli sadržaj.
 *
 * KADA SE KORISTI:
 * - Učitava ga archive.php putem get_template_part( 'template-parts/content-loop', ... )
 *
 * KORISNE WORDPRESS FUNKCIJE ZA PRIKAZ U ARHIVI:
 *
 * --- Osnovno ---
 * Naslov:            <?php the_title(); ?>
 * Naslov s linkom:   <?php the_title( '<h2><a href="' . esc_url( get_permalink() ) . '">', '</a></h2>' ); ?>
 * Kratki opis:       <?php the_excerpt(); ?>
 * Link članka:       <?php the_permalink(); ?>
 * ID članka:         <?php the_ID(); ?>
 *
 * --- HTML atributi članka ---
 * <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
 *
 * --- Meta podaci ---
 * Autor:             <?php the_author(); ?>
 * Datum:             <?php the_date(); ?>
 * Vrijeme:           <?php the_time(); ?>
 * Kategorije:        <?php the_category( ', ' ); ?>
 * Oznake:            <?php the_tags( '', ', ', '' ); ?>
 * Broj komentara:    <?php comments_number( '0', '1', '%' ); ?>
 *
 * --- Poveznica "Pročitaj više" ---
 * <a href="<?php echo esc_url( get_permalink() ); ?>" class="read-more">Pročitaj više &rarr;</a>
 *
 * --- Istaknuta fotografija ---
 * <?php if ( has_post_thumbnail() ) : ?>
 *     <a href="<?php the_permalink(); ?>">
 *         <?php the_post_thumbnail( 'medium' ); ?>
 *     </a>
 * <?php endif; ?>
 *
 * --- Lijepljeni (sticky) članak ---
 * <?php if ( is_sticky() ) : ?>
 *     <span class="sticky-badge">Istaknuto</span>
 * <?php endif; ?>
 *
 * --- Link za uređivanje (samo za administratore) ---
 * <?php edit_post_link( 'Uredi', '<span class="edit-link">', '</span>' ); ?>
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package IZM_2026
 */

izm_prikazi_info_predloska(
	'template-parts/content-loop.php',
	'Predložak — skraćeni prikaz članka u arhivi (kategorija, oznaka, datum).',
	true
);
?>

<!-- Ovdje pišemo izgled članka u listi arhive -->

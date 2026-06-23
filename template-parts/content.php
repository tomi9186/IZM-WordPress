<?php
/**
 * template-parts/content.php — Predložak za pojedinačni članak
 *
 * OPIS:
 * Određuje HTML izgled jednog blog članka kad se prikazuje u cijelosti
 * (npr. na single.php) ili u listi (npr. na index.php).
 *
 * KADA SE KORISTI:
 * - Učitava ga single.php i index.php putem get_template_part()
 *
 * KORISNE WORDPRESS FUNKCIJE ZA SADRŽAJ ČLANKA:
 *
 * --- Osnovno ---
 * Naslov:           <?php the_title(); ?>
 * Naslov (HTML tag): <?php the_title( '<h1 class="entry-title">', '</h1>' ); ?>
 * Sadržaj:          <?php the_content(); ?>
 * Kratki opis:      <?php the_excerpt(); ?>
 * Link članka:      <?php the_permalink(); ?>
 * ID članka:        <?php the_ID(); ?>
 *
 * --- HTML atributi članka ---
 * <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
 *
 * --- Meta podaci (autor, datum) ---
 * Autor:            <?php the_author(); ?>
 * Autor (s linkom): <?php the_author_posts_link(); ?>
 * Datum:            <?php the_date(); ?>
 * Vrijeme:          <?php the_time(); ?>
 * Kategorije:       <?php the_category( ', ' ); ?>
 * Oznake:           <?php the_tags( '', ', ', '' ); ?>
 * Broj komentara:   <?php comments_number( '0 komentara', '1 komentar', '% komentara' ); ?>
 *
 * --- Istaknuta fotografija ---
 * <?php if ( has_post_thumbnail() ) : ?>
 *     <div class="featured-image">
 *         <?php the_post_thumbnail( 'full' ); ?>
 *     </div>
 * <?php endif; ?>
 *
 * --- Višestranični članak (<!--nextpage--> u editoru) ---
 * <?php wp_link_pages( array( 'before' => '<div class="page-links">', 'after' => '</div>' ) ); ?>
 *
 * --- Navigacija prethodni / sljedeći članak ---
 * <?php the_post_navigation( array(
 *     'prev_text' => '&larr; %title',
 *     'next_text' => '%title &rarr;',
 * ) ); ?>
 *
 * --- Komentari ---
 * <?php if ( comments_open() || get_comments_number() ) : comments_template(); endif; ?>
 *
 * --- Link za uređivanje (samo za administratore) ---
 * <?php edit_post_link( 'Uredi članak', '<p class="edit-link">', '</p>' ); ?>
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package IZM_2026
 */

izm_prikazi_info_predloska(
	'template-parts/content.php',
	'Predložak — izgled pojedinačnog blog članka. Uredite HTML ispod ovog bannera.',
	true
);
?>

<!-- Ovdje pišemo izgled članka -->

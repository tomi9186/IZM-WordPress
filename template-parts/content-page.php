<?php
/**
 * template-parts/content-page.php — Predložak za statičku stranicu
 *
 * OPIS:
 * Određuje HTML izgled jedne WordPress stranice (Page).
 * Za razliku od članka, obično nema meta podatke (datum, autor).
 *
 * KADA SE KORISTI:
 * - Učitava ga page.php putem get_template_part( 'template-parts/content', 'page' )
 *
 * KORISNE WORDPRESS FUNKCIJE ZA SADRŽAJ STRANICE:
 *
 * --- Osnovno ---
 * Naslov:           <?php the_title(); ?>
 * Naslov (HTML tag): <?php the_title( '<h1 class="entry-title">', '</h1>' ); ?>
 * Sadržaj:          <?php the_content(); ?>
 * Link stranice:    <?php the_permalink(); ?>
 * ID stranice:      <?php the_ID(); ?>
 *
 * --- HTML atributi članka ---
 * <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
 *
 * --- Istaknuta fotografija ---
 * <?php if ( has_post_thumbnail() ) : ?>
 *     <div class="featured-image">
 *         <?php the_post_thumbnail( 'full' ); ?>
 *     </div>
 * <?php endif; ?>
 *
 * --- Višestranični sadržaj (kad u editoru dodate <!--nextpage-->) ---
 * <?php wp_link_pages( array( 'before' => '<div class="page-links">', 'after' => '</div>' ) ); ?>
 *
 * --- Kratki opis (ako je postavljen u editoru) ---
 * <?php the_excerpt(); ?>
 *
 * --- Link za uređivanje (vidljiv samo prijavljenom administratoru) ---
 * <?php edit_post_link( 'Uredi stranicu', '<p class="edit-link">', '</p>' ); ?>
 *
 * --- Podstranice (hijerarhija stranica, npr. roditelj → djeca) ---
 * <?php
 * wp_list_pages( array(
 *     'child_of'    => $post->ID,
 *     'title_li'    => '',
 * ) );
 * ?>
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package IZM_2026
 */

izm_prikazi_info_predloska(
	'template-parts/content-page.php',
	'Predložak — izgled statičke stranice (npr. O nama). Uredite HTML ispod ovog bannera.'
);
?>

<!-- Ovdje pišemo izgled stranice -->

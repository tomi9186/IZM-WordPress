<?php
/**
 * comments.php — Područje komentara
 *
 * OPIS:
 * Prikazuje listu komentara i obrazac za dodavanje novog komentara
 * na člancima. Uključuje se iz template-parts/content.php pomoću
 * comments_template().
 *
 * KADA SE KORISTI:
 * - Na pojedinačnim člancima (single post) gdje su komentari uključeni
 * - Ne prikazuje se ako je članak zaštićen lozinkom
 *
 * ŠTO UREĐIVATI:
 * Izgled liste komentara i obrasca; WordPress funkcije wp_list_comments()
 * i comment_form() generiraju većinu HTML-a.
 *
 * KORISNE WORDPRESS FUNKCIJE ZA KOMENTARE:
 *
 * --- Učitavanje komentara (iz content.php) ---
 * <?php if ( comments_open() || get_comments_number() ) : comments_template(); endif; ?>
 *
 * --- Broj komentara ---
 * <?php comments_number( 'Nema komentara', '1 komentar', '% komentara' ); ?>
 *
 * --- Lista komentara ---
 * <?php wp_list_comments( array( 'style' => 'ol', 'short_ping' => true ) ); ?>
 *
 * --- Obrazac za novi komentar ---
 * <?php comment_form(); ?>
 *
 * --- Navigacija između stranica komentara ---
 * <?php the_comments_navigation(); ?>
 *
 * --- Provjera jesu li komentari otvoreni ---
 * <?php if ( comments_open() ) : ?> ... <?php endif; ?>
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package IZM_2024
 */

if ( post_password_required() ) {
	return;
}
?>

<div id="comments" class="comments-area">

	<?php izm_prikazi_info_predloska( 'comments.php', 'Komentari — lista komentara i obrazac za novi komentar na članku.' ); ?>

	<?php
	if ( have_comments() ) :
		?>
		<h2 class="comments-title">
			<?php
			$izm_comment_count = get_comments_number();
			if ( '1' === $izm_comment_count ) {
				printf(
					/* translators: 1: title. */
					esc_html__( 'Jedan komentar na &ldquo;%1$s&rdquo;', 'izm' ),
					'<span>' . wp_kses_post( get_the_title() ) . '</span>'
				);
			} else {
				printf(
					/* translators: 1: comment count number, 2: title. */
					esc_html( _nx( '%1$s komentar na &ldquo;%2$s&rdquo;', '%1$s komentara na &ldquo;%2$s&rdquo;', $izm_comment_count, 'comments title', 'izm' ) ),
					number_format_i18n( $izm_comment_count ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
					'<span>' . wp_kses_post( get_the_title() ) . '</span>'
				);
			}
			?>
		</h2><!-- .comments-title -->

		<?php the_comments_navigation(); ?>

		<ol class="comment-list">
			<?php
			wp_list_comments(
				array(
					'style'      => 'ol',
					'short_ping' => true,
				)
			);
			?>
		</ol><!-- .comment-list -->

		<?php
		the_comments_navigation();

		if ( ! comments_open() ) :
			?>
			<p class="no-comments"><?php esc_html_e( 'Komentari su zatvoreni.', 'izm' ); ?></p>
			<?php
		endif;

	endif;

	comment_form();
	?>

</div><!-- #comments -->

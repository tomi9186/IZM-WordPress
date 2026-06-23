<?php
/**
 * footer.php — Podnožje stranice
 *
 * OPIS:
 * Ovaj predložak zatvara HTML dokument i ispisuje sadržaj na dnu svake
 * stranice (npr. copyright, kontakt, dodatne poveznice).
 *
 * KADA SE KORISTI:
 * Uključuje se na kraju gotovo svakog predloška pomoću get_footer().
 *
 * ŠTO UREĐIVATI:
 * - Tekst u podnožju (copyright, kontakt)
 * - Dodatne poveznice ili widgeti
 * - Zatvaranje Bootstrap kontejnera ako ste ga otvorili u header.php
 *
 * KORISNE WORDPRESS FUNKCIJE ZA PODNOŽJE:
 *
 * --- Osnovno ---
 * Naziv stranice:  <?php bloginfo( 'name' ); ?>
 * URL početne:     <?php echo esc_url( home_url( '/' ) ); ?>
 * Trenutna godina: <?php echo esc_html( date( 'Y' ) ); ?>
 *
 * --- Primjer copyright teksta ---
 * &copy; <?php echo esc_html( date( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>. Sva prava pridržana.
 *
 * --- Obavezna funkcija (ne uklanjati!) ---
 * <?php wp_footer(); ?> — učitava skripte i plugin funkcionalnosti
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package IZM_2024
 */

izm_prikazi_info_predloska(
	'footer.php',
	'Podnožje — donji dio stranice. Ovdje dodajte copyright, kontakt i zatvaranje HTML-a.'
);
?>

<?php wp_footer(); ?>

</body>
</html>

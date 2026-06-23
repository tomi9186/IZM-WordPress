<?php
/**
 * header.php — Zaglavlje stranice
 *
 * OPIS:
 * Ovaj predložak ispisuje početak HTML dokumenta: <head>, otvaranje <body>
 * i sve što ide na vrh svake stranice (npr. navigacija, logo).
 *
 * KADA SE KORISTI:
 * Uključuje se na početku gotovo svakog predloška pomoću get_header().
 *
 * ŠTO UREĐIVATI:
 * - Navigacijski izbornik (wp_nav_menu)
 * - Logo i naslov stranice
 * - Bootstrap navigacijska traka
 *
 * KORISNE WORDPRESS FUNKCIJE ZA ZAGLAVLJE:
 *
 * --- Osnovno ---
 * Naziv stranice:    <?php bloginfo( 'name' ); ?>
 * Opis stranice:     <?php bloginfo( 'description' ); ?>
 * URL početne:       <?php echo esc_url( home_url( '/' ) ); ?>
 * Putanja do teme:   <?php echo esc_url( get_template_directory_uri() ); ?>
 * Jezik stranice:    <?php language_attributes(); ?>  (na <html> tagu)
 * CSS klase bodyja:  <?php body_class(); ?>           (na <body> tagu)
 *
 * --- Logo (Customizer → Izgled → Prilagodi → Identitet stranice) ---
 * <?php the_custom_logo(); ?>
 *
 * --- Navigacijski izbornik ---
 * <?php
 * wp_nav_menu( array(
 *     'theme_location' => 'menu-1',
 *     'menu_id'        => 'glavni-izbornik',
 *     'menu_class'     => 'navbar-nav',
 *     'container'      => 'nav',
 * ) );
 * ?>
 *
 * --- Obavezne WordPress funkcije (ne uklanjati!) ---
 * <?php wp_head(); ?>      — u <head> sekciji
 * <?php wp_body_open(); ?> — odmah nakon <body>
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package IZM_2024
 */

?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">

	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<?php
izm_prikazi_info_predloska(
	'header.php',
	'Zaglavlje — početak HTML dokumenta. Ovdje dodajte navigaciju, logo i gornji dio stranice.'
);
?>

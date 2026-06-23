# Struktura WordPress teme — IZM 2024

Vodič za studente: objašnjenje bitnih datoteka u temi, njihova uloga, gdje se prikazuju, što treba uređivati i korisni savjeti za izradu vlastite WordPress teme.

---

## Sadržaj

### Osnove
1. [Kako WordPress bira predložak](#kako-wordpress-bira-predložak)
2. [Pregled strukture mape](#pregled-strukture-mape)
3. [Obavezne datoteke](#obavezne-datoteke)
4. [Glavni predlošci (PHP)](#glavni-predlošci-php)
5. [Predlošci u mapi template-parts](#predlošci-u-mapi-template-parts)
6. [Pomoćne datoteke (inc/)](#pomoćne-datoteke-inc)
7. [Ostale datoteke](#ostale-datoteke)
8. [Informativni banneri za učenje](#informativni-banneri-za-učenje)
9. [Često korištene WordPress funkcije](#često-korištene-wordpress-funkcije)
10. [Primjeri — koja stranica koristi koji predložak](#primjeri--koja-stranica-koristi-koji-predložak)

### Vodič za izradu
11. [Kontrolna lista zadataka po tjednima](#kontrolna-lista-zadataka-po-tjednima)
12. [Preporučeni prioriteti](#preporučeni-prioriteti)
13. [Bootstrap HTML kosturi](#bootstrap-html-kosturi)
14. [Prilagođeni predložak stranice](#prilagođeni-predložak-stranice)
15. [front-page.php i home.php](#front-pagephp-i-homephp)
16. [Primjeri za functions.php](#primjeri-za-functionsphp)
17. [Rad sa slikama](#rad-sa-slikama)
18. [screenshot.png](#screenshotpng)

### Kvaliteta i otklanjanje grešaka
19. [Sigurnost i dobre prakse](#sigurnost-i-dobre-prakse)
20. [Debug i alati za učenje](#debug-i-alati-za-učenje)
21. [Česte greške i rješenja](#česte-greške-i-rješenja)

### Napredno
22. [Napredne teme za završni projekt](#napredne-teme-za-završni-projekt)

---

## Kako WordPress bira predložak

WordPress ne koristi jedan predložak za cijelu stranicu. Za svaki zahtjev (npr. otvaranje članka, kategorije ili stranice) prolazi kroz **hijerarhiju predložaka** i bira **najspecifičniji** dostupan file.

Ako specifičniji predložak ne postoji, WordPress pada na općenitiji, sve dok ne dođe do `index.php` — to je **zadani (fallback) predložak** koji uvijek mora postojati.

```
Posjetitelj otvara URL
        │
        ▼
WordPress prepoznaje tip sadržaja
(npr. članak, stranica, kategorija, pretraga, 404)
        │
        ▼
Traži najspecifičniji predložak
(npr. single.php za članak)
        │
        ▼
Učitava header.php → glavni predložak → footer.php
        │
        ▼
Glavni predložak poziva template-parts
(npr. content.php za izgled članka)
```

### Dijagram hijerarhije predložaka

```
Članak (post)          → single.php      → template-parts/content.php
Stranica (page)        → page.php        → template-parts/content-page.php
Kategorija / oznaka    → archive.php     → template-parts/content-loop.php
Pretraga               → search.php      → template-parts/content-search.php
Nepostojeći URL        → 404.php
Početna (blog lista)   → home.php → index.php
Početna (statička)     → front-page.php  → page.php
Nema sadržaja          → (bilo koji)     → template-parts/content-none.php
```

---

## Pregled strukture mape

```
izm/
├── style.css              ← metapodaci teme + vlastiti CSS
├── functions.php          ← konfiguracija i postavke teme
├── index.php              ← zadani predložak
├── header.php             ← zaglavlje (vrh stranice)
├── footer.php             ← podnožje (dno stranice)
├── page.php               ← statičke stranice
├── single.php             ← pojedinačni članak
├── archive.php            ← arhive (kategorije, oznake…)
├── search.php             ← rezultati pretrage
├── 404.php                ← stranica nije pronađena
├── sidebar.php            ← bočna traka s widgetima
├── comments.php           ← komentari na članku
├── template-parts/        ← predlošci za sadržaj (ponovno upotrebljivi)
│   ├── content.php
│   ├── content-page.php
│   ├── content-loop.php
│   ├── content-search.php
│   └── content-none.php
├── inc/                   ← pomoćne PHP datoteke
│   ├── template-functions.php
│   ├── template-tags.php
│   ├── customizer.php
│   └── custom-header.php
├── js/                    ← JavaScript datoteke
├── images/                ← slike teme (logo, ikone…) — dodajte po potrebi
└── languages/             ← datoteke za prijevod
```

---

## Obavezne datoteke

### `style.css`

| | |
|---|---|
| **Za što služi** | WordPress iz nje čita naziv teme, autora, verziju i opis. U istu datoteku dodajete i vlastite CSS stilove. |
| **Gdje se prikazuje** | Ne prikazuje se direktno na stranici — WordPress je registrira kao stylesheet i učitava u `<head>`. |
| **Što uređivati** | Zaglavlje (Theme Name, Author, Description…) i CSS stilove na dnu datoteke. |

Bez ispravnog zaglavlja u `style.css` WordPress **neće prepoznati temu**.

---

### `index.php`

| | |
|---|---|
| **Za što služi** | Najopćenitiji predložak. Obavezan je u svakoj temi. |
| **Gdje se prikazuje** | Kad nijedan specifičniji predložak ne odgovara upitu — npr. lista članaka na blogu ako ne postoji `home.php`. |
| **Što uređivati** | Strukturu glavnog sadržaja i petlju koja učitava `template-parts/content.php`. |

---

### `functions.php`

| | |
|---|---|
| **Za što služi** | Centralna konfiguracija teme: registrira izbornike, widgete, podršku za slike, učitava CSS/JS (Bootstrap, Font Awesome). |
| **Gdje se prikazuje** | Ne prikazuje se na ekranu — izvršava se u pozadini pri svakom učitavanju stranice. |
| **Što uređivati** | Vlastite PHP funkcije na dnu datoteke (ispod komentara `/* Ovdje mi pišemo svoj kod u nastavku */`). |

---

## Glavni predlošci (PHP)

Svaki glavni predložak slijedi isti obrazac:

```php
get_header();    // učitava header.php
// ... sadržaj stranice ...
get_footer();    // učitava footer.php
```

### `header.php` — Zaglavlje

| | |
|---|---|
| **Za što služi** | Početak HTML dokumenta: `<html>`, `<head>`, otvaranje `<body>`. Ovdje ide navigacija, logo, gornji dio stranice. |
| **Gdje se prikazuje** | Na **vrhu svake stranice** — poziva ga `get_header()` iz svakog glavnog predloška. |
| **Što uređivati** | Navigacijski izbornik (`wp_nav_menu`), logo, Bootstrap navbar. |

**Korisne funkcije:**
- `wp_nav_menu()` — prikaz izbornika
- `home_url()` — URL početne stranice
- `get_template_directory_uri()` — putanja do mape teme (za slike)
- `bloginfo( 'name' )` — naziv web stranice
- `the_custom_logo()` — logo iz Customizera

---

### `footer.php` — Podnožje

| | |
|---|---|
| **Za što služi** | Zatvara HTML dokument. Donji dio stranice: copyright, kontakt, dodatne poveznice. |
| **Gdje se prikazuje** | Na **dnu svake stranice** — poziva ga `get_footer()`. |
| **Što uređivati** | Tekst podnožja, poveznice, zatvaranje Bootstrap kontejnera. |

> **Važno:** `wp_footer()` mora ostati u datoteci — WordPress ga koristi za učitavanje skripti i plugina.

---

### `page.php` — Statičke stranice

| | |
|---|---|
| **Za što služi** | Prikazuje WordPress **stranice** (Pages): O nama, Kontakt, Usluge… |
| **Gdje se prikazuje** | Kad posjetitelj otvori bilo koju statičku stranicu iz admina (Stranice → Sve stranice). |
| **Što uređivati** | Strukturu oko sadržaja; sam izgled stranice pišete u `template-parts/content-page.php`. |

**Primjer URL-a:** `vase-stranice.com/o-nama/`

---

### `single.php` — Pojedinačni članak

| | |
|---|---|
| **Za što služi** | Prikazuje **jedan blog članak** u cijelosti. |
| **Gdje se prikazuje** | Kad posjetitelj klikne na naslov članka i otvori ga. |
| **Što uređivati** | Strukturu oko članka; izgled članka pišete u `template-parts/content.php`. |

**Primjer URL-a:** `vase-stranice.com/naslov-clanka/`

---

### `archive.php` — Arhive

| | |
|---|---|
| **Za što služi** | Prikazuje **listu članaka** grupiranih po kategoriji, oznaci, datumu ili autoru. |
| **Gdje se prikazuje** | Na stranicama arhive — npr. klik na kategoriju ili oznaku. |
| **Što uređivati** | Zaglavlje arhive i petlju; izgled svakog članka u listi pišete u `template-parts/content-loop.php`. |

**Primjeri URL-a:**
- `vase-stranice.com/category/novosti/`
- `vase-stranice.com/tag/tehnologija/`
- `vase-stranice.com/2024/06/`

---

### `search.php` — Rezultati pretrage

| | |
|---|---|
| **Za što služi** | Prikazuje rezultate kad korisnik nešto pretraži na stranici. |
| **Gdje se prikazuje** | Nakon slanja obrasca za pretragu. |
| **Što uređivati** | Naslov s traženim pojmom; izgled svakog rezultata u `template-parts/content-search.php`. |

**Primjer URL-a:** `vase-stranice.com/?s=wordpress`

---

### `404.php` — Stranica nije pronađena

| | |
|---|---|
| **Za što služi** | Prikazuje poruku o grešci kad URL ne postoji. |
| **Gdje se prikazuje** | Automatski kad WordPress ne pronađe sadržaj (pogrešna adresa, obrisan članak). |
| **Što uređivati** | Poruku za korisnika, poveznicu na početnu, obrazac za pretragu. |

---

### `sidebar.php` — Bočna traka

| | |
|---|---|
| **Za što služi** | Prikazuje **widget područje** (tražilica, kategorije, nedavni članci…). |
| **Gdje se prikazuje** | Samo kad predložak pozove `get_sidebar()` — u ovoj temi to radi `search.php`. Prikazuje se samo ako je u bočnoj traci dodan barem jedan widget. |
| **Što uređivati** | HTML oko widgeta; same widgete dodajete u WP adminu: **Izgled → Widgeti**. |

---

### `comments.php` — Komentari

| | |
|---|---|
| **Za što služi** | Prikazuje listu komentara i obrazac za novi komentar. |
| **Gdje se prikazuje** | Na člancima gdje su komentari uključeni — poziva se iz `content.php` funkcijom `comments_template()`. |
| **Što uređivati** | Izgled liste komentara i obrasca (većinu generiraju `wp_list_comments()` i `comment_form()`). |

---

## Predlošci u mapi template-parts

Datoteke u mapi `template-parts/` su **predlošci za sadržaj** koje glavni predlošci učitavaju pomoću:

```php
get_template_part( 'template-parts/content', 'page' );
// učitava: template-parts/content-page.php
```

Razdvajaju logiku glavnog predloška od HTML izgleda sadržaja — isti predložak može se koristiti na više mjesta.

### `content.php` — Izgled članka

| | |
|---|---|
| **Za što služi** | HTML izgled jednog blog članka. |
| **Gdje se prikazuje** | Na `single.php` (cijeli članak) i `index.php` (članak u listi). |
| **Što uređivati** | HTML ispod komentara — naslov, sadržaj, slika, meta podaci. |

---

### `content-page.php` — Izgled stranice

| | |
|---|---|
| **Za što služi** | HTML izgled statičke WordPress stranice. |
| **Gdje se prikazuje** | Na `page.php`. |
| **Što uređivati** | HTML ispod komentara — naslov i sadržaj stranice. |

---

### `content-loop.php` — Članak u arhivi

| | |
|---|---|
| **Za što služi** | **Skraćeni** prikaz članka u listi (naslov, datum, kratki opis, poveznica). |
| **Gdje se prikazuje** | Na `archive.php` — jednom po članku u petlji. |
| **Što uređivati** | Kompaktni prikaz članka za arhivske stranice. |

---

### `content-search.php` — Rezultat pretrage

| | |
|---|---|
| **Za što služi** | Prikaz jednog rezultata pretrage (naslov, izvadak teksta). |
| **Gdje se prikazuje** | Na `search.php` — jednom po rezultatu. |
| **Što uređivati** | HTML jednog rezultata; u ovoj temi već sadrži osnovni primjer. |

---

### `content-none.php` — Nema sadržaja

| | |
|---|---|
| **Za što služi** | Poruka kad nema pronađenih objava. |
| **Gdje se prikazuje** | Na `index.php`, `archive.php` i `search.php` kad je rezultat prazan. |
| **Što uređivati** | Poruke za korisnika i obrazac za pretragu. |

---

## Pomoćne datoteke (inc/)

Datoteke u mapi `inc/` nisu predlošci — ne prikazuju se na ekranu. Proširuju funkcionalnost teme i uključuju se iz `functions.php`.

| Datoteka | Namjena |
|----------|---------|
| `template-functions.php` | Dodatne funkcije teme (npr. CSS klase na `<body>`, informativni banneri za studente). |
| `template-tags.php` | Pomoćne funkcije za predloške: datum objave, autor, kategorije, istaknuta slika. |
| `customizer.php` | Postavke u **Izgled → Prilagodi** (Customizer). |
| `custom-header.php` | Podrška za prilagođeno zaglavlje stranice. |
| `jetpack.php` | Kompatibilnost s Jetpack pluginom (učitava se samo ako je Jetpack aktivan). |

---

## Ostale datoteke

| Datoteka / mapa | Namjena |
|-----------------|---------|
| `js/navigation.js` | JavaScript za mobilni izbornik (hamburger meni). |
| `js/customizer.js` | JavaScript za WordPress Customizer. |
| `languages/` | Datoteke za prijevod teme na druge jezike. |
| `style-rtl.css` | Stilovi za jezike koji se pišu s desna na lijevo (arapski, hebrejski…). |
| `phpcs.xml.dist` | Pravila za provjeru kvalitete PHP koda (razvojni alat). |

---

## Informativni banneri za učenje

Tema uključuje plave info bannere koji se prikazuju na ekranu dok učite. Svaki banner pokazuje **naziv aktivne datoteke** i kratki opis.

Funkcija `izm_prikazi_info_predloska()` nalazi se u `inc/template-functions.php`.

**Isključivanje bannera** (kad tema bude gotova za stvarnu upotrebu):

```php
// U inc/template-functions.php promijenite:
define( 'IZM_PRIKAZI_INFO_PREDLOSAKA', false );
```

### Primjer hijerarhije na ekranu (otvaranje članka)

```
┌─────────────────────────────────────────┐
│  header.php — zaglavlje                  │
├─────────────────────────────────────────┤
│  single.php — predložak za članak        │
│  ┌───────────────────────────────────┐   │
│  │ content.php — izgled članka        │   │
│  │ (ovdje pišete HTML članka)         │   │
│  └───────────────────────────────────┘   │
├─────────────────────────────────────────┤
│  footer.php — podnožje                   │
└─────────────────────────────────────────┘
```

---

## Često korištene WordPress funkcije

Funkcije koje pišete **unutar petlje** (`while ( have_posts() )`) ili nakon `the_post()`:

| Funkcija | Što radi |
|----------|----------|
| `the_title()` | Ispisuje naslov objave |
| `the_content()` | Ispisuje puni sadržaj |
| `the_excerpt()` | Ispisuje kratki opis (izvadak) |
| `the_permalink()` | Ispisuje URL objave |
| `the_author()` | Ispisuje ime autora |
| `the_date()` | Ispisuje datum objave |
| `the_category( ', ' )` | Ispisuje kategorije |
| `the_tags( '', ', ', '' )` | Ispisuje oznake |
| `the_post_thumbnail( 'full' )` | Ispisuje istaknutu fotografiju |
| `has_post_thumbnail()` | Provjerava postoji li istaknuta slika |
| `get_header()` | Učitava `header.php` |
| `get_footer()` | Učitava `footer.php` |
| `get_sidebar()` | Učitava `sidebar.php` |
| `get_template_part()` | Učitava datoteku iz `template-parts/` |
| `wp_nav_menu()` | Prikazuje navigacijski izbornik |
| `comments_template()` | Učitava `comments.php` |

### Primjer petlje za članak

```php
<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>

    <article>
        <h1><?php the_title(); ?></h1>
        <?php the_content(); ?>
    </article>

<?php endwhile; endif; ?>
```

---

## Primjeri — koja stranica koristi koji predložak

| Što posjetitelj otvori | Glavni predložak | Template-part |
|------------------------|------------------|---------------|
| Početna / lista članaka | `index.php` | `content.php` |
| Jedan blog članak | `single.php` | `content.php` |
| Stranica "O nama" | `page.php` | `content-page.php` |
| Kategorija "Novosti" | `archive.php` | `content-loop.php` |
| Pretraga "wordpress" | `search.php` | `content-search.php` |
| Nepostojeći URL | `404.php` | — |
| Prazan blog / prazna pretraga | odgovarajući predložak | `content-none.php` |

---

## Kontrolna lista zadataka po tjednima

Koristite ovu listu kao vodič kroz izradu teme. Označite svaki korak kad ga završite.

### Tjedan 1 — Osnove i struktura
- [ ] Aktivirati temu u WordPressu (Izgled → Teme)
- [ ] Urediti zaglavlje u `style.css` (naziv teme, autor)
- [ ] Napraviti navigaciju u `header.php` (`wp_nav_menu`)
- [ ] Napraviti podnožje u `footer.php` (copyright, poveznice)
- [ ] Kreirati izbornik u WP adminu i dodijeliti ga lokaciji "Primary"

### Tjedan 2 — Statičke stranice
- [ ] Urediti `template-parts/content-page.php`
- [ ] Kreirati stranice u WP adminu: Početna, O nama, Kontakt
- [ ] Postaviti statičku početnu stranicu (Postavke → Čitanje)

### Tjedan 3 — Blog članci
- [ ] Urediti `template-parts/content.php`
- [ ] Objaviti 3–5 testnih članaka s istaknutim slikama
- [ ] Dodati prikaz kategorija, datuma i autora

### Tjedan 4 — Arhive i pretraga
- [ ] Urediti `template-parts/content-loop.php`
- [ ] Provjeriti prikaz kategorija i oznaka (`archive.php`)
- [ ] Testirati pretragu (`search.php`)
- [ ] Urediti `404.php`

### Tjedan 5 — Dovršetak
- [ ] Dodati vlastite stilove u `style.css`
- [ ] Dodati widgete u bočnu traku (ako je potrebno)
- [ ] Isključiti info bannere (`IZM_PRIKAZI_INFO_PREDLOSAKA = false`)
- [ ] Dodati `screenshot.png` (880×660 px)
- [ ] Testirati temu na mobitelu (responzivnost)

### Bonus zadaci
- [ ] Napraviti prilagođeni predložak stranice (`page-kontakt.php`)
- [ ] Dodati `front-page.php` za poseban izgled početne
- [ ] Dodati footer izbornik u `functions.php`
- [ ] Prikazati 3 najnovija članka na početnoj (`WP_Query`)

---

## Preporučeni prioriteti

Ako želite maksimalan učinak uz manje posla, slijedite ovaj redoslijed:

| Prioritet | Što napraviti | Zašto |
|-----------|---------------|-------|
| 1 | Bootstrap kostur u `header.php` i `footer.php` | Student odmah vidi funkcionalnu stranicu |
| 2 | `template-parts/content-page.php` | Najjednostavniji predložak za vježbu |
| 3 | `template-parts/content.php` | Uči petlju i WordPress funkcije |
| 4 | Kontrolna lista po tjednima (gore) | Jasni koraci bez lutanja |
| 5 | `screenshot.png` | Profesionalniji izgled u WP adminu |
| 6 | Sekcija čestih grešaka (dolje) | Štedi vrijeme na nastavi i kod kuće |

### Redoslijed uređivanja datoteka

1. **`header.php`** — navigacija i gornji dio stranice
2. **`footer.php`** — podnožje
3. **`template-parts/content-page.php`** — izgled statičkih stranica
4. **`template-parts/content.php`** — izgled blog članaka
5. **`template-parts/content-loop.php`** — izgled članaka u arhivi
6. **`style.css`** — vlastiti CSS stilovi
7. **`functions.php`** — vlastite PHP funkcije po potrebi

---

## Bootstrap HTML kosturi

Predlošci u temi namjerno ostaju prazni kako biste sami gradili izgled. Ako ne znate odakle krenuti, evo **spremnih Bootstrap kostura** koje možete kopirati u odgovarajuće datoteke.

### Navbar u `header.php`

```php
<header class="site-header">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
                <?php bloginfo( 'name' ); ?>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#glavni-izbornik" aria-controls="glavni-izbornik"
                aria-expanded="false" aria-label="Otvori izbornik">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="glavni-izbornik">
                <?php
                wp_nav_menu( array(
                    'theme_location' => 'menu-1',
                    'container'      => false,
                    'menu_class'     => 'navbar-nav ms-auto',
                    'fallback_cb'    => false,
                ) );
                ?>
            </div>
        </div>
    </nav>
</header>

<div id="content" class="site-content">
    <div class="container py-4">
```

### Podnožje u `footer.php`

```php
    </div><!-- .container -->
</div><!-- #content -->

<footer class="site-footer bg-dark text-white py-4 mt-5">
    <div class="container text-center">
        <p class="mb-0">
            &copy; <?php echo esc_html( date( 'Y' ) ); ?>
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="text-white">
                <?php bloginfo( 'name' ); ?>
            </a>. Sva prava pridržana.
        </p>
    </div>
</footer>

<?php wp_footer(); ?>
```

> **Napomena:** Ako koristite gornji kostur u `header.php`, otvorili ste `<div class="container">` — zatvorite ga u `footer.php` kao u primjeru iznad.

### Članak u `template-parts/content.php`

```php
<article id="post-<?php the_ID(); ?>" <?php post_class( 'mb-5' ); ?>>
    <header class="entry-header">
        <?php the_title( '<h1 class="entry-title">', '</h1>' ); ?>
        <div class="entry-meta text-muted mb-3">
            <span><?php the_date(); ?></span> &bull;
            <span><?php the_author(); ?></span>
        </div>
    </header>

    <?php if ( has_post_thumbnail() ) : ?>
        <div class="featured-image mb-4">
            <?php the_post_thumbnail( 'large', array( 'class' => 'img-fluid rounded' ) ); ?>
        </div>
    <?php endif; ?>

    <div class="entry-content">
        <?php the_content(); ?>
    </div>

    <footer class="entry-footer mt-3">
        <?php the_category( ', ' ); ?>
        <?php the_tags( '<p class="tags">Oznake: ', ', ', '</p>' ); ?>
    </footer>
</article>

<?php if ( comments_open() || get_comments_number() ) : comments_template(); endif; ?>
```

### Stranica u `template-parts/content-page.php`

```php
<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
    <header class="entry-header mb-4">
        <?php the_title( '<h1 class="entry-title">', '</h1>' ); ?>
    </header>

    <?php if ( has_post_thumbnail() ) : ?>
        <div class="featured-image mb-4">
            <?php the_post_thumbnail( 'large', array( 'class' => 'img-fluid rounded' ) ); ?>
        </div>
    <?php endif; ?>

    <div class="entry-content">
        <?php the_content(); ?>
    </div>
</article>
```

---

## Prilagođeni predložak stranice

Ponekad trebate poseban izgled za **jednu** stranicu (npr. Kontakt s mapom i obrascem). Za to kreirate novu datoteku u korijenu teme.

### Primjer: `page-kontakt.php`

```php
<?php
/**
 * Predložak za stranicu Kontakt
 *
 * Template Name: Kontakt
 *
 * @package IZM_2024
 */

get_header();
?>

<main id="primary" class="site-main">
    <div class="container py-4">
        <?php while ( have_posts() ) : the_post(); ?>
            <article <?php post_class(); ?>>
                <h1><?php the_title(); ?></h1>
                <div class="row">
                    <div class="col-md-6">
                        <?php the_content(); ?>
                    </div>
                    <div class="col-md-6">
                        <!-- Ovdje dodajte kontakt obrazac, mapu, itd. -->
                    </div>
                </div>
            </article>
        <?php endwhile; ?>
    </div>
</main>

<?php get_footer(); ?>
```

### Razlika između predložaka stranica

| Datoteka | Kada se koristi |
|----------|-----------------|
| `page.php` | Za **sve** stranice (zadano) |
| `page-kontakt.php` | Automatski za stranicu sa slugom `kontakt` |
| `Template Name: Kontakt` | Ručno odabirete u adminu: Stranice → Uredi → Predložak |

---

## front-page.php i home.php

Česta zabuna na početku: **početna stranica nije uvijek ista kao blog**.

### Postavke u WordPressu

Idite na **Postavke → Čitanje**:

| Postavka | Koji predložak WordPress traži |
|----------|-------------------------------|
| Vaše najnovije objave | `home.php` → ako ne postoji, `index.php` |
| Statička stranica | `front-page.php` → ako ne postoji, `page.php` |

### Kada kreirati koji file

| Datoteka | Namjena |
|----------|---------|
| `front-page.php` | Poseban izgled početne (hero sekcija, slider, poziv na akciju…) |
| `home.php` | Poseban izgled **liste članaka** kad je početna = blog |

### Primjer `front-page.php`

```php
<?php
/**
 * Predložak za početnu stranicu
 *
 * @package IZM_2024
 */

get_header();
?>

<main id="primary" class="site-main">
    <section class="hero bg-primary text-white text-center py-5">
        <div class="container">
            <h1><?php bloginfo( 'name' ); ?></h1>
            <p class="lead"><?php bloginfo( 'description' ); ?></p>
            <a href="<?php echo esc_url( home_url( '/o-nama/' ) ); ?>" class="btn btn-light">
                Saznaj više
            </a>
        </div>
    </section>

    <div class="container py-5">
        <?php
        // Prikaz sadržaja statičke početne stranice
        while ( have_posts() ) :
            the_post();
            the_content();
        endwhile;
        ?>
    </div>
</main>

<?php get_footer(); ?>
```

---

## Primjeri za functions.php

Vlastiti kod pišite na dnu `functions.php`, ispod komentara `/* Ovdje mi pišemo svoj kod u nastavku */`.

### Bootstrap klase na stavkama izbornika

```php
function izm_nav_link_klasa( $atts, $item, $args ) {
    $atts['class'] = 'nav-link';
    return $atts;
}
add_filter( 'nav_menu_link_attributes', 'izm_nav_link_klasa', 10, 3 );
```

### Registracija footer izbornika

```php
function izm_registriraj_footer_izbornik() {
    register_nav_menus( array(
        'footer' => esc_html__( 'Footer', 'izm' ),
    ) );
}
add_action( 'after_setup_theme', 'izm_registriraj_footer_izbornik' );
```

### Registracija widget područja u podnožju

```php
function izm_footer_widgets() {
    register_sidebar( array(
        'name'          => esc_html__( 'Footer', 'izm' ),
        'id'            => 'footer-1',
        'before_widget' => '<div class="footer-widget">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ) );
}
add_action( 'widgets_init', 'izm_footer_widgets' );
```

### Prilagođena veličina slike

```php
function izm_velicine_slika() {
    add_image_size( 'izm-kartica', 400, 250, true ); // za kartice u arhivi
}
add_action( 'after_setup_theme', 'izm_velicine_slika' );
```

---

## Rad sa slikama

Studenti često miješaju dva načina rada sa slikama. Ovo su oba ispravna pristupa:

### 1. Slika iz mape teme (fiksna slika, npr. logo)

Kreirajte mapu `images/` u temi i koristite:

```php
<img src="<?php echo esc_url( get_template_directory_uri() . '/images/logo.png' ); ?>"
     alt="<?php bloginfo( 'name' ); ?>">
```

**Koristi se za:** logo, ikone, pozadine, dekorativne elemente koji su dio dizajna teme.

### 2. Slika iz Media Libraryja (sadržaj)

```php
<?php if ( has_post_thumbnail() ) : ?>
    <?php the_post_thumbnail( 'large', array( 'class' => 'img-fluid' ) ); ?>
<?php endif; ?>
```

**Koristi se za:** istaknute slike članaka i stranica koje urednik dodaje u WP adminu.

### 3. Logo iz Customizera

```php
<?php the_custom_logo(); ?>
```

Logo se postavlja u: **Izgled → Prilagodi → Identitet stranice → Logo**.

### Prilagođene veličine slika

| Naziv | Dimenzije | Tipična upotreba |
|-------|-----------|------------------|
| `thumbnail` | 150×150 | Male sličice |
| `medium` | 300×300 | Kartice u arhivi |
| `large` | 1024×1024 | Sadržaj članka |
| `full` | Originalna | Puna veličina |
| `izm-kartica` | 400×250 | Vaša prilagođena (vidi functions.php) |

---

## screenshot.png

WordPress prikazuje sliku teme u **Izgled → Teme**.

| Svojstvo | Vrijednost |
|----------|------------|
| Naziv datoteke | `screenshot.png` |
| Lokacija | Korijen teme (pored `style.css`) |
| Preporučena veličina | **880 × 660 px** |
| Format | PNG ili JPG |

Screenshot bi trebao prikazivati kako tema izgleda kad je gotova — hero sekcija, navigacija, tipografija. Za vježbu dovoljan je i jednostavan placeholder s nazivom teme.

---

## Sigurnost i dobre prakse

Uvijek koristite WordPress funkcije za ispis podataka. Nikad ne ispisujte varijable direktno.

| Loše | Dobro | Zašto |
|------|-------|-------|
| `echo $naslov;` | `echo esc_html( $naslov );` | Sprječava XSS napade |
| `href="<?php echo $url ?>"` | `href="<?php echo esc_url( $url ); ?>"` | Sprječava zlonamjerne URL-ove |
| `<?php the_content(); ?>` bez konteksta | `<?php the_content(); ?>` u predlošku | WP sam filtrira sadržaj |
| Ručni SQL upiti | `WP_Query` ili `get_posts()` | Sigurnije i WordPress način |

### Česte escape funkcije

| Funkcija | Koristi se za |
|----------|---------------|
| `esc_html()` | Tekst u HTML-u |
| `esc_url()` | URL-ove u `href` i `src` |
| `esc_attr()` | Vrijednosti HTML atributa |
| `wp_kses_post()` | HTML sadržaj s dozvoljenim tagovima |

---

## Debug i alati za učenje

### 1. Info banneri u temi

Tema već prikazuje plave bannere s nazivom aktivnog predloška. Isključite ih kad završite:

```php
define( 'IZM_PRIKAZI_INFO_PREDLOSAKA', false );
```

### 2. WP_DEBUG u wp-config.php

Za prikaz grešaka tijekom razvoja (samo lokalno, ne na produkciji!):

```php
define( 'WP_DEBUG', true );
define( 'WP_DEBUG_LOG', true );
define( 'WP_DEBUG_DISPLAY', false );
```

Greške se zapisuju u `wp-content/debug.log`.

### 3. Query Monitor (plugin)

Besplatan plugin koji pokazuje:
- koji je predložak učitan
- koje PHP datoteke su se izvršile
- SQL upite i performanse

Instalacija: **Plugini → Dodaj novi → Query Monitor**

### 4. Provjera hijerarhije predložaka

Kad niste sigurni koji predložak WordPress koristi:
1. Pogledajte info banner na stranici
2. Instalirajte Query Monitor → Template
3. Usporedite s dijagramom hijerarhije na početku ovog dokumenta

---

## Česte greške i rješenja

| Problem | Uzrok | Rješenje |
|---------|-------|----------|
| Izbornik se ne prikazuje | Izbornik nije kreiran ili dodijeljen | Izgled → Izbornici → dodijelite lokaciji "Primary" |
| Izbornik se prikazuje bez stilova | Nedostaju Bootstrap klase | Dodajte filter za `nav-link` u `functions.php` |
| Sidebar je prazan | Nema widgeta u području | Izgled → Widgeti → dodajte widget u Sidebar |
| CSS se ne primjenjuje | Cache preglednika ili krivi put | Hard refresh (Ctrl+F5), provjerite `style.css` |
| Tema se ne pojavljuje u WP-u | Krivo zaglavlje u `style.css` | Provjerite `Theme Name:` u prvih 20 linija |
| Stranica vraća 404 | Permalinki nisu ažurirani | Postavke → Trajne poveznice → Spremi |
| Slike se ne prikazuju | Kriva putanja ili nema slike | Koristite `get_template_directory_uri()` ili postavite istaknutu sliku |
| Početna ne prikazuje što očekujete | Kriva postavka čitanja | Postavke → Čitanje → provjerite statičku/početnu stranicu |
| Bijeli ekran (WSOD) | PHP greška u kodu | Uključite `WP_DEBUG`, provjerite `debug.log` |
| Komentari se ne vide | Nisu pozvani u predlošku | Dodajte `comments_template()` u `content.php` |
| Bootstrap navbar ne radi na mobitelu | Bootstrap JS nije učitan | Provjerite `functions.php` — `bootstrap.bundle.min.js` |

### Kontrolna pitanja pri predaji projekta

- [ ] Tema se aktivira bez greške
- [ ] Navigacija radi na desktopu i mobitelu
- [ ] Sve stranice imaju header i footer
- [ ] Članak prikazuje naslov, sadržaj i sliku
- [ ] Arhiva kategorije prikazuje listu članaka
- [ ] Pretraga vraća rezultate
- [ ] 404 stranica ima poruku i tražilicu
- [ ] Info banneri su isključeni
- [ ] Nema PHP grešaka u `debug.log`

---

## Napredne teme za završni projekt

Ove teme nisu obavezne za osnovni kolegij, ali korisne su za završni rad ili napredniji modul.

| Tema | Opis | Gdje početi |
|------|------|-------------|
| `WP_Query` | Vlastita petlja za prikaz odabranih članaka | `functions.php` + `front-page.php` |
| Walker klasa | Bootstrap dropdown u navigaciji | `functions.php` + `inc/` |
| `register_block_pattern()` | Gotovi Gutenberg blokovi | `functions.php` |
| Child tema | Nasljeđuje roditeljsku temu bez izmjene njezinog koda | Nova mapa u `wp-content/themes/` |
| `theme.json` | Block tema (Full Site Editing) | Za WP 6.0+ |
| AJAX pretraga | Pretraga bez osvježavanja stranice | `js/` + `functions.php` |
| Custom Post Type | Vlastiti tip sadržaja (npr. Portfolio) | Plugin ili `functions.php` |
| WooCommerce | Web trgovina | `inc/woocommerce.php` |

### Primjer: 3 najnovija članka na početnoj

```php
<?php
$novi_clanci = new WP_Query( array(
    'posts_per_page' => 3,
    'post_status'    => 'publish',
) );

if ( $novi_clanci->have_posts() ) :
    echo '<div class="row">';
    while ( $novi_clanci->have_posts() ) :
        $novi_clanci->the_post();
        ?>
        <div class="col-md-4">
            <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
            <?php the_excerpt(); ?>
        </div>
        <?php
    endwhile;
    echo '</div>';
    wp_reset_postdata();
endif;
?>
```

---

*Tema: IZM 2024 — predložak za učenje WordPress razvoja teme.*

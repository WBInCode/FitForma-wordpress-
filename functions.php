<?php
/**
 * Fitness WOW Theme — functions.php
 *
 * Design DNA: Kinetic Bold | Full-Bleed Sections | Scroll-Linked CSS + Reveal Masks | Dynamic Marquee
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/* ---------- Theme Setup ---------- */
function fitness_wow_setup() {
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'html5', array( 'search-form', 'comment-form', 'gallery', 'caption', 'style', 'script' ) );
    add_theme_support( 'custom-logo', array(
        'height'      => 60,
        'width'       => 200,
        'flex-height' => true,
        'flex-width'  => true,
    ) );
}
add_action( 'after_setup_theme', 'fitness_wow_setup' );

/* ---------- Enqueue Assets ---------- */
function fitness_wow_scripts() {
    $ver = wp_get_theme()->get( 'Version' );

    /* Google Fonts — Space Grotesk (headings) + Inter (body) */
    wp_enqueue_style(
        'fitness-wow-fonts',
        'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Space+Grotesk:wght@500;700;800&display=swap',
        array(),
        null
    );

    /* Main theme stylesheet (header only) */
    wp_enqueue_style( 'fitness-wow-base', get_stylesheet_uri(), array(), $ver );

    /* Custom WOW stylesheet */
    wp_enqueue_style(
        'fitness-wow-css',
        get_template_directory_uri() . '/assets/css/fitness-wow.css',
        array( 'fitness-wow-fonts' ),
        $ver
    );

    /* Animation engine */
    wp_enqueue_script(
        'fitness-wow-js',
        get_template_directory_uri() . '/assets/js/fitness-wow.js',
        array(),
        $ver,
        true
    );

    wp_localize_script( 'fitness-wow-js', 'fitnessWow', array(
        'ajaxUrl' => admin_url( 'admin-ajax.php' ),
        'nonce'   => wp_create_nonce( 'fitness_wow_contact' ),
    ) );
}
add_action( 'wp_enqueue_scripts', 'fitness_wow_scripts' );

/* ---------- Schema Markup — LocalBusiness (Gym) ---------- */
function fitness_wow_schema() {
    if ( ! is_front_page() ) return;
    ?>
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "HealthClub",
        "name": "FitForma Studio",
        "description": "Nowoczesne studio fitness — siłownia, yoga, crossfit i treningi personalne.",
        "address": {
            "@type": "PostalAddress",
            "streetAddress": "ul. Sportowa 12",
            "addressLocality": "Warszawa",
            "postalCode": "00-001",
            "addressCountry": "PL"
        },
        "telephone": "+48 123 456 789",
        "openingHours": ["Mo-Fr 06:00-22:00", "Sa-Su 08:00-20:00"],
        "aggregateRating": {
            "@type": "AggregateRating",
            "ratingValue": "4.9",
            "reviewCount": "327"
        },
        "geo": {
            "@type": "GeoCoordinates",
            "latitude": "52.2297",
            "longitude": "21.0122"
        }
    }
    </script>
    <?php
}
add_action( 'wp_head', 'fitness_wow_schema' );

/* ---------- FAQ Schema ---------- */
function fitness_wow_faq_schema() {
    if ( ! is_front_page() ) return;
    ?>
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "FAQPage",
        "mainEntity": [
            {
                "@type": "Question",
                "name": "Czy mogę przyjść na pierwszy trening za darmo?",
                "acceptedAnswer": {
                    "@type": "Answer",
                    "text": "Tak! Oferujemy bezpłatny trening próbny bez żadnych zobowiązań. Wystarczy zapisać się przez formularz lub zadzwonić."
                }
            },
            {
                "@type": "Question",
                "name": "Jakie zajęcia oferujecie?",
                "acceptedAnswer": {
                    "@type": "Answer",
                    "text": "Oferujemy siłownię, jogę, crossfit, treningi personalne, stretching, cardio i zajęcia grupowe — ponad 40 zajęć tygodniowo."
                }
            },
            {
                "@type": "Question",
                "name": "Czy jest parking?",
                "acceptedAnswer": {
                    "@type": "Answer",
                    "text": "Tak, dysponujemy bezpłatnym parkingiem podziemnym dla naszych członków."
                }
            },
            {
                "@type": "Question",
                "name": "Czy mogę zamrozić karnet?",
                "acceptedAnswer": {
                    "@type": "Answer",
                    "text": "Oczywiście — karnety Premium i VIP pozwalają na zamrożenie do 30 dni w roku bez dodatkowych opłat."
                }
            }
        ]
    }
    </script>
    <?php
}
add_action( 'wp_footer', 'fitness_wow_faq_schema' );

/* ---------- Contact Form AJAX Handler ---------- */
function fitness_wow_handle_contact() {
    check_ajax_referer( 'fitness_wow_contact', 'nonce' );

    $name     = sanitize_text_field( wp_unslash( $_POST['name'] ?? '' ) );
    $phone    = sanitize_text_field( wp_unslash( $_POST['phone'] ?? '' ) );
    $interest = sanitize_text_field( wp_unslash( $_POST['interest'] ?? '' ) );

    if ( empty( $name ) || empty( $phone ) ) {
        wp_send_json_error( array( 'message' => 'Uzupełnij imię i numer telefonu.' ), 400 );
    }

    $admin_email = get_option( 'admin_email' );
    $subject     = 'Nowe zapytanie: ' . $name;
    $body        = sprintf(
        "Imię: %s\nTelefon: %s\nZainteresowanie: %s",
        $name,
        $phone,
        $interest ?: 'Nie wybrano'
    );
    $headers = array( 'Content-Type: text/plain; charset=UTF-8' );

    wp_mail( $admin_email, $subject, $body, $headers );

    wp_send_json_success( array( 'message' => 'Dziękujemy! Oddzwonimy w ciągu 24h.' ) );
}
add_action( 'wp_ajax_fitness_wow_contact', 'fitness_wow_handle_contact' );
add_action( 'wp_ajax_nopriv_fitness_wow_contact', 'fitness_wow_handle_contact' );

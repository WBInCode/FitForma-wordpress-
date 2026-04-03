
<?php
/**
 * Template Name: Fitness WOW — Front Page
 *
 * DESIGN DNA:
 *   Archetyp:    Kinetic Bold (#1)
 *   Layout:      Full-Bleed Sections
 *   Animacja:    Scroll-Linked CSS + Reveal Masks
 *   Wyróżnik:    Dynamic Marquee
 *   Paleta:      #0a0a0a / #CCFF00 / #f5f5f0
 *   Typografia:  Space Grotesk 800 (headings) + Inter 400/500 (body)
 *   Hero:        Kinetic Typography (E) — oversized text with clip-path reveal
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="FitForma Studio — nowoczesne studio fitness w Warszawie. Siłownia, yoga, crossfit, treningi personalne. Pierwszy trening gratis!">
    <meta property="og:title" content="FitForma Studio — Zmień Swoje Ciało">
    <meta property="og:description" content="Nowoczesne studio fitness — siłownia, yoga, crossfit. Pierwszy trening gratis.">
    <meta property="og:type" content="website">

    <!-- Preload critical font -->
    <link rel="preload" href="https://fonts.gstatic.com/s/spacegrotesk/v16/V8mDoQDjQSkFtoMM3T6r8E7mF71Q-gOoraIAEj62UUsjNsFjTDJK.woff2" as="font" type="font/woff2" crossorigin>

    <?php wp_head(); ?>

    <!-- Scroll progress bar — pure CSS, no JS -->
    <style>
        .scroll-progress{position:fixed;top:0;left:0;right:0;height:3px;background:var(--accent);transform-origin:left;z-index:10001;animation:scroll-grow linear;animation-timeline:scroll(root)}
        @keyframes scroll-grow{from{transform:scaleX(0)}to{transform:scaleX(1)}}
    </style>
</head>

<body class="fitness-wow" <?php body_class(); ?>>
<?php wp_body_open(); ?>

<!-- Skip to content — a11y -->
<a href="#main-content" class="skip-link">Przejdź do treści</a>

<!-- Scroll progress bar -->
<div class="scroll-progress" aria-hidden="true"></div>

<!-- ================================================================
     HEADER — Sticky with auto-hide
     ================================================================ -->
<header class="site-header" id="site-header">
    <div class="header-inner">
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="logo" aria-label="FitForma Studio — Strona główna">
            <span class="logo-mark">FF</span>
            <span class="logo-text">FitForma</span>
        </a>

        <nav class="main-nav" aria-label="Nawigacja główna">
            <ul>
                <li><a href="#uslugi">Zajęcia</a></li>
                <li><a href="#o-nas">O nas</a></li>
                <li><a href="#cennik">Cennik</a></li>
                <li><a href="#faq">FAQ</a></li>
            </ul>
        </nav>

        <a href="#kontakt" class="header-cta btn btn-accent btn-sm">Pierwszy trening gratis</a>

        <button class="nav-toggle" aria-label="Otwórz menu" aria-expanded="false">
            <span></span><span></span><span></span>
        </button>
    </div>
</header>

<!-- Mobile nav overlay -->
<div class="mobile-nav" id="mobile-nav" aria-hidden="true">
    <nav aria-label="Menu mobilne">
        <ul>
            <li><a href="#uslugi">Zajęcia</a></li>
            <li><a href="#o-nas">O nas</a></li>
            <li><a href="#cennik">Cennik</a></li>
            <li><a href="#faq">FAQ</a></li>
        </ul>
        <a href="#kontakt" class="btn btn-accent btn-block">Pierwszy trening gratis</a>
    </nav>
</div>

<main id="main-content">

<!-- ================================================================
     SECTION 1: HERO — Kinetic Typography (E)
     Oversized text, clip-path reveal, electric lime accent
     ================================================================ -->
<section class="hero" aria-label="Sekcja powitalna">
    <div class="hero-bg" aria-hidden="true">
        <img src="https://images.unsplash.com/photo-1534438327276-14e5300c3a48?w=1920&q=80" alt="" class="hero-bg-img">
        <div class="hero-bg-overlay"></div>
    </div>

    <div class="hero-content">
        <p class="hero-eyebrow hero-reveal" style="--reveal-delay: 0s">Studio Fitness w Warszawie</p>

        <h1 class="hero-heading">
            <span class="hero-line hero-reveal" style="--reveal-delay: 0.15s">ZMIEŃ</span>
            <span class="hero-line hero-line--accent hero-reveal" style="--reveal-delay: 0.35s">SWOJE</span>
            <span class="hero-line hero-reveal" style="--reveal-delay: 0.55s">CIAŁO</span>
        </h1>

        <p class="hero-sub hero-reveal" style="--reveal-delay: 0.75s">
            Siłownia&nbsp;• Yoga&nbsp;• Crossfit&nbsp;• Treningi&nbsp;personalne<br>
            Ponad 40&nbsp;zajęć tygodniowo. Dołącz do&nbsp;2000+&nbsp;członków.
        </p>

        <div class="hero-actions hero-reveal" style="--reveal-delay: 0.9s">
            <a href="#kontakt" class="btn btn-accent btn-lg btn-magnetic">
                Pierwszy trening gratis
                <span class="btn-icon" aria-hidden="true">→</span>
            </a>
            <a href="#uslugi" class="btn btn-ghost btn-lg">
                Zobacz zajęcia
            </a>
        </div>

        <div class="hero-trust hero-reveal" style="--reveal-delay: 1.1s">
            <div class="trust-item">
                <strong>4.9</strong>
                <span>★★★★★</span>
                <small>Google Reviews</small>
            </div>
            <div class="trust-divider" aria-hidden="true"></div>
            <div class="trust-item">
                <strong>2000+</strong>
                <small>Aktywnych członków</small>
            </div>
            <div class="trust-divider" aria-hidden="true"></div>
            <div class="trust-item">
                <strong>8 lat</strong>
                <small>Doświadczenia</small>
            </div>
        </div>
    </div>

    <div class="hero-scroll-hint" aria-hidden="true">
        <span>Przewiń</span>
        <div class="scroll-line"></div>
    </div>
</section>

<!-- ================================================================
     SECTION 2: MARQUEE — Dynamic Marquee (Wyróżnik Kreatywny)
     Infinite scrolling ticker with services — creates energy
     ================================================================ -->
<div class="marquee-section" aria-hidden="true">
    <div class="marquee-track">
        <span class="marquee-item">SIŁOWNIA</span>
        <span class="marquee-dot">◆</span>
        <span class="marquee-item">YOGA</span>
        <span class="marquee-dot">◆</span>
        <span class="marquee-item">CROSSFIT</span>
        <span class="marquee-dot">◆</span>
        <span class="marquee-item">PERSONAL TRAINING</span>
        <span class="marquee-dot">◆</span>
        <span class="marquee-item">STRETCHING</span>
        <span class="marquee-dot">◆</span>
        <span class="marquee-item">CARDIO</span>
        <span class="marquee-dot">◆</span>
        <span class="marquee-item">PILATES</span>
        <span class="marquee-dot">◆</span>
        <span class="marquee-item">BOXING</span>
        <span class="marquee-dot">◆</span>
        <!-- Duplicate for seamless loop -->
        <span class="marquee-item">SIŁOWNIA</span>
        <span class="marquee-dot">◆</span>
        <span class="marquee-item">YOGA</span>
        <span class="marquee-dot">◆</span>
        <span class="marquee-item">CROSSFIT</span>
        <span class="marquee-dot">◆</span>
        <span class="marquee-item">PERSONAL TRAINING</span>
        <span class="marquee-dot">◆</span>
        <span class="marquee-item">STRETCHING</span>
        <span class="marquee-dot">◆</span>
        <span class="marquee-item">CARDIO</span>
        <span class="marquee-dot">◆</span>
        <span class="marquee-item">PILATES</span>
        <span class="marquee-dot">◆</span>
        <span class="marquee-item">BOXING</span>
        <span class="marquee-dot">◆</span>
    </div>
</div>

<!-- ================================================================
     SECTION 3: USŁUGI — Bento Grid (asymmetric cards)
     Clip-path wipe reveal on scroll, oversized numbering
     ================================================================ -->
<section class="services" id="uslugi" aria-labelledby="services-heading">
    <div class="container">
        <div class="section-header sda-up">
            <span class="section-tag">Nasze zajęcia</span>
            <h2 id="services-heading" class="section-title">
                Znajdź swój <span class="text-accent">trening</span>
            </h2>
        </div>

        <div class="bento-grid">
            <!-- Card 1 — large, spans 2 rows -->
            <article class="bento-card bento-card--large sda-wipe" style="--wipe-delay: 0s">
                <div class="bento-card-bg" style="background-image: url('https://images.unsplash.com/photo-1540497077202-7c8a3999166f?w=800&q=80')">
                    <div class="bento-card-overlay"></div>
                </div>
                <div class="bento-card-content">
                    <span class="bento-number" aria-hidden="true">01</span>
                    <h3>Siłownia</h3>
                    <p>Profesjonalny sprzęt, strefa wolnych ciężarów, maszyny i cardio. 800m² czystej mocy.</p>
                    <span class="bento-tag">Otwarta 06:00–22:00</span>
                </div>
            </article>

            <!-- Card 2 -->
            <article class="bento-card sda-wipe" style="--wipe-delay: 0.1s">
                <div class="bento-card-bg" style="background-image: url('https://images.unsplash.com/photo-1544367567-0f2fcb009e0b?w=800&q=80')">
                    <div class="bento-card-overlay"></div>
                </div>
                <div class="bento-card-content">
                    <span class="bento-number" aria-hidden="true">02</span>
                    <h3>Yoga</h3>
                    <p>Hatha, Vinyasa, Yin — zajęcia dla każdego poziomu zaawansowania.</p>
                    <span class="bento-tag">12 zajęć / tydzień</span>
                </div>
            </article>

            <!-- Card 3 -->
            <article class="bento-card sda-wipe" style="--wipe-delay: 0.2s">
                <div class="bento-card-bg" style="background-image: url('https://images.unsplash.com/photo-1526506118085-60ce8714f8c5?w=800&q=80')">
                    <div class="bento-card-overlay"></div>
                </div>
                <div class="bento-card-content">
                    <span class="bento-number" aria-hidden="true">03</span>
                    <h3>CrossFit</h3>
                    <p>Intensywne treningi funkcjonalne w grupach do 12 osób.</p>
                    <span class="bento-tag">Małe grupy</span>
                </div>
            </article>

            <!-- Card 4 -->
            <article class="bento-card sda-wipe" style="--wipe-delay: 0.15s">
                <div class="bento-card-bg" style="background-image: url('https://images.unsplash.com/photo-1571019614242-c5c5dee9f50b?w=800&q=80')">
                    <div class="bento-card-overlay"></div>
                </div>
                <div class="bento-card-content">
                    <span class="bento-number" aria-hidden="true">04</span>
                    <h3>Personal Training</h3>
                    <p>Indywidualny plan treningowy i dietetyczny. Twój cel, nasza ekspertyza.</p>
                    <span class="bento-tag">Od 120 zł / sesja</span>
                </div>
            </article>

            <!-- Card 5 — wide -->
            <article class="bento-card bento-card--wide sda-wipe" style="--wipe-delay: 0.25s">
                <div class="bento-card-bg" style="background-image: url('https://images.unsplash.com/photo-1518611012118-696072aa579a?w=800&q=80')">
                    <div class="bento-card-overlay"></div>
                </div>
                <div class="bento-card-content">
                    <span class="bento-number" aria-hidden="true">05</span>
                    <h3>Stretching & Pilates</h3>
                    <p>Mobilność, elastyczność, regeneracja. Idealne uzupełnienie treningu siłowego.</p>
                    <span class="bento-tag">Dla początkujących</span>
                </div>
            </article>
        </div>
    </div>
</section>

<!-- ================================================================
     SECTION 4: SOCIAL PROOF — Stat Counters + Marquee Testimonials
     Two formats: animated counters + horizontal scroll reviews
     ================================================================ -->
<section class="social-proof" id="o-nas" aria-labelledby="proof-heading">
    <!-- Stats row -->
    <div class="stats-row">
        <div class="stat sda-up">
            <span class="stat-number" data-target="2137" data-suffix="+">0</span>
            <span class="stat-label">Aktywnych członków</span>
        </div>
        <div class="stat sda-up">
            <span class="stat-number" data-target="40" data-suffix="+">0</span>
            <span class="stat-label">Zajęć tygodniowo</span>
        </div>
        <div class="stat sda-up">
            <span class="stat-number" data-target="15" data-suffix="">0</span>
            <span class="stat-label">Certyfikowanych trenerów</span>
        </div>
        <div class="stat sda-up">
            <span class="stat-number" data-target="98" data-suffix="%">0</span>
            <span class="stat-label">Zadowolonych klientów</span>
        </div>
    </div>

    <!-- Testimonials — horizontal scroll -->
    <div class="container">
        <div class="section-header sda-up">
            <span class="section-tag">Opinie</span>
            <h2 id="proof-heading" class="section-title">
                Co mówią nasi <span class="text-accent">członkowie</span>
            </h2>
        </div>
    </div>

    <div class="testimonials-scroll" role="region" aria-label="Opinie klientów" tabindex="0">
        <div class="testimonials-track">
            <blockquote class="testimonial-card">
                <div class="testimonial-stars" aria-label="Ocena 5 na 5">★★★★★</div>
                <p>„Najlepsza siłownia w Warszawie. Sprzęt na najwyższym poziomie, trenerzy z prawdziwą pasją. Po 3 miesiącach schudłem 12 kg."</p>
                <footer>
                    <img src="https://i.pravatar.cc/96?img=12" alt="" width="48" height="48" loading="lazy" class="testimonial-avatar">
                    <div>
                        <cite>Marcin K.</cite>
                        <span>Członek od 2 lat</span>
                    </div>
                </footer>
            </blockquote>

            <blockquote class="testimonial-card">
                <div class="testimonial-stars" aria-label="Ocena 5 na 5">★★★★★</div>
                <p>„Zajęcia z jogi totalnie zmieniły moje podejście do treningu. Atmosfera jest niesamowita — czuję się jak w domu."</p>
                <footer>
                    <img src="https://i.pravatar.cc/96?img=25" alt="" width="48" height="48" loading="lazy" class="testimonial-avatar">
                    <div>
                        <cite>Anna W.</cite>
                        <span>Yoga · 8 miesięcy</span>
                    </div>
                </footer>
            </blockquote>

            <blockquote class="testimonial-card">
                <div class="testimonial-stars" aria-label="Ocena 5 na 5">★★★★★</div>
                <p>„CrossFit tutaj to zupełnie inny poziom. Trener Michał dba o technikę i motywuje jak nikt inny. Polecam na 100%!"</p>
                <footer>
                    <img src="https://i.pravatar.cc/96?img=33" alt="" width="48" height="48" loading="lazy" class="testimonial-avatar">
                    <div>
                        <cite>Tomasz D.</cite>
                        <span>CrossFit · 1,5 roku</span>
                    </div>
                </footer>
            </blockquote>

            <blockquote class="testimonial-card">
                <div class="testimonial-stars" aria-label="Ocena 5 na 5">★★★★★</div>
                <p>„Treningi personalne z Kasią to była najlepsza inwestycja. Indywidualne podejście, plan żywieniowy, i efekty widoczne po 6 tygodniach."</p>
                <footer>
                    <img src="https://i.pravatar.cc/96?img=44" alt="" width="48" height="48" loading="lazy" class="testimonial-avatar">
                    <div>
                        <cite>Magda S.</cite>
                        <span>Personal Training · 4 miesiące</span>
                    </div>
                </footer>
            </blockquote>
        </div>
    </div>
</section>

<!-- ================================================================
     SECTION 5: PROCESS — 3 steps with stagger cascade
     "Jak zacząć" — numbered cards
     ================================================================ -->
<section class="process" aria-labelledby="process-heading">
    <div class="container">
        <div class="section-header sda-up">
            <span class="section-tag">Prosty start</span>
            <h2 id="process-heading" class="section-title">
                Zacznij w <span class="text-accent">3 krokach</span>
            </h2>
        </div>

        <div class="steps-grid">
            <div class="step-card sda-left" style="--step-i: 0">
                <div class="step-number" aria-hidden="true">01</div>
                <div class="step-content">
                    <h3>Zapisz się online</h3>
                    <p>Wypełnij krótki formularz lub zadzwoń. Zajmie to 30 sekund.</p>
                </div>
                <div class="step-line" aria-hidden="true"></div>
            </div>

            <div class="step-card sda-left" style="--step-i: 1">
                <div class="step-number" aria-hidden="true">02</div>
                <div class="step-content">
                    <h3>Przyjdź na trening próbny</h3>
                    <p>Pierwszy trening gratis. Pokażemy Ci studio, sprzęt i dopasujemy plan.</p>
                </div>
                <div class="step-line" aria-hidden="true"></div>
            </div>

            <div class="step-card sda-left" style="--step-i: 2">
                <div class="step-number" aria-hidden="true">03</div>
                <div class="step-content">
                    <h3>Trenuj i zmieniaj się</h3>
                    <p>Wybierz karnet, trenuj kiedy chcesz, śledź postępy z naszą aplikacją.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ================================================================
     CTA BREAK — Full-bleed dark + contact form
     ================================================================ -->
<section class="cta-break" id="kontakt" aria-labelledby="cta-heading">
    <div class="container cta-break-inner">
        <div class="cta-break-text sda-right">
            <h2 id="cta-heading" class="cta-break-title">
                Gotowy na <span class="text-accent">zmianę?</span>
            </h2>
            <p>Zapisz się na bezpłatny trening próbny. Bez zobowiązań, bez umów — po prostu przyjdź i sprawdź.</p>

            <div class="cta-break-info">
                <div class="cta-info-item">
                    <span class="cta-info-icon" aria-hidden="true">📍</span>
                    <div>
                        <strong>ul. Sportowa 12, Warszawa</strong>
                        <small>Parking podziemny gratis</small>
                    </div>
                </div>
                <div class="cta-info-item">
                    <span class="cta-info-icon" aria-hidden="true">📞</span>
                    <div>
                        <a href="tel:+48123456789"><strong>+48 123 456 789</strong></a>
                        <small>Pon–Pt 06:00–22:00</small>
                    </div>
                </div>
            </div>
        </div>

        <form class="cta-form sda-up" id="contact-form" method="post" novalidate>
            <div class="form-group">
                <label for="form-name" class="sr-only">Imię</label>
                <input type="text" id="form-name" name="name" placeholder="Twoje imię" required autocomplete="given-name" class="form-input">
            </div>
            <div class="form-group">
                <label for="form-phone" class="sr-only">Telefon</label>
                <input type="tel" id="form-phone" name="phone" placeholder="Numer telefonu" required autocomplete="tel" class="form-input">
            </div>
            <div class="form-group">
                <label for="form-interest" class="sr-only">Zainteresowanie</label>
                <select id="form-interest" name="interest" class="form-input">
                    <option value="" disabled selected>Co Cię interesuje?</option>
                    <option value="gym">Siłownia</option>
                    <option value="yoga">Yoga</option>
                    <option value="crossfit">CrossFit</option>
                    <option value="personal">Trening personalny</option>
                    <option value="other">Inne</option>
                </select>
            </div>
            <button type="submit" class="btn btn-accent btn-block btn-lg btn-magnetic">
                Zapisz się na darmowy trening
                <span class="btn-icon" aria-hidden="true">→</span>
            </button>
            <p class="form-disclaimer">Żadnych zobowiązań. Oddzwonimy w ciągu 24h.</p>
        </form>
    </div>
</section>

<!-- ================================================================
     SECTION 6: PRICING — Toggle cards (3 plans)
     ================================================================ -->
<section class="pricing" id="cennik" aria-labelledby="pricing-heading">
    <div class="container">
        <div class="section-header sda-up">
            <span class="section-tag">Cennik</span>
            <h2 id="pricing-heading" class="section-title">
                Wybierz swój <span class="text-accent">plan</span>
            </h2>
        </div>

        <!-- Period toggle -->
        <div class="pricing-toggle sda-up" role="radiogroup" aria-label="Wybierz okres">
            <button class="toggle-btn active" data-period="monthly" aria-pressed="true">Miesięcznie</button>
            <button class="toggle-btn" data-period="yearly" aria-pressed="false">
                Rocznie
                <span class="toggle-badge">-20%</span>
            </button>
        </div>

        <div class="pricing-grid">
            <!-- Plan 1 — Basic -->
            <div class="price-card sda-up">
                <div class="price-card-header">
                    <h3>Start</h3>
                    <p>Dostęp do siłowni i zajęć grupowych</p>
                </div>
                <div class="price-card-price">
                    <span class="price-amount" data-monthly="99" data-yearly="79">99</span>
                    <span class="price-unit">zł / mies.</span>
                </div>
                <ul class="price-features" role="list">
                    <li><span class="check" aria-hidden="true">✓</span> Siłownia bez limitu</li>
                    <li><span class="check" aria-hidden="true">✓</span> Zajęcia grupowe</li>
                    <li><span class="check" aria-hidden="true">✓</span> Szatnia + prysznice</li>
                    <li class="muted"><span class="cross" aria-hidden="true">✗</span> Strefa sauna</li>
                    <li class="muted"><span class="cross" aria-hidden="true">✗</span> Trener personalny</li>
                </ul>
                <a href="#kontakt" class="btn btn-ghost btn-block">Wybierz Start</a>
            </div>

            <!-- Plan 2 — Premium (featured) -->
            <div class="price-card price-card--featured sda-up">
                <div class="price-card-badge">Najpopularniejszy</div>
                <div class="price-card-header">
                    <h3>Premium</h3>
                    <p>Pełny dostęp + sauna + aplikacja</p>
                </div>
                <div class="price-card-price">
                    <span class="price-amount" data-monthly="159" data-yearly="129">159</span>
                    <span class="price-unit">zł / mies.</span>
                </div>
                <ul class="price-features" role="list">
                    <li><span class="check" aria-hidden="true">✓</span> Wszystko z planu Start</li>
                    <li><span class="check" aria-hidden="true">✓</span> Strefa sauna & jacuzzi</li>
                    <li><span class="check" aria-hidden="true">✓</span> Aplikacja z planami</li>
                    <li><span class="check" aria-hidden="true">✓</span> Zamrożenie do 14 dni</li>
                    <li class="muted"><span class="cross" aria-hidden="true">✗</span> Trener personalny</li>
                </ul>
                <a href="#kontakt" class="btn btn-accent btn-block btn-lg">Wybierz Premium</a>
            </div>

            <!-- Plan 3 — VIP -->
            <div class="price-card sda-up">
                <div class="price-card-header">
                    <h3>VIP</h3>
                    <p>Wszystko + personal trainer + dietetyk</p>
                </div>
                <div class="price-card-price">
                    <span class="price-amount" data-monthly="299" data-yearly="239">299</span>
                    <span class="price-unit">zł / mies.</span>
                </div>
                <ul class="price-features" role="list">
                    <li><span class="check" aria-hidden="true">✓</span> Wszystko z Premium</li>
                    <li><span class="check" aria-hidden="true">✓</span> 4x trener personalny / mies.</li>
                    <li><span class="check" aria-hidden="true">✓</span> Plan dietetyczny</li>
                    <li><span class="check" aria-hidden="true">✓</span> Zamrożenie do 30 dni</li>
                    <li><span class="check" aria-hidden="true">✓</span> Priorytetowe rezerwacje</li>
                </ul>
                <a href="#kontakt" class="btn btn-ghost btn-block">Wybierz VIP</a>
            </div>
        </div>
    </div>
</section>

<!-- ================================================================
     SECTION 7: FAQ — Accordion with schema
     ================================================================ -->
<section class="faq" id="faq" aria-labelledby="faq-heading">
    <div class="container">
        <div class="faq-layout">
            <div class="section-header section-header--left sda-right">
                <span class="section-tag">FAQ</span>
                <h2 id="faq-heading" class="section-title">
                    Najczęściej zadawane <span class="text-accent">pytania</span>
                </h2>
                <p class="section-desc">Nie znalazłeś odpowiedzi? Zadzwoń — <a href="tel:+48123456789">+48 123 456 789</a></p>
            </div>

            <div class="faq-list" role="list">
                <details class="faq-item sda-up">
                    <summary>
                        <span>Czy mogę przyjść na pierwszy trening za darmo?</span>
                        <span class="faq-icon" aria-hidden="true"></span>
                    </summary>
                    <div class="faq-answer">
                        <p>Tak! Oferujemy bezpłatny trening próbny bez żadnych zobowiązań. Wystarczy zapisać się przez formularz lub zadzwonić. Pokażemy Ci studio, dobierzemy zajęcia i pomożemy zacząć.</p>
                    </div>
                </details>

                <details class="faq-item sda-up">
                    <summary>
                        <span>Jakie zajęcia oferujecie?</span>
                        <span class="faq-icon" aria-hidden="true"></span>
                    </summary>
                    <div class="faq-answer">
                        <p>Oferujemy siłownię, jogę (Hatha, Vinyasa, Yin), crossfit, treningi personalne, stretching, pilates, cardio i boxing — ponad 40 zajęć tygodniowo prowadzonych przez 15 certyfikowanych trenerów.</p>
                    </div>
                </details>

                <details class="faq-item sda-up">
                    <summary>
                        <span>Czy jest parking?</span>
                        <span class="faq-icon" aria-hidden="true"></span>
                    </summary>
                    <div class="faq-answer">
                        <p>Tak, dysponujemy bezpłatnym parkingiem podziemnym dla naszych członków — 30 miejsc. Studio jest również doskonale skomunikowane z transportem publicznym (tramwaj, autobus, metro).</p>
                    </div>
                </details>

                <details class="faq-item sda-up">
                    <summary>
                        <span>Czy mogę zamrozić karnet?</span>
                        <span class="faq-icon" aria-hidden="true"></span>
                    </summary>
                    <div class="faq-answer">
                        <p>Oczywiście — karnety Premium pozwalają na zamrożenie do 14 dni, a VIP do 30 dni w roku bez dodatkowych opłat. Wystarczy zgłosić to przez aplikację lub na recepcji.</p>
                    </div>
                </details>
            </div>
        </div>
    </div>
</section>

<!-- ================================================================
     SECTION 8: FINAL CTA — Bold statement
     ================================================================ -->
<section class="final-cta" aria-label="Ostateczne wezwanie do działania">
    <div class="container">
        <h2 class="final-cta-heading sda-up">
            <span>Twoje ciało</span>
            <span class="text-accent">czeka na zmianę.</span>
        </h2>
        <p class="final-cta-sub sda-up">Dołącz do ponad 2000 osób, które już trenują z nami.</p>
        <div class="final-cta-actions sda-up">
            <a href="#kontakt" class="btn btn-accent btn-xl btn-magnetic">
                Zacznij dziś — pierwszy trening gratis
                <span class="btn-icon" aria-hidden="true">→</span>
            </a>
        </div>
        <p class="final-cta-note sda-up">Bez umów · Bez zobowiązań · Wyniki gwarantowane</p>
    </div>
</section>

</main>

<!-- ================================================================
     FOOTER — Dark mega footer
     ================================================================ -->
<footer class="site-footer" role="contentinfo">
    <div class="container footer-grid">
        <div class="footer-brand">
            <a href="#" class="logo">
                <span class="logo-mark">FF</span>
                FitForma
            </a>
            <p>Nowoczesne studio fitness w sercu Warszawy. Siłownia, yoga, crossfit i treningi personalne.</p>
            <div class="footer-social">
                <a href="#" aria-label="Instagram" class="social-link">IG</a>
                <a href="#" aria-label="Facebook" class="social-link">FB</a>
                <a href="#" aria-label="YouTube" class="social-link">YT</a>
                <a href="#" aria-label="TikTok" class="social-link">TT</a>
            </div>
        </div>

        <div class="footer-col">
            <h4>Zajęcia</h4>
            <ul>
                <li><a href="#uslugi">Siłownia</a></li>
                <li><a href="#uslugi">Yoga</a></li>
                <li><a href="#uslugi">CrossFit</a></li>
                <li><a href="#uslugi">Personal Training</a></li>
                <li><a href="#uslugi">Stretching & Pilates</a></li>
            </ul>
        </div>

        <div class="footer-col">
            <h4>Informacje</h4>
            <ul>
                <li><a href="#cennik">Cennik</a></li>
                <li><a href="#faq">FAQ</a></li>
                <li><a href="#">Grafik zajęć</a></li>
                <li><a href="#">Regulamin</a></li>
                <li><a href="#">Polityka prywatności</a></li>
            </ul>
        </div>

        <div class="footer-col">
            <h4>Kontakt</h4>
            <address>
                <p>ul.&nbsp;Sportowa&nbsp;12<br>00-001 Warszawa</p>
                <p><a href="tel:+48123456789">+48 123 456 789</a></p>
                <p><a href="mailto:kontakt@fitforma.pl">kontakt@fitforma.pl</a></p>
            </address>
            <div class="footer-hours">
                <p><strong>Pon–Pt:</strong> 06:00–22:00</p>
                <p><strong>Sob–Nd:</strong> 08:00–20:00</p>
            </div>
        </div>
    </div>

    <div class="footer-bottom">
        <div class="container footer-bottom-inner">
            <p>© <?php echo esc_html( date( 'Y' ) ); ?> FitForma Studio. Wszystkie prawa zastrzeżone.</p>
        </div>
    </div>
</footer>

<!-- Mobile sticky CTA bar -->
<div class="mobile-sticky-cta" aria-hidden="true">
    <a href="tel:+48123456789" class="mobile-sticky-call">📞 Zadzwoń</a>
    <a href="#kontakt" class="mobile-sticky-btn">Darmowy trening</a>
</div>

<?php wp_footer(); ?>
</body>
</html>

<?php get_header(); ?>

<section class="error-404" aria-label="Strona nie znaleziona">
    <div class="container error-404-inner">

        <div class="error-404-code" aria-hidden="true">
            <span class="error-digit">4</span>
            <span class="error-digit error-digit--accent">0</span>
            <span class="error-digit">4</span>
        </div>

        <h1 class="error-404-heading">Ups! Tej strony nie ma</h1>
        <p class="error-404-desc">Strona, której szukasz, mogła zostać przeniesiona lub nie istnieje. Wróć na stronę główną i znajdź to, czego szukasz.</p>

        <div class="error-404-actions">
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn btn-accent btn-lg">
                ← Wróć na stronę główną
            </a>
            <a href="<?php echo esc_url( home_url( '/#kontakt' ) ); ?>" class="btn btn-ghost btn-lg">
                Skontaktuj się z nami
            </a>
        </div>

        <div class="error-404-links">
            <p>Może szukasz:</p>
            <ul>
                <li><a href="<?php echo esc_url( home_url( '/#uslugi' ) ); ?>">Nasze zajęcia</a></li>
                <li><a href="<?php echo esc_url( home_url( '/#cennik' ) ); ?>">Cennik</a></li>
                <li><a href="<?php echo esc_url( home_url( '/#kontakt' ) ); ?>">Kontakt</a></li>
                <li><a href="<?php echo esc_url( home_url( '/#faq' ) ); ?>">FAQ</a></li>
            </ul>
        </div>

    </div>
</section>

<?php get_footer(); ?>

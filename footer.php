</main>

<!-- ================================================================
     FOOTER — Dark mega footer
     ================================================================ -->
<footer class="site-footer" role="contentinfo">
    <div class="container footer-grid">
        <div class="footer-brand">
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="logo">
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
                <li><a href="<?php echo esc_url( home_url( '/#uslugi' ) ); ?>">Siłownia</a></li>
                <li><a href="<?php echo esc_url( home_url( '/#uslugi' ) ); ?>">Yoga</a></li>
                <li><a href="<?php echo esc_url( home_url( '/#uslugi' ) ); ?>">CrossFit</a></li>
                <li><a href="<?php echo esc_url( home_url( '/#uslugi' ) ); ?>">Personal Training</a></li>
                <li><a href="<?php echo esc_url( home_url( '/#uslugi' ) ); ?>">Stretching &amp; Pilates</a></li>
            </ul>
        </div>

        <div class="footer-col">
            <h4>Informacje</h4>
            <ul>
                <li><a href="<?php echo esc_url( home_url( '/#cennik' ) ); ?>">Cennik</a></li>
                <li><a href="<?php echo esc_url( home_url( '/#faq' ) ); ?>">FAQ</a></li>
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
            <p>&copy; <?php echo esc_html( date( 'Y' ) ); ?> FitForma Studio. Wszystkie prawa zastrzeżone.</p>
        </div>
    </div>
</footer>

<!-- Mobile sticky CTA bar -->
<div class="mobile-sticky-cta" aria-hidden="true">
    <a href="tel:+48123456789" class="mobile-sticky-call">📞 Zadzwoń</a>
    <a href="<?php echo esc_url( home_url( '/#kontakt' ) ); ?>" class="mobile-sticky-btn">Darmowy trening</a>
</div>

<?php wp_footer(); ?>
</body>
</html>

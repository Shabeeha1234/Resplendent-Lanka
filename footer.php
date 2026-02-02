<?php
// footer.php
require_once 'config.php';
?>
    <footer class="echo-footer">
        <div class="container footer-content">
            <div class="footer-brand">
                <a class="echo-logo echo-logo--footer" href="index.php" aria-label="Resplendent Lanka home">
                    <img src="./assets/images/rllogowhite.png" alt="Resplendent Lanka logo" loading="lazy">
                </a>
                <p>Colombo-based storytellers curating tailor-made escapes across Sri Lanka's coasts, tea country, and Cultural Triangle.</p>
                <a class="footer-cta" href="package-builder.php">Design your journey</a>
            </div>
            <div class="footer-columns" aria-label="Footer navigation">
                <div class="footer-column">
                    <p class="footer-label">Explore</p>
                    <ul class="footer-list">
                        <li><a href="tours.php">Destinations</a></li>
                        <li><a href="tours.php#packages">Packages</a></li>
                        <li><a href="media.php">Media room</a></li>
                    </ul>
                </div>
                <div class="footer-column">
                    <p class="footer-label">Company</p>
                    <ul class="footer-list">
                        <li><a href="about.php">About</a></li>
                        <li><a href="contact.php">Contact</a></li>
                        <li><a href="package-builder.php">Build a trip</a></li>
                    </ul>
                </div>
                <div class="footer-column footer-column--contact">
                    <p class="footer-label">Visit</p>
                    <ul class="footer-list">
                        <li>Colombo · Sri Lanka</li>
                        <li><?php echo CONTACT_PHONE; ?></li>
                        <li><a href="mailto:<?php echo CONTACT_EMAIL; ?>"><?php echo CONTACT_EMAIL; ?></a></li>
                    </ul>
                    <div class="footer-socials" aria-label="Social links">
                        <a href="https://instagram.com" target="_blank" rel="noopener">Instagram</a>
                        <a href="https://youtube.com" target="_blank" rel="noopener">YouTube</a>
                        <a href="https://www.facebook.com" target="_blank" rel="noopener">Facebook</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <small>© <?php echo $currentYear; ?> Resplendent Lanka Travel Collective. All rights reserved.</small>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/gsap@3/dist/gsap.min.js" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/gsap@3/dist/ScrollTrigger.min.js" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/gsap@3/dist/ScrollToPlugin.min.js" defer></script>
    <script src="js/app.js" defer></script>
    <script>
        // Set current year in footer
        document.getElementById('year')?.textContent = '<?php echo $currentYear; ?>';
    </script>
</body>
</html>
<?php
// index.php
require_once 'config.php';
include 'header.php';
?>

<main>
    <section class="hero-banner hero-banner--slider hero-banner--compact" id="home" data-hero-slider>
        <?php
        $heroSlides = [
            [
                'image' => './assets/imgC/sigiriya-min.webp',
                'caption' => 'Sigiriya Mist · Sunrise rituals above the lion rock',
                'active' => true
            ],
            [
                'image' => './assets/imgC/18bend-min.webp',
                'caption' => 'Knuckles Range · Cloud forests scored with hidden camps'
            ],
            [
                'image' => './assets/imgC/cctre-min.webp',
                'caption' => 'Southern Bays · Velvet tides and torchlit dinners'
            ],
            [
                'image' => './assets/imgC/ella-min.webp',
                'caption' => 'Tea Terraces · Golden hour draped over Ella'
            ]
        ];
        ?>
        
        <div class="hero-slider" aria-hidden="true">
            <?php foreach($heroSlides as $slide): ?>
            <div class="hero-slider__pane <?php echo ($slide['active'] ?? false) ? 'is-active' : ''; ?>" 
                 data-hero-slide 
                 data-caption="<?php echo htmlspecialchars($slide['caption']); ?>"
                 data-bg="<?php echo $slide['image']; ?>"
                 style="background-image: url('<?php echo $slide['image']; ?>');"></div>
            <?php endforeach; ?>
            <div class="hero-slider__overlay"></div>
            <div class="hero-slider__grain"></div>
        </div>

        <div class="hero-immersive__content" data-animate="slide-up">
            <div class="hero-stage container">
                <aside class="hero-vertical">
                    <span class="hero-vertical__label">Resplendent Lanka</span>
                    <span class="hero-vertical__divider"></span>
                    <ul class="hero-vertical__socials">
                        <li><a class="hero-social-icon" href="https://facebook.com" target="_blank" rel="noopener" aria-label="Facebook">[FB Icon]</a></li>
                        <li><a class="hero-social-icon" href="https://instagram.com" target="_blank" rel="noopener" aria-label="Instagram">[IG Icon]</a></li>
                        <li><a class="hero-social-icon" href="https://youtube.com" target="_blank" rel="noopener" aria-label="YouTube">[YT Icon]</a></li>
                    </ul>
                </aside>
                <div class="hero-marquee">
                    <p class="hero-overline">Discover the cinematic wonders of</p>
                    <div class="hero-marquee__headline">
                        <span class="hero-marquee__whisper">Sri Lanka's</span>
                        <span class="hero-marquee__shout"><span class="hero-marquee__script">Unmissable</span></span>
                        <span class="hero-marquee__block">Chapters</span>
                    </div>
                    <p class="hero-marquee__sub">Boutique journeys choreographed with private storytellers, sunrise scouting, and after-dark reveals meant to feel like a film treatment.</p>
                    <div class="hero-marquee__cta">
                        <button class="btn btn-secondary" type="button" data-scroll-to="#plan">Talk to concierge</button>
                        <a class="btn btn-primary" href="tours.php">Plan a visual escape</a>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="hero-slider__progress" aria-hidden="true">
            <span class="hero-slider__progress-bar" data-hero-progress></span>
        </div>
        <button class="hero-scroll-hint" type="button" data-scroll-to="#why-sri-lanka">
            <span class="visually-hidden">Scroll Down</span>
            [Scroll Icon]
        </button>
    </section>

    <section class="why-sri-lanka" id="why-sri-lanka">
        <h3 class="why-watermark">Why Sri Lanka</h3>
        <div class="container">
            <div class="why-shell">
                <figure class="why-media" data-animate="fade-in">
                    <img src="./assets/imgC/slmapinCafe2-min.webp" alt="Couple enjoying the beach in Sri Lanka" loading="lazy" decoding="async">
                </figure>
                <div class="why-copy" data-animate="slide-up">
                    <p class="section-title">Your magical chapter</p>
                    <h2 class="section-heading2">An Island That <br> Holds <span class="curvy">Everything</span> </h2>
                    <p>Sri Lanka unfolds like a world in miniature—eight UNESCO sites, endless coastlines, sacred peaks, and wild jungles packed into an island you can cross in a day. Yet time moves differently here. Every mile brings a new landscape, a different rhythm, a reason to pause.</p>
                    <a class="btn-primary2" href="tours.php#packages">Explore More</a>
                </div>
            </div>
        </div>
        <img class="why-fern" src="./assets/images/fernleaf.svg" alt="" aria-hidden="true" loading="lazy">
    </section>

    <!-- Rest of your homepage sections go here -->
    <!-- Just update .html to .php in all links -->

    <section class="newsletter-strip">
        <div class="container newsletter-strip__content">
            <div class="newsletter-strip__text">
                <h2 class="section-heading2">Join our journal</h2>
                <p>Receive private itineraries, seasonal notes, and visual stories from the island.</p>
            </div>
            <form class="newsletter-strip__form" action="subscribe.php" method="post">
                <label class="visually-hidden" for="newsletter-email">Email address</label>
                <input id="newsletter-email" name="email" type="email" placeholder="Your email address" required>
                <button type="submit" class="btn btn-primary">Subscribe</button>
            </form>
        </div>
    </section>
</main>

<?php include 'footer.php'; ?>
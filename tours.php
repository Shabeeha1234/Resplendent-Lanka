<?php
// tours.php
require_once 'config.php';
include 'header.php';
?>

<main>
    <section class="hero-banner hero-banner--slider hero-banner--compact" id="home" data-hero-slider>
        <?php
        $toursSlides = [
            [
                'image' => './assets/imgC/Kandy-to-Ella-train-00009.webp',
                'caption' => 'Cultural Immersion · Heritage trails through ancient kingdoms',
                'active' => true
            ],
            [
                'image' => './assets/imgC/kitulgala-min.webp',
                'caption' => 'Tea Country · Misty highlands and boutique bungalows'
            ],
            [
                'image' => './assets/imgC/KosgodaTurtle-min.webp',
                'caption' => 'Southern Coast · Villa luxury meets ocean wilderness'
            ]
        ];
        ?>
        
        <div class="hero-slider" aria-hidden="true">
            <?php foreach($toursSlides as $slide): ?>
            <div class="hero-slider__pane <?php echo ($slide['active'] ?? false) ? 'is-active' : ''; ?>" 
                 data-hero-slide 
                 data-caption="<?php echo htmlspecialchars($slide['caption']); ?>"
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
                    <p class="hero-overline">Packages &amp; pricing</p>
                    <div class="hero-marquee__headline">
                        <span class="hero-marquee__whisper">Curated</span>
                        <span class="hero-marquee__shout"><span class="hero-marquee__script">Sri Lankan</span></span>
                        <span class="hero-marquee__block">Chapters</span>
                    </div>
                    <p class="hero-marquee__sub">Three cinematic tiers sit side-by-side so you can compare inclusions, lock your favorite, and let the builder remember every tap.</p>
                    <div class="hero-marquee__cta">
                        <button class="btn btn-secondary" type="button" data-scroll-to="#packages">See tiers</button>
                        <a class="btn btn-primary" href="contact.php">Speak to concierge</a>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="hero-slider__progress" aria-hidden="true">
            <span class="hero-slider__progress-bar" data-hero-progress></span>
        </div>
        <button class="hero-scroll-hint" type="button" data-scroll-to="#packages">
            <span class="visually-hidden">Scroll Down</span>
            [Scroll Icon]
        </button>
    </section>

    <!-- Rest of tours page content -->
    <!-- Update .html to .php in all links -->

</main>

<?php include 'footer.php'; ?>
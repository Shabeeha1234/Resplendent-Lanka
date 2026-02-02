<?php
// package-builder.php
require_once 'config.php';
include 'header.php';
?>

<main>
    <section class="hero-banner hero-banner--slider hero-banner--compact" id="home" data-hero-slider>
        <?php
        $builderSlides = [
            [
                'image' => './assets/imgC/sigiriya-min.webp',
                'caption' => 'Build Your Journey · Craft the perfect Sri Lankan adventure',
                'active' => true
            ],
            [
                'image' => './assets/imgC/ella-min.webp',
                'caption' => 'Tailor Your Experience · Choose hotels and activities that speak to you'
            ],
            [
                'image' => './assets/imgC/cctre-min.webp',
                'caption' => 'Design Your Dream · Live pricing updates as you plan'
            ]
        ];
        ?>
        
        <div class="hero-slider" aria-hidden="true">
            <?php foreach($builderSlides as $slide): ?>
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
                    <p class="hero-overline">Package Builder</p>
                    <div class="hero-marquee__headline">
                        <span class="hero-marquee__whisper">Design</span>
                        <span class="hero-marquee__shout"><span class="hero-marquee__script">Your</span></span>
                        <span class="hero-marquee__block">Journey</span>
                    </div>
                    <p class="hero-marquee__sub">Start with a tier below, then mix and match hotels and experiences. Live pricing updates as you build your perfect Sri Lankan escape.</p>
                    <div class="hero-marquee__cta">
                        <button class="btn btn-secondary" type="button" data-scroll-to="#packages-pricing">Choose tier</button>
                        <a class="btn btn-primary" href="contact.php">Skip to contact</a>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="hero-slider__progress" aria-hidden="true">
            <span class="hero-slider__progress-bar" data-hero-progress></span>
        </div>
        <button class="hero-scroll-hint" type="button" data-scroll-to="#packages-pricing">
            <span class="visually-hidden">Scroll Down</span>
            [Scroll Icon]
        </button>
    </section>

    <!-- Rest of package builder content -->
    <!-- Update .html to .php in all links -->

</main>

<?php include 'footer.php'; ?>
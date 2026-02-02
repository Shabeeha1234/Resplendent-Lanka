<?php
// about.php
require_once 'config.php';
include 'header.php';
?>

<main>
    <section class="hero-banner hero-banner--slider hero-banner--compact" id="about-hero" data-hero-slider>
        <?php
        $aboutSlides = [
            [
                'image' => './assets/imgC/teamist-min.webp',
                'caption' => 'Colombo Roots · Boutique team weaving local insight',
                'active' => true
            ],
            [
                'image' => './assets/imgC/galleFortExplore-min.webp',
                'caption' => 'Island Stories · Cultural keepers across Sri Lanka'
            ],
            [
                'image' => './assets/imgC/malith-d-karunarathne--Pw-SAA99lw-unsplash-min.jpg',
                'caption' => 'Crafted Care · Journeys tuned to your pace'
            ]
        ];
        ?>
        
        <div class="hero-slider" aria-hidden="true">
            <?php foreach($aboutSlides as $slide): ?>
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
                    <p class="hero-overline">About Resplendent Lanka</p>
                    <div class="hero-marquee__headline">
                        <span class="hero-marquee__whisper">Boutique</span>
                        <span class="hero-marquee__shout"><span class="hero-marquee__script">Sri Lankan</span></span>
                        <span class="hero-marquee__block">Collective</span>
                    </div>
                    <p class="hero-marquee__sub">We are a Sri Lankan tour and travel company committed to creating unforgettable and flexible travel experiences—with local hosts, responsible partnerships, and journeys tuned to your pace.</p>
                    <div class="hero-marquee__cta">
                        <button class="btn btn-secondary" type="button" data-scroll-to="#about-who">Meet the collective</button>
                        <a class="btn btn-primary" href="package-builder.php">Design your trip</a>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="hero-slider__progress" aria-hidden="true">
            <span class="hero-slider__progress-bar" data-hero-progress></span>
        </div>
        <button class="hero-scroll-hint" type="button" data-scroll-to="#about-who">
            <span class="visually-hidden">Scroll Down</span>
            [Scroll Icon]
        </button>
    </section>

    <section class="about-who" id="about-who" aria-labelledby="aboutWhoHeading">
        <div class="container about-who__grid">
            <div class="about-who__copy">
                <p class="section-title">Who We Are</p>
                <h2 class="section-heading2" id="aboutWhoHeading">Crafting <span class="curvy">Sri Lankan</span> Journeys Your Way</h2>
                <p>Resplendent Lanka is a Sri Lankan tour and travel company committed to creating unforgettable and flexible travel experiences. From airport arrival to departure, we guide you through the island with comfort, ease, and the freedom to explore at your own pace—whether you prefer adventure-packed days, relaxed escapes, or a blend of both.</p>
            </div>
            <div class="about-who__media" aria-label="Resplendent Lanka field team">
                <figure>
                    <img src="./assets/imgC/bou.png" alt="Resplendent Lanka host guiding travelers through tea fields">
                </figure>
            </div>
        </div>
        <img class="about-fern about-fern--upper" src="./assets/images/fernleaf.svg" alt="" aria-hidden="true" loading="lazy">
    </section>

    <!-- Rest of about page content -->
    <!-- Update .html to .php in links -->

</main>

<?php include 'footer.php'; ?>
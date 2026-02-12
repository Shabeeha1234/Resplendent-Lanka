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
                  <li>
                            <a class="hero-social-icon" href="https://facebook.com" target="_blank" rel="noopener" aria-label="Facebook">
                                <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                                    <path d="M22 12a10 10 0 1 0-11.56 9.87v-6.99H8v-2.88h2.44V9.41c0-2.41 1.44-3.75 3.64-3.75 1.06 0 2.17.19 2.17.19v2.38h-1.22c-1.2 0-1.57.75-1.57 1.52v1.82H16.8l-.39 2.88h-2.35v6.99A10 10 0 0 0 22 12Z"/>
                                </svg>
                            </a>
                        </li>
                        <li>
                            <a class="hero-social-icon" href="https://instagram.com" target="_blank" rel="noopener" aria-label="Instagram">
                                <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                                    <path d="M12 7.2A4.8 4.8 0 1 0 16.8 12 4.81 4.81 0 0 0 12 7.2Zm0 7.6A2.8 2.8 0 1 1 14.8 12 2.81 2.81 0 0 1 12 14.8Zm6.26-7.94a1.12 1.12 0 1 1-1.12-1.12 1.12 1.12 0 0 1 1.12 1.12ZM21 7.5A4.5 4.5 0 0 0 16.5 3h-9A4.5 4.5 0 0 0 3 7.5v9A4.5 4.5 0 0 0 7.5 21h9A4.5 4.5 0 0 0 21 16.5Zm-2 9a2.5 2.5 0 0 1-2.5 2.5h-9A2.5 2.5 0 0 1 5 16.5v-9A2.5 2.5 0 0 1 7.5 5h9A2.5 2.5 0 0 1 19 7.5Z"/>
                                </svg>
                            </a>
                        </li>
                        <li>
                            <a class="hero-social-icon" href="https://youtube.com" target="_blank" rel="noopener" aria-label="YouTube">
                                <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                                    <path d="M22.54 7.07a2.78 2.78 0 0 0-1.94-2 62.13 62.13 0 0 0-16.2 0 2.78 2.78 0 0 0-1.94 2A29.76 29.76 0 0 0 2 12a29.76 29.76 0 0 0 .46 4.93 2.78 2.78 0 0 0 1.94 2 62.13 62.13 0 0 0 16.2 0 2.78 2.78 0 0 0 1.94-2A29.76 29.76 0 0 0 22 12a29.76 29.76 0 0 0 .54-4.93ZM10 15.2V8.8l5.2 3.2Z"/>
                                </svg>
                            </a>
                        </li>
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
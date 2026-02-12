<?php
// media.php
require_once 'config.php';
include 'header.php';
?>

<main>
    <section class="hero-banner hero-banner--slider hero-banner--compact" id="media-hero" data-hero-slider>
        <?php
        $mediaSlides = [
            [
                'image' => './assets/imgC/galleFortExplore-min.webp',
                'caption' => 'Galle Fort · Timeless streets and history',
                'active' => true
            ],
            [
                'image' => './assets/imgC/mirissawhale-min.webp',
                'caption' => 'Mirissa · Gentle giants of the ocean'
            ],
            [
                'image' => './assets/imgC/unawatunaBeach-min.webp',
                'caption' => 'Unawatuna · Golden sands and turquoise waters'
            ],
            [
                'image' => './assets/imgC/AdamsPeak-min.webp',
                'caption' => "Adam's Peak · Sacred pilgrimages above the clouds"
            ]
        ];
        ?>
        
        <div class="hero-slider" aria-hidden="true">
            <?php foreach($mediaSlides as $slide): ?>
            <div class="hero-slider__pane <?php echo ($slide['active'] ?? false) ? 'is-active' : ''; ?>" 
                 data-hero-slide 
                 data-caption="<?php echo htmlspecialchars($slide['caption']); ?>"
                 data-bg="<?php echo $slide['image']; ?>"
                 style="background-image: url('<?php echo $slide['image']; ?>');"></div>
            <?php endforeach; ?>
            <div class="hero-slider__overlay"></div>
            <div class="hero-slider__grain"></div>
        </div>

        <div class="hero-immersive__content" data-aos="fade-up">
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
                    <p class="hero-overline">@resplendentisle</p>
                    <div class="hero-marquee__headline">
                        <span class="hero-marquee__whisper">Curated</span>
                        <span class="hero-marquee__shout"><span class="hero-marquee__script">Moments</span></span>
                        <span class="hero-marquee__block">Live Feed</span>
                    </div>
                    <p class="hero-marquee__sub">Follow our journey across Sri Lanka through our latest updates on Instagram and Facebook.</p>
                </div>
            </div>
        </div>
        
        <div class="hero-slider__progress" aria-hidden="true">
            <span class="hero-slider__progress-bar" data-hero-progress></span>
        </div>
        <button class="hero-scroll-hint" type="button" data-scroll-to="#gallery">
            <span class="visually-hidden">Scroll Down</span>
             <svg class="hero-scroll-hint__icon" viewBox="0 0 32 48" aria-hidden="true" focusable="false">
                <rect x="1.5" y="1.5" width="29" height="45" rx="14.5" ry="14.5"></rect>
                <circle cx="16" cy="14" r="3"></circle>
                <path d="M16 30v10" stroke-linecap="round"></path>
            </svg>
        </button>
    </section>

    <section class="media-gallery" id="gallery">
        <div class="container">
            <?php
            $galleryImages = [
                './assets/imgC/sigiriya-min.webp' => 'Sigiriya Rock Fortress at sunrise',
                './assets/imgC/yalaNationalPark-min.webp' => 'Leopard spotting in Yala National Park',
                './assets/imgC/mirissawhale-min.webp' => 'Whale watching in Mirissa',
                './assets/imgC/galleFortExplore-min.webp' => 'Exploring the streets of Galle Fort',
                './assets/imgC/arugambaysurfing-min.webp' => 'Surfing waves at Arugam Bay',
                './assets/imgC/AdamsPeak-min.webp' => "Pilgrimage to Adam's Peak",
                './assets/imgC/unawatunaBeach-min.webp' => 'Relaxing on Unawatuna Beach',
                './assets/imgC/18bend-min.webp' => 'Scenic drive through the 18 Bends',
                './assets/imgC/ella-min.webp' => 'Ella Gap views',
                './assets/imgC/Colombo-min.webp' => 'Colombo city life'
            ];
            ?>
            
            <div class="media-gallery__grid" id="social-feed" data-aos="fade-up">
                <?php 
                $socialPlatforms = ['Instagram', 'Facebook'];
                $imageIndex = 0;
                foreach($galleryImages as $image => $alt):
                    $platform = $socialPlatforms[$imageIndex % count($socialPlatforms)];
                ?>
                <figure class="media-item">
                    <img src="<?php echo $image; ?>" alt="<?php echo htmlspecialchars($alt); ?>" loading="lazy">
                    <div class="media-item__overlay">
                        <span class="media-icon"><?php echo $platform; ?></span>
                    </div>
                </figure>
                <?php 
                $imageIndex++;
                endforeach; 
                ?>
            </div>
            
            <div class="media-gallery__actions">
                <a href="https://www.instagram.com/resplendentisle" target="_blank" class="btn btn-outline">View on Instagram</a>
                <a href="https://web.facebook.com/Resisle" target="_blank" class="btn btn-outline">View on Facebook</a>
            </div>
        </div>
    </section>
</main>

<?php include 'footer.php'; ?>
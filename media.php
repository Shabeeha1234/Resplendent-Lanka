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
                        <li><a class="hero-social-icon" href="https://facebook.com" target="_blank" rel="noopener" aria-label="Facebook">[FB Icon]</a></li>
                        <li><a class="hero-social-icon" href="https://instagram.com" target="_blank" rel="noopener" aria-label="Instagram">[IG Icon]</a></li>
                        <li><a class="hero-social-icon" href="https://youtube.com" target="_blank" rel="noopener" aria-label="YouTube">[YT Icon]</a></li>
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
            [Scroll Icon]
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
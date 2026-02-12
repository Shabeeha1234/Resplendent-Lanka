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
            <svg class="hero-scroll-hint__icon" viewBox="0 0 32 48" aria-hidden="true" focusable="false">
                <rect x="1.5" y="1.5" width="29" height="45" rx="14.5" ry="14.5"></rect>
                <circle cx="16" cy="14" r="3"></circle>
                <path d="M16 30v10" stroke-linecap="round"></path>
            </svg>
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
                    <h2 class="section-heading2">An Island That <br> Holds <span class="curvy">Everything</span></h2>
                    <p>Sri Lanka unfolds like a world in miniature—eight UNESCO sites, endless coastlines, sacred peaks, and wild jungles packed into an island you can cross in a day. Yet time moves differently here. Every mile brings a new landscape, a different rhythm, a reason to pause.</p>
                    <a class="btn-primary2" href="tours.php#packages">Explore More</a>
                </div>
            </div>
        </div>
        <img class="why-fern" src="./assets/images/fernleaf.svg" alt="" aria-hidden="true" loading="lazy">
    </section>

    <section class="feature-packages" id="features">
        <h3 class="why-watermark">Our Packages</h3>
        <img class="feature-packages__fern2" src="./assets/images/fernleaf2.svg" alt="" aria-hidden="true" loading="lazy">
        <div class="container feature-packages__grid">
            <div class="feature-packages__content" data-animate="slide-up">
                <p class="section-title">Destinations</p>
                <h2 class="section-heading2">Journeys <span class="curvy"> Crafted </span> Around You</h2>
                <p>Every traveler carries a different dream. Some chase sunsets on empty beaches, others seek the thrill of a leopard's gaze. We don't believe in one-size-fits-all itineraries—we believe in experiences that feel like they were designed for you alone.</p>
                <a class="btn-primary2" href="tours.php#packages">Explore More</a>
            </div>
            <div class="feature-packages__slider" data-feature-slider>
                <div class="feature-slider__viewport" data-slider-viewport>
                    <div class="feature-slider__track" data-slider-track>
                        <article class="feature-card">
                            <img src="./assets/imgC/gallelh-min.webp" alt="Sunset over Galle Fort walls">
                            <div class="feature-card__body">
                                <p class="feature-card__eyebrow">Galle</p>
                                <h3>Ramparts &amp; sea mist</h3>
                                <p>Golden ramparts, Dutch villas turned design salons, and twilight strolls along the bastions.</p>
                                <span class="feature-card__cta">Explore</span>
                            </div>
                        </article>
                        <article class="feature-card">
                            <img src="./assets/imgC/KandyP-min.webp" alt="Temple by the Kandy lake">
                            <div class="feature-card__body">
                                <p class="feature-card__eyebrow">Kandy</p>
                                <h3>Lake rituals &amp; tea trails</h3>
                                <p>Mist-laced mornings, temple drums at dusk, and private tastings along the highland tea trails.</p>
                                <span class="feature-card__cta">Explore</span>
                            </div>
                        </article>
                        <article class="feature-card">
                            <img src="./assets/imgC/EllaP-min.webp" alt="Hikers overlooking Ella Gap">
                            <div class="feature-card__body">
                                <p class="feature-card__eyebrow">Ella</p>
                                <h3>Cliffside dawns</h3>
                                <p>Couple's hikes to Ella Rock, spa tents tucked in fern forests, and candlelit dinners on sky decks.</p>
                                <span class="feature-card__cta">Explore</span>
                            </div>
                        </article>
                        <article class="feature-card">
                            <img src="./assets/imgC/TrincoP-min.webp" alt="Turquoise waters in Trincomalee">
                            <div class="feature-card__body">
                                <p class="feature-card__eyebrow">Trincomalee</p>
                                <h3>Turquoise east coast</h3>
                                <p>Glass-clear bays for snorkeling, private catamarans, and sunrise blessings at cliff-top shrines.</p>
                                <span class="feature-card__cta">Explore</span>
                            </div>
                        </article>
                    </div>
                </div>
                <div class="feature-slider__controls">
                    <button class="slider-nav" type="button" aria-label="Previous destinations" data-slider-prev>
                        <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                            <path d="M15.5 4.5 8 12l7.5 7.5" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </button>
                    <button class="slider-nav slider-nav--next" type="button" aria-label="Next destinations" data-slider-next>
                        <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                            <path d="M8.5 4.5 16 12l-7.5 7.5" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </section>

    <section class="cta-panorama" aria-labelledby="cta-panorama-heading">
        <div class="cta-panorama__overlay"></div>
        <div class="cta-panorama__card" data-animate="fade-in">
            <p class="cta-panorama__eyebrow">Featured escape</p>
            <h2 id="cta-panorama-heading">The Ultimate Harmony</h2>
            <p>An endless variety of experiences await you. Ride the storied Nine Arch Bridge, then unwind with private tastings and stargazing in the hill country.</p>
            <button class="cta-panorama__button" type="button" data-scroll-to="#plan">Explore</button>
        </div>
    </section>

    <section class="experiences" id="experiences">
        <h3 class="why-watermark">Experiences</h3>
        <div class="container">
            <header class="experiences__intro" data-animate="fade-in">
                <p class="section-title">Experiences</p>
                <h2 class="section-heading2">Moments That<br> Become <span class="curvy"> Memories</span></h2>
            </header>
            <div class="experiences__slider" data-experiences-slider>
                <div class="experiences__viewport" data-experiences-viewport>
                    <div class="experiences__grid" data-experiences-track>
                        <?php
                        $experiences = [
                            [
                                'image' => './assets/imgC/yalaNationalPark-min.webp',
                                'title' => 'Wildlife Safari',
                                'location' => 'Yala National Park',
                                'desc' => 'Leopards prowl through golden grasslands while elephants gather at watering holes and over 200 bird species paint the skies. Witness one of the world\'s highest leopard densities in their realm.',
                                'link' => 'tours.php#yala-safari'
                            ],
                            [
                                'image' => './assets/imgC/18bend-min.webp',
                                'title' => 'Scenic Train Journey',
                                'location' => 'Kandy to Ella',
                                'desc' => 'Wind past emerald plantations clinging to misty mountains, colonial-era stations, and cascading waterfalls on the rail line locals call the most beautiful ride in the world.',
                                'link' => 'tours.php#tea-train'
                            ],
                            [
                                'image' => './assets/imgC/sigiriya-min.webp',
                                'title' => 'Ancient Rock Fortress',
                                'location' => 'Sigiriya',
                                'desc' => 'Climb the 5th-century sky palace soaring 200 meters above the plains. Marvel at frescoes, mirror walls etched with ancient verse, and summit views that stretch forever.',
                                'link' => 'tours.php#sigiriya-fortress'
                            ],
                            [
                                'image' => './assets/imgC/mirissawhale-min.webp',
                                'title' => 'Whale Watching',
                                'location' => 'Mirissa',
                                'desc' => 'Blue whales breach just offshore while spinner dolphins dance in pods of hundreds. The southern coast delivers some of the planet\'s most reliable marine sightings.',
                                'link' => 'tours.php#mirissa-whales'
                            ],
                            [
                                'image' => './assets/imgC/teamist-min.webp',
                                'title' => 'Tea Plantation Experience',
                                'location' => 'Nuwara Eliya',
                                'desc' => 'Walk misty highlands where Ceylon tea is hand-plucked, tour colonial factories, and taste fresh brews from heritage bungalows overlooking rolling estates.',
                                'link' => 'tours.php#nuwara-eliya-tea'
                            ],
                            [
                                'image' => './assets/imgC/arugambaysurfing-min.webp',
                                'title' => 'Surfing Paradise',
                                'location' => 'Arugam Bay',
                                'desc' => 'Chase consistent breaks, warm water, and laid-back beach cafes. From April to October, Arugam Bay serves perfect waves for every level.',
                                'link' => 'tours.php#arugam-surf'
                            ],
                            [
                                'image' => './assets/imgC/KandyP-min.webp',
                                'title' => 'Temple of the Tooth',
                                'location' => 'Kandy',
                                'desc' => 'Witness evening puja ceremonies inside Sri Lanka\'s most sacred Buddhist temple where drummers, dancers, and devotees honor a relic of the Buddha.',
                                'link' => 'tours.php#temple-of-the-tooth'
                            ],
                            [
                                'image' => './assets/imgC/unawatunaBeach-min.webp',
                                'title' => 'Beach Bliss',
                                'location' => 'Unawatuna & Mirissa',
                                'desc' => 'Palm-lined crescents of sand, turquoise swimming coves, and sunset boat rides pair with clifftop yoga and fresh seafood shacks along the southern coast.',
                                'link' => 'tours.php#southern-beaches'
                            ],
                            [
                                'image' => './assets/imgC/Colombo-min.webp',
                                'title' => 'Culinary Adventure',
                                'location' => 'Colombo & Galle',
                                'desc' => 'Master the art of curry with local families, wander spice gardens, and taste street food classics before cooking alongside chefs who share generational secrets.',
                                'link' => 'tours.php#culinary-odyssey'
                            ],
                            [
                                'image' => './assets/imgC/AdamsPeak-min.webp',
                                'title' => 'Sunrise Hike',
                                'location' => 'Adam\'s Peak · Sri Pada',
                                'desc' => 'Climb sacred steps under starlight, reach the summit as dawn washes over cloud seas, and share a spiritual moment cherished by pilgrims of every faith.',
                                'link' => 'tours.php#adams-peak'
                            ],
                            [
                                'image' => './assets/imgC/KosgodaTurtle-min.webp',
                                'title' => 'Turtle Conservation',
                                'location' => 'Kosgoda',
                                'desc' => 'Release hatchlings into the ocean, learn about efforts protecting five sea turtle species, and visit rehabilitation pools that make a tangible impact.',
                                'link' => 'tours.php#kosgoda-turtles'
                            ],
                            [
                                'image' => './assets/imgC/BentotaAayur-min.webp',
                                'title' => 'Ayurveda Retreat',
                                'location' => 'Bentota & Beruwala',
                                'desc' => 'Immerse yourself in personalized healing programs featuring herbal therapies, yoga, and organic cuisine across tranquil coastal sanctuaries.',
                                'link' => 'tours.php#ayurveda-escape'
                            ],
                            [
                                'image' => './assets/imgC/galleFortExplore-min.webp',
                                'title' => 'Galle Fort Exploration',
                                'location' => 'Galle',
                                'desc' => 'Wander cobblestone lanes inside 17th-century Dutch ramparts lined with boutiques, cafes, galleries, and panoramic sunset walks along fortress walls.',
                                'link' => 'tours.php#galle-fort'
                            ],
                            [
                                'image' => './assets/imgC/kitulgala-min.webp',
                                'title' => 'White Water Rafting',
                                'location' => 'Kitulgala',
                                'desc' => 'Navigate jungle-clad gorges on the Kelani River, the cinematic backdrop for "The Bridge on the River Kwai," and feel the adrenaline of Sri Lanka\'s best rapids.',
                                'link' => 'tours.php#kitulgala-rafting'
                            ],
                            [
                                'image' => './assets/imgC/VillageSL-min.webp',
                                'title' => 'Village Immersion',
                                'location' => 'Cultural Triangle Villages',
                                'desc' => 'Cook with farming families, learn traditional crafts, ride bullock carts through rice paddies, and share meals prepared in clay ovens for an authentic rural encounter.',
                                'link' => 'tours.php#village-immersion'
                            ]
                        ];
                        
                        foreach($experiences as $exp): ?>
                        <article class="experience-showcase__card" data-experience-card data-animate="slide-up">
                            <figure class="experience-showcase__media">
                                <img src="<?php echo $exp['image']; ?>" alt="<?php echo $exp['title']; ?>" loading="lazy">
                            </figure>
                            <div class="experience-showcase__body">
                                <div class="experience-showcase__meta">
                                    <h3><?php echo $exp['title']; ?></h3>
                                    <p class="experience-showcase__location"><?php echo $exp['location']; ?></p>
                                </div>
                                <p><?php echo $exp['desc']; ?></p>
                                <div class="experience-showcase__actions">
                                    <a href="<?php echo $exp['link']; ?>">Explore</a>
                                </div>
                            </div>
                        </article>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div class="experiences__controls">
                    <button class="experiences__nav" type="button" aria-label="View previous experience" data-experiences-prev>
                        <span>&larr;</span>
                    </button>
                    <p class="experiences__pagination" data-experiences-pagination>1 / 1</p>
                    <button class="experiences__nav" type="button" aria-label="View next experience" data-experiences-next>
                        <span>&rarr;</span>
                    </button>
                </div>
            </div>
        </div>
    </section>

    <section class="testimonials" id="testimonials">
        <div class="container testimonials__shell" data-animate="fade-in">
            <header class="testimonials__intro">
                <p class="section-title">Testimonials</p>
                <h2 class="section-heading2">Stories from <span class="curvy">Resplendent</span></h2>
            </header>
            <blockquote class="testimonial-feature">
                <p data-testimonial-quote aria-live="polite">"Resplendent handled every transfer, tasting, and sunset sail so we could be fully present with our twins. It felt like the island rolled out a private welcome every day."</p>
                <footer>
                    <strong data-testimonial-author>Karl &amp; Emma Schneider</strong>
                    <span data-testimonial-meta>Germany · Family of four</span>
                </footer>
            </blockquote>
            <ul class="testimonial-avatars" aria-label="Guest families" data-testimonial-list>
                <li>
                    <button type="button" class="testimonial-avatar is-active" data-testimonial-avatar aria-pressed="true" data-quote="Resplendent handled every transfer, tasting, and sunset sail so we could be fully present with our twins. It felt like the island rolled out a private welcome every day." data-author="Karl &amp; Emma Schneider" data-meta="Germany · Family of four">
                        <img src="./assets/imgC/18bend-min.webp" alt="Karl and Emma in Sri Lanka">
                    </button>
                </li>
                <li>
                    <button type="button" class="testimonial-avatar" data-testimonial-avatar aria-pressed="false" data-quote="Our Resplendent concierge learned our kids' snack list and surprise-loved us with beach picnics. Sri Lanka felt seamless, cinematic, and deeply cared for." data-author="Maya &amp; Rehan Patel" data-meta="Toronto · Heritage trail">
                        <img src="./assets/imgC/gallelh-min.webp" alt="Maya and Rehan near the coast">
                    </button>
                </li>
                <li>
                    <button type="button" class="testimonial-avatar" data-testimonial-avatar aria-pressed="false" data-quote="They paired boutique villas with rainforest hikes so my parents and I all felt spoiled. Resplendent even found us a private carriage on the tea train." data-author="Isabella Bennett" data-meta="London · Generational escape">
                        <img src="./assets/imgC/EllaP-min.webp" alt="Isabella in Ella gap">
                    </button>
                </li>
            </ul>
        </div>
    </section>

    <section class="social-gallery" aria-labelledby="social-gallery-heading" data-social-slider>
        <div class="container social-gallery__shell">
            <div class="social-gallery__slider" data-animate="slide-up">
                <button class="social-gallery__nav" type="button" aria-label="View previous post" data-social-slider-prev>
                    <span>&larr;</span>
                </button>
                <div class="social-gallery__viewport" data-social-slider-viewport>
                    <div class="social-gallery__track" data-social-slider-track>
                        <?php
                        $socialImages = [
                            './assets/imgC/18bend-min.webp' => 'Sigiriya sunrise post',
                            './assets/imgC/EllaP-min.webp' => 'Couple overlooking Ella',
                            './assets/imgC/gallelh-min.webp' => 'Galle Fort aerial',
                            './assets/imgC/KandyP-min.webp' => 'Temple near Kandy lake',
                            './assets/imgC/TrincoP-min.webp' => 'Trincomalee turquoise bay',
                            './assets/imgC/cctre-min.webp' => 'Southern coast palms'
                        ];
                        
                        foreach($socialImages as $img => $alt): ?>
                        <a class="social-gallery__item" href="https://instagram.com" target="_blank" rel="noopener" aria-label="View <?php echo $alt; ?>">
                            <img src="<?php echo $img; ?>" alt="<?php echo $alt; ?>">
                            <span class="social-gallery__badge">View Post</span>
                        </a>
                        <?php endforeach; ?>
                    </div>
                </div>
                <button class="social-gallery__nav" type="button" aria-label="View next post" data-social-slider-next>
                    <span>&rarr;</span>
                </button>
            </div>
        </div>
    </section>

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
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
            <svg class="hero-scroll-hint__icon" viewBox="0 0 32 48" aria-hidden="true" focusable="false">
                <rect x="1.5" y="1.5" width="29" height="45" rx="14.5" ry="14.5"></rect>
                <circle cx="16" cy="14" r="3"></circle>
                <path d="M16 30v10" stroke-linecap="round"></path>
            </svg>
        </button>
    </section>

    <!-- ============ PACKAGES SECTION ============ -->
    <section class="feature-packages" id="packages">
        <h3 class="why-watermark">Our Packages</h3>
        <img class="feature-packages__fern2" src="./assets/images/fernleaf2.svg" alt="" aria-hidden="true" loading="lazy">
        <div class="container">
            <div class="section-intro" data-animate="fade-in">
                <span class="section-title">Packages &amp; Pricing</span>
                <h2 class="section-heading2">Three tiers for <br> every <span class="curvy">travel tempo</span></h2>
                <p>Our special offers have been carefully created to ensure you get the best experience with us.</p>
            </div>

            <div class="package-offers-slider" data-animate="slide-up" data-package-offers-slider>
                <?php
                $packages = [
                    [
                        'tier' => 'Classic Tier',
                        'name' => 'The Pathfinder',
                        'price' => 1280,
                        'duration' => '7 days',
                        'image' => './assets/imgC/ella-min.webp',
                        'caption' => 'Misty tea country sunrise view',
                        'description' => 'Heritage-led stays, story-rich guides, and sunrise tea rituals for culture-first explorers. Experience 7 days of immersive culture with boutique accommodations.',
                        'features' => [
                            'Boutique driver & concierge for daylight hours',
                            'Two immersive experiences from our cultural list',
                            'Tea country bungalow or Galle townhouse stay'
                        ],
                        'tagline' => 'Immersive culture',
                        'target' => 'Culture-first explorers'
                    ],
                    [
                        'tier' => 'Signature Tier',
                        'name' => 'The Promised',
                        'price' => 2390,
                        'duration' => '10 days',
                        'image' => './assets/imgC/gallelh-min.webp',
                        'caption' => 'Sunset over Galle Fort ramparts',
                        'description' => 'Highland-to-coast itinerary balancing design hotels, tastings, and private storytellers. A perfect blend of culture and luxury across 10 unforgettable days.',
                        'features' => [
                            'Daily bespoke activity credit remembered on every page',
                            'Four premium hotels with wellness upgrades',
                            'Dedicated photo host + golden hour transfers'
                        ],
                        'tagline' => 'Signature Sri Lanka',
                        'target' => 'Design-loving travellers'
                    ],
                    [
                        'tier' => 'Legend Tier',
                        'name' => 'The Legend',
                        'price' => 4950,
                        'duration' => '14 days',
                        'image' => './assets/imgC/mirissawhale-min.webp',
                        'caption' => 'Yacht cruising past Mirissa coastline',
                        'description' => 'Ultra-luxury villas, yachts, and private aviation stitched together for icon seekers. Experience the pinnacle of Sri Lankan luxury across 14 extraordinary days.',
                        'features' => [
                            'Villa buyouts, yacht charters, and heli transfers',
                            'Personal chef, wellness duo, and on-call fixer',
                            'After-hours UNESCO access + marine biologist sails'
                        ],
                        'tagline' => 'Legendary Sri Lanka',
                        'target' => 'Ultra-luxury guests'
                    ]
                ];
                ?>

                <?php foreach($packages as $index => $package): ?>
                <article class="package-offer-slide <?php echo $index === 0 ? 'is-active' : ''; ?>" data-package-offer-slide>
                    <div class="package-offer__image">
                        <img src="<?php echo $package['image']; ?>" alt="<?php echo $package['caption']; ?>" width="1200" height="800" loading="lazy">
                    </div>
                    <div class="package-offer__content">
                        <p class="package-offer__eyebrow"><?php echo $package['tier']; ?></p>
                        <h3 class="package-offer__title"><?php echo $package['name']; ?></h3>
                        <div class="package-offer__discount">$<?php echo number_format($package['price']); ?></div>
                        <p class="package-offer__description"><?php echo $package['description']; ?></p>
                        <ul class="feature-list" style="margin: 0.5rem 0;">
                            <?php foreach($package['features'] as $feature): ?>
                            <li><?php echo $feature; ?></li>
                            <?php endforeach; ?>
                        </ul>
                        <p class="package-offer__validity">Valid per guest · <?php echo $package['duration']; ?> journey</p>
                        <div class="package-offer__cta">
                            <a class="btn btn-primary" href="package-builder.php?tier=<?php echo urlencode($package['name']); ?>&price=<?php echo $package['price']; ?>&target=<?php echo urlencode($package['target']); ?>&duration=<?php echo urlencode($package['duration']); ?>&tagline=<?php echo urlencode($package['tagline']); ?>">
                                <?php echo $package['name'] === 'The Pathfinder' ? 'Load Pathfinder' : ($package['name'] === 'The Promised' ? 'Make it Promised' : 'Load Legend'); ?>
                            </a>
                        </div>
                    </div>
                </article>
                <?php endforeach; ?>

                <div class="package-offers-controls">
                    <button class="package-offers-nav" type="button" aria-label="Previous package" data-package-offers-prev>
                        <span>←</span>
                    </button>
                    <p class="package-offers-pagination" data-package-offers-pagination>1 / 3</p>
                    <button class="package-offers-nav" type="button" aria-label="Next package" data-package-offers-next>
                        <span>→</span>
                    </button>
                </div>
            </div>
        </div>
        <img class="why-fern" src="./assets/images/fernleaf.svg" alt="" aria-hidden="true" loading="lazy">
    </section>

    <!-- ============ EXPERIENCES SECTION ============ -->
    <section class="experiences" id="experiences">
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
</main>

<?php include 'footer.php'; ?>
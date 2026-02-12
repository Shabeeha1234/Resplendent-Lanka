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
            <svg class="hero-scroll-hint__icon" viewBox="0 0 32 48" aria-hidden="true" focusable="false">
                <rect x="1.5" y="1.5" width="29" height="45" rx="14.5" ry="14.5"></rect>
                <circle cx="16" cy="14" r="3"></circle>
                <path d="M16 30v10" stroke-linecap="round"></path>
            </svg>
        </button>
    </section>

    <!-- ============ BUILDER INTERFACE SECTION ============ -->
    <section class="feature-packages builder-section" id="builder-interface" data-builder>
        <h3 class="why-watermark">Build Your Journey</h3>
        <img class="feature-packages__fern2" src="./assets/images/fernleaf2.svg" alt="" aria-hidden="true" loading="lazy">
        <div class="container">
            <div class="section-intro" data-animate="fade-in">
                <span class="section-title">Customize Your Experience</span>
                <h2 class="section-heading2">Hotels & Activities That <span class="curvy">Speak to You</span></h2>
                <p class="builder-intro-text">Select your preferred accommodation and activities. Pricing updates in real-time as you build your perfect Sri Lankan adventure.</p>
            </div>

            <div class="builder-layout" data-animate="slide-up">
                <div class="builder-main">
                    <!-- Hotels Section -->
                    <section class="builder-section-card builder-panel">
                        <div class="builder-card-header">
                            <h2 class="builder-card-title">Choose Your Accommodation</h2>
                            <p class="builder-card-subtitle">Select one hotel that defines your stay. Each comes with its own distinct character and unforgettable charm.</p>
                        </div>
                        <div class="builder-slider" data-builder-slider="hotels">
                            <button class="builder-slider__nav builder-slider__nav--prev" type="button" aria-label="View previous accommodation" data-builder-prev>
                                <span>&larr;</span>
                            </button>
                            <div class="builder-slider__viewport" data-builder-viewport>
                                <div class="builder-slider__track" data-builder-track>
                                    <?php
                                    $hotels = [
                                        [
                                            'name' => 'Heritage Hideaway',
                                            'price' => 320,
                                            'desc' => 'Colonial charm meets modern luxury in the heart of Kandy\'s cultural heritage.',
                                            'image' => './assets/imgC/KandyP-min.webp',
                                            'alt' => 'Heritage Hideaway - Colonial charm in Kandy',
                                            'badges' => ['Cultural Quarter', 'Heritage Suite']
                                        ],
                                        [
                                            'name' => 'Tea Trails Bungalow',
                                            'price' => 540,
                                            'desc' => 'Misty highlands, private butler service, and sunrise mountain hikes.',
                                            'image' => './assets/imgC/ella-min.webp',
                                            'alt' => 'Tea Trails Bungalow - Misty highland retreat',
                                            'badges' => ['Private Butler', 'Tea Estate']
                                        ],
                                        [
                                            'name' => 'Galle Fort Maison',
                                            'price' => 720,
                                            'desc' => 'UNESCO World Heritage setting with stunning rooftop sundowners.',
                                            'image' => './assets/imgC/gallelh-min.webp',
                                            'alt' => 'Galle Fort Maison - UNESCO heritage luxury',
                                            'badges' => ['UNESCO Site', 'Rooftop Lounge']
                                        ],
                                        [
                                            'name' => 'Southern Coast Villa',
                                            'price' => 980,
                                            'desc' => 'Infinity pool, direct surf access, and personal mixologist service.',
                                            'image' => './assets/imgC/cctre-min.webp',
                                            'alt' => 'Southern Coast Villa - Oceanfront luxury',
                                            'badges' => ['Private Chef', 'Ocean View']
                                        ]
                                    ];
                                    ?>
                                    <?php foreach($hotels as $hotel): ?>
                                    <label class="hotel-choice-card">
                                        <input type="radio" name="hotel" data-name="<?php echo $hotel['name']; ?>" data-price="<?php echo $hotel['price']; ?>" data-notes="<?php echo $hotel['badges'][0]; ?>">
                                        <div class="hotel-choice-image">
                                            <img src="<?php echo $hotel['image']; ?>" alt="<?php echo $hotel['alt']; ?>" loading="lazy">
                                            <div class="hotel-choice-overlay"></div>
                                        </div>
                                        <div class="hotel-choice-content">
                                            <div class="hotel-choice-header">
                                                <h4 class="hotel-choice-name"><?php echo $hotel['name']; ?></h4>
                                                <span class="hotel-price-tag">+$<?php echo $hotel['price']; ?></span>
                                            </div>
                                            <p class="hotel-choice-desc"><?php echo $hotel['desc']; ?></p>
                                            <div class="hotel-amenities">
                                                <?php foreach($hotel['badges'] as $badge): ?>
                                                <span class="amenity-badge"><?php echo $badge; ?></span>
                                                <?php endforeach; ?>
                                            </div>
                                        </div>
                                    </label>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                            <button class="builder-slider__nav builder-slider__nav--next" type="button" aria-label="View next accommodation" data-builder-next>
                                <span>&rarr;</span>
                            </button>
                            <p class="builder-slider__pagination" data-builder-pagination>1 / 4</p>
                        </div>
                    </section>

                    <!-- Activities Section -->
                    <section class="builder-section-card builder-panel">
                        <div class="builder-card-header">
                            <h2 class="builder-card-title">Curate Your Activities</h2>
                            <p class="builder-card-subtitle">Select multiple experiences to enrich your journey. We'll seamlessly weave them into your personalized timeline.</p>
                        </div>
                        <div class="builder-slider" data-builder-slider="activities">
                            <button class="builder-slider__nav builder-slider__nav--prev" type="button" aria-label="View previous activity" data-builder-prev>
                                <span>&larr;</span>
                            </button>
                            <div class="builder-slider__viewport" data-builder-viewport>
                                <div class="builder-slider__track" data-builder-track>
                                    <?php
                                    $activities = [
                                        [
                                            'name' => 'Sigiriya Sunrise Climb',
                                            'price' => 190,
                                            'desc' => 'Exclusive early entry with private archaeologist narration at the ancient rock fortress.',
                                            'image' => './assets/imgC/sigiriya-min.webp',
                                            'alt' => 'Sigiriya Rock Fortress at sunrise',
                                            'duration' => '4 hours · Morning'
                                        ],
                                        [
                                            'name' => 'Ceylon Culinary Lab',
                                            'price' => 160,
                                            'desc' => 'Spice market immersion followed by hands-on chef-led cooking workshop.',
                                            'image' => './assets/imgC/Colombo-min.webp',
                                            'alt' => 'Sri Lankan culinary experience',
                                            'duration' => '5 hours · Flexible'
                                        ],
                                        [
                                            'name' => 'Whale Research Sail',
                                            'price' => 320,
                                            'desc' => 'Private catamaran charter with expert marine biologist departing from Mirissa.',
                                            'image' => './assets/imgC/mirissawhale-min.webp',
                                            'alt' => 'Whale watching expedition off Mirissa',
                                            'duration' => '6 hours · Morning'
                                        ],
                                        [
                                            'name' => 'Temple of the Tooth After Hours',
                                            'price' => 210,
                                            'desc' => 'Intimate heritage ceremony experience with dedicated scholar guidance.',
                                            'image' => './assets/imgC/KandyP-min.webp',
                                            'alt' => 'Temple of the Tooth evening ceremony',
                                            'duration' => '3 hours · Evening'
                                        ]
                                    ];
                                    ?>
                                    <?php foreach($activities as $activity): ?>
                                    <label class="activity-choice-card">
                                        <input type="checkbox" name="activity" data-name="<?php echo $activity['name']; ?>" data-price="<?php echo $activity['price']; ?>" data-notes="<?php echo $activity['duration']; ?>">
                                        <div class="activity-choice-image">
                                            <img src="<?php echo $activity['image']; ?>" alt="<?php echo $activity['alt']; ?>" loading="lazy">
                                            <div class="activity-choice-overlay"></div>
                                            <span class="activity-price-badge">+$<?php echo $activity['price']; ?></span>
                                        </div>
                                        <div class="activity-choice-content">
                                            <h4 class="activity-choice-name"><?php echo $activity['name']; ?></h4>
                                            <p class="activity-choice-desc"><?php echo $activity['desc']; ?></p>
                                            <span class="activity-duration">⏱ <?php echo $activity['duration']; ?></span>
                                        </div>
                                    </label>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                            <button class="builder-slider__nav builder-slider__nav--next" type="button" aria-label="View next activity" data-builder-next>
                                <span>&rarr;</span>
                            </button>
                            <p class="builder-slider__pagination" data-builder-pagination>1 / 4</p>
                        </div>
                    </section>
                </div>

                <!-- Summary Sidebar -->
                <aside class="builder-summary-column">
                    <div class="builder-summary-card">
                        <div class="summary-header">
                            <h3 class="summary-title">Your Journey Summary</h3>
                            <p class="summary-subtitle">Live pricing updates as you customize</p>
                        </div>
                        <div class="summary-content" data-selection-summary>
                            <p class="summary-placeholder">Select a package tier and customize your accommodation and activities to see your personalized journey summary here.</p>
                        </div>
                        <div class="summary-total">
                            <span class="summary-total__label">Journey total</span>
                            <span class="summary-total__value" data-selection-total>$0.00</span>
                        </div>
                        <div class="summary-actions-wrapper">
                            <button class="btn btn-outline" data-clear-selection>Clear Selection</button>
                            <a class="btn btn-primary" href="contact.php">Finalize Booking</a>
                        </div>
                    </div>

                    <div class="builder-cta-card">
                        <div class="builder-cta-content">
                            <h3 class="builder-cta-title">Need Assistance?</h3>
                            <p class="builder-cta-text">Our travel concierges are here to help craft your perfect Sri Lankan adventure. Explore our media gallery or connect with us directly.</p>
                            <div class="builder-cta-actions">
                                <a class="btn btn-ghost" href="media.php">View Media Gallery</a>
                                <a class="btn btn-outline" href="contact.php">Speak to Concierge</a>
                            </div>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
        <img class="why-fern" src="./assets/images/fernleaf.svg" alt="" aria-hidden="true" loading="lazy">
    </section>

    <!-- ============ PACKAGES PRICING SECTION ============ -->
    <section class="feature-packages" id="packages-pricing" aria-labelledby="packages-pricing-title">
        <h3 class="why-watermark">Choose Your Tier</h3>
        <img class="feature-packages__fern2" src="./assets/images/fernleaf2.svg" alt="" aria-hidden="true" loading="lazy">
        <div class="container">
            <div class="section-intro" data-animate="fade-in">
                <span class="section-title">Packages &amp; Pricing</span>
                <h2 class="section-heading2" id="packages-pricing-title">Start from a tier that already fits your pace</h2>
                <p>Each option loads the builder with base pricing, target guest notes, and duration so you can immediately tailor hotels and activities.</p>
            </div>
            <div class="packages-grid" data-animate="slide-up">
                <?php
                $packages = [
                    [
                        'name' => 'The Pathfinder',
                        'tier' => 'Classic tier',
                        'price' => 1280,
                        'duration' => '7 days',
                        'image' => './assets/imgC/ella-min.webp',
                        'caption' => 'Highland Dawn',
                        'desc' => 'Heritage-led stays, story-rich guides, and sunrise tea rituals for culture-first explorers.',
                        'features' => [
                            'Boutique driver & concierge for daylight hours',
                            'Two immersive experiences from our cultural list',
                            'Tea country bungalow or Galle townhouse stay'
                        ],
                        'tagline' => 'Immersive culture',
                        'target' => 'Culture-first explorers',
                        'accent' => false
                    ],
                    [
                        'name' => 'The Promised',
                        'tier' => 'Signature tier',
                        'price' => 2390,
                        'duration' => '10 days',
                        'image' => './assets/imgC/gallelh-min.webp',
                        'caption' => 'Galle Sundown',
                        'desc' => 'Highland-to-coast itinerary balancing design hotels, tastings, and private storytellers.',
                        'features' => [
                            'Daily bespoke activity credit remembered on every page',
                            'Four premium hotels with wellness upgrades',
                            'Dedicated photo host + golden hour transfers'
                        ],
                        'tagline' => 'Signature Sri Lanka',
                        'target' => 'Design-loving travellers',
                        'accent' => true
                    ],
                    [
                        'name' => 'The Legend',
                        'tier' => 'Legend tier',
                        'price' => 4950,
                        'duration' => '14 days',
                        'image' => './assets/imgC/mirissawhale-min.webp',
                        'caption' => 'Ocean Charter',
                        'desc' => 'Ultra-luxury villas, yachts, and private aviation stitched together for icon seekers.',
                        'features' => [
                            'Villa buyouts, yacht charters, and heli transfers',
                            'Personal chef, wellness duo, and on-call fixer',
                            'After-hours UNESCO access + marine biologist sails'
                        ],
                        'tagline' => 'Legendary Sri Lanka',
                        'target' => 'Ultra-luxury guests',
                        'accent' => false
                    ]
                ];
                ?>
                
                <?php foreach($packages as $package): ?>
                <article class="package-card card <?php echo ($package['accent'] ?? false) ? 'package-card--accent' : ''; ?>">
                    <figure class="package-card__media">
                        <img src="<?php echo $package['image']; ?>" alt="<?php echo $package['caption']; ?>" width="640" height="420" loading="lazy">
                        <figcaption><?php echo $package['caption']; ?></figcaption>
                    </figure>
                    <div class="package-card__content">
                        <div class="package-card__header">
                            <span class="tier-pill <?php echo ($package['accent'] ?? false) ? 'tier-pill--accent' : ''; ?>"><?php echo $package['tier']; ?></span>
                            <h3><?php echo $package['name']; ?></h3>
                            <p><?php echo $package['desc']; ?></p>
                        </div>
                        <div class="package-card__price">
                            <small>from</small>
                            <span>$<?php echo number_format($package['price']); ?></span>
                            <span class="price-note">per guest · <?php echo $package['duration']; ?></span>
                        </div>
                        <ul class="feature-list">
                            <?php foreach($package['features'] as $feature): ?>
                            <li><?php echo $feature; ?></li>
                            <?php endforeach; ?>
                        </ul>
                        <div class="package-card__footer">
                            <button class="btn <?php echo ($package['accent'] ?? false) ? 'btn-primary' : 'btn-outline'; ?>"
                                type="button"
                                data-package-select
                                data-scroll-to="[data-builder]"
                                data-tier="<?php echo $package['name']; ?>"
                                data-base-price="<?php echo $package['price']; ?>"
                                data-target="<?php echo $package['target']; ?>"
                                data-duration="<?php echo $package['duration']; ?>"
                                data-tagline="<?php echo $package['tagline']; ?>">
                                Load <?php echo str_replace('The ', '', $package['name']); ?>
                            </button>
                            <a class="btn btn-ghost" href="contact.php">Ask concierge</a>
                        </div>
                    </div>
                </article>
                <?php endforeach; ?>
            </div>
        </div>
        <img class="why-fern" src="./assets/images/fernleaf.svg" alt="" aria-hidden="true" loading="lazy">
    </section>

    <!-- ============ CTA PANORAMA SECTION ============ -->
    <section class="cta-panorama" aria-labelledby="cta-panorama-heading">
        <div class="cta-panorama__overlay"></div>
        <div class="cta-panorama__card" data-animate="fade-in">
            <p class="cta-panorama__eyebrow">Ready to continue</p>
            <h2 id="cta-panorama-heading">Your journey awaits</h2>
            <p>Jump to the Media gallery to see stunning visuals of your chosen experiences, or contact us directly to discuss your personalized itinerary.</p>
            <div class="summary-actions">
                <a class="btn btn-ghost" href="media.php">Media Gallery</a>
                <a class="btn btn-primary" href="contact.php">Contact Us</a>
            </div>
        </div>
    </section>
</main>

<?php include 'footer.php'; ?>
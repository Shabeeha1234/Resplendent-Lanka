<?php
// contact.php
require_once 'config.php';
include 'header.php';

// Handle form messages
$success = isset($_GET['status']) && $_GET['status'] === 'success';
$error = isset($_GET['status']) && $_GET['status'] === 'error';
?>

<main>
    <section class="hero-banner hero-banner--slider hero-banner--compact" id="contact-hero" data-hero-slider>
        <?php
        $contactSlides = [
            [
                'image' => './assets/imgC/Colombo-min.webp',
                'caption' => 'Colombo HQ · Where your journey begins',
                'active' => true
            ],
            [
                'image' => './assets/imgC/teamist-min.webp',
                'caption' => 'Local Experts · Our team crafting your escape'
            ],
            [
                'image' => './assets/imgC/KandyP-min.webp',
                'caption' => 'Kandy · Cultural heart of the island'
            ],
            [
                'image' => './assets/imgC/BentotaAayur-min.webp',
                'caption' => 'Bentota · Relax and let us handle the details'
            ]
        ];
        ?>
        
        <div class="hero-slider" aria-hidden="true">
            <?php foreach($contactSlides as $slide): ?>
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
                    <p class="hero-overline">Contact</p>
                    <div class="hero-marquee__headline">
                        <span class="hero-marquee__whisper">Concierge</span>
                        <span class="hero-marquee__shout"><span class="hero-marquee__script">On</span></span>
                        <span class="hero-marquee__block">Standby</span>
                    </div>
                    <p class="hero-marquee__sub">Request a holiday with price memory or send a quick inquiry. Your saved package follows every form.</p>
                    <div class="hero-marquee__cta">
                        <button class="btn btn-secondary" type="button" data-scroll-to="#packages-pricing">Choose tier</button>
                        <a class="btn btn-primary" href="tours.php#packages">Review packages</a>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="hero-slider__progress" aria-hidden="true">
            <span class="hero-slider__progress-bar" data-hero-progress></span>
        </div>
        <button class="hero-scroll-hint" type="button" data-scroll-to="#selection">
            <span class="visually-hidden">Scroll Down</span>
             <svg class="hero-scroll-hint__icon" viewBox="0 0 32 48" aria-hidden="true" focusable="false">
                <rect x="1.5" y="1.5" width="29" height="45" rx="14.5" ry="14.5"></rect>
                <circle cx="16" cy="14" r="3"></circle>
                <path d="M16 30v10" stroke-linecap="round"></path>
            </svg>
        </button>
    </section>

    <?php if($success): ?>
    <div class="alert alert-success container" style="margin: 2rem auto; padding: 1rem; background: #d4edda; color: #155724; border-radius: 4px;">
        <p>Thank you for your message! We'll get back to you within 24 hours.</p>
    </div>
    <?php endif; ?>

    <?php if($error): ?>
    <div class="alert alert-error container" style="margin: 2rem auto; padding: 1rem; background: #f8d7da; color: #721c24; border-radius: 4px;">
        <p>There was an error submitting your form. Please try again.</p>
    </div>
    <?php endif; ?>

    <section class="chapter-panels contact-section" id="contact">
        <div class="container">
            <div class="contact-grid">
                <div class="contact-form-shell">
                    <div class="contact-toggle" role="tablist">
                        <button class="is-active" data-contact-tab="holiday" role="tab">Request a holiday</button>
                        <button data-contact-tab="inquiry" role="tab">General inquiry</button>
                    </div>
                    <div class="contact-panels">
                        <div class="contact-panel" data-contact-panel="holiday">
                            <h2>Holiday request</h2>
                            <p>Tell us about your group. We'll email an itinerary with the selections you made.</p>
                            <form id="holiday-form" action="contact-process.php" method="POST">
                                <input type="hidden" name="form_type" value="holiday">
                                
                                <div class="form-field">
                                    <label for="holiday-name">Name *</label>
                                    <input id="holiday-name" name="name" type="text" required>
                                </div>
                                <div class="form-field">
                                    <label for="holiday-email">Email *</label>
                                    <input id="holiday-email" name="email" type="email" required>
                                </div>
                                <div class="form-field">
                                    <label for="holiday-phone">Phone / WhatsApp</label>
                                    <input id="holiday-phone" name="phone" type="tel" placeholder="+94...">
                                </div>
                                <div class="form-field">
                                    <label for="holiday-guests">No. of guests *</label>
                                    <input id="holiday-guests" name="guests" type="number" min="1" value="2" required>
                                </div>
                                <div class="form-field">
                                    <label for="holiday-month">Preferred month</label>
                                    <select id="holiday-month" name="month">
                                        <option value="">Select month</option>
                                        <?php
                                        $months = ['January', 'February', 'March', 'April', 'May', 'June', 
                                                  'July', 'August', 'September', 'October', 'November', 'December'];
                                        foreach($months as $month): ?>
                                        <option value="<?php echo $month; ?>"><?php echo $month; ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="form-field">
                                    <label for="holiday-notes">Wish list &amp; vibe</label>
                                    <textarea id="holiday-notes" name="notes" placeholder="E.g. wildlife-heavy, special anniversary..."></textarea>
                                </div>
                                <button type="submit" class="btn btn-primary">Send request email</button>
                            </form>
                        </div>
                        
                        <div class="contact-panel hidden" data-contact-panel="inquiry">
                            <h2>General inquiries</h2>
                            <p>Ask us about partnerships, press, or special access.</p>
                            <form id="inquiry-form" action="contact-process.php" method="POST">
                                <input type="hidden" name="form_type" value="inquiry">
                                
                                <div class="form-field">
                                    <label for="inq-name">Name *</label>
                                    <input id="inq-name" name="name" type="text" required>
                                </div>
                                <div class="form-field">
                                    <label for="inq-email">Email *</label>
                                    <input id="inq-email" name="email" type="email" required>
                                </div>
                                <div class="form-field">
                                    <label for="inq-topic">Topic</label>
                                    <select id="inq-topic" name="topic">
                                        <option value="Partnerships">Partnerships</option>
                                        <option value="Media / PR">Media / PR</option>
                                        <option value="Operations">Operations</option>
                                        <option value="Other">Other</option>
                                    </select>
                                </div>
                                <div class="form-field">
                                    <label for="inq-message">Message *</label>
                                    <textarea id="inq-message" name="message" rows="5" required></textarea>
                                </div>
                                <button type="submit" class="btn btn-outline">Send inquiry email</button>
                            </form>
                        </div>
                    </div>
                </div>
                
                <aside class="contact-sidebar">
                    <div class="contact-sidebar-card">
                        <h3 class="contact-sidebar__title">Concierge desk</h3>
                        <p class="contact-sidebar__lead">Your dedicated travel curator responds within 24 hours with tailored recommendations.</p>
                        <dl class="contact-points">
                            <div>
                                <dt>Call us</dt>
                                <dd><a href="tel:<?php echo CONTACT_PHONE; ?>"><?php echo CONTACT_PHONE; ?></a></dd>
                            </div>
                            <div>
                                <dt>Email</dt>
                                <dd><a href="mailto:<?php echo CONTACT_EMAIL; ?>"><?php echo CONTACT_EMAIL; ?></a></dd>
                            </div>
                            <div>
                                <dt>WhatsApp</dt>
                                <dd><a href="https://wa.me/94775550100" target="_blank" rel="noopener">+94 77 555 0100</a></dd>
                            </div>
                        </dl>
                        <div class="contact-hours">
                            <h4>Office hours</h4>
                            <p>Monday – Saturday · 9.00am – 7.00pm (GMT+5:30)</p>
                            <p class="contact-hours__note">For urgent concierge assistance outside these hours, leave a note in your form and we'll prioritise it.</p>
                        </div>
                        <div class="contact-sidebar-actions">
                            <a class="btn btn-ghost" href="media.php">View media gallery</a>
                            <a class="btn btn-outline" href="package-builder.php">Continue building</a>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </section>
</main>

<?php include 'footer.php'; ?>
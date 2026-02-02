<?php
// config.php
session_start();

// Site Configuration
define('SITE_NAME', 'Resplendent Lanka');
define('SITE_TAGLINE', 'Sri Lanka Tourism Agency');
define('CONTACT_EMAIL', 'journeys@resplendentlanka.com');
define('CONTACT_PHONE', '+94 11 555 0100');

// Navigation Items
$navItems = [
    'Home' => 'index.php',
    'About' => 'about.php',
    'Packages' => 'tours.php#packages',
    'Media' => 'media.php',
    'Contact us' => 'contact.php'
];

// Current Page Detection
$currentPage = basename($_SERVER['PHP_SELF']);

// Page Titles
$pageTitles = [
    'index.php' => 'Home · Sri Lanka Tourism Agency',
    'about.php' => 'About Resplendent Lanka · Our Vision & Team',
    'tours.php' => 'Packages & Pricing · Resplendent Lanka',
    'media.php' => 'Media Gallery · Resplendent Lanka',
    'contact.php' => 'Contact · Resplendent Lanka',
    'package-builder.php' => 'Package Builder · Resplendent Lanka'
];

// Set Default Meta
$pageTitle = $pageTitles[$currentPage] ?? SITE_NAME . ' · ' . SITE_TAGLINE;
$pageDescription = 'Resplendent Lanka is a Sri Lankan tourism agency crafting immersive itineraries with trusted guides, boutique stays, and cultural storytellers.';

// Dynamic Year
$currentYear = date('Y');
?>
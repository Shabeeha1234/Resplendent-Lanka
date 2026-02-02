<?php
// header.php
require_once 'config.php';
?>
<!DOCTYPE html>
<html lang="en" class="no-js">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?php echo htmlspecialchars($pageDescription); ?>">
    <title><?php echo htmlspecialchars($pageTitle); ?></title>
    
    <!-- CSS Files -->
    <link rel="stylesheet" href="css/main.css">
    <link rel="stylesheet" href="css/layout.css">
    <link rel="stylesheet" href="css/components.css">
    
    <?php if($currentPage === 'index.php'): ?>
    <link rel="preload" as="image" href="./assets/imgC/sigiriya-min.webp" imagesrcset="./assets/imgC/sigiriya-min.webp 1x">
    <?php endif; ?>
</head>
<body>
    <!-- Desktop Header -->
    <header class="echo-header desktop-header">
        <nav class="echo-nav container" aria-label="Primary">
            <a class="echo-logo" href="index.php" aria-label="Resplendent Lanka home">
                <img src="./assets/images/rllogowhite.png" alt="Resplendent Lanka" width="200" height="40" loading="eager" data-priority="high">
            </a>
            <ul class="nav-links" aria-hidden="false">
                <?php foreach($navItems as $label => $url): 
                    $cleanUrl = strtok($url, '#');
                    $isActive = ($currentPage === $cleanUrl) || 
                               ($currentPage === 'index.php' && $url === 'index.php');
                ?>
                <li class="<?php echo $isActive ? 'active' : ''; ?>">
                    <a href="<?php echo $url; ?>"><?php echo $label; ?></a>
                </li>
                <?php endforeach; ?>
            </ul>
        </nav>
    </header>

    <!-- Mobile Header -->
    <header class="mobile-header">
        <div class="container mobile-header__inner">
            <a class="echo-logo" href="index.php" aria-label="Resplendent Lanka home">
                <img src="./assets/images/rllogowhite.png" alt="Resplendent Lanka" width="160" height="32">
            </a>
            <button class="nav-toggle" type="button" data-nav-toggle aria-controls="primaryNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="nav-toggle__bar"></span>
                <span class="nav-toggle__bar"></span>
                <span class="nav-toggle__bar"></span>
            </button>
        </div>
    </header>

    <!-- Mobile Navigation Drawer -->
    <div class="nav-drawer-overlay" data-nav-overlay aria-hidden="true"></div>
    <nav class="mobile-sidebar" id="primaryNav" aria-hidden="true">
        <ul class="mobile-nav-links">
            <?php foreach($navItems as $label => $url): 
                $cleanUrl = strtok($url, '#');
                $isActive = ($currentPage === $cleanUrl);
            ?>
            <li>
                <a href="<?php echo $url; ?>" <?php echo $isActive ? 'class="active"' : ''; ?>>
                    <?php echo $label; ?>
                </a>
            </li>
            <?php endforeach; ?>
        </ul>
    </nav>
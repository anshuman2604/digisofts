<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <?php
        require_once __DIR__ . '/config.php';
    ?>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Digisoft - TallyPrime Solutions</title>
    <meta name="description" content="Authorized TallyPrime Partner providing ERP solutions, secure Tally on Cloud hosting, and comprehensive business automation services.">
    <link rel="canonical" href="https://digisofts.com<?php echo $_SERVER['REQUEST_URI']; ?>">
    
    <!-- Preload LCP Hero Image dynamically based on page -->
    <?php if (basename($_SERVER['PHP_SELF']) == 'index.php'): ?>
        <link rel="preload" as="image" href="/assets/img/main-image.webp" imagesrcset="/assets/img/main-image-sm.webp 480w, /assets/img/main-image.webp 964w" imagesizes="(max-width: 768px) 100vw, 480px">
    <?php elseif (basename($_SERVER['PHP_SELF']) == 'tallyprime-server-in-gurugram.php'): ?>
        <link rel="preload" as="image" href="/assets/img/tallyprime-server-hero.webp" type="image/webp">
    <?php endif; ?>
    
    <meta property="og:site_name" content="Digisoft Services">
    <meta property="og:title" content="Digisoft - Authorized TallyPrime Partner">
    <meta property="og:description" content="Expert TallyPrime solutions and secure cloud hosting for businesses.">
    <meta property="og:image" content="https://digisofts.com/assets/img/digi-logo-og.png">
    <meta property="og:image:secure_url" content="https://digisofts.com/assets/img/digi-logo-og.png">
    <meta property="og:image:type" content="image/png">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="627">
    <meta property="og:url" content="https://digisofts.com<?php echo $_SERVER['REQUEST_URI']; ?>">
    <meta property="og:type" content="website">
 
    
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "LocalBusiness",
      "name": "Digisoft Services",
      "image": "https://digisofts.com/assets/img/digi-logo-208x52.webp",
      "@id": "",
      "url": "https://digisofts.com",
      "telephone": "+91-9650531116",
      "address": {
        "@type": "PostalAddress",
        "streetAddress": "C-712, KLJ, Noida One, Sector 62",
        "addressLocality": "Noida",
        "postalCode": "201309",
        "addressCountry": "IN"
      },
      "geo": {
        "@type": "GeoCoordinates",
        "latitude": 28.613147,
        "longitude": 77.361955
      },
      "openingHoursSpecification": {
        "@type": "OpeningHoursSpecification",
        "dayOfWeek": [
          "Monday",
          "Tuesday",
          "Wednesday",
          "Thursday",
          "Friday",
          "Saturday"
        ],
        "opens": "09:30",
        "closes": "18:30"
      }
    }
    </script>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://cdn.jsdelivr.net">
    <link rel="dns-prefetch" href="https://cdn.jsdelivr.net">
    
    <!-- Non-blocking Google Fonts loading -->
    <link rel="preload" as="style" href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" media="print" onload="this.media='all'">
    <noscript><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap"></noscript>

    <?php 
        $css_file = __DIR__ . '/../assets/css/main.css';
        $css_ver = file_exists($css_file) ? filemtime($css_file) : time();
    ?>
    <link rel="stylesheet" href="/assets/css/main.css?v=<?php echo $css_ver; ?>">

    <!-- Critical Above-the-Fold Inline Styles (FCP Optimization) -->
    <style>
        body { font-family: 'Inter', sans-serif; }
        [x-cloak] { display: none !important; }
        [data-animate] { opacity: 0; }
    </style>

    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <!-- Deferred JS scripts (Non-blocking execution) -->
    <script defer src="https://cdn.jsdelivr.net/npm/@alpinejs/intersect@3.x.x/dist/cdn.min.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/@alpinejs/collapse@3.x.x/dist/cdn.min.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="icon" type="image/x-icon" href="/assets/img/favicon.ico">
</head>
<body class="bg-white text-gray-900 flex flex-col min-h-screen">


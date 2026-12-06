<?php
$pageTitle = 'Smart Tourist Navigator | Discover Cebu';
$pageDescription = 'Discover Cebu attractions, local food, transport tips and travel routes.';

require_once __DIR__ . '/includes/auth.php';
$savedDestinationSlugs = [];
$destinationIdsByPath = [];
try {
    require_once __DIR__ . '/includes/db.php';
    $destinationRows = $pdo->query('SELECT destination_id, detail_url FROM destinations')->fetchAll(PDO::FETCH_ASSOC);
    foreach ($destinationRows as $row) {
        $destinationIdsByPath[basename((string)$row['detail_url'])] = (int)$row['destination_id'];
    }
    if (current_user()) {
        $savedQuery = $pdo->prepare('SELECT destination_id FROM saved_destinations WHERE user_id = ?');
        $savedQuery->execute([current_user()['user_id']]);
        $savedDestinationIds = array_map('intval', $savedQuery->fetchAll(PDO::FETCH_COLUMN));
    } else {
        $savedDestinationIds = [];
    }
} catch (Throwable $e) {
    $savedDestinationIds = [];
    error_log('Homepage saved destinations unavailable: ' . $e->getMessage());
}

$destinations = [
    [
        'name' => 'Kawasan Falls',
        'category' => 'nature',
        'search' => 'kawasan falls badian waterfall nature adventure',
        'folder' => 'south-cebu',
        'file' => 'kawasan-falls.php',
        'image' => 'amazing-falls.jpg',
        'tag' => 'NATURE',
        'location' => 'Badian, Cebu',
        'time' => '🚗 2.5 - 3 hrs',
        'kicker' => 'WATERFALLS & ADVENTURE',
        'description' => 'Discover turquoise water cascades and tropical scenery in southern Cebu.',
        'lat' => '9.8241',
        'lng' => '123.3745',
        'mapTitle' => 'Kawasan Falls, Badian',
        'mapDesc' => 'Waterfalls and outdoor adventure in Badian, southern Cebu.'
    ],
    [
        'name' => 'Bantayan Island',
        'category' => 'beach',
        'search' => 'bantayan island beach white sand sea',
        'folder' => 'north-cebu',
        'file' => 'bantayan-island.php',
        'image' => 'bantayan.jpg',
        'tag' => 'BEACH',
        'location' => 'Bantayan Island',
        'time' => '⛴️ 3 - 4 hrs',
        'kicker' => 'ISLAND ESCAPE',
        'description' => 'Enjoy white-sand shores, clear waters, and a relaxed island atmosphere.',
        'lat' => '11.2056',
        'lng' => '123.7331',
        'mapTitle' => 'Bantayan Island',
        'mapDesc' => 'Island destination in northern Cebu known for its beaches.'
    ],
    [
        'name' => 'Temple of Leah',
        'category' => 'culture',
        'search' => 'temple of leah cebu city architecture culture landmark',
        'folder' => 'cebu-city',
        'file' => 'temple-leah.php',
        'image' => 'temple.jpg',
        'tag' => 'CULTURE',
        'location' => 'Cebu City',
        'time' => '🚗 30 - 45 min',
        'kicker' => 'ARCHITECTURE & VIEWS',
        'description' => 'A grand Roman-inspired landmark with panoramic views over Cebu City.',
        'lat' => '10.3541',
        'lng' => '123.8647',
        'mapTitle' => 'Temple of Leah',
        'mapDesc' => 'A Roman-inspired architectural landmark overlooking Cebu City.'
    ],
    [
        'name' => 'Oslob',
        'category' => 'nature',
        'search' => 'oslob whale shark marine ocean southern cebu',
        'folder' => 'south-cebu',
        'file' => 'oslob.php',
        'image' => 'oslob.jpg',
        'tag' => 'MARINE LIFE',
        'location' => 'Oslob, Cebu',
        'time' => '🚗 3.5 - 4 hrs',
        'kicker' => 'COASTAL EXPERIENCE',
        'description' => 'Explore coastal scenery and learn about marine life and responsible tourism.',
        'lat' => '9.5255',
        'lng' => '123.3761',
        'mapTitle' => 'Oslob, Cebu',
        'mapDesc' => 'Coastal destination in southern Cebu. Check local guidance before visiting.'
    ],
    [
        'name' => 'Moalboal Sardine Run',
        'category' => 'nature',
        'search' => 'moalboal sardine run snorkeling diving marine sanctuary',
        'folder' => 'south-cebu',
        'file' => 'moalboal.php',
        'image' => 'moalboal.jpg',
        'tag' => 'OCEAN',
        'location' => 'Moalboal, Cebu',
        'time' => '🚗 2.5 - 3 hrs',
        'kicker' => 'SNORKEL & DIVE',
        'description' => 'Discover the famous sardine shoals and rich marine life off Moalboal’s coast.',
        'lat' => '9.9576',
        'lng' => '123.3855',
        'mapTitle' => 'Moalboal Sardine Run',
        'mapDesc' => 'Marine attraction near Panagsama Beach in Moalboal.'
    ],
    [
        'name' => 'Magellan’s Cross',
        'category' => 'culture',
        'search' => 'magellans cross cebu city history heritage landmark',
        'folder' => 'cebu-city',
        'file' => 'magellan-cross.php',
        'image' => 'magellan.jpg',
        'tag' => 'HERITAGE',
        'location' => 'Cebu City',
        'time' => '🚗 15 - 30 min',
        'kicker' => 'HISTORY & CULTURE',
        'description' => 'Visit one of Cebu City’s best-known historic landmarks near the Basilica.',
        'lat' => '10.2936',
        'lng' => '123.8995',
        'mapTitle' => 'Magellan’s Cross',
        'mapDesc' => 'Historic landmark beside the Basilica Minore del Santo Niño in Cebu City.'
    ],
    [
        'name' => 'Basilica del Santo Niño',
        'category' => 'culture',
        'search' => 'basilica del santo nino cebu city church history heritage',
        'folder' => 'cebu-city',
        'file' => 'basilica.php',
        'image' => 'basilica.jpg',
        'tag' => 'HERITAGE',
        'location' => 'Cebu City',
        'time' => '🚗 15 - 30 min',
        'kicker' => 'OLDEST CHURCH',
        'description' => 'The oldest Roman Catholic church in the Philippines, home to the revered Santo Niño statue.',
        'lat' => '10.2946',
        'lng' => '123.9024',
        'mapTitle' => 'Basilica del Santo Niño',
        'mapDesc' => 'The oldest Roman Catholic church in the Philippines.'
    ],
    [
        'name' => 'Fort San Pedro',
        'category' => 'culture',
        'search' => 'fort san pedro cebu city history spanish colonial',
        'folder' => 'cebu-city',
        'file' => 'san-pedro.php',
        'image' => 'fort.jpg',
        'tag' => 'HERITAGE',
        'location' => 'Cebu City',
        'time' => '🚗 15 - 30 min',
        'kicker' => 'SPANISH FORT',
        'description' => 'A historic Spanish military fort built shortly after Magellan’s arrival, now a peaceful garden.',
        'lat' => '10.2928',
        'lng' => '123.9058',
        'mapTitle' => 'Fort San Pedro',
        'mapDesc' => 'The oldest triangular bastion fort in the Philippines.'
    ],
    [
        'name' => 'Sumilon Island',
        'category' => 'beach',
        'search' => 'sumilon island oslob sandbar beach marine sanctuary',
        'folder' => 'south-cebu',
        'file' => 'sumilon-island.php',
        'image' => 'sumilon.jpg',
        'tag' => 'BEACH',
        'location' => 'Oslob, Cebu',
        'time' => '🚗 3.5 - 4 hrs',
        'kicker' => 'SANDBAR PARADISE',
        'description' => 'Known for its shifting white sandbar and crystal-clear marine sanctuary.',
        'lat' => '9.4667',
        'lng' => '123.4167',
        'mapTitle' => 'Sumilon Island',
        'mapDesc' => 'A sandbar island in Oslob known for its shifting white sandbar.'
    ],
    [
        'name' => 'Malapascua Island',
        'category' => 'beach',
        'search' => 'malapascua island thresher shark diving beach',
        'folder' => 'north-cebu',
        'file' => 'malapascua-island.php',
        'image' => 'malapascua.jpg',
        'tag' => 'BEACH',
        'location' => 'Daanbantayan',
        'time' => '🚗 4 - 5 hrs',
        'kicker' => 'DIVE PARADISE',
        'description' => 'A quiet island famous for daily thresher shark dives and beautiful white-sand beaches.',
        'lat' => '11.3333',
        'lng' => '124.1167',
        'mapTitle' => 'Malapascua Island',
        'mapDesc' => 'Island in northern Cebu known for thresher shark diving.'
    ],
    [
        'name' => 'Osmeña Peak',
        'category' => 'nature',
        'search' => 'osmena peak mountain hiking sunrise view',
        'folder' => 'south-cebu',
        'file' => 'osmena-peak.php',
        'image' => 'osmena.jpg',
        'tag' => 'NATURE',
        'location' => 'Dalaguete, Cebu',
        'time' => '🚗 2.5 - 3 hrs',
        'kicker' => 'MOUNTAIN PEAK',
        'description' => 'Cebu’s highest point, offering dramatic views of rolling hills and the sea at sunrise.',
        'lat' => '9.8500',
        'lng' => '123.5167',
        'mapTitle' => 'Osmeña Peak',
        'mapDesc' => 'The highest point in Cebu, known for sunrise views.'
    ],
    [
        'name' => 'Simala Shrine',
        'category' => 'culture',
        'search' => 'simala shrine church pilgrimage architecture',
        'folder' => 'south-cebu',
        'file' => 'simala-shrine.php',
        'image' => 'simala.jpg',
        'tag' => 'CULTURE',
        'location' => 'Sibonga, Cebu',
        'time' => '🚗 2 - 2.5 hrs',
        'kicker' => 'PILGRIMAGE SITE',
        'description' => 'A grand, castle-like church that serves as a major pilgrimage site in southern Cebu.',
        'lat' => '9.9833',
        'lng' => '123.6000',
        'mapTitle' => 'Simala Shrine',
        'mapDesc' => 'A castle-like pilgrimage church in Sibonga, Cebu.'
    ],
    [
        'name' => 'Tumalog Falls',
        'category' => 'nature',
        'search' => 'tumalog falls oslob waterfall nature',
        'folder' => 'south-cebu',
        'file' => 'tumalog-falls.php',
        'image' => 'tumalog.jpg',
        'tag' => 'NATURE',
        'location' => 'Oslob, Cebu',
        'time' => '🚗 3.5 - 4 hrs',
        'kicker' => 'CURTAIN WATERFALL',
        'description' => 'A stunning, curtain-style waterfall near Oslob with a shallow, refreshing pool.',
        'lat' => '9.5000',
        'lng' => '123.4000',
        'mapTitle' => 'Tumalog Falls',
        'mapDesc' => 'A beautiful curtain waterfall near Oslob.'
    ],
    [
        'name' => 'Casa Gorordo',
        'category' => 'culture',
        'search' => 'casa gorordo museum cebu city history ancestral house',
        'folder' => 'cebu-city',
        'file' => 'casa-gorordo.php',
        'image' => 'gorordo.jpg',
        'tag' => 'MUSEUM',
        'location' => 'Cebu City',
        'time' => '🚗 15 - 30 min',
        'kicker' => 'ANCESTRAL HOUSE',
        'description' => 'A preserved 19th-century ancestral house that offers a glimpse into Cebuano life.',
        'lat' => '10.2950',
        'lng' => '123.9020',
        'mapTitle' => 'Casa Gorordo Museum',
        'mapDesc' => 'A historic ancestral house museum in Cebu City.'
    ],
    [
        'name' => 'Nalusuan Island',
        'category' => 'beach',
        'search' => 'nalusuan island mactan snorkeling marine sanctuary',
        'folder' => 'mactan-islands',
        'file' => 'nalusuan-island.php',
        'image' => 'nalusuan.jpg',
        'tag' => 'BEACH',
        'location' => 'Mactan, Cebu',
        'time' => '🚤 20 - 30 min',
        'kicker' => 'SNORKELING SPOT',
        'description' => 'A tiny man-made island with a well-protected marine sanctuary, perfect for snorkeling.',
        'lat' => '10.2500',
        'lng' => '124.0000',
        'mapTitle' => 'Nalusuan Island',
        'mapDesc' => 'A small island resort and marine sanctuary near Mactan.'
    ]
];

$foodItems = [
    [
        'name' => 'Cebu Lechon',
        'file' => 'cebu-lechon.php',
        'image' => 'letchon.webp',
        'kicker' => 'MUST-TRY DISH',
        'description' => 'Roasted pork known for its crisp skin and flavorful meat.',
        'title' => 'Cebu Lechon Spots',
        'lat' => '10.3157',
        'lng' => '123.8854'
    ],
    [
        'name' => 'Dried Mangoes',
        'file' => 'dried-mangoes.php',
        'image' => 'mango.webp',
        'kicker' => 'POPULAR PASALUBONG',
        'description' => 'A sweet Cebu favorite to bring home or share with friends.',
        'title' => 'Dried Mango Pasalubong',
        'lat' => '10.3157',
        'lng' => '123.8854'
    ],
    [
        'name' => 'Sugbo Mercado',
        'file' => 'sugbo-mercado.php',
        'image' => 'mercado.jpg',
        'kicker' => 'FOOD & NIGHTLIFE',
        'description' => 'A popular food-market concept with local bites and street food.',
        'title' => 'Sugbo Mercado',
        'lat' => '10.3317',
        'lng' => '123.9063'
    ],
    [
        'name' => 'Puso',
        'file' => 'puso.php',
        'image' => 'puso.jpg',
        'kicker' => 'TRADITIONAL STAPLE',
        'description' => 'Hanging rice cooked in woven coconut leaves, often paired with lechon or BBQ.',
        'title' => 'Puso (Hanging Rice)',
        'lat' => '10.3157',
        'lng' => '123.8854'
    ],
    [
        'name' => 'Ngohiong',
        'file' => 'ngohiong.php',
        'image' => 'ngohiong.jpg',
        'kicker' => 'STREET FOOD',
        'description' => 'A crispy Cebuano spring roll stuffed with vegetables and meat, served with a special sauce.',
        'title' => 'Ngohiong Spots',
        'lat' => '10.2980',
        'lng' => '123.8950'
    ],
    [
        'name' => 'Bibingka & Sikwate',
        'file' => 'bibingka-sikwate.php',
        'image' => 'bibingka.jpg',
        'kicker' => 'LOCAL BREAKFAST',
        'description' => 'A warm rice cake paired with thick, local hot chocolate—perfect for mornings.',
        'title' => 'Bibingka & Sikwate',
        'lat' => '10.3157',
        'lng' => '123.8854'
    ]
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta name="csrf-token" content="<?= htmlspecialchars($_SESSION['csrf_token'] ?? "", ENT_QUOTES, "UTF-8") ?>">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="<?php echo htmlspecialchars($pageDescription); ?>">
    <title><?php echo htmlspecialchars($pageTitle); ?></title>

    <!-- GOOGLE FONTS -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Lora:wght@600;700&family=Playfair+Display:ital,wght@0,600;0,700;1,600&display=swap" rel="stylesheet">

    <!-- MAIN STYLESHEET -->
    <link rel="stylesheet" href="/Cebu/assets/css/style.css">
    <link rel="stylesheet" href="/Cebu/assets/css/account.css">

    <!-- LEAFLET CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
          integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="">

    <!-- LEAFLET JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
            integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin="" defer></script>

    <!-- MAIN JAVASCRIPT -->
    <script src="/Cebu/assets/js/script.js?v=6" defer></script>
</head>

<body>

<!-- HEADER -->
<header class="site-header" id="home">
    <a class="brand" href="/Cebu/index.php">
        <span class="brand-mark">✦</span>
        <span>Smart Tourist <strong>Navigator</strong></span>
    </a>

    <button class="menu-toggle" id="menuToggle" aria-label="Toggle navigation" aria-expanded="false">☰</button>

    <nav class="nav-links" id="navLinks">
        <a href="/Cebu/index.php">Home</a>
        <a href="/Cebu/index.php#explore">Destinations</a>
        <a href="/Cebu/index.php#map-section">Map & Routes</a>
        <a href="/Cebu/index.php#food">Local Food</a>
        <a href="/Cebu/index.php#transport">Transport</a>
    </nav>

    <?php require __DIR__ . '/includes/account-menu.php'; ?>
</header>

<main>

    <!-- HERO SECTION -->
    <section class="hero" style="background-image: url('/Cebu/assets/images/destination/kawasan.jpg'); background-size: cover; background-position: center;">
        <div class="hero-overlay"></div>

        <div class="hero-content">
            <span class="eyebrow hero-eyebrow">YOUR LOCAL GUIDE TO CEBU</span>
            <h1>Discover the<br><em>beauty of Cebu.</em></h1>

            <p>
                Find breathtaking destinations, local flavors,
                and helpful travel routes for your next island adventure.
            </p>

            <div class="hero-actions">
                <a href="#explore" class="button button-gold">Explore Destinations →</a>
                <a href="#map-section" class="button button-glass">◎ View Interactive Map</a>
            </div>

            <div class="hero-footnote">
                <span>✦</span> Explore local. Travel smarter.
            </div>
        </div>

        <div class="hero-caption">
            <span>01 / EXPLORE THE ISLAND</span>
            <span>Cebu, Philippines</span>
        </div>

        <div class="hero-wave" aria-hidden="true">
            <svg class="wave-svg wave-back" viewBox="0 0 2880 120" preserveAspectRatio="none">
                <path d="M0 50 C240 0 480 100 720 50 S1200 0 1440 50 S1920 100 2160 50 S2640 0 2880 50 V120 H0 Z"></path>
            </svg>

            <svg class="wave-svg wave-front" viewBox="0 0 2880 120" preserveAspectRatio="none">
                <path d="M0 65 C240 110 480 20 720 65 S1200 110 1440 65 S1920 20 2160 65 S2640 110 2880 65 V120 H0 Z"></path>
            </svg>
        </div>
    </section>

    <!-- INTRODUCTION STRIP -->
    <section class="intro-strip">
        <div>
            <span class="strip-number">01</span>
            <p>
                <strong>Find places</strong>
                <small>Discover popular spots and hidden gems.</small>
            </p>
        </div>

        <div>
            <span class="strip-number">02</span>
            <p>
                <strong>Navigate easier</strong>
                <small>View locations and open map directions.</small>
            </p>
        </div>

        <div>
            <span class="strip-number">03</span>
            <p>
                <strong>Save favorites</strong>
                <small>Keep the Cebu places you want to visit.</small>
            </p>
        </div>
    </section>

    <!-- DESTINATIONS -->
    <section class="section" id="explore">
        <div class="section-heading">
            <div>
                <span class="eyebrow">FIND YOUR NEXT ADVENTURE</span>
                <h2>Popular <em>attractions</em></h2>
                <p>From turquoise waterfalls and island beaches to Cebu's rich cultural heritage.</p>
            </div>

            <a class="text-link" href="#map-section">Explore the map ↗</a>
        </div>

        <!-- SEARCH AND FILTERS -->
        <div class="search-row">
            <label class="search-field">
                <span>⌕</span>
                <input id="destinationSearch" type="search"
                       placeholder="Search destinations, places, or activities..."
                       aria-label="Search destinations">
            </label>

            <div class="filter-buttons">
                <button class="filter-button active" data-filter="all">All places</button>
                <button class="filter-button" data-filter="nature">Nature</button>
                <button class="filter-button" data-filter="beach">Beaches</button>
                <button class="filter-button" data-filter="culture">Culture</button>
            </div>
        </div>

        <!-- DESTINATION CARDS -->
        <div class="destination-grid" id="destinationGrid">

            <?php foreach ($destinations as $destination): ?>
                <?php
                    $destinationUrl = '/Cebu/pages/destinations/'
                        . $destination['folder'] . '/'
                        . $destination['file'];
                    $destinationId = $destinationIdsByPath[$destination['file']] ?? 0;
                    $isSaved = $destinationId > 0 && in_array($destinationId, $savedDestinationIds, true);
                ?>

                <article class="destination-card"
                         data-category="<?php echo htmlspecialchars($destination['category']); ?>"
                         data-search="<?php echo htmlspecialchars($destination['search']); ?>">

                    <a href="<?php echo htmlspecialchars($destinationUrl); ?>"
                       class="card-link"
                       aria-label="Read more about <?php echo htmlspecialchars($destination['name']); ?>">

                        <div class="card-image"
                             style="background-image: url('/Cebu/assets/images/destination/<?php echo htmlspecialchars($destination['image']); ?>');">

                            <span class="card-tag">
                                <?php echo htmlspecialchars($destination['tag']); ?>
                            </span>

                            <span class="image-location">
                                <?php echo htmlspecialchars($destination['location']); ?>
                            </span>

                            <span class="travel-time">
                                <?php echo htmlspecialchars($destination['time']); ?>
                            </span>
                            <?php if ($destinationId > 0): ?>
                                <button class="destination-save-btn<?= $isSaved ? ' is-saved' : '' ?>"
                                        type="button" data-destination-id="<?= $destinationId ?>"
                                        data-saved="<?= $isSaved ? '1' : '0' ?>"
                                        aria-label="<?= $isSaved ? 'Remove from' : 'Save to' ?> your saves"
                                        aria-pressed="<?= $isSaved ? 'true' : 'false' ?>"
                                        title="<?= $isSaved ? 'Remove from your saves' : 'Save destination' ?>">
                                    <span aria-hidden="true"><?= $isSaved ? '♥' : '♡' ?></span>
                                </button>
                            <?php endif; ?>
                        </div>
                    </a>

                    <div class="card-content">
                        <span class="card-kicker">
                            <?php echo htmlspecialchars($destination['kicker']); ?>
                        </span>

                        <h3>
                            <a href="<?php echo htmlspecialchars($destinationUrl); ?>">
                                <?php echo htmlspecialchars($destination['name']); ?>
                            </a>
                        </h3>

                        <p><?php echo htmlspecialchars($destination['description']); ?></p>

                        <div class="destination-card-actions">
                            <button
                                class="map-trigger"
                                type="button"
                                data-lat="<?php echo htmlspecialchars($destination['lat']); ?>"
                                data-lng="<?php echo htmlspecialchars($destination['lng']); ?>"
                                data-title="<?php echo htmlspecialchars($destination['mapTitle']); ?>"
                                data-desc="<?php echo htmlspecialchars($destination['mapDesc']); ?>">
                                View map & directions ↗
                            </button>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>

        </div>

        <div class="browse-destinations-wrap">
            <a class="button button-dark browse-destinations" href="/Cebu/pages/destination.php">
                Browse All Destinations <span aria-hidden="true">↗</span>
            </a>
        </div>

        <p class="small-note arrival-disclaimer">
            Travel times are estimated from Cebu City or Mactan Airport, depending on traffic and weather conditions.
        </p>

        <p id="noResults" class="no-results" hidden>
            No destinations found. Try another search or category.
        </p>
    </section>

    <!-- INTERACTIVE MAP AND GPS TRACKER -->
    <section class="section map-section" id="map-section">

        <div class="section-heading">
            <div>
                <span class="eyebrow">FIND YOUR WAY</span>
                <h2>Interactive <em>location navigator</em></h2>
                <p>Select a destination to center the map or use GPS to view your current location.</p>
            </div>
        </div>

        <div class="map-panel">

            <aside class="map-info">
                <span class="pill">SELECTED LOCATION</span>

                <h3 id="mapLocationTitle">Cebu Island Overview</h3>

                <p id="mapLocationDesc">
                    Choose "View map & directions" on any destination card to see its location here.
                </p>

                <div class="map-coordinates">
                    ◎ Map location selected
                </div>

                <a id="externalDirections"
                   class="button button-dark"
                   href="https://www.google.com/maps/search/?api=1&query=Cebu+Philippines"
                   target="_blank"
                   rel="noopener">
                    Open in Google Maps ↗
                </a>

                <!-- GPS CONTROLS -->
                <div class="gps-controls">

                    <button type="button" id="startGps" class="button button-dark">
                        📍 Use My Location
                    </button>

                    <button type="button" id="centerGps" class="button button-dark" disabled>
                        ◎ Center on Me
                    </button>

                    <button type="button" id="stopGps" class="button button-dark" disabled>
                        Stop Tracking
                    </button>

                    <p id="gpsStatus" class="gps-status" role="status" aria-live="polite">
                        GPS tracking is currently off.
                    </p>

                    <p id="gpsAccuracy" class="gps-accuracy"></p>

                </div>
            </aside>

            <div class="map-frame">
                <div id="cebuMap"
                     role="application"
                     aria-label="Interactive map of Cebu and selected attractions">
                </div>
            </div>

        </div>

        <p class="small-note">
            Map data is provided by OpenStreetMap. An internet connection is required.
            GPS requires location permission from your browser.
        </p>
    </section>

    <!-- LOCAL FOOD -->
    <section class="section food-section" id="food">

        <div class="section-heading">
            <div>
                <span class="eyebrow">A TASTE OF CEBU</span>
                <h2>Local food & <em>delicacies</em></h2>
                <p>Make room for local flavors and memorable food stops on your trip.</p>
            </div>
        </div>

        <div class="food-grid">

            <?php foreach ($foodItems as $food): ?>
                <article class="food-card">

                    <a href="/Cebu/pages/localfood/<?php echo htmlspecialchars($food['file']); ?>"
                       class="card-link"
                       aria-label="Read more about <?php echo htmlspecialchars($food['name']); ?>">

                        <div class="food-image"
                             style="background-image: url('/Cebu/assets/images/destination/<?php echo htmlspecialchars($food['image']); ?>');">
                        </div>
                    </a>

                    <div class="food-content">

                        <span class="card-kicker">
                            <?php echo htmlspecialchars($food['kicker']); ?>
                        </span>

                        <h3>
                            <a href="/Cebu/pages/localfood/<?php echo htmlspecialchars($food['file']); ?>">
                                <?php echo htmlspecialchars($food['name']); ?>
                            </a>
                        </h3>

                        <p><?php echo htmlspecialchars($food['description']); ?></p>

                        <button
                            class="map-trigger"
                            type="button"
                            data-lat="<?php echo htmlspecialchars($food['lat']); ?>"
                            data-lng="<?php echo htmlspecialchars($food['lng']); ?>"
                            data-title="<?php echo htmlspecialchars($food['title']); ?>"
                            data-desc="<?php echo htmlspecialchars($food['description']); ?>">
                            View food spots ↗
                        </button>

                    </div>
                </article>
            <?php endforeach; ?>

        </div>

        <div class="browse-destinations-wrap" style="margin-top: 40px; text-align: center;">
            <a class="button button-dark browse-destinations"
               href="/Cebu/pages/food.php"
               style="display: inline-flex; width: auto; padding: 14px 30px;">
                Explore Food Guide <span aria-hidden="true">↗</span>
            </a>
        </div>

    </section>

    <!-- TRANSPORT -->
    <section class="section transport-section" id="transport">

        <div class="section-heading">
            <div>
                <span class="eyebrow">GETTING AROUND</span>
                <h2>Explore Cebu <em>with ease</em></h2>
                <p>Consider your destination, distance, and local travel conditions.</p>
            </div>
        </div>

        <div class="transport-grid">

            <a href="/Cebu/pages/transport.php#jeepneys"
               class="transport-card"
               aria-label="Read more about Jeepneys and Buses">

                <span class="transport-icon">▤</span>
                <h3>Jeepneys & Buses</h3>
                <p>Common options for city travel and many provincial routes. Check current routes and fares locally.</p>
            </a>

            <a href="/Cebu/pages/transport.php#taxis"
               class="transport-card"
               aria-label="Read more about Taxis and Ride-Hailing">

                <span class="transport-icon">↗</span>
                <h3>Taxis & Ride-Hailing</h3>
                <p>Convenient for point-to-point travel, especially around urban areas.</p>
            </a>

            <a href="/Cebu/pages/transport.php#buses"
               class="transport-card"
               aria-label="Read more about Ferries and Fastcrafts">

                <span class="transport-icon">≈</span>
                <h3>Ferries & Fastcrafts</h3>
                <p>Useful for connecting Cebu with nearby islands. Confirm schedules with operators.</p>
            </a>

            <a href="/Cebu/pages/transport.php#provincial"
               class="transport-card"
               aria-label="Read more about Local Motorcycles">

                <span class="transport-icon">⌁</span>
                <h3>Local Motorcycles</h3>
                <p>Available in some areas for short local trips. Agree on fare and prioritize safety.</p>
            </a>

        </div>

        <div class="browse-destinations-wrap" style="margin-top: 40px; text-align: center;">
            <a class="button button-dark browse-destinations"
               href="/Cebu/pages/transport.php"
               style="display: inline-flex; width: auto; padding: 14px 30px;">
                Read Full Transport Guide <span aria-hidden="true">↗</span>
            </a>
        </div>

    </section>



</main>


<!-- FOOTER -->
<footer class="site-footer" id="about">

    <div class="footer-main">

        <div class="footer-brand">
            <a class="brand" href="/Cebu/index.php">
                <span class="brand-mark">✦</span>
                <span>Smart Tourist <strong>Navigator</strong></span>
            </a>

            <p>Your local guide to attractions, food, and travel information across Cebu.</p>
        </div>

        <div>
            <h4>Explore</h4>
            <a href="/Cebu/index.php#explore">Destinations</a>
            <a href="/Cebu/index.php#map-section">Map & Routes</a>
            <a href="/Cebu/index.php#food">Local Food</a>
        </div>

        <div>
            <h4>Plan</h4>
            <a href="/Cebu/pages/transport.php">Transport Tips</a>
            <a href="/Cebu/pages/account/saves.php">Your Saves</a>
            <a href="/Cebu/index.php#about">About the Project</a>
        </div>

    </div>

    <div class="footer-bottom">
        <span>© <span id="currentYear"></span> Smart Tourist Navigator — Cebu</span>
        <span>Made for curious travelers.</span>
    </div>

</footer>


<script>
(() => {
  const buttons = document.querySelectorAll('.destination-save-button');
  buttons.forEach(button => button.addEventListener('click', async () => {
    const slug = button.dataset.destinationSlug;
    const name = button.dataset.destinationName;
    if (!slug) return;
    button.disabled = true;
    try {
      const response = await fetch('/Cebu/pages/save-destination.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/json', 'Accept': 'application/json'},
        body: JSON.stringify({slug, csrf_token: <?php echo json_encode($_SESSION['csrf_token']); ?>})
      });
      const data = await response.json();
      if (data.login_required) {
        window.location.href = '/Cebu/index.php?signin=1';
        return;
      }
      if (!response.ok || !data.success) throw new Error(data.error || 'Unable to update saved destination.');
      button.classList.toggle('is-saved', data.saved);
      button.setAttribute('aria-pressed', data.saved ? 'true' : 'false');
      button.setAttribute('aria-label', (data.saved ? 'Unsave ' : 'Save ') + name);
      if (typeof showToast === 'function') showToast(data.saved ? 'Destination saved!' : 'Destination removed from saves.');
      else { const toast = document.getElementById('toast'); if (toast) toast.textContent = data.saved ? 'Destination saved!' : 'Destination removed from saves.'; }
    } catch (error) {
      alert(error.message || 'Could not save destination. Please try again.');
    } finally { button.disabled = false; }
  }));
})();
</script>

<!-- TOAST NOTIFICATION -->
<div id="toast" class="toast" role="status" aria-live="polite"></div>

<!-- CURRENT YEAR -->
<script>
    const currentYearElement = document.getElementById('currentYear');

    if (currentYearElement) {
        currentYearElement.textContent = new Date().getFullYear();
    }
</script>

<!-- AI CHATBOT -->
<?php require_once __DIR__ . '/ai/chatbot.php'; ?>

    <script src="/Cebu/assets/js/destination-saves.js?v=2" defer></script>
</body>
</html>
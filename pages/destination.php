<?php
// pages/destination.php
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Discover Cebu attractions, local food, transport tips and travel routes.">
    <title>Destinations & Routes | Smart Tourist Navigator</title>

    <link rel="stylesheet" href="../assets/css/style.css">
    <!-- Incremented version to force browser to load the new CSS -->
    <link rel="stylesheet" href="../assets/css/destination.css?v=3">

    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="../assets/js/destination.js?v=6" defer></script>
</head>

<body>

    <!-- HEADER -->
    <header class="site-header" id="home">
        <a class="brand" href="../index.php">
            <span class="brand-mark">✦</span>
            <span>Smart Tourist <strong>Navigator</strong></span>
        </a>

        <button class="menu-toggle" id="menuToggle" aria-label="Toggle navigation" aria-expanded="false">
            ☰
        </button>

        <nav class="nav-links" id="navLinks">
            <a href="../index.php">Home</a>
            <a href="destination.php" class="active">Destinations</a>
            <a href="../index.php#map-section">Map & Routes</a>
            <a href="../index.php#food">Local Food</a>
            <a href="../index.php#transport">Transport</a>
            <a href="../index.php#plan">Plan Trip</a>
        </nav>

        <a href="../index.php#explore" class="header-cta">Back to Home ↗</a>
    </header>


    <!-- MAIN CONTENT -->
    <main>

        <!-- HERO SECTION -->
        <section class="destination-hero" style="background-image: url('../assets/images/destination/kawasan.jpg'); background-size: cover; background-position: center;">
            <div class="hero-overlay"></div>

            <div class="hero-content">
                <span class="eyebrow hero-eyebrow">EXPLORE THE ISLAND</span>

                <h1>Where to go in Cebu <em>and how to get there.</em></h1>

                <p>
                    Honest, practical guides to the best of Cebu, with real distances and drive times from Cebu City and Mactan airport. Select a route below to trace it on the map.
                </p>

                <div class="hero-actions">
                    <a href="#routes" class="button button-gold">View Routes ↓</a>
                    <a href="../index.php#explore" class="button button-glass">◎ Back to Attractions</a>
                </div>

                <div class="hero-footnote">✦ Hover or tap a route to trace it on the map.</div>
            </div>

            <div class="hero-caption">
                <span>02 / ROUTES & DESTINATIONS</span>
                <span>Cebu, Philippines</span>
            </div>

            <!-- ANIMATED WAVE -->
            <div class="hero-wave" aria-hidden="true">
                <svg class="wave-svg wave-back" viewBox="0 0 2880 120" preserveAspectRatio="none">
                    <path d="M0 50 C240 0 480 100 720 50 S1200 0 1440 50 S1920 100 2160 50 S2640 0 2880 50 V120 H0 Z"></path>
                </svg>

                <svg class="wave-svg wave-front" viewBox="0 0 2880 120" preserveAspectRatio="none">
                    <path d="M0 65 C240 110 480 20 720 65 S1200 110 1440 65 S1920 20 2160 65 S2640 110 2880 65 V120 H0 Z"></path>
                </svg>
            </div>
        </section>


        <!-- MAIN GRID: MAP & ROUTES -->
        <section class="section destination-grid-section" id="routes">

            <div class="section-heading">
                <div>
                    <span class="eyebrow">FIND YOUR WAY</span>
                    <h2>Routes we <em>drive</em></h2>
                    <p>Hover or tap a route to trace it on the map - solid lines are roads, dashed lines are boats and ferries.</p>
                </div>
            </div>

            <div class="destination-layout">

                <!-- LEFT: INTERACTIVE MAP -->
                <div class="map-wrapper">
                    <div id="map"></div>
                </div>


                <!-- RIGHT: ROUTE PILLS -->
                <div class="routes-panel">


                    <!-- =====================================
                         FROM CEBU CITY
                    ====================================== -->
                    <div class="routes-group">

                        <span class="route-group-title">From Cebu City</span>

                        <div class="pills-container">

                            <a class="pill" href="destinations/south-cebu/moalboal.php" data-route="cebu-moalboal">Cebu City → Moalboal</a>

                            <a class="pill" href="destinations/south-cebu/oslob.php" data-route="cebu-oslob">Cebu City → Oslob</a>

                            <a class="pill" href="destinations/south-cebu/kawasan-falls.php" data-route="cebu-kawasan">Cebu City → Kawasan Falls</a>

                            <a class="pill" href="destinations/north-cebu/bantayan-island.php" data-route="cebu-bantayan">Cebu City → Bantayan Island</a>

                            <a class="pill" href="destinations/north-cebu/malapascua-island.php" data-route="cebu-malapascua">Cebu City → Malapascua Island</a>

                            <div class="pill" data-route="cebu-camotes">Cebu City → Camotes Islands</div>

                            <div class="pill" data-route="cebu-bohol">Cebu City → Bohol</div>

                            <div class="pill" data-route="cebu-dumaguete">Cebu City → Dumaguete</div>

                            <div class="pill" data-route="cebu-siquijor">Cebu City → Siquijor</div>

                            <div class="pill" data-route="cebu-balamban">Cebu City → Balamban</div>

                            <div class="pill" data-route="cebu-carcar">Cebu City → Carcar City</div>

                            <a class="pill" href="destinations/south-cebu/simala-shrine.php" data-route="cebu-simala">Cebu City → Simala Shrine</a>

                            <a class="pill" href="destinations/south-cebu/osmena-peak.php" data-route="cebu-osmena">Cebu City → Osmeña Peak</a>

                            <div class="pill" data-route="cebu-pier">Cebu City Pier → Mactan-Cebu Airport</div>

                            <div class="pill" data-route="cebu-mactan">Cebu City → Mactan-Cebu Airport</div>

                            <div class="pill" data-route="cebu-highlands">Cebu City → Cebu Highlands</div>


                            <!-- CEBU CITY DESTINATIONS -->

                            <a class="pill" href="destinations/cebu-city/cebu-ocean-park.php" data-route="cebu-ocean-park">Cebu City → Cebu Ocean Park</a>

                            <a class="pill" href="destinations/cebu-city/sm-seaside.php" data-route="cebu-seaside">Cebu City → SM Seaside</a>

                            <a class="pill" href="destinations/cebu-city/ayala-center.php" data-route="cebu-ayala">Cebu City → Ayala Center</a>

                            <a class="pill" href="destinations/cebu-city/sm-city-cebu.php" data-route="cebu-sm-city">Cebu City → SM City Cebu</a>

                            <a class="pill" href="destinations/cebu-city/central-bloc.php" data-route="cebu-central-bloc">Cebu City → Central Bloc</a>

                            <a class="pill" href="destinations/cebu-city/il-corso.php" data-route="cebu-il-corso">Cebu City → IL Corso</a>

                            <a class="pill" href="destinations/cebu-city/carbon-market.php" data-route="cebu-carbon">Cebu City → Carbon Market</a>

                            <a class="pill" href="destinations/cebu-city/taboan-market.php" data-route="cebu-taboan">Cebu City → Taboan Market</a>

                            <a class="pill" href="destinations/cebu-city/colon-street.php" data-route="cebu-colon">Cebu City → Colon Street</a>

                            <a class="pill" href="destinations/cebu-city/museo-sugbo.php" data-route="cebu-museo">Cebu City → Museo Sugbo</a>

                            <a class="pill" href="destinations/cebu-city/cebu-cathedral.php" data-route="cebu-cathedral">Cebu City → Cebu Metropolitan Cathedral</a>

                            <a class="pill" href="destinations/cebu-city/cebu-heritage-monument.php" data-route="cebu-heritage">Cebu City → Cebu Heritage Monument</a>

                            <a class="pill" href="destinations/cebu-city/yap-sandiego-house.php" data-route="cebu-yap-sandiego">Cebu City → Yap-Sandiego House</a>

                            <a class="pill" href="destinations/cebu-city/jesuit-house.php" data-route="cebu-jesuit-house">Cebu City → Jesuit House</a>

                            <a class="pill" href="destinations/cebu-city/cebu-provincial-capitol.php" data-route="cebu-capitol">Cebu City → Cebu Provincial Capitol</a>

                            <a class="pill" href="destinations/cebu-city/jumalon-butterfly-sanctuary.php" data-route="cebu-jumalon">Cebu City → Jumalon Butterfly Sanctuary</a>


                            <!-- ADDITIONAL CEBU CITY DESTINATIONS -->

                            <a class="pill" href="destinations/cebu-city/basilica.php">Basilica del Santo Niño</a>

                            <a class="pill" href="destinations/cebu-city/casa-gorordo.php">Casa Gorordo</a>

                            <a class="pill" href="destinations/cebu-city/magellan-cross.php">Magellan's Cross</a>

                            <a class="pill" href="destinations/cebu-city/san-pedro.php">Fort San Pedro</a>

                            <a class="pill" href="destinations/cebu-city/temple-leah.php">Temple of Leah</a>

                        </div>
                    </div>



                    <!-- =====================================
                         FROM MACTAN AIRPORT
                    ====================================== -->
                    <div class="routes-group">

                        <span class="route-group-title">From Mactan Airport</span>

                        <div class="pills-container">

                            <a class="pill" href="destinations/south-cebu/moalboal.php" data-route="mactan-moalboal">Mactan Airport → Moalboal</a>

                            <a class="pill" href="destinations/south-cebu/oslob.php" data-route="mactan-oslob">Mactan Airport → Oslob</a>

                            <a class="pill" href="destinations/south-cebu/kawasan-falls.php" data-route="mactan-kawasan">Mactan Airport → Kawasan Falls</a>

                            <a class="pill" href="destinations/north-cebu/bantayan-island.php" data-route="mactan-bantayan">Mactan Airport → Bantayan Island</a>

                            <a class="pill" href="destinations/north-cebu/malapascua-island.php" data-route="mactan-malapascua">Mactan Airport → Malapascua Island</a>

                            <div class="pill" data-route="mactan-camotes">Mactan Airport → Camotes Islands</div>

                            <div class="pill" data-route="mactan-bohol">Mactan Airport → Bohol</div>

                            <div class="pill" data-route="mactan-dumaguete">Mactan Airport → Dumaguete</div>

                            <div class="pill" data-route="mactan-siquijor">Mactan Airport → Siquijor</div>

                            <div class="pill" data-route="mactan-balamban">Mactan Airport → Balamban</div>

                            <div class="pill" data-route="mactan-cebu">Mactan Airport → Cebu City</div>

                            <div class="pill" data-route="mactan-highlands">Mactan Airport → Cebu Highlands</div>

                            <a class="pill" href="destinations/south-cebu/osmena-peak.php" data-route="mactan-osmena">Mactan Airport → Osmeña Peak</a>

                            <div class="pill" data-route="mactan-pier">Mactan Airport → Cebu City Pier</div>


                            <!-- MACTAN DESTINATIONS -->

                            <a class="pill" href="destinations/mactan-islands/mactan-shrine.php" data-route="mactan-shrine">Mactan Airport → Mactan Shrine</a>

                            <a class="pill" href="destinations/mactan-islands/ten-thousand-roses.php" data-route="mactan-roses">Mactan Airport → 10,000 Roses</a>

                            <a class="pill" href="destinations/mactan-islands/olango-island.php" data-route="mactan-olango">Mactan Airport → Olango Island</a>

                            <a class="pill" href="destinations/mactan-islands/mactan-newtown.php" data-route="mactan-newtown">Mactan Airport → Mactan Newtown</a>

                            <a class="pill" href="destinations/mactan-islands/caohagan-island.php" data-route="mactan-caohagan">Mactan Airport → Caohagan Island</a>

                            <a class="pill" href="destinations/mactan-islands/sulpa-island.php" data-route="mactan-sulpa">Mactan Airport → Sulpa Island</a>

                            <a class="pill" href="destinations/mactan-islands/nalusuan-island.php">Nalusuan Island</a>

                        </div>
                    </div>



                    <!-- =====================================
                         SOUTH CEBU ROUTES
                    ====================================== -->
                    <div class="routes-group">

                        <span class="route-group-title">South Cebu & Coastal</span>

                        <div class="pills-container">

                            <a class="pill" href="destinations/south-cebu/moalboal.php" data-route="oslob-moalboal">Oslob → Moalboal</a>

                            <a class="pill" href="destinations/south-cebu/oslob.php" data-route="moalboal-oslob">Moalboal → Oslob</a>

                            <a class="pill" href="destinations/south-cebu/simala-shrine.php" data-route="carcar-simala">Carcar City → Simala Shrine</a>

                            <a class="pill" href="destinations/south-cebu/oslob.php" data-route="simala-oslob">Simala Shrine → Oslob</a>

                            <a class="pill" href="destinations/south-cebu/simala-shrine.php" data-route="simala-carcar">Simala Shrine → Carcar City</a>

                            <a class="pill" href="destinations/south-cebu/simala-shrine.php" data-route="simala-cebu">Simala Shrine → Cebu City</a>

                            <a class="pill" href="destinations/south-cebu/simala-shrine.php" data-route="simala-mactan">Simala Shrine → Mactan-Cebu Airport</a>

                            <div class="pill" data-route="carcar-cebu">Carcar City → Cebu City</div>

                            <div class="pill" data-route="carcar-mactan">Carcar City → Mactan-Cebu Airport</div>

                            <a class="pill" href="destinations/south-cebu/oslob.php" data-route="carcar-oslob">Carcar City → Oslob</a>

                            <a class="pill" href="destinations/south-cebu/oslob.php" data-route="oslob-carcar">Oslob → Carcar City</a>

                            <div class="pill" data-route="oslob-dumaguete">Oslob → Dumaguete</div>

                            <div class="pill" data-route="dumaguete-oslob">Dumaguete → Oslob</div>

                            <a class="pill" href="destinations/south-cebu/simala-shrine.php" data-route="oslob-simala">Oslob → Simala Shrine</a>

                            <a class="pill" href="destinations/south-cebu/oslob.php" data-route="oslob-cebu">Oslob → Cebu City</a>

                            <a class="pill" href="destinations/south-cebu/oslob.php" data-route="oslob-mactan">Oslob → Mactan-Cebu Airport</a>

                            <a class="pill" href="destinations/south-cebu/moalboal.php" data-route="moalboal-cebu">Moalboal → Cebu City</a>

                            <a class="pill" href="destinations/south-cebu/moalboal.php" data-route="moalboal-mactan">Moalboal → Mactan-Cebu Airport</a>

                            <a class="pill" href="destinations/south-cebu/moalboal.php" data-route="moalboal-liloan">Moalboal → Liloan Port</a>

                            <a class="pill" href="destinations/south-cebu/moalboal.php" data-route="liloan-moalboal">Liloan Port → Moalboal</a>

                            <a class="pill" href="destinations/south-cebu/moalboal.php" data-route="moalboal-hagnaya">Moalboal → Hagnaya Port</a>

                            <a class="pill" href="destinations/south-cebu/moalboal.php" data-route="hagnaya-moalboal">Hagnaya Port → Moalboal</a>

                            <a class="pill" href="destinations/south-cebu/moalboal.php" data-route="moalboal-maya">Moalboal → Maya Port</a>

                            <a class="pill" href="destinations/south-cebu/moalboal.php" data-route="maya-moalboal">Maya Port → Moalboal</a>


                            <!-- SOUTH CEBU DESTINATIONS -->

                            <a class="pill" href="destinations/south-cebu/bojo-river.php" data-route="cebu-bojo">Cebu City → Bojo River</a>

                            <a class="pill" href="destinations/south-cebu/lambug-beach.php" data-route="cebu-lambug">Cebu City → Lambug Beach</a>

                            <a class="pill" href="destinations/south-cebu/aguinid-falls.php" data-route="cebu-aguinid">Cebu City → Aguinid Falls</a>

                            <a class="pill" href="destinations/south-cebu/inambakan-falls.php" data-route="cebu-inambakan">Cebu City → Inambakan Falls</a>

                            <a class="pill" href="destinations/south-cebu/dao-falls.php" data-route="cebu-dao">Cebu City → Dao Falls</a>

                            <a class="pill" href="destinations/south-cebu/argao.php" data-route="cebu-argao">Cebu City → Argao</a>

                            <a class="pill" href="destinations/south-cebu/boljoon.php" data-route="cebu-boljoon">Cebu City → Boljoon</a>

                            <a class="pill" href="destinations/south-cebu/dalaguete.php" data-route="cebu-dalaguete">Cebu City → Dalaguete</a>

                            <a class="pill" href="destinations/south-cebu/mantayupan-falls.php" data-route="cebu-mantayupan">Cebu City → Mantayupan Falls</a>

                            <a class="pill" href="destinations/south-cebu/sumilon-island.php">Sumilon Island</a>

                            <a class="pill" href="destinations/south-cebu/tumalog-falls.php">Tumalog Falls</a>

                        </div>
                    </div>



                    <!-- =====================================
                         NORTH CEBU & ISLAND CONNECTIONS
                    ====================================== -->
                    <div class="routes-group">

                        <span class="route-group-title">North Cebu & Islands</span>

                        <div class="pills-container">

                            <a class="pill" href="destinations/north-cebu/bantayan-island.php" data-route="bantayan-cebu">Bantayan Island → Cebu City</a>

                            <a class="pill" href="destinations/north-cebu/bantayan-island.php" data-route="bantayan-mactan">Bantayan Island → Mactan-Cebu Airport</a>

                            <a class="pill" href="destinations/north-cebu/malapascua-island.php" data-route="malapascua-cebu">Malapascua Island → Cebu City</a>

                            <a class="pill" href="destinations/north-cebu/malapascua-island.php" data-route="malapascua-mactan">Malapascua Island → Mactan-Cebu Airport</a>

                            <a class="pill" href="destinations/north-cebu/malapascua-island.php" data-route="malapascua-moalboal">Malapascua Island → Moalboal</a>

                            <a class="pill" href="destinations/north-cebu/malapascua-island.php" data-route="moalboal-malapascua">Moalboal → Malapascua Island</a>

                            <a class="pill" href="destinations/north-cebu/malapascua-island.php" data-route="malapascua-bohol">Malapascua Island → Bohol</a>

                            <div class="pill" data-route="bohol-malapascua">Bohol → Malapascua Island</div>

                            <div class="pill" data-route="camotes-cebu">Camotes Islands → Cebu City</div>

                            <div class="pill" data-route="camotes-mactan">Camotes Islands → Mactan-Cebu Airport</div>

                            <div class="pill" data-route="bohol-moalboal">Bohol → Moalboal</div>

                            <div class="pill" data-route="moalboal-bohol">Moalboal → Bohol</div>

                            <div class="pill" data-route="bohol-cebu">Bohol → Cebu City</div>

                            <div class="pill" data-route="bohol-mactan">Bohol → Mactan-Cebu Airport</div>


                            <!-- NORTH CEBU DESTINATIONS -->

                            <a class="pill" href="destinations/north-cebu/carnaza-island.php" data-route="cebu-carnaza">Cebu City → Carnaza Island</a>

                            <a class="pill" href="destinations/north-cebu/virgin-island-bantayan.php" data-route="cebu-virgin-bantayan">Cebu City → Virgin Island Bantayan</a>

                            <a class="pill" href="destinations/north-cebu/kota-beach.php" data-route="cebu-kota">Cebu City → Kota Beach</a>

                            <a class="pill" href="destinations/north-cebu/gibitngil-island.php" data-route="cebu-gibitngil">Cebu City → Gibitngil Island</a>

                            <a class="pill" href="destinations/north-cebu/medellin.php" data-route="cebu-medellin">Cebu City → Medellin</a>

                            <a class="pill" href="destinations/north-cebu/san-remigio.php" data-route="cebu-san-remigio">Cebu City → San Remigio</a>

                            <a class="pill" href="destinations/north-cebu/tuburan-springs.php" data-route="cebu-tuburan">Cebu City → Tuburan Springs</a>

                            <a class="pill" href="destinations/north-cebu/luyang-cave.php" data-route="cebu-luyang">Cebu City → Luyang Cave</a>

                            <a class="pill" href="destinations/north-cebu/timubo-cave.php" data-route="cebu-timubo">Cebu City → Timubo Cave</a>

                        </div>
                    </div>



                    <!-- =====================================
                         VIEWPOINTS & HIGHLANDS
                    ====================================== -->
                    <div class="routes-group">

                        <span class="route-group-title">Viewpoints & Highlands</span>

                        <div class="pills-container">

                            <a class="pill" href="destinations/highlands-viewpoints/tops-cebu.php" data-route="cebu-tops">Cebu City → TOPS</a>

                            <a class="pill" href="destinations/highlands-viewpoints/sirao-flower-garden.php" data-route="cebu-sirao">Cebu City → Sirao Flower Garden</a>

                            <a class="pill" href="destinations/highlands-viewpoints/taoist-temple.php" data-route="cebu-taoist">Cebu City → Taoist Temple</a>

                            <a class="pill" href="destinations/highlands-viewpoints/buwakan-ni-alejandra.php" data-route="cebu-buwakan">Cebu City → Buwakan ni Alejandra</a>

                            <a class="pill" href="destinations/highlands-viewpoints/mount-kan-irag.php" data-route="cebu-kan-irag">Cebu City → Mount Kan-Irag</a>

                        </div>
                    </div>



                    <!-- =====================================
                         FERRIES & PORT TRANSFERS
                    ====================================== -->
                    <div class="routes-group">

                        <span class="route-group-title">Ferries & Port Transfers</span>

                        <div class="pills-container">

                            <div class="pill" data-route="mactan-resorts">Mactan Resorts → Cebu City</div>

                            <div class="pill" data-route="cebu-resorts">Cebu City → Mactan Resorts</div>

                            <a class="pill" href="destinations/south-cebu/moalboal.php" data-route="resorts-moalboal">Mactan Resorts → Moalboal</a>

                            <a class="pill" href="destinations/south-cebu/oslob.php" data-route="resorts-oslob">Mactan Resorts → Oslob</a>

                            <a class="pill" href="destinations/south-cebu/kawasan-falls.php" data-route="resorts-kawasan">Mactan Resorts → Kawasan Falls</a>

                            <a class="pill" href="destinations/south-cebu/kawasan-falls.php" data-route="kawasan-resorts">Kawasan Falls → Mactan Resorts</a>

                            <div class="pill" data-route="mactan-maya">Mactan-Cebu Airport → Maya Port</div>

                            <div class="pill" data-route="maya-cebu">Maya Port → Cebu City</div>

                            <div class="pill" data-route="maya-mactan">Maya Port → Mactan-Cebu Airport</div>

                            <div class="pill" data-route="cebu-maya">Cebu City → Maya Port</div>

                            <a class="pill" href="destinations/south-cebu/moalboal.php" data-route="pier-moalboal">Cebu City Pier → Moalboal</a>

                            <a class="pill" href="destinations/south-cebu/moalboal.php" data-route="moalboal-pier">Moalboal → Cebu City Pier</a>

                            <div class="pill" data-route="mactan-lapu">Mactan / Lapu-Lapu → Cebu City Pier</div>

                            <div class="pill" data-route="pier-mactan-lapu">Cebu City Pier → Mactan / Lapu-Lapu</div>

                            <a class="pill" href="destinations/south-cebu/osmena-peak.php" data-route="osmena-cebu">Osmeña Peak → Cebu City</a>

                            <a class="pill" href="destinations/south-cebu/osmena-peak.php" data-route="osmena-mactan">Osmeña Peak → Mactan-Cebu Airport</a>

                            <a class="pill" href="destinations/south-cebu/sumilon-island.php" data-route="sumilon-cebu">Sumilon Island → Cebu City</a>

                            <a class="pill" href="destinations/south-cebu/sumilon-island.php" data-route="sumilon-mactan">Sumilon Island → Mactan-Cebu Airport</a>

                            <a class="pill" href="destinations/south-cebu/sumilon-island.php" data-route="sumilon-oslob">Sumilon Island → Oslob</a>

                            <a class="pill" href="destinations/south-cebu/sumilon-island.php" data-route="mactan-sumilon">Mactan-Cebu Airport → Sumilon Island</a>

                            <a class="pill" href="destinations/south-cebu/sumilon-island.php" data-route="cebu-sumilon">Cebu City → Sumilon Island</a>

                            <div class="pill" data-route="balamban-mactan">Balamban → Mactan-Cebu Airport</div>

                            <div class="pill" data-route="balamban-cebu">Balamban → Cebu City</div>

                        </div>
                    </div>


                    <!-- ROUTE LEGEND -->
                    <div class="route-legend">
                        <span class="legend-item">
                            <span class="legend-line road"></span>
                            Road Transfer
                        </span>

                        <span class="legend-item">
                            <span class="legend-line ferry"></span>
                            Boat / Ferry
                        </span>
                    </div>

                </div>
            </div>


            <!-- BOTTOM NAVIGATION BUTTON -->
            <div class="browse-destinations-wrap">
                <a class="button button-dark browse-destinations" href="../index.php#explore">
                    ← Back to Popular Attractions
                </a>
            </div>

        </section>

    </main>


    <!-- FOOTER -->
    <footer class="site-footer" id="about">

        <div class="footer-main">

            <div class="footer-brand">
                <a class="brand" href="../index.php">
                    <span class="brand-mark">✦</span>
                    <span>Smart Tourist <strong>Navigator</strong></span>
                </a>

                <p>Your local guide to attractions, food, and travel information across Cebu.</p>
            </div>

            <div>
                <h4>Explore</h4>
                <a href="../index.php#explore">Destinations</a>
                <a href="destination.php">Map & Routes</a>
                <a href="../index.php#food">Local Food</a>
            </div>

            <div>
                <h4>Plan</h4>
                <a href="../index.php#transport">Transport Tips</a>
                <a href="../index.php#plan">Plan Your Trip</a>
                <a href="../index.php#about">About the Project</a>
            </div>

        </div>

        <div class="footer-bottom">
            <span>© <span id="currentYear"></span> Smart Tourist Navigator — Cebu</span>
            <span>Made for curious travelers.</span>
        </div>

    </footer>

</body>
</html>
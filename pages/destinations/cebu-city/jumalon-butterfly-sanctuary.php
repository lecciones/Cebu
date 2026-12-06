<?php
$pageTitle = "Jumalon Butterfly Sanctuary | Smart Tourist Navigator";
$pageDescription = "A small nature and art attraction dedicated to butterflies, conservation, and the collection of butterfly-inspired artworks.";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="A small nature and art attraction dedicated to butterflies, conservation, and the collection of butterfly-inspired artworks.">
    <title><?php echo htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8'); ?></title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:ital,wght@0,600;0,700;1,600&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="/Cebu/assets/css/style.css">
    <link rel="stylesheet" href="/Cebu/assets/css/destination-detail.css?v=<?= time(); ?>">
    <link rel="stylesheet" href="/Cebu/assets/css/destination-gps.css">
    <link rel="stylesheet" href="/Cebu/assets/css/account.css">
</head>
<body>
    <header class="site-header" id="home">
        <a class="brand" href="/Cebu/index.php">
            <span class="brand-mark">✦</span>
            <span>Smart Tourist <strong>Navigator</strong></span>
        </a>
        <button class="menu-toggle" id="menuToggle" aria-label="Toggle navigation" aria-expanded="false">☰</button>
        <nav class="nav-links" id="navLinks">
            <a href="/Cebu/index.php">Home</a>
            <a href="/Cebu/index.php#explore">Destinations</a>
            <a href="/Cebu/index.php#map-section">Map &amp; Routes</a>
            <a href="/Cebu/index.php#food">Local Food</a>
            <a href="/Cebu/index.php#transport">Transport</a>
            <a href="/Cebu/index.php#plan">Plan Trip</a>
        </nav>
        <a href="/Cebu/index.php#explore" class="header-cta">Start Exploring ↗</a>
    </header>

    <main class="destination-detail-page">
        <section class="hero detail-hero" style="background-image: url('/Cebu/assets/images/destination/jumalon-butterfly-sanctuary.jpg'); min-height: 400px; padding-bottom: 50px;">
            <div class="hero-overlay"></div>
            <div class="hero-content" style="padding-top: 40px;">
                <span class="hero-eyebrow">NATURE & CONSERVATION</span>
                <h1>Jumalon Butterfly Sanctuary</h1>
                <p>A small nature and art attraction dedicated to butterflies, conservation, and the collection of butterfly-inspired artworks.</p>
            </div>
            <div class="hero-caption">
                <span>Basak, Cebu City</span>
                <span>Discover Cebu</span>
            </div>
            <div class="hero-wave" aria-hidden="true">
                <svg class="wave-svg wave-back" viewBox="0 0 1440 120" preserveAspectRatio="none">
                    <path d="M0,45 C180,105 360,0 540,48 S900,108 1080,48 S1260,0 1440,45 L1440,120 L0,120 Z"></path>
                </svg>
                <svg class="wave-svg wave-front" viewBox="0 0 1440 120" preserveAspectRatio="none">
                    <path d="M0,78 C180,10 360,115 540,75 S900,10 1080,75 S1260,115 1440,78 L1440,120 L0,120 Z"></path>
                </svg>
            </div>
        </section>

        <section class="quick-stats-bar">
            <div class="stat-item"><span class="stat-label">LOCATION</span><span class="stat-value">Basak, Cebu City</span><span class="stat-desc">Cebu, Philippines</span></div>
            <div class="stat-item"><span class="stat-label">HIGHLIGHT</span><span class="stat-value">Butterfly conservation and art</span><span class="stat-desc">Destination feature</span></div>
            <div class="stat-item"><span class="stat-label">EXPERIENCE</span><span class="stat-value">Nature & Conservation</span><span class="stat-desc">Explore local attractions</span></div>
            <div class="stat-item"><span class="stat-label">TRAVEL STYLE</span><span class="stat-value">Nature & education</span><span class="stat-desc">Plan ahead for your visit</span></div>
        </section>

        <div class="destination-layout">
            <article class="main-content">
                <section id="destination-overview">
                    <h2 class="section-title">Discover Jumalon Butterfly Sanctuary</h2>
                    <div class="intro-section">
                        <div class="intro-text-content">
                            <p>Jumalon Butterfly Sanctuary is in the Basak area of Cebu City. It is associated with butterfly conservation and displays that connect natural history with art.</p>
                            <p>A small nature and art attraction dedicated to butterflies, conservation, and the collection of butterfly-inspired artworks.</p>
                            <p>Arrange your visit in advance and follow conservation guidelines.</p>
                        </div>
                        <div class="intro-map-wrapper">
                            <iframe class="location-map" title="Jumalon Butterfly Sanctuary location map"
                                src="https://www.google.com/maps?q=Jumalon+Butterfly+Sanctuary+Cebu&output=embed"
                                loading="lazy" referrerpolicy="no-referrer-when-downgrade" style="border: 0;"></iframe>
                            <div class="map-caption">
                                <strong>Jumalon Butterfly Sanctuary</strong>
                                <p>Basak, Cebu City</p>
                                <a class="text-link" href="https://www.google.com/maps/search/?api=1&amp;query=Jumalon+Butterfly+Sanctuary+Cebu" target="_blank" rel="noopener noreferrer">Open Google Maps ↗</a>
                            </div>
                        </div>
                    </div>
                </section>

                <section id="destination-gallery-section">
                    <h2 class="section-title">Explore Jumalon Butterfly Sanctuary</h2>
                    <p>Use these image references to add your own photographs of the destination. Replace the filenames with images you have saved in your project.</p>
                    <div class="destination-gallery">
                        <figure>
                            <img src="/Cebu/assets/images/jumalon-butterfly-sanctuary-01.jpg" alt="Jumalon Butterfly Sanctuary - main attraction" loading="lazy">
                            <figcaption>Main attraction</figcaption>
                        </figure>
                        <figure>
                            <img src="/Cebu/assets/images/jumalon-butterfly-sanctuary-02.jpg" alt="Jumalon Butterfly Sanctuary - visitor experience" loading="lazy">
                            <figcaption>Visitor experience</figcaption>
                        </figure>
                        <figure>
                            <img src="/Cebu/assets/images/jumalon-butterfly-sanctuary-03.jpg" alt="Jumalon Butterfly Sanctuary - local scenery" loading="lazy">
                            <figcaption>Local scenery</figcaption>
                        </figure>
                        <figure>
                            <img src="/Cebu/assets/images/jumalon-butterfly-sanctuary-04.jpg" alt="Jumalon Butterfly Sanctuary - nearby surroundings" loading="lazy">
                            <figcaption>Nearby surroundings</figcaption>
                        </figure>
                    </div>
                </section>

                <div class="local-tip-alert">
                    <span class="tip-icon">💡</span>
                    <div><strong>LOCAL TRAVEL TIP</strong><p>Arrange your visit in advance and follow conservation guidelines.</p></div>
                </div>

                <section id="transport-guide">
                    <h2 class="section-title">How to Get There</h2>
                    <p>Plan your route to Jumalon Butterfly Sanctuary from your starting point in Cebu. Available public transport, road conditions, and travel times can change, so confirm the latest details locally.</p>
                    <div class="transport-option">
                        <div class="option-header"><span class="option-icon bus">🚕</span><div class="option-title-group"><h3>Taxi or Ride-Hailing</h3></div></div>
                        <p>For a direct trip, check whether a taxi or ride-hailing service accepts trips to Basak, Cebu City. Confirm the drop-off point with your driver before departure.</p>
                    </div>
                    <div class="transport-option">
                        <div class="option-header"><span class="option-icon">🚌</span><div class="option-title-group"><h3>Public Transport</h3></div></div>
                        <p>Ask the local tourism office, terminal staff, or an authorized operator for the current bus, jeepney, or boat route serving Basak, Cebu City. Routes and schedules may change.</p>
                    </div>
                    <div class="transport-option">
                        <div class="option-header"><span class="option-icon">📍</span><div class="option-title-group"><h3>Find the Location</h3></div></div>
                        <p><a class="text-link" href="https://www.google.com/maps/search/?api=1&amp;query=Jumalon+Butterfly+Sanctuary+Cebu" target="_blank" rel="noopener noreferrer">Find Jumalon Butterfly Sanctuary on Google Maps ↗</a></p>
                    </div>
                </section>

                <section id="things-to-do">
                    <h2 class="section-title">Things to Do</h2>
                    <div class="expect-grid">
                        <div class="expect-card">
                            <h3>Explore</h3>
                            <p>Learn about butterfly species and their life cycle.</p>
                        </div>
                        <div class="expect-card">
                            <h3>Discover</h3>
                            <p>View butterfly-related art and collections.</p>
                        </div>
                        <div class="expect-card">
                            <h3>Enjoy</h3>
                            <p>Observe live butterflies where available.</p>
                        </div>
                        <div class="expect-card">
                            <h3>Experience</h3>
                            <p>Ask about educational visits and guided interpretation.</p>
                        </div>
                    </div>
                </section>

                <section id="travel-tips">
                    <h2 class="section-title">Travel Tips</h2>
                    <ul class="editorial-list">
                        <li>Contact the sanctuary before visiting to confirm opening and access.</li>
                        <li>Avoid touching butterflies or disturbing their habitat.</li>
                        <li>Follow photography and visitor guidelines.</li>
                        <li>Check whether guided visits need advance arrangements.</li>
                    </ul>
                </section>

                <section id="faq">
                    <h2 class="section-title">Frequently Asked Questions</h2>
                    <div class="faq-container">
                        <details class="faq-item"><summary>What is the sanctuary about?</summary><div class="faq-answer">What is the sanctuary about? It combines butterfly conservation, education, and art.</div></details>
                        <details class="faq-item"><summary>Should I book ahead?</summary><div class="faq-answer">Should I book ahead? Contact the sanctuary to confirm access and any visit requirements.</div></details>
                        <details class="faq-item"><summary>Do I need to confirm details before visiting?</summary><div class="faq-answer">Yes. Check current access, operating hours, fees, transport, and safety advisories with the official attraction, local tourism office, or authorized operator before travelling.</div></details>
                    </div>
                </section>

                <section id="related-guides">
                    <h2 class="section-title">Explore More Destinations</h2>
                    <div class="route-guide-grid">
                        <a class="route-guide-link" href="/Cebu/pages/destinations/cebu-city/cebu-ocean-park.php">Cebu Ocean Park</a>
                        <a class="route-guide-link" href="/Cebu/pages/destinations/cebu-city/sm-seaside.php">SM Seaside City Cebu</a>
                        <a class="route-guide-link" href="/Cebu/pages/destinations/cebu-city/san-pedro.php">Fort San Pedro</a>
                        <a class="route-guide-link" href="/Cebu/index.php">Back to Home</a>
                    </div>
                </section>
            </article>

            <aside class="sidebar">
                <div class="sidebar-card quote-card">
                    <span class="sidebar-pill">PLAN YOUR VISIT</span>
                    <h3>Jumalon Butterfly Sanctuary</h3>
                    <p>A small nature and art attraction dedicated to butterflies, conservation, and the collection of butterfly-inspired artworks. Confirm current visitor information before setting out.</p>
                    <a class="button button-blue" href="https://www.google.com/maps/search/?api=1&amp;query=Jumalon+Butterfly+Sanctuary+Cebu" target="_blank" rel="noopener noreferrer">View Location ↗</a>
                    <a class="button button-outline" href="#travel-tips">Read Travel Tips</a>
                    <p class="small-note">Operating details, access, and transport may change. Verify before travelling.</p>
                </div>
                <div class="sidebar-card related-guides">
                    <h4>RELATED DESTINATIONS</h4>
                    <div class="sidebar-routes">
                        <a class="sidebar-link" href="/Cebu/pages/destinations/cebu-city/cebu-ocean-park.php">Explore Cebu Ocean Park →</a>
                        <a class="sidebar-link" href="/Cebu/pages/destinations/cebu-city/sm-seaside.php">Explore SM Seaside City Cebu →</a>
                        <a class="sidebar-link" href="/Cebu/pages/destinations/cebu-city/san-pedro.php">Explore Fort San Pedro →</a>
                    </div>
                </div>
            </aside>
        </div>
    
        <?php
        $destinationName = "Jumalon Butterfly Sanctuary";
        $destinationLat = "";
        $destinationLng = "";
        $destinationSearchQuery = "Jumalon Butterfly Sanctuary Cebu";
        require_once dirname(__DIR__, 3) . '/includes/destination-map.php';
        ?>

    
        <?php $destinationSlug = 'jumalon-butterfly-sanctuary'; require dirname(__DIR__, 3) . '/includes/destination-reviews.php'; ?>
    </main>

    <footer class="site-footer" id="about">
        <div class="footer-main">
            <div class="footer-brand">
                <a class="brand" href="/Cebu/index.php"><span class="brand-mark">✦</span><span>Smart Tourist <strong>Navigator</strong></span></a>
                <p>Your local guide to attractions, food, and travel information across Cebu.</p>
            </div>
            <div><h4>Explore</h4><a href="/Cebu/index.php#explore">Destinations</a><a href="/Cebu/index.php#map-section">Map &amp; Routes</a><a href="/Cebu/index.php#food">Local Food</a></div>
            <div><h4>Plan</h4><a href="/Cebu/index.php#transport">Transport Tips</a><a href="/Cebu/index.php#plan">Plan Your Trip</a><a href="/Cebu/index.php#about">About the Project</a></div>
        </div>
        <div class="footer-bottom"><span>© <span id="currentYear"></span> Smart Tourist Navigator — Cebu</span><span>Made for curious travelers.</span></div>
    </footer>

    <div id="toast" class="toast" role="status" aria-live="polite"></div>
    <script>
        document.getElementById('currentYear').textContent = new Date().getFullYear();
        const menuToggle = document.getElementById('menuToggle');
        const navLinks = document.getElementById('navLinks');
        if (menuToggle && navLinks) {
            menuToggle.addEventListener('click', function() {
                const isOpen = navLinks.classList.toggle('open');
                menuToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
            });
        }
    </script>
    <script src="/Cebu/assets/js/destination-gps.js" defer></script>
</body>
</html>

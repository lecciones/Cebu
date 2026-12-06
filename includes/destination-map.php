<?php
/**
 * Reusable GPS map component for Smart Tourist Navigator.
 *
 * Before including this file on a destination page, define:
 *   $destinationName = 'Moalboal';
 *   $destinationLat  = 9.9430;
 *   $destinationLng  = 123.3990;
 *
 * Then include:
 *   require_once __DIR__ . '/../../includes/destination-map.php';
 *
 * The map behavior and styling will be provided by the shared
 * assets/js/destination-gps.js and assets/css/destination-gps.css files.
 */

$mapDestinationName = isset($destinationName) ? trim((string) $destinationName) : 'Destination';
$mapLatitude = isset($destinationLat) ? filter_var($destinationLat, FILTER_VALIDATE_FLOAT) : false;
$mapLongitude = isset($destinationLng) ? filter_var($destinationLng, FILTER_VALIDATE_FLOAT) : false;

$hasValidCoordinates = (
    $mapLatitude !== false &&
    $mapLongitude !== false &&
    $mapLatitude >= -90 && $mapLatitude <= 90 &&
    $mapLongitude >= -180 && $mapLongitude <= 180
);

$mapId = 'destinationGpsMap';
?>

<section class="destination-gps-section" aria-labelledby="destinationGpsHeading">
    <div class="destination-gps-heading">
        <div>
            <span class="destination-gps-eyebrow">EXPLORE YOUR ROUTE</span>
            <h2 id="destinationGpsHeading">Find your way to <?php
                echo htmlspecialchars($mapDestinationName, ENT_QUOTES, 'UTF-8');
            ?></h2>
            <p>Use your phone or computer location to view your route to this destination. Your location is requested only when you tap the button.</p>
        </div>
    </div>

    <?php if ($hasValidCoordinates): ?>
        <div
            class="destination-gps-map"
            id="<?php echo htmlspecialchars($mapId, ENT_QUOTES, 'UTF-8'); ?>"
            data-destination-name="<?php echo htmlspecialchars($mapDestinationName, ENT_QUOTES, 'UTF-8'); ?>"
            data-destination-lat="<?php echo htmlspecialchars((string) $mapLatitude, ENT_QUOTES, 'UTF-8'); ?>"
            data-destination-lng="<?php echo htmlspecialchars((string) $mapLongitude, ENT_QUOTES, 'UTF-8'); ?>"
            role="region"
            aria-label="<?php echo htmlspecialchars('Map showing ' . $mapDestinationName, ENT_QUOTES, 'UTF-8'); ?>"
        ></div>

        <div class="destination-gps-controls">
            <button type="button" class="destination-gps-button" id="useDestinationGps">
                <span aria-hidden="true">⌖</span>
                Use My Location
            </button>

            <button type="button" class="destination-gps-button destination-gps-button-secondary"
                    id="resetDestinationGps">
                Reset Map
            </button>

            <p class="destination-gps-status" id="destinationGpsStatus" role="status" aria-live="polite">
                Select “Use My Location” and allow location access when your browser asks. Phone GPS requires this website to use HTTPS.
            </p>
        </div>
    <?php else: ?>
        <div class="destination-gps-error" role="alert">
            The map cannot be displayed because this destination's latitude or longitude
            is missing or invalid. Please check the destination coordinates in this page.
        </div>
    <?php endif; ?>
</section>

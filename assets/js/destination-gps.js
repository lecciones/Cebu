/**
 * Smart Tourist Navigator - Reusable GPS Destination Map
 *
 * Requires destination-map.php, which provides:
 *   #destinationGpsMap
 *   #useDestinationGps
 *   #resetDestinationGps
 *   #destinationGpsStatus
 *
 * Features:
 *   - Live GPS tracking
 *   - Automatic location marker updates
 *   - GPS accuracy circle
 *   - OSRM road routing
 *   - Google Maps fallback
 *   - Stop tracking and reset functionality
 */

(function () {
    "use strict";

    const LEAFLET_VERSION = "1.9.4";

    const LEAFLET_CSS =
        `https://unpkg.com/leaflet@${LEAFLET_VERSION}/dist/leaflet.css`;

    const LEAFLET_JS =
        `https://unpkg.com/leaflet@${LEAFLET_VERSION}/dist/leaflet.js`;

    const OSRM_ROUTE_URL =
        "https://router.project-osrm.org/route/v1/driving/";

    let watchId = null;

    let lastRoutePosition = null;
    let routeController = null;

    function setStatus(message, isError = false) {
        const status = document.getElementById("destinationGpsStatus");

        if (!status) return;

        status.textContent = message;
        status.style.color = isError ? "#a33b25" : "";
    }

    // Load Leaflet automatically if it is not already loaded.
    function loadLeaflet() {
        if (window.L) {
            return Promise.resolve();
        }

        return new Promise((resolve, reject) => {
            let script = document.querySelector(
                'script[data-destination-leaflet="true"]'
            );

            if (!document.querySelector(
                'link[data-destination-leaflet="true"]'
            )) {
                const link = document.createElement("link");

                link.rel = "stylesheet";
                link.href = LEAFLET_CSS;
                link.dataset.destinationLeaflet = "true";

                document.head.appendChild(link);
            }

            if (script) {
                script.addEventListener("load", resolve, { once: true });

                script.addEventListener(
                    "error",
                    () => reject(
                        new Error("Could not load Leaflet.")
                    ),
                    { once: true }
                );

                return;
            }

            script = document.createElement("script");

            script.src = LEAFLET_JS;
            script.async = true;
            script.dataset.destinationLeaflet = "true";

            script.onload = resolve;

            script.onerror = () => {
                reject(new Error("Could not load Leaflet."));
            };

            document.head.appendChild(script);
        });
    }

    // Create custom map markers.
    function makePin(className) {
        return L.divIcon({
            className: "",
            html: `<div class="destination-gps-pin ${className}"></div>`,
            iconSize: [24, 30],
            iconAnchor: [12, 15],
            popupAnchor: [0, -13]
        });
    }

    function escapeHtml(value) {
        return String(value).replace(/[&<>"']/g, character => ({
            "&": "&amp;",
            "<": "&lt;",
            ">": "&gt;",
            '"': "&quot;",
            "'": "&#039;"
        })[character]);
    }

    function initializeDestinationGpsMap() {
        const mapElement = document.getElementById(
            "destinationGpsMap"
        );

        if (!mapElement || mapElement.dataset.initialized === "true") {
            return;
        }

        const destinationName =
            mapElement.dataset.destinationName || "Destination";

        const destinationLat =
            Number(mapElement.dataset.destinationLat);

        const destinationLng =
            Number(mapElement.dataset.destinationLng);

        // Validate destination coordinates.
        if (
            !Number.isFinite(destinationLat) ||
            !Number.isFinite(destinationLng) ||
            destinationLat < -90 ||
            destinationLat > 90 ||
            destinationLng < -180 ||
            destinationLng > 180
        ) {
            setStatus(
                "The destination coordinates are invalid.",
                true
            );

            return;
        }

        const useLocationButton = document.getElementById(
            "useDestinationGps"
        );

        const resetButton = document.getElementById(
            "resetDestinationGps"
        );

        if (!useLocationButton || !resetButton) {
            console.error(
                "Destination GPS buttons are missing."
            );

            return;
        }

        mapElement.dataset.initialized = "true";

        // Initialize map.
        const map = L.map(mapElement, {
            scrollWheelZoom: false
        }).setView(
            [destinationLat, destinationLng],
            13
        );

        // OpenStreetMap tiles.
        L.tileLayer(
            "https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png",
            {
                maxZoom: 19,

                attribution:
                    '&copy; <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener">OpenStreetMap</a>'
            }
        ).addTo(map);

        // Destination marker.
        const destinationMarker = L.marker(
            [destinationLat, destinationLng],
            {
                icon: makePin(
                    "destination-gps-pin-destination"
                )
            }
        ).addTo(map);

        destinationMarker.bindPopup(
            `<strong>${escapeHtml(destinationName)}</strong><br>Destination`
        );

        // GPS-related variables.
        let userMarker = null;
        let accuracyCircle = null;
        let routeLayer = null;

        let isTracking = false;

        const originalButtonText =
            useLocationButton.textContent.trim() || "Use My Location";

        // Stop GPS tracking.
        function stopTracking() {
            if (watchId !== null) {
                navigator.geolocation.clearWatch(watchId);
                watchId = null;
            }

            isTracking = false;

            useLocationButton.disabled = false;
            useLocationButton.textContent = originalButtonText;

            if (routeController) {
                routeController.abort();
                routeController = null;
            }
        }

        // Remove the current route.
        function clearRoute() {
            if (routeLayer) {
                map.removeLayer(routeLayer);
                routeLayer = null;
            }

            if (routeController) {
                routeController.abort();
                routeController = null;
            }
        }

        // Remove the user's location marker.
        function clearUserLocation() {
            if (userMarker) {
                map.removeLayer(userMarker);
                userMarker = null;
            }

            if (accuracyCircle) {
                map.removeLayer(accuracyCircle);
                accuracyCircle = null;
            }
        }

        // Google Maps fallback.
        function addGoogleMapsFallback(userLat, userLng) {
            const url =
                `https://www.google.com/maps/dir/?api=1` +
                `&origin=${userLat},${userLng}` +
                `&destination=${destinationLat},${destinationLng}` +
                `&travelmode=driving`;

            const status = document.getElementById(
                "destinationGpsStatus"
            );

            if (!status) return;

            status.innerHTML =
                `A road route is unavailable on this map. ` +
                `<a href="${url}" target="_blank" rel="noopener noreferrer">` +
                `Open directions in Google Maps</a>.`;

            status.style.color = "";
        }

        // Draw an actual road route using OSRM.
        async function drawRoadRoute(userLat, userLng) {
            clearRoute();

            setStatus("Updating your road route...");

            // OSRM uses longitude,latitude order.
            const coordinates =
                `${userLng},${userLat};` +
                `${destinationLng},${destinationLat}`;

            const requestUrl =
                `${OSRM_ROUTE_URL}${coordinates}` +
                `?overview=full&geometries=geojson&steps=false`;

            const controller = new AbortController();

            routeController = controller;

            try {
                const response = await fetch(requestUrl, {
                    signal: controller.signal
                });

                if (!response.ok) {
                    throw new Error(
                        "Routing service unavailable."
                    );
                }

                const data = await response.json();

                // Ignore outdated route responses.
                if (routeController !== controller) {
                    return;
                }

                if (
                    data.code !== "Ok" ||
                    !data.routes ||
                    !data.routes.length
                ) {
                    addGoogleMapsFallback(
                        userLat,
                        userLng
                    );

                    return;
                }

                const route = data.routes[0];

                routeLayer = L.geoJSON(
                    route.geometry,
                    {
                        style: {
                            color: "#0077b6",
                            weight: 5,
                            opacity: 0.85,
                            lineCap: "round",
                            lineJoin: "round"
                        }
                    }
                ).addTo(map);

                // Include both endpoints in the map bounds.
                const bounds = routeLayer.getBounds();

                bounds.extend([
                    userLat,
                    userLng
                ]);

                bounds.extend([
                    destinationLat,
                    destinationLng
                ]);

                map.fitBounds(bounds, {
                    padding: [35, 35]
                });

                const distanceKm =
                    (route.distance / 1000).toFixed(1);

                const durationMinutes =
                    Math.round(route.duration / 60);

                setStatus(
                    `Road route found: approximately ${distanceKm} km ` +
                    `and ${durationMinutes} minutes. ` +
                    `Travel time is an estimate.`
                );

            } catch (error) {
                if (error.name === "AbortError") {
                    return;
                }

                console.warn(
                    "Destination GPS route error:",
                    error
                );

                addGoogleMapsFallback(
                    userLat,
                    userLng
                );
            } finally {
                if (routeController === controller) {
                    routeController = null;
                }
            }
        }

        // Update the user's position on the map.
        async function updateUserLocation(position) {
            if (!isTracking) return;

            const userLat = position.coords.latitude;
            const userLng = position.coords.longitude;

            const accuracy = position.coords.accuracy || 0;

            const currentPosition = L.latLng(
                userLat,
                userLng
            );

            // Create or update the user marker.
            if (!userMarker) {
                userMarker = L.marker(
                    [userLat, userLng],
                    {
                        icon: makePin(
                            "destination-gps-pin-user"
                        )
                    }
                ).addTo(map);

                userMarker.bindPopup(
                    "<strong>Your current location</strong>"
                );

            } else {
                userMarker.setLatLng([
                    userLat,
                    userLng
                ]);
            }

            // Create or update GPS accuracy circle.
            if (!accuracyCircle) {
                accuracyCircle = L.circle(
                    [userLat, userLng],
                    {
                        radius: accuracy,
                        color: "#0077b6",
                        fillColor: "#0077b6",
                        fillOpacity: 0.12,
                        weight: 1
                    }
                ).addTo(map);

            } else {
                accuracyCircle.setLatLng([
                    userLat,
                    userLng
                ]);

                accuracyCircle.setRadius(accuracy);
            }

            // Update route when the user has moved.
            const shouldUpdateRoute =
                !lastRoutePosition ||
                lastRoutePosition.distanceTo(currentPosition) >= 20 ||
                !routeLayer;

            if (shouldUpdateRoute) {
                lastRoutePosition = currentPosition;

                await drawRoadRoute(
                    userLat,
                    userLng
                );
            } else {
                setStatus(
                    `GPS tracking active. Accuracy: approximately ${Math.round(accuracy)} meters.`
                );
            }
        }

        // Handle GPS errors.
        function handleLocationError(error) {
            let message =
                "Unable to get your location.";

            if (
                error.code ===
                error.PERMISSION_DENIED
            ) {
                message =
                    "Location permission was denied. On your phone, allow location for this site in the browser's site settings, enable the phone's Location Services, then try again.";

            } else if (
                error.code ===
                error.POSITION_UNAVAILABLE
            ) {
                message =
                    "Your location is unavailable. Turn on Location Services/GPS, move somewhere with a clearer sky view, and try again.";

            } else if (
                error.code ===
                error.TIMEOUT
            ) {
                message =
                    "Finding your location took too long. Turn on Location Services, check your signal, and tap Use My Location again.";
            }

            stopTracking();

            setStatus(message, true);
        }

        // Start live GPS tracking. The browser asks permission only after
        // the visitor taps the button (important for mobile privacy).
        function startTracking() {
            // Geolocation is restricted to secure contexts by modern browsers.
            // localhost is allowed for desktop development, but a phone visiting
            // http://192.168.x.x is NOT considered a secure context.
            const isLocalhost = /^(localhost|127\.0\.0\.1|\[::1\])$/.test(window.location.hostname);

            if (!window.isSecureContext && !isLocalhost) {
                setStatus(
                    "For phone GPS, open this website using HTTPS. Browsers block location access on ordinary HTTP network addresses.",
                    true
                );
                return;
            }

            if (!navigator.geolocation) {
                setStatus(
                    "Your browser does not support location services.",
                    true
                );

                return;
            }

            if (isTracking) return;

            isTracking = true;

            lastRoutePosition = null;

            useLocationButton.disabled = true;

            useLocationButton.textContent =
                "Finding Location...";

            setStatus(
                "Requesting your location. Please allow location access in your browser..."
            );

            watchId = navigator.geolocation.watchPosition(
                async (position) => {
                    if (!isTracking) return;

                    useLocationButton.disabled = false;

                    useLocationButton.textContent =
                        "Stop Tracking";

                    await updateUserLocation(position);

                },
                handleLocationError,
                {
                    // Ask the phone's operating system for its best available
                    // location (GPS/GNSS, Wi-Fi, cellular and device sensors).
                    enableHighAccuracy: true,
                    timeout: 30000,
                    maximumAge: 0
                }
            );
        }

        // Toggle GPS tracking.
        useLocationButton.addEventListener(
            "click",
            function () {
                if (isTracking) {
                    stopTracking();

                    setStatus(
                        "GPS tracking stopped. Your last location is still displayed."
                    );

                } else {
                    startTracking();
                }
            }
        );

        // Reset map and stop GPS.
        function resetMap() {
            stopTracking();

            clearRoute();

            clearUserLocation();

            lastRoutePosition = null;

            map.setView(
                [destinationLat, destinationLng],
                13
            );

            destinationMarker.openPopup();

            setStatus(
                "Map reset. Select Use My Location to find your route."
            );
        }

        resetButton.addEventListener(
            "click",
            resetMap
        );

        // Correct map sizing after layout changes.
        window.setTimeout(() => {
            map.invalidateSize();
        }, 150);

        window.addEventListener(
            "resize",
            () => map.invalidateSize()
        );

        // Stop tracking when the page is closed.
        window.addEventListener(
            "pagehide",
            stopTracking
        );
    }

    // Start the map.
    function start() {
        const mapElement = document.getElementById(
            "destinationGpsMap"
        );

        if (!mapElement) return;

        loadLeaflet()
            .then(initializeDestinationGpsMap)
            .catch(error => {
                console.error(error);

                setStatus(
                    "The map could not load. Check your internet connection and refresh the page.",
                    true
                );
            });
    }

    if (document.readyState === "loading") {
        document.addEventListener(
            "DOMContentLoaded",
            start
        );

    } else {
        start();
    }

})();
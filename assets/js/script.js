/* =========================================================
   SMART TOURIST NAVIGATOR CEBU
   Main JavaScript
   File: assets/js/script.js

   FEATURES:
   1. Mobile navigation
   2. Destination search
   3. Destination category filters
   4. Toast notifications
   5. Interactive Leaflet map
   6. Destination map markers
   7. Google Maps directions
   8. Live GPS location tracking
   9. GPS accuracy indicator
   10. GPS road routing using OSRM
   11. Ferry/island route handling
   12. Trip planner
   13. Automatic footer year
========================================================= */


/* =========================================================
   1. MOBILE NAVIGATION
========================================================= */

const menuToggle = document.getElementById('menuToggle');
const navLinks = document.getElementById('navLinks');

if (menuToggle && navLinks) {

    menuToggle.addEventListener('click', () => {

        const open = navLinks.classList.toggle('open');

        menuToggle.setAttribute('aria-expanded', String(open));
        menuToggle.textContent = open ? '✕' : '☰';

    });

    navLinks.querySelectorAll('a').forEach(link => {

        link.addEventListener('click', () => {

            navLinks.classList.remove('open');

            menuToggle.setAttribute('aria-expanded', 'false');
            menuToggle.textContent = '☰';

        });

    });

}


/* =========================================================
   2. DESTINATION SEARCH AND CATEGORY FILTERS
========================================================= */

const searchInput = document.getElementById('destinationSearch');

const destinationCards = [
    ...document.querySelectorAll('.destination-card')
];

const filterButtons = [
    ...document.querySelectorAll('.filter-button')
];

const noResults = document.getElementById('noResults');

let selectedCategory = 'all';


function filterCards() {

    const searchTerm = (searchInput?.value || '')
        .trim()
        .toLowerCase();

    let visibleCount = 0;

    destinationCards.forEach(card => {

        const cardCategory = card.dataset.category || '';

        const searchableText = `
            ${card.dataset.search || ''}
            ${card.textContent || ''}
        `.toLowerCase();

        const matchesCategory =
            selectedCategory === 'all' ||
            cardCategory === selectedCategory;

        const matchesSearch =
            searchableText.includes(searchTerm);

        const visible = matchesCategory && matchesSearch;

        card.hidden = !visible;

        if (visible) {
            visibleCount++;
        }

    });

    if (noResults) {
        noResults.hidden = visibleCount > 0;
    }

}


searchInput?.addEventListener('input', filterCards);


filterButtons.forEach(button => {

    button.setAttribute(
        'aria-pressed',
        String(button.classList.contains('active'))
    );

    button.addEventListener('click', () => {

        selectedCategory = button.dataset.filter || 'all';

        filterButtons.forEach(otherButton => {

            const active = otherButton === button;

            otherButton.classList.toggle('active', active);

            otherButton.setAttribute(
                'aria-pressed',
                String(active)
            );

        });

        filterCards();

    });

});


/* =========================================================
   3. TOAST NOTIFICATIONS
========================================================= */

function toast(message) {

    const toastElement = document.getElementById('toast');

    if (!toastElement) {
        return;
    }

    toastElement.textContent = message;

    toastElement.classList.add('show');

    clearTimeout(toast.timer);

    toast.timer = setTimeout(() => {

        toastElement.classList.remove('show');

    }, 3000);

}


/* =========================================================
   4. INTERACTIVE LEAFLET MAP
========================================================= */

const mapElement = document.getElementById('cebuMap');

const mapTitle = document.getElementById('mapLocationTitle');

const mapDescription = document.getElementById('mapLocationDesc');

const directionsLink = document.getElementById('externalDirections');

let cebuMap = null;

let destinationMarkers = [];

let userMarker = null;

let userAccuracyCircle = null;

let routeLayer = null;

let routeController = null;

let selectedDestination = null;


/* =========================================================
   4.1 MAP CONFIGURATION
========================================================= */

const CEBU_CITY_CENTER = [10.3157, 123.8854];

const OSRM_ROUTE_URL =
    'https://router.project-osrm.org/route/v1/driving/';


/*
   Destinations involving islands or sea transfers.

   OSRM is a road-routing service. It must not be used to
   draw fake driving routes across water.

   For these locations, Google Maps handles the directions.
*/

const ferryDestinationKeywords = [

    'bantayan',
    'malapascua',
    'sumilon',
    'nalusuan',
    'camotes',
    'island',
    'islands'

];


/* =========================================================
   4.2 VALIDATE COORDINATES
========================================================= */

function validCoordinates(latitude, longitude) {

    return (

        Number.isFinite(latitude) &&
        Number.isFinite(longitude) &&
        latitude >= -90 &&
        latitude <= 90 &&
        longitude >= -180 &&
        longitude <= 180

    );

}


/* =========================================================
   4.3 CHECK WHETHER DESTINATION NEEDS FERRY
========================================================= */

function requiresFerry(destination) {

    if (!destination) {
        return false;
    }

    const name = destination.title.toLowerCase();

    return ferryDestinationKeywords.some(keyword => {

        return name.includes(keyword);

    });

}


/* =========================================================
   4.4 INITIALIZE MAP
========================================================= */

if (mapElement && typeof L !== 'undefined') {

    cebuMap = L.map('cebuMap', {

        center: CEBU_CITY_CENTER,

        zoom: 8,

        zoomControl: true,

        scrollWheelZoom: true

    });


    L.tileLayer(
        'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',
        {

            maxZoom: 19,

            attribution:
                '&copy; <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener">OpenStreetMap</a> contributors'

        }
    ).addTo(cebuMap);


    // Default Cebu City marker

    L.marker(CEBU_CITY_CENTER)

        .addTo(cebuMap)

        .bindPopup(
            '<strong>Cebu City</strong><br>Welcome to Cebu!'
        );


    /* =====================================================
       4.5 CREATE DESTINATION MARKERS
    ===================================================== */

    const mapTriggers = document.querySelectorAll('.map-trigger');


    function createPopupContent(title, description) {

        const container = document.createElement('div');

        const heading = document.createElement('strong');

        heading.textContent = title;

        const paragraph = document.createElement('p');

        paragraph.textContent =
            description || 'Explore this Cebu destination.';

        paragraph.style.margin = '5px 0 0';

        container.appendChild(heading);

        container.appendChild(paragraph);

        return container;

    }


    mapTriggers.forEach(button => {

        const latitude = Number(button.dataset.lat);

        const longitude = Number(button.dataset.lng);

        const title =
            button.dataset.title || 'Cebu Destination';

        const description =
            button.dataset.desc || 'Explore this location.';


        if (!validCoordinates(latitude, longitude)) {
            return;
        }


        const marker = L.marker([latitude, longitude])

            .addTo(cebuMap)

            .bindPopup(
                createPopupContent(title, description)
            );


        destinationMarkers.push({

            marker,

            latitude,

            longitude,

            title,

            description

        });

    });


    /* =====================================================
       4.6 SELECT DESTINATION
    ===================================================== */

    mapTriggers.forEach(button => {

        button.addEventListener('click', () => {

            const latitude = Number(button.dataset.lat);

            const longitude = Number(button.dataset.lng);

            const title =
                button.dataset.title || 'Cebu Destination';

            const description =
                button.dataset.desc || 'Explore this location.';


            if (!validCoordinates(latitude, longitude)) {

                toast('Location coordinates are not available.');

                return;

            }


            selectedDestination = {

                latitude,

                longitude,

                title,

                description

            };


            if (mapTitle) {
                mapTitle.textContent = title;
            }

            if (mapDescription) {
                mapDescription.textContent = description;
            }


            // Update Google Maps directions

            updateGoogleMapsDirections();


            // Remove previous road route

            clearRoute();


            // Move map to selected destination

            cebuMap.setView(

                [latitude, longitude],

                14,

                {
                    animate: true
                }

            );


            // Find corresponding marker

            const selectedMarker = destinationMarkers.find(item => {

                return (

                    item.latitude === latitude &&
                    item.longitude === longitude &&
                    item.title === title

                );

            });


            if (selectedMarker) {

                selectedMarker.marker.openPopup();

            }


            // Scroll to map

            const mapSection =
                document.getElementById('map-section');

            if (mapSection) {

                mapSection.scrollIntoView({

                    behavior: 'smooth',

                    block: 'start'

                });

            }


            setTimeout(() => {

                cebuMap.invalidateSize();

            }, 400);


            /*
               If GPS is active, draw a route from the
               current position to the selected destination.
            */

            if (gpsTracking && latestGpsPosition) {

                drawRouteToDestination();

            }


            toast(`Map selected: ${title}`);

        });

    });


} else if (mapElement) {

    console.error(
        'Leaflet was not loaded. Check the Leaflet JavaScript file.'
    );

}


/* =========================================================
   5. GOOGLE MAPS DIRECTIONS
========================================================= */

function updateGoogleMapsDirections() {

    if (!directionsLink || !selectedDestination) {
        return;
    }


    const destination = selectedDestination;


    if (latestGpsPosition) {

        const origin =
            `${latestGpsPosition.latitude},${latestGpsPosition.longitude}`;

        const destinationCoordinates =
            `${destination.latitude},${destination.longitude}`;


        directionsLink.href =
            `https://www.google.com/maps/dir/?api=1&origin=${encodeURIComponent(origin)}&destination=${encodeURIComponent(destinationCoordinates)}&travelmode=driving`;

    } else {

        directionsLink.href =
            `https://www.google.com/maps/search/?api=1&query=${destination.latitude},${destination.longitude}`;

    }


    directionsLink.target = '_blank';

    directionsLink.rel = 'noopener noreferrer';

}


/* =========================================================
   6. GPS LOCATION TRACKING
========================================================= */

const startGpsButton = document.getElementById('startGps');

const centerGpsButton = document.getElementById('centerGps');

const stopGpsButton = document.getElementById('stopGps');

const gpsStatus = document.getElementById('gpsStatus');

const gpsAccuracy = document.getElementById('gpsAccuracy');


let gpsWatchId = null;

let latestGpsPosition = null;

let gpsTracking = false;

let firstGpsFix = false;

let lastRouteUpdate = 0;

let lastRoutePosition = null;


/* =========================================================
   6.1 GPS STATUS
========================================================= */

function updateGpsStatus(message) {

    if (gpsStatus) {

        gpsStatus.textContent = message;

    }

}


/* =========================================================
   6.2 GPS BUTTON STATES
========================================================= */

function updateGpsButtons() {

    if (startGpsButton) {

        startGpsButton.disabled = gpsTracking;

    }

    if (centerGpsButton) {

        centerGpsButton.disabled = !latestGpsPosition;

    }

    if (stopGpsButton) {

        stopGpsButton.disabled = !gpsTracking;

    }

}


/* =========================================================
   6.3 CREATE USER GPS ICON
========================================================= */

const userIcon = typeof L !== 'undefined'

    ? L.divIcon({

        className: '',

        html: '<div class="gps-user-marker"></div>',

        iconSize: [22, 22],

        iconAnchor: [11, 11]

    })

    : null;


/* =========================================================
   6.4 GPS LOCATION SUCCESS
========================================================= */

function handleGpsSuccess(position) {

    const latitude = position.coords.latitude;

    const longitude = position.coords.longitude;

    const accuracy = position.coords.accuracy;


    if (!validCoordinates(latitude, longitude)) {

        updateGpsStatus('Received invalid GPS coordinates.');

        return;

    }


    latestGpsPosition = {

        latitude,

        longitude,

        accuracy,

        timestamp: position.timestamp

    };


    // Update accuracy display

    if (gpsAccuracy) {

        gpsAccuracy.textContent =
            `Location accuracy: approximately ${Math.round(accuracy)} meters`;

    }


    if (!cebuMap) {

        updateGpsStatus(
            'GPS location received, but the map is unavailable.'
        );

        return;

    }


    const currentPosition = [latitude, longitude];


    // Create or update user marker

    if (!userMarker) {

        userMarker = L.marker(currentPosition, {

            icon: userIcon,

            zIndexOffset: 1000

        }).addTo(cebuMap);


        userMarker.bindPopup(
            '<strong>Your Current Location</strong>'
        );

    } else {

        userMarker.setLatLng(currentPosition);

    }


    // Create or update accuracy circle

    if (!userAccuracyCircle) {

        userAccuracyCircle = L.circle(currentPosition, {

            radius: accuracy,

            color: '#0077B6',

            fillColor: '#0077B6',

            fillOpacity: 0.12,

            weight: 2

        }).addTo(cebuMap);

    } else {

        userAccuracyCircle.setLatLng(currentPosition);

        userAccuracyCircle.setRadius(accuracy);

    }


    // Center map only on first successful GPS fix

    if (!firstGpsFix) {

        cebuMap.setView(currentPosition, 16);

        userMarker.openPopup();

        firstGpsFix = true;

    }


    // Refresh Google Maps directions with current GPS

    updateGoogleMapsDirections();


    updateGpsStatus(
        'GPS tracking is active. Your location is being updated.'
    );


    updateGpsButtons();


    // Automatically update route if destination is selected

    if (selectedDestination && gpsTracking) {

        const now = Date.now();

        const movedEnough = hasMovedEnoughForRouteUpdate();

        const enoughTimePassed = now - lastRouteUpdate > 10000;


        if (movedEnough && enoughTimePassed) {

            drawRouteToDestination();

        }

    }

}


/* =========================================================
   6.5 CHECK USER MOVEMENT BEFORE ROUTE UPDATE
========================================================= */

function hasMovedEnoughForRouteUpdate() {

    if (!latestGpsPosition) {
        return false;
    }


    if (!lastRoutePosition) {
        return true;
    }


    const distance = cebuMap.distance(

        [
            lastRoutePosition.latitude,
            lastRoutePosition.longitude
        ],

        [
            latestGpsPosition.latitude,
            latestGpsPosition.longitude
        ]

    );


    // Refresh route after approximately 30 meters of movement

    return distance >= 30;

}


/* =========================================================
   6.6 CLEAR CURRENT ROUTE
========================================================= */

function clearRoute() {

    if (routeController) {

        routeController.abort();

        routeController = null;

    }


    if (routeLayer && cebuMap) {

        cebuMap.removeLayer(routeLayer);

        routeLayer = null;

    }

}


/* =========================================================
   6.7 DISTANCE CALCULATION
========================================================= */

function calculateDistance(lat1, lon1, lat2, lon2) {

    const earthRadius = 6371000;

    const toRadians = value => value * Math.PI / 180;

    const dLat = toRadians(lat2 - lat1);

    const dLon = toRadians(lon2 - lon1);


    const a =

        Math.sin(dLat / 2) ** 2 +

        Math.cos(toRadians(lat1)) *
        Math.cos(toRadians(lat2)) *

        Math.sin(dLon / 2) ** 2;


    const c = 2 * Math.atan2(
        Math.sqrt(a),
        Math.sqrt(1 - a)
    );


    return earthRadius * c;

}


/* =========================================================
   6.8 DRAW ROAD ROUTE
========================================================= */

async function drawRouteToDestination() {

    if (
        !cebuMap ||
        !latestGpsPosition ||
        !selectedDestination
    ) {

        return;

    }


    const origin = latestGpsPosition;

    const destination = selectedDestination;


    // Prevent fake driving routes across water

    if (requiresFerry(destination)) {

        clearRoute();

        updateGpsStatus(
            'This destination may require a ferry or boat transfer. Open Google Maps for travel directions.'
        );

        return;

    }


    // Check if coordinates are valid

    if (

        !validCoordinates(origin.latitude, origin.longitude) ||

        !validCoordinates(
            destination.latitude,
            destination.longitude
        )

    ) {

        return;

    }


    // OSRM coordinates must use longitude,latitude

    const routeCoordinates =

        `${origin.longitude},${origin.latitude};` +

        `${destination.longitude},${destination.latitude}`;


    const routeUrl =

        `${OSRM_ROUTE_URL}${routeCoordinates}` +

        '?overview=full&geometries=geojson&steps=true';


    clearRoute();


    routeController = new AbortController();

    const currentController = routeController;


    updateGpsStatus('Calculating road route...');


    try {

        const response = await fetch(routeUrl, {

            method: 'GET',

            signal: currentController.signal

        });


        if (!response.ok) {

            throw new Error('Route service unavailable.');

        }


        const data = await response.json();


        if (currentController !== routeController) {
            return;
        }


        if (
            data.code !== 'Ok' ||
            !data.routes ||
            !data.routes.length
        ) {

            throw new Error('No driving route found.');

        }


        const route = data.routes[0];

        const routePoints = route.geometry.coordinates.map(point => {

            return [point[1], point[0]];

        });


        routeLayer = L.polyline(routePoints, {

            color: '#0077B6',

            weight: 5,

            opacity: 0.85,

            lineCap: 'round',

            lineJoin: 'round'

        }).addTo(cebuMap);


        // Save last route update location

        lastRoutePosition = {

            latitude: origin.latitude,

            longitude: origin.longitude

        };


        lastRouteUpdate = Date.now();


        // Fit route into map

        const bounds = routeLayer.getBounds();

        if (userMarker) {

            bounds.extend(userMarker.getLatLng());

        }


        cebuMap.fitBounds(bounds, {

            padding: [40, 40],

            maxZoom: 15

        });


        const distanceKm = route.distance / 1000;

        const durationMinutes = Math.round(route.duration / 60);


        updateGpsStatus(

            `Road route ready: ${distanceKm.toFixed(1)} km · approximately ${durationMinutes} minutes. Follow road signs and local traffic rules.`

        );


    } catch (error) {

        if (error.name === 'AbortError') {
            return;
        }


        console.error('Route error:', error);


        updateGpsStatus(
            'Unable to calculate a road route. You can still use Google Maps directions.'
        );


        toast('Road route unavailable. Try Google Maps.');

    }

}


/* =========================================================
   6.9 GPS LOCATION ERROR
========================================================= */

function handleGpsError(error) {

    let message = 'Unable to retrieve your location.';


    switch (error.code) {

        case error.PERMISSION_DENIED:

            message =
                'Location permission was denied. Allow location access in your browser settings.';

            break;


        case error.POSITION_UNAVAILABLE:

            message =
                'Your location is currently unavailable. Please try again.';

            break;


        case error.TIMEOUT:

            message =
                'GPS request timed out. Please try again.';

            break;

    }


    updateGpsStatus(message);

    toast(message);


    if (error.code === error.PERMISSION_DENIED) {

        stopGpsTracking();

    }

}


/* =========================================================
   6.10 START GPS TRACKING
========================================================= */

function startGpsTracking() {

    if (!navigator.geolocation) {

        updateGpsStatus(
            'Your browser does not support GPS location services.'
        );

        toast('Geolocation is not supported by this browser.');

        return;

    }


    if (!cebuMap) {

        updateGpsStatus(
            'The interactive map is not available.'
        );

        return;

    }


    if (gpsTracking) {
        return;
    }


    gpsTracking = true;

    firstGpsFix = false;

    lastRouteUpdate = 0;

    lastRoutePosition = null;


    updateGpsButtons();

    updateGpsStatus('Requesting your current location...');


    gpsWatchId = navigator.geolocation.watchPosition(

        handleGpsSuccess,

        handleGpsError,

        {

            enableHighAccuracy: true,

            timeout: 20000,

            maximumAge: 3000

        }

    );

}


/* =========================================================
   6.11 CENTER MAP ON USER
========================================================= */

function centerOnUser() {

    if (!latestGpsPosition || !cebuMap) {

        toast('Your GPS location is not available yet.');

        return;

    }


    const latitude = latestGpsPosition.latitude;

    const longitude = latestGpsPosition.longitude;


    cebuMap.setView(

        [latitude, longitude],

        17,

        {

            animate: true

        }

    );


    if (userMarker) {

        userMarker.openPopup();

    }


    updateGpsStatus('Map centered on your current location.');

}


/* =========================================================
   6.12 STOP GPS TRACKING
========================================================= */

function stopGpsTracking() {

    if (gpsWatchId !== null) {

        navigator.geolocation.clearWatch(gpsWatchId);

        gpsWatchId = null;

    }


    gpsTracking = false;

    firstGpsFix = false;


    // Stop active route request

    if (routeController) {

        routeController.abort();

        routeController = null;

    }


    // Keep the last GPS marker and accuracy circle visible

    updateGpsStatus('GPS tracking has been stopped.');


    if (gpsAccuracy && latestGpsPosition) {

        gpsAccuracy.textContent =

            `Last recorded accuracy: approximately ${Math.round(latestGpsPosition.accuracy)} meters`;

    }


    updateGpsButtons();

}


/* =========================================================
   6.13 GPS BUTTON EVENTS
========================================================= */

startGpsButton?.addEventListener('click', () => {

    startGpsTracking();

});


centerGpsButton?.addEventListener('click', () => {

    centerOnUser();

});


stopGpsButton?.addEventListener('click', () => {

    stopGpsTracking();

});


/* =========================================================
   7. TRIP PLANNER
========================================================= */

const suggestions = {

    adventure:

        'Start with a nature stop such as Kawasan Falls, and leave enough time for travel between southern Cebu locations.',


    beach:

        'Consider a coastal or island-focused trip. Check ferry schedules and allow time for transfers to destinations such as Bantayan Island.',


    culture:

        'Begin with Cebu City heritage landmarks, then explore local food stops. Confirm opening times before visiting.',


    relax:

        'Choose a coastal destination, keep your schedule flexible, and check local weather and transport conditions.'

};


const tripForm = document.getElementById('tripForm');


tripForm?.addEventListener('submit', event => {

    event.preventDefault();


    const travelerName =

        document.getElementById('travelerName')?.value.trim() || '';


    const travelStyle =

        document.getElementById('travelStyle')?.value || 'adventure';


    const startDate =

        document.getElementById('startDate')?.value || '';


    const tripDays = Number(

        document.getElementById('tripDays')?.value

    );


    // Validate trip duration

    if (

        !Number.isInteger(tripDays) ||

        tripDays < 1 ||

        tripDays > 14

    ) {

        toast('Choose a trip length between 1 and 14 days.');

        return;

    }


    const resultTitle =

        document.getElementById('resultTitle');


    const resultDescription =

        document.getElementById('resultDescription');


    const resultDates =

        document.getElementById('resultDates');


    const itineraryResult =

        document.getElementById('itineraryResult');


    if (resultTitle) {

        resultTitle.textContent =

            `${travelerName ? travelerName + "'s " : 'Your '}${tripDays}-day Cebu trip suggestion`;

    }


    if (resultDescription) {

        const suggestion =

            suggestions[travelStyle] || suggestions.adventure;


        resultDescription.textContent =

            `${suggestion} For a ${tripDays}-day trip, prioritize a few nearby stops rather than rushing across the island.`;

    }


    if (resultDates) {

        resultDates.textContent = startDate

            ? `Preferred start date: ${startDate}`

            : 'No start date selected.';

    }


    if (itineraryResult) {

        itineraryResult.hidden = false;

        itineraryResult.scrollIntoView({

            behavior: 'smooth',

            block: 'nearest'

        });

    }


    toast('Your sample trip suggestion is ready.');

});


/* =========================================================
   8. AUTOMATIC FOOTER YEAR
========================================================= */

const currentYear = document.getElementById('currentYear');

if (currentYear) {

    currentYear.textContent = new Date().getFullYear();

}


/* =========================================================
   9. INITIALIZE GPS BUTTON STATES
========================================================= */

updateGpsButtons();


/* =========================================================
   10. INITIALIZATION MESSAGE
========================================================= */

console.log(
    'Smart Tourist Navigator JavaScript loaded successfully.'
);

if (cebuMap) {

    console.log(
        'Interactive Cebu homepage map initialized.'
    );

}

// Global Modals (Logout & Saves)
document.addEventListener('DOMContentLoaded', () => {
    // 1. LOGOUT MODAL
    const logoutModal = document.getElementById('logoutModal');
    const cancelLogout = document.getElementById('cancelLogout');
    const logoutLinks = document.querySelectorAll('a[href*="logout.php"]');

    logoutLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            if (this.closest('#logoutModal')) return; // Let the actual logout button work
            e.preventDefault();
            if (logoutModal) logoutModal.classList.add('is-open');
        });
    });

    if (cancelLogout) {
        cancelLogout.addEventListener('click', () => {
            if (logoutModal) logoutModal.classList.remove('is-open');
        });
    }

    // 2. YOUR SAVES MODAL
    const savesModal = document.getElementById('savesModal');
    const cancelSaves = document.getElementById('cancelSaves');
    const savesLinks = document.querySelectorAll('a[href*="saves.php"]');

    savesLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            // Ignore links inside the modal or if we are already on the saves page
            if (this.closest('#savesModal') || window.location.pathname.includes('saves.php')) return;

            // Only trigger for links in the dropdown or dashboard
            if (this.closest('.account-dropdown') || this.closest('.quick-actions') || this.closest('.stat-card')) {
                e.preventDefault();
                if (savesModal) savesModal.classList.add('is-open');
            }
        });
    });

    if (cancelSaves) {
        cancelSaves.addEventListener('click', () => {
            if (savesModal) savesModal.classList.remove('is-open');
        });
    }

    // Close modals when clicking the dark background
    window.addEventListener('click', (e) => {
        if (e.target.classList.contains('stn-modal-backdrop')) {
            e.target.classList.remove('is-open');
        }
    });
});
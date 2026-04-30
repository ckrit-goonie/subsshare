let map;  // Declare the map variable globally
let geocoder;  // Declare the geocoder variable globally

let sharedSubscriptions = [];

// Initialize and add the map
function initMap() {
    // The location for the center of the map (example: New York City)
    const defaultLocation = { lat: 40.7128, lng: -74.0060 }; // New York City
    map = new google.maps.Map(document.getElementById('map'), {
        zoom: 4,
        center: defaultLocation,
    });
    geocoder = new google.maps.Geocoder();

    // Add markers for shared subscriptions
    loadSharedSubscriptions();
    sharedSubscriptions.forEach(sub => {
        geocodeLocation(sub.location, sub.name, false); // Set centerMap to false
    });
}

// Function to geocode the user's input and update the map
function geocodeLocation(location, label = '', centerMap = false) {
    if (!geocoder) {
        console.error('Geocoder not initialized');
        return;
    }
    geocoder.geocode({ address: location }, function(results, status) {
        if (status === 'OK') {
            if (centerMap) {
                map.setCenter(results[0].geometry.location);
                map.setZoom(12); // Adjust zoom level as needed
            }
            const marker = new google.maps.Marker({
                map: map,
                position: results[0].geometry.location,
                title: label
            });

            // Optional: Add an InfoWindow to show more details when clicking on the marker
            if (label) {
                const infoWindow = new google.maps.InfoWindow({
                    content: `<h3>${label}</h3><p>${location}</p>`
                });
                marker.addListener('click', function() {
                    infoWindow.open(map, marker);
                });
            }
        } else {
            console.error('Geocode was not successful for the following reason: ' + status);
        }
    });
}

// Wrap the event listener code in a DOMContentLoaded event
document.addEventListener('DOMContentLoaded', function() {
    // Handle Preferences Form Submission
    const preferencesForm = document.getElementById('preferencesForm');
    if (preferencesForm) {
        preferencesForm.addEventListener('submit', function(e) {
            e.preventDefault();

            const location = document.getElementById('location').value;
            const subscription = document.getElementById('subscription').value;
            const sharingFrequency = document.getElementById('sharingFrequency').value;

            geocodeLocation(location);

            // Example logic for handling form submission
            alert(`Searching for ${subscription} sharers in ${location} with a ${sharingFrequency} sharing frequency.`);

            // Implement logic to update the map with relevant markers based on the user's input
        });
    }



    // Initialize forms
    initializeForms();
    updateSubscriptionList();
});

function initializeForms() {
    const preferencesForm = document.getElementById('preferencesForm');
    if (preferencesForm) {
        preferencesForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const location = document.getElementById('location').value;
            const subscription = document.getElementById('subscription').value;
            const sharingFrequency = document.getElementById('sharingFrequency').value;
            geocodeLocation(location, '', true); // Set centerMap to true
            console.log(`Searching for ${subscription} sharers in ${location} with a ${sharingFrequency} sharing frequency.`);
        });
    }

    
}

function saveSharedSubscriptions() {
    localStorage.setItem('sharedSubscriptions', JSON.stringify(sharedSubscriptions));
}

function loadSharedSubscriptions() {
    const saved = localStorage.getItem('sharedSubscriptions');
    if (saved) {
        sharedSubscriptions = JSON.parse(saved);
    }
}

function updateSubscriptionList() {
    const list = document.getElementById('subscriptionList');
    if (list) {
        list.innerHTML = '<h3>Shared Subscriptions</h3>';
        sharedSubscriptions.forEach((sub, index) => {
            list.innerHTML += `
                <div>
                    <h4>${sub.name}</h4>
                    <p>Type: ${sub.type}</p>
                    <p>Frequency: ${sub.frequency}</p>
                    <p>Location: ${sub.location}</p>
                    <p>Details: ${sub.details}</p>
                </div>
            `;
        });
    }
}

function clearForm() {
    document.getElementById('subscriptionForm').reset();
}

const locationInput = document.getElementById('location');
if (locationInput) {
    locationInput.addEventListener('input', function(e) {
        const location = e.target.value;
        if (location.length > 2) { // Only geocode if input is longer than 2 characters
            geocodeLocation(location, '', true);
        }
    });
}
if (sharedSubscriptions.length === 0) {
    new google.maps.Marker({
        position: map.getCenter(),
        map: map,
        title: "Welcome to Subsshare!"
    });
}

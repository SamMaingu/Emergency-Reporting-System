document.addEventListener('DOMContentLoaded', function () {
    // Initialize the map
    var map = L.map('map').setView([-6.81, 39.28], 13); // Default to Dar es Salaam

    // Add OpenStreetMap tiles
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
    }).addTo(map);

    var marker;

    // Function to update marker position
    function updateMarker(lat, lng) {
        if (marker) {
            marker.setLatLng([lat, lng]);
        } else {
            marker = L.marker([lat, lng], { draggable: true }).addTo(map);
            marker.on('dragend', function (event) {
                var position = marker.getLatLng();
                document.getElementById('latitude').value = position.lat;
                document.getElementById('longitude').value = position.lng;
            });
        }
        document.getElementById('latitude').value = lat;
        document.getElementById('longitude').value = lng;
    }

    // Try to get user's location
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(function (position) {
            var lat = position.coords.latitude;
            var lng = position.coords.longitude;
            map.setView([lat, lng], 15);
            updateMarker(lat, lng);
        }, function () {
            // Geolocation failed, use default
            updateMarker(-6.81, 39.28);
        });
    } else {
        // Geolocation not supported, use default
        updateMarker(-6.81, 39.28);
    }

    // Handle map clicks
    map.on('click', function (e) {
        updateMarker(e.latlng.lat, e.latlng.lng);
    });

    // Image preview
    var imagesInput = document.getElementById('images');
    var imagePreview = document.getElementById('image-preview');

    if (imagesInput) {
        imagesInput.addEventListener('change', function () {
            imagePreview.innerHTML = ''; // Clear previous previews
            if (this.files) {
                Array.from(this.files).forEach(file => {
                    if (file.type.startsWith('image/')) {
                        var reader = new FileReader();
                        reader.onload = function (e) {
                            var img = document.createElement('img');
                            img.src = e.target.result;
                            img.style.maxWidth = '100px';
                            img.style.margin = '5px';
                            img.style.borderRadius = '5px';
                            imagePreview.appendChild(img);
                        }
                        reader.readAsDataURL(file);
                    }
                });
            }
        });
    }
});

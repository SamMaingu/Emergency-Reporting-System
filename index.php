<?php
session_start();

// Set default language if not set
if (!isset($_SESSION['lang'])) {
    $_SESSION['lang'] = 'en';
}

// Handle language change
if (isset($_GET['lang'])) {
    $_SESSION['lang'] = $_GET['lang'] === 'sw' ? 'sw' : 'en';
    header('Location: index.php');
    exit;
}

// Load the selected language file
$lang = require_once 'lang/' . $_SESSION['lang'] . '.php';

// Include database configuration
require_once 'includes/config.php';

// Fetch departments for the dropdown
try {
    $stmt = $pdo->query("SELECT id, name FROM departments ORDER BY name");
    $departments = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $departments = [];
    error_log("Error fetching departments: " . $e->getMessage());
}

// Fetch categories for the dropdown
try {
    $stmt = $pdo->query("SELECT id, name FROM categories ORDER BY name");
    $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $categories = [];
    error_log("Error fetching categories: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="<?php echo $_SESSION['lang']; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $lang['page_title']; ?></title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.7.1/dist/leaflet.css" />
    <style>
        #map { height: 400px; width: 100%; }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light bg-light">
    <a class="navbar-brand" href="index.php">
        <img src="assets/images/logo.jpg" alt="Logo" height="40" class="d-inline-block align-top">
        <span class="ml-2 navbar-text"><?php echo $lang['navbar_brand']; ?></span>
    </a>
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ml-auto">
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown">
                    Language
                </a>
                <div class="dropdown-menu dropdown-menu-right">
                    <a class="dropdown-item" href="?lang=en">English</a>
                    <a class="dropdown-item" href="?lang=sw">Swahili</a>
                </div>
            </li>
        </ul>
    </div>
</nav>
<?php if (isset($_SESSION['success_message'])): ?>
    <div class="container mt-3">
        <div class="alert alert-success alert-dismissible fade show text-center" role="alert">
            <strong><?php echo $_SESSION['success_message']; ?></strong><br>
            Your Tracking ID: 
            <strong class="text-primary">
                <?php echo htmlspecialchars($_SESSION['tracking_id']); ?>
            </strong>
            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>
        </div>
    </div>

    <?php 
        unset($_SESSION['success_message']);
        unset($_SESSION['tracking_id']);
    ?>
<?php endif; ?>

<header class="hero-section text-white text-center">
    <div class="container">
        <h1 class="display-4"><?php echo $lang['report_emergency']; ?></h1>
        <p class="lead"><?php echo $lang['report_intro']; ?></p>
    </div>
</header>

<div class="container mt-5">
    <div class="row">
        <!-- Report Form -->
        <div class="col-md-8">
            <h2><?php echo $lang['report_emergency']; ?></h2>
            <form id="reportForm" action="submit_report.php" method="POST" enctype="multipart/form-data">
                <!-- Department -->
                <div class="form-group">
                    <label for="department"><?php echo $lang['responsible_department']; ?> *</label>
                    <select class="form-control" id="department" name="department_id" required>
                        <option value=""><?php echo $lang['select_department']; ?></option>
                        <?php foreach ($departments as $department): ?>
                            <option value="<?php echo htmlspecialchars($department['id']); ?>">
                                <?php echo htmlspecialchars($department['name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Category -->
                <div class="form-group">
                    <label for="category"><?php echo $lang['emergency_category']; ?> *</label>
                    <select class="form-control" id="category" name="category_id" required>
                        <option value=""><?php echo $lang['select_category']; ?></option>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?php echo htmlspecialchars($category['id']); ?>">
                                <?php echo htmlspecialchars($category['name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Priority -->
                <div class="form-group">
                    <label for="priority"><?php echo $lang['priority_level']; ?> *</label>
                    <select class="form-control" id="priority" name="priority" required>
                        <option value=""><?php echo $lang['select_priority']; ?></option>
                        <option value="High"><?php echo $lang['high_priority']; ?></option>
                        <option value="Medium"><?php echo $lang['medium_priority']; ?></option>
                        <option value="Low"><?php echo $lang['low_priority']; ?></option>
                    </select>
                </div>

                <!-- Description -->
                <div class="form-group">
                    <label for="description"><?php echo $lang['incident_description']; ?> *</label>
                    <textarea class="form-control" id="description" name="description" rows="4" required></textarea>
                </div>

                <!-- Images -->
                <div class="form-group">
                    <label for="images"><?php echo $lang['upload_evidence']; ?> <small class="text-muted">(<?php echo $lang['optional']; ?>)</small></label>
                    <input type="file" class="form-control-file" id="images" name="images[]" multiple accept="image/jpeg, image/png">
                </div>

                <hr>

                <!-- Map -->
                <h5><?php echo $lang['incident_location']; ?></h5>
                <p><?php echo $lang['pin_location']; ?></p>
                <div id="map" class="border mb-3"></div>
                <input type="hidden" id="latitude" name="latitude">
                <input type="hidden" id="longitude" name="longitude">

                <!-- Manual Location -->
                <div class="form-group">
                    <label for="manual_location"><?php echo $lang['manual_location']; ?> <small class="text-muted">(<?php echo $lang['optional']; ?>)</small></label>
                    <input type="text" class="form-control" id="manual_location" name="manual_location" placeholder="<?php echo $lang['manual_location_placeholder']; ?>">
                </div>

                <button type="submit" class="btn btn-primary btn-block"><?php echo $lang['submit_report']; ?></button>
            </form>
        </div>

        <!-- Track Report -->
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title"><?php echo $lang['track_report_status']; ?></h5>
                    <form action="track_report.php" method="GET">
                        <div class="form-group">
                            <label for="ticket_id"><?php echo $lang['enter_ticket_number']; ?></label>
                            <input type="text" class="form-control" id="ticket_id" name="ticket_id" placeholder="e.g., ERS-12345678" required>
                        </div>
                        <button type="submit" class="btn btn-secondary btn-block"><?php echo $lang['track_status']; ?></button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<footer class="bg-dark text-white text-center p-3 mt-5">
    <p><?php echo $lang['footer_text']; ?></p>
</footer>

<!-- JS Libraries -->
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

<!-- Leaflet JS -->
<script src="https://unpkg.com/leaflet@1.7.1/dist/leaflet.js"></script>

<!-- Initialize Leaflet Map -->
<script>
    var map = L.map('map').setView([-6.7924, 39.2083], 12); // Example: Dar es Salaam

    // Add OSM tiles
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/">OpenStreetMap</a>',
        maxZoom: 19
    }).addTo(map);

    // Click to drop marker and save coordinates
    var incidentMarker;
    map.on('click', function(e) {
        var lat = e.latlng.lat;
        var lng = e.latlng.lng;

        // Remove existing marker
        if (incidentMarker) {
            map.removeLayer(incidentMarker);
        }

        // Add new marker
        incidentMarker = L.marker([lat, lng]).addTo(map);

        // Fill hidden form fields
        document.getElementById('latitude').value = lat;
        document.getElementById('longitude').value = lng;
    });
</script>

</body>
<script>
    setTimeout(function() {
        $(".alert").alert('close');
    }, 5000);
</script>
</html>
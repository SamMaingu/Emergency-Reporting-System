<?php
session_start();
require_once 'includes/config.php'; // PDO connection

// Only allow POST request
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

// ----------------------------
// 1. Validate & Sanitize Input
// ----------------------------
$department_id   = $_POST['department_id'] ?? null;
$category_id     = $_POST['category_id'] ?? null;
$priority        = $_POST['priority'] ?? null;
$description     = trim($_POST['description'] ?? '');
$latitude        = $_POST['latitude'] ?? null;
$longitude       = $_POST['longitude'] ?? null;
$manual_location = trim($_POST['manual_location'] ?? null);

// Required field validation
if (
    empty($department_id) ||
    empty($category_id) ||
    empty($priority) ||
    empty($description) ||
    empty($latitude) ||
    empty($longitude)
) {
    $_SESSION['error_message'] = "Please fill all required fields and select location on map.";
    header("Location: index.php");
    exit;
}

// Validate priority
$allowed_priorities = ['High', 'Medium', 'Low'];
if (!in_array($priority, $allowed_priorities)) {
    $_SESSION['error_message'] = "Invalid priority selected.";
    header("Location: index.php");
    exit;
}

// Reporter IP
$reporter_ip = $_SERVER['REMOTE_ADDR'] ?? 'UNKNOWN';

// ----------------------------
// 2. Generate Unique Tracking ID
// ----------------------------
function generateTrackingID() {
    return 'ERS-' . strtoupper(bin2hex(random_bytes(4)));
}

$tracking_id = generateTrackingID();

// Ensure uniqueness
$stmt = $pdo->prepare("SELECT id FROM reports WHERE tracking_id = ?");
$stmt->execute([$tracking_id]);
while ($stmt->rowCount() > 0) {
    $tracking_id = generateTrackingID();
    $stmt->execute([$tracking_id]);
}

try {

    $pdo->beginTransaction();

    // ----------------------------
    // 3. Insert Into reports Table
    // ----------------------------
    $stmt = $pdo->prepare("
        INSERT INTO reports 
        (tracking_id, department_id, category_id, priority, description, latitude, longitude, manual_location, reporter_ip)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");

    $stmt->execute([
        $tracking_id,
        $department_id,
        $category_id,
        $priority,
        $description,
        $latitude,
        $longitude,
        !empty($manual_location) ? $manual_location : null,
        $reporter_ip
    ]);

    $report_id = $pdo->lastInsertId();

    // ----------------------------
    // 4. Handle Image Upload
    // ----------------------------
    if (!empty($_FILES['images']['name'][0])) {

        $upload_dir = "uploads/";

        // Create uploads folder if not exists
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }

        foreach ($_FILES['images']['tmp_name'] as $key => $tmp_name) {

            if ($_FILES['images']['error'][$key] === 0) {

                $file_name = $_FILES['images']['name'][$key];
                $file_tmp  = $_FILES['images']['tmp_name'][$key];
                $file_ext  = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

                $allowed_extensions = ['jpg', 'jpeg', 'png'];

                if (in_array($file_ext, $allowed_extensions)) {

                    $new_file_name = uniqid('img_') . '.' . $file_ext;
                    $file_path = $upload_dir . $new_file_name;

                    if (move_uploaded_file($file_tmp, $file_path)) {

                        $img_stmt = $pdo->prepare("
                            INSERT INTO report_images (report_id, file_path)
                            VALUES (?, ?)
                        ");

                        $img_stmt->execute([$report_id, $file_path]);
                    }
                }
            }
        }
    }

    $pdo->commit();

    // ----------------------------
    // 5. Success Message + Redirect
    // ----------------------------
    $_SESSION['success_message'] = "Incident submitted successfully!";
    $_SESSION['tracking_id'] = $tracking_id;

    header("Location: index.php");
    exit;

} 
catch (Exception $e) {

    $pdo->rollBack();

    $_SESSION['error_message'] = "Error submitting report. Please try again.";
    error_log("Submit Report Error: " . $e->getMessage());

    header("Location: index.php");
    exit;
}
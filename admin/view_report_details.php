<?php
$page_title = "Report Details";
require_once 'templates/header.php';
require_once '../includes/config.php';

$report_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$report_id) {
    header("location: view_reports.php?error=invalid_id");
    exit;
}

// Handle Status Update
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_status'])) {
    $new_status = $_POST['status'];
    try {
        $sql = "UPDATE reports SET status = ? WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$new_status, $report_id]);
        echo '<div class="alert alert-success">Status updated successfully!</div>';
    } catch (PDOException $e) {
        echo '<div class="alert alert-danger">Error updating status: ' . $e->getMessage() . '</div>';
    }
}

// Fetch report details
$sql = "SELECT r.*, d.name as department_name, c.name as category_name 
        FROM reports r 
        LEFT JOIN departments d ON r.department_id = d.id 
        LEFT JOIN categories c ON r.category_id = c.id 
        WHERE r.id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$report_id]);
$report = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$report) {
    echo "<div class='alert alert-danger'>Report not found.</div>";
    require_once 'templates/footer.php';
    exit;
}

// Fetch associated images
$images = $pdo->prepare("SELECT file_path FROM report_images WHERE report_id = ?");
$images->execute([$report_id]);
$report_images = $images->fetchAll(PDO::FETCH_ASSOC);

$statuses = ['Submitted', 'Under Review', 'Assigned', 'In Progress', 'Resolved', 'Rejected'];
?>

<div class="details-grid">
    <div class="details-main">
        <div class="table-container">
            <h2>Report #<?php echo htmlspecialchars($report['tracking_id']); ?></h2>
            <table>
                <tr><th>Department</th><td><?php echo htmlspecialchars($report['department_name']); ?></td></tr>
                <tr><th>Category</th><td><?php echo htmlspecialchars($report['category_name']); ?></td></tr>
                <tr><th>Priority</th><td><?php echo htmlspecialchars($report['priority']); ?></td></tr>
                <tr><th>Status</th><td><span class="status-badge status-<?php echo strtolower(str_replace(' ', '-', $report['status'])); ?>"><?php echo htmlspecialchars($report['status']); ?></span></td></tr>
                <tr><th>Date Submitted</th><td><?php echo htmlspecialchars($report['created_at']); ?></td></tr>
                <tr><th>Description</th><td><?php echo nl2br(htmlspecialchars($report['description'])); ?></td></tr>
                <tr><th>Manual Location</th><td><?php echo htmlspecialchars($report['manual_location'] ?? 'Not provided'); ?></td></tr>
                <tr><th>Reporter IP</th><td><?php echo htmlspecialchars($report['reporter_ip']); ?></td></tr>
            </table>
        </div>

        <?php if (!empty($report_images)): ?>
        <div class="table-container">
            <h2>Uploaded Images</h2>
            <div class="image-gallery">
                <?php foreach($report_images as $image): ?>
                    <a href="../uploads/<?php echo htmlspecialchars($image['file_path']); ?>" target="_blank">
                        <img src="../uploads/<?php echo htmlspecialchars($image['file_path']); ?>" alt="Report Image">
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <div class="details-sidebar">
        <div class="table-container">
            <h2>Update Status</h2>
            <form action="" method="post">
                <div class="form-group">
                    <label for="status">Change Status</label>
                    <select name="status" id="status">
                        <?php foreach($statuses as $s) echo "<option value='$s' ".($report['status'] == $s ? 'selected' : '').">$s</option>"; ?>
                    </select>
                </div>
                <button type="submit" name="update_status" class="btn">Update</button>
            </form>
        </div>
        <div class="table-container">
            <h2>Incident Location</h2>
            <div id="map" style="height: 300px; width: 100%;"></div>
        </div>
    </div>
</div>

<style>
.details-grid { display: grid; grid-template-columns: 2fr 1fr; gap: 20px; }
.image-gallery { display: flex; gap: 10px; flex-wrap: wrap; }
.image-gallery img { max-width: 150px; border: 1px solid #ddd; border-radius: 4px; }
.status-badge { padding: 5px 10px; border-radius: 12px; color: #fff; font-weight: bold; }
.status-submitted { background-color: #007bff; }
.status-under-review { background-color: #ffc107; color: #000; }
.status-in-progress, .status-assigned { background-color: #fd7e14; }
.status-resolved { background-color: #28a745; }
.status-rejected { background-color: #dc3545; }
@media (max-width: 992px) { .details-grid { grid-template-columns: 1fr; } }
</style>

<script>
function initMap() {
    const location = { lat: <?php echo $report['latitude']; ?>, lng: <?php echo $report['longitude']; ?> };
    const map = new google.maps.Map(document.getElementById("map"), {
        zoom: 15,
        center: location,
    });
    const marker = new google.maps.Marker({
        position: location,
        map: map,
    });
}
</script>
<script async defer src="https://maps.googleapis.com/maps/api/js?key=<?php echo GOOGLE_MAPS_API_KEY; ?>&callback=initMap"></script>

<?php require_once 'templates/footer.php'; ?>

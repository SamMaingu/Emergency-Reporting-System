<?php
$page_title = "View All Reports";
require_once 'templates/header.php';
require_once '../includes/config.php';

// --- Fetch data for filter dropdowns ---
$departments = $pdo->query("SELECT id, name FROM departments ORDER BY name ASC")->fetchAll(PDO::FETCH_ASSOC);
$categories = $pdo->query("SELECT id, name FROM categories ORDER BY name ASC")->fetchAll(PDO::FETCH_ASSOC);
$priorities = ['High', 'Medium', 'Low'];
$statuses = ['Submitted', 'Under Review', 'Assigned', 'In Progress', 'Resolved', 'Rejected'];


// --- Build the Query with Filters ---
$sql = "SELECT r.id, r.tracking_id, d.name as department_name, c.name as category_name, r.priority, r.status, r.created_at 
        FROM reports r
        LEFT JOIN departments d ON r.department_id = d.id
        LEFT JOIN categories c ON r.category_id = c.id
        WHERE 1=1"; // Start WHERE clause

$params = [];
if (!empty($_GET['department'])) {
    $sql .= " AND r.department_id = ?";
    $params[] = $_GET['department'];
}
if (!empty($_GET['category'])) {
    $sql .= " AND r.category_id = ?";
    $params[] = $_GET['category'];
}
if (!empty($_GET['priority'])) {
    $sql .= " AND r.priority = ?";
    $params[] = $_GET['priority'];
}
if (!empty($_GET['status'])) {
    $sql .= " AND r.status = ?";
    $params[] = $_GET['status'];
}

$sql .= " ORDER BY r.created_at DESC";

// --- Execute Query ---
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$reports = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<div class="form-container">
    <h2>Filter Reports</h2>
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="get" class="filter-form">
        <div class="form-group">
            <label for="department">Department</label>
            <select name="department" id="department">
                <option value="">All</option>
                <?php foreach ($departments as $dept) echo "<option value='{$dept['id']}' " . (($_GET['department'] ?? '') == $dept['id'] ? 'selected' : '') . ">" . htmlspecialchars($dept['name']) . "</option>"; ?>
            </select>
        </div>
        <div class="form-group">
            <label for="category">Category</label>
            <select name="category" id="category">
                <option value="">All</option>
                <?php foreach ($categories as $cat) echo "<option value='{$cat['id']}' " . (($_GET['category'] ?? '') == $cat['id'] ? 'selected' : '') . ">" . htmlspecialchars($cat['name']) . "</option>"; ?>
            </select>
        </div>
        <div class="form-group">
            <label for="priority">Priority</label>
            <select name="priority" id="priority">
                <option value="">All</-option>
                <?php foreach ($priorities as $p) echo "<option value='$p' " . (($_GET['priority'] ?? '') == $p ? 'selected' : '') . ">$p</option>"; ?>
            </select>
        </div>
        <div class="form-group">
            <label for="status">Status</label>
            <select name="status" id="status">
                <option value="">All</option>
                <?php foreach ($statuses as $s) echo "<option value='$s' " . (($_GET['status'] ?? '') == $s ? 'selected' : '') . ">$s</option>"; ?>
            </select>
        </div>
        <button type="submit" class="btn">Filter</button>
        <a href="view_reports.php" class="btn btn-danger">Clear</a>
    </form>
</div>

<div class="table-container">
    <h2>All Reports (<?php echo count($reports); ?> found)</h2>
    <table>
        <thead>
            <tr>
                <th>Tracking ID</th>
                <th>Department</th>
                <th>Category</th>
                <th>Priority</th>
                <th>Status</th>
                <th>Date Submitted</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($reports)): ?>
                <tr><td colspan="7">No reports found matching your criteria.</td></tr>
            <?php else: ?>
                <?php foreach($reports as $report): ?>
                <tr>
                    <td><?php echo htmlspecialchars($report['tracking_id']); ?></td>
                    <td><?php echo htmlspecialchars($report['department_name'] ?? 'N/A'); ?></td>
                    <td><?php echo htmlspecialchars($report['category_name'] ?? 'N/A'); ?></td>
                    <td><?php echo htmlspecialchars($report['priority']); ?></td>
                    <td><?php echo htmlspecialchars($report['status']); ?></td>
                    <td><?php echo htmlspecialchars($report['created_at']); ?></td>
                    <td class="actions">
                        <a href="view_report_details.php?id=<?php echo $report['id']; ?>" class="btn">View Details</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<style>.filter-form { display: flex; gap: 15px; align-items: flex-end; } .filter-form .form-group { flex: 1; }</style>

<?php
require_once 'templates/footer.php';
?>

<?php
$page_title = "Edit Department";
require_once 'templates/header.php';
require_once '../includes/config.php';

$message = '';
$department_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$department_name = '';

// If no ID is provided or it's invalid, redirect
if (!$department_id) {
    header("location: manage_departments.php");
    exit;
}

// Handle the form submission for updating the department
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_department'])) {
    $new_name = trim($_POST['name']);
    
    if (!empty($new_name)) {
        try {
            $sql = "UPDATE departments SET name = :name WHERE id = :id";
            $stmt = $pdo->prepare($sql);
            if ($stmt->execute([':name' => $new_name, ':id' => $department_id])) {
                // Redirect back to the main management page on success
                header("location: manage_departments.php?update=success");
                exit;
            }
        } catch (PDOException $e) {
            $message = '<div class="alert alert-danger">Error updating department: ' . $e->getMessage() . '</div>';
        }
    } else {
        $message = '<div class="alert alert-warning">Department name cannot be empty.</div>';
    }
}

// Fetch the current department's data to populate the form
try {
    $sql = "SELECT name FROM departments WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $department_id]);
    if ($stmt->rowCount() == 1) {
        $department = $stmt->fetch(PDO::FETCH_ASSOC);
        $department_name = $department['name'];
    } else {
        // If no department is found with that ID, redirect
        header("location: manage_departments.php?error=notfound");
        exit;
    }
} catch (PDOException $e) {
    // A more graceful error handling would be better in production
    die("ERROR: Could not load department data. " . $e->getMessage());
}
?>

<?php if (!empty($message)) echo $message; ?>

<div class="form-container">
    <h2>Edit Department</h2>
    <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?id=<?php echo $department_id; ?>" method="post">
        <div class="form-group">
            <label for="name">Department Name</label>
            <input type="text" name="name" id="name" value="<?php echo htmlspecialchars($department_name); ?>" required>
        </div>
        <button type="submit" name="update_department" class="btn">Update Department</button>
        <a href="manage_departments.php" class="btn btn-danger">Cancel</a>
    </form>
</div>

<?php
require_once 'templates/footer.php';
?>

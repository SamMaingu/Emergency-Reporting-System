<?php
$page_title = "Manage Departments";
require_once 'templates/header.php';
require_once '../includes/config.php'; // Database connection

$message = ''; // To store feedback messages

// --- Handle Form Submissions (Add, Edit, Delete) ---

// ADD a new department
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_department'])) {
    $name = trim($_POST['name']);
    if (!empty($name)) {
        try {
            $sql = "INSERT INTO departments (name) VALUES (:name)";
            $stmt = $pdo->prepare($sql);
            if ($stmt->execute([':name' => $name])) {
                $message = '<div class="alert alert-success">Department added successfully!</div>';
            }
        } catch (PDOException $e) {
            $message = '<div class="alert alert-danger">Error: Could not add department. ' . $e->getMessage() . '</div>';
        }
    } else {
        $message = '<div class="alert alert-warning">Department name cannot be empty.</div>';
    }
}

// DELETE a department
if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET['delete'])) {
    $id_to_delete = $_GET['delete'];
    try {
        $sql = "DELETE FROM departments WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        if ($stmt->execute([':id' => $id_to_delete])) {
            $message = '<div class="alert alert-success">Department deleted successfully!</div>';
        }
    } catch (PDOException $e) {
        $message = '<div class="alert alert-danger">Error: Could not delete department. ' . $e->getMessage() . '</div>';
    }
}


// --- Fetch Data for Display ---

// Fetch all departments
$departments = [];
try {
    $sql = "SELECT id, name, created_at FROM departments ORDER BY name ASC";
    $stmt = $pdo->query($sql);
    $departments = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $message .= '<div class="alert alert-danger">Error fetching departments: ' . $e->getMessage() . '</div>';
}
?>

<?php if(!empty($message)) echo $message; ?>

<!-- Add/Edit Department Form -->
<div class="form-container">
    <h2>Add New Department</h2>
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
        <div class="form-group">
            <label for="name">Department Name</label>
            <input type="text" name="name" id="name" required>
        </div>
        <button type="submit" name="add_department" class="btn">Add Department</button>
    </form>
</div>

<!-- Departments Table -->
<div class="table-container">
    <h2>Existing Departments</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Date Created</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($departments)): ?>
                <tr>
                    <td colspan="4">No departments found.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($departments as $department): ?>
                <tr>
                    <td><?php echo htmlspecialchars($department['id']); ?></td>
                    <td><?php echo htmlspecialchars($department['name']); ?></td>
                    <td><?php echo htmlspecialchars($department['created_at']); ?></td>
                    <td class="actions">
                        <a href="edit_department.php?id=<?php echo $department['id']; ?>" class="btn">Edit</a>
                        <a href="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>?delete=<?php echo $department['id']; ?>" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this department? This might affect related records.');">Delete</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php
require_once 'templates/footer.php';
?>

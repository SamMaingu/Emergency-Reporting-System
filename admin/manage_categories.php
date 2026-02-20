<?php
$page_title = "Manage Categories";
require_once 'templates/header.php';
require_once '../includes/config.php';

$message = ''; // To store feedback messages

// --- Handle Form Submissions (Add, Delete) ---

// ADD a new category
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_category'])) {
    $name = trim($_POST['name']);
    if (!empty($name)) {
        try {
            $sql = "INSERT INTO categories (name) VALUES (:name)";
            $stmt = $pdo->prepare($sql);
            if ($stmt->execute([':name' => $name])) {
                $message = '<div class="alert alert-success">Category added successfully!</div>';
            }
        } catch (PDOException $e) {
            $message = '<div class="alert alert-danger">Error: Could not add category. ' . $e->getMessage() . '</div>';
        }
    } else {
        $message = '<div class="alert alert-warning">Category name cannot be empty.</div>';
    }
}

// DELETE a category
if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET['delete'])) {
    $id_to_delete = $_GET['delete'];
    try {
        $sql = "DELETE FROM categories WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        if ($stmt->execute([':id' => $id_to_delete])) {
            $message = '<div class="alert alert-success">Category deleted successfully!</div>';
        }
    } catch (PDOException $e) {
        $message = '<div class="alert alert-danger">Error: Could not delete category. ' . $e->getMessage() . '</div>';
    }
}


// --- Fetch Data for Display ---
$categories = [];
try {
    $sql = "SELECT id, name, created_at FROM categories ORDER BY name ASC";
    $stmt = $pdo->query($sql);
    $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $message .= '<div class="alert alert-danger">Error fetching categories: ' . $e->getMessage() . '</div>';
}
?>

<?php if(!empty($message)) echo $message; ?>

<!-- Add Category Form -->
<div class="form-container">
    <h2>Add New Category</h2>
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
        <div class="form-group">
            <label for="name">Category Name</label>
            <input type="text" name="name" id="name" required>
        </div>
        <button type="submit" name="add_category" class="btn">Add Category</button>
    </form>
</div>

<!-- Existing Categories Table -->
<div class="table-container">
    <h2>Existing Categories</h2>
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
            <?php if (empty($categories)): ?>
                <tr>
                    <td colspan="4">No categories found.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($categories as $category): ?>
                <tr>
                    <td><?php echo htmlspecialchars($category['id']); ?></td>
                    <td><?php echo htmlspecialchars($category['name']); ?></td>
                    <td><?php echo htmlspecialchars($category['created_at']); ?></td>
                    <td class="actions">
                        <a href="edit_category.php?id=<?php echo $category['id']; ?>" class="btn">Edit</a>
                        <a href="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>?delete=<?php echo $category['id']; ?>" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this category?');">Delete</a>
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

<?php
$page_title = "Edit Category";
require_once 'templates/header.php';
require_once '../includes/config.php';

$message = '';
$category_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$category_name = '';

// If no ID is provided or it's invalid, redirect
if (!$category_id) {
    header("location: manage_categories.php");
    exit;
}

// Handle the form submission for updating the category
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_category'])) {
    $new_name = trim($_POST['name']);
    
    if (!empty($new_name)) {
        try {
            $sql = "UPDATE categories SET name = :name WHERE id = :id";
            $stmt = $pdo->prepare($sql);
            if ($stmt->execute([':name' => $new_name, ':id' => $category_id])) {
                // Redirect back to the main management page on success
                header("location: manage_categories.php?update=success");
                exit;
            }
        } catch (PDOException $e) {
            $message = '<div class="alert alert-danger">Error updating category: ' . $e->getMessage() . '</div>';
        }
    } else {
        $message = '<div class="alert alert-warning">Category name cannot be empty.</div>';
    }
}

// Fetch the current category's data to populate the form
try {
    $sql = "SELECT name FROM categories WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $category_id]);
    if ($stmt->rowCount() == 1) {
        $category = $stmt->fetch(PDO::FETCH_ASSOC);
        $category_name = $category['name'];
    } else {
        // If no category is found with that ID, redirect
        header("location: manage_categories.php?error=notfound");
        exit;
    }
} catch (PDOException $e) {
    die("ERROR: Could not load category data. " . $e->getMessage());
}
?>

<?php if (!empty($message)) echo $message; ?>

<div class="form-container">
    <h2>Edit Category</h2>
    <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?id=<?php echo $category_id; ?>" method="post">
        <div class="form-group">
            <label for="name">Category Name</label>
            <input type="text" name="name" id="name" value="<?php echo htmlspecialchars($category_name); ?>" required>
        </div>
        <button type="submit" name="update_category" class="btn">Update Category</button>
        <a href="manage_categories.php" class="btn btn-danger">Cancel</a>
    </form>
</div>

<?php
require_once 'templates/footer.php';
?>

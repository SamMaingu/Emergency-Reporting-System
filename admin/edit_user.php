<?php
$page_title = "Edit User";
require_once 'templates/header.php';
require_once '../includes/config.php';

$message = '';
$user_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$user_id) {
    header("location: manage_users.php?error=invalid_id");
    exit;
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_user'])) {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $role = $_POST['role'];
    $department_id = filter_input(INPUT_POST, 'department_id', FILTER_VALIDATE_INT);

    if (empty($username) || empty($email) || empty($role)) {
        $message = '<div class="alert alert-warning">Username, email, and role are required.</div>';
    } elseif ($role === 'Department' && empty($department_id)) {
        $message = '<div class="alert alert-warning">A department must be selected for this role.</div>';
    } else {
        $sql_department_id = ($role === 'Administrator') ? null : $department_id;
        
        try {
            if (!empty($password)) {
                // Update with new password
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $sql = "UPDATE users SET username = ?, email = ?, password = ?, role = ?, department_id = ? WHERE id = ?";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([$username, $email, $hashed_password, $role, $sql_department_id, $user_id]);
            } else {
                // Update without changing password
                $sql = "UPDATE users SET username = ?, email = ?, role = ?, department_id = ? WHERE id = ?";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([$username, $email, $role, $sql_department_id, $user_id]);
            }
            $message = '<div class="alert alert-success">User updated successfully!</div>';
        } catch (PDOException $e) {
            if ($e->errorInfo[1] === 1062) {
                $message = '<div class="alert alert-danger">Error: A user with that username or email already exists.</div>';
            } else {
                $message = '<div class="alert alert-danger">Error updating user: ' . $e->getMessage() . '</div>';
            }
        }
    }
}

// Fetch data for the form
$user = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$user->execute([$user_id]);
$user_data = $user->fetch(PDO::FETCH_ASSOC);

if (!$user_data) {
    header("location: manage_users.php?error=notfound");
    exit;
}

$departments = $pdo->query("SELECT id, name FROM departments ORDER BY name ASC")->fetchAll(PDO::FETCH_ASSOC);
?>

<?php if(!empty($message)) echo $message; ?>

<div class="form-container">
    <h2>Edit User: <?php echo htmlspecialchars($user_data['username']); ?></h2>
    <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?id=<?php echo $user_id; ?>" method="post" id="user-form">
        <div class="form-group">
            <label for="username">Username</label>
            <input type="text" name="username" id="username" value="<?php echo htmlspecialchars($user_data['username']); ?>" required>
        </div>
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" name="email" id="email" value="<?php echo htmlspecialchars($user_data['email']); ?>" required>
        </div>
        <div class="form-group">
            <label for="password">New Password</label>
            <input type="password" name="password" id="password">
            <small>Leave blank to keep the current password.</small>
        </div>
        <div class="form-group">
            <label for="role">Role</label>
            <select name="role" id="role" required>
                <option value="Administrator" <?php echo ($user_data['role'] === 'Administrator') ? 'selected' : ''; ?>>Administrator</option>
                <option value="Department" <?php echo ($user_data['role'] === 'Department') ? 'selected' : ''; ?>>Department</option>
            </select>
        </div>
        <div class="form-group" id="department-group">
            <label for="department_id">Department</label>
            <select name="department_id" id="department_id">
                <option value="">-- Select Department --</option>
                <?php foreach ($departments as $dept): ?>
                    <option value="<?php echo $dept['id']; ?>" <?php echo ($user_data['department_id'] == $dept['id']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($dept['name']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <button type="submit" name="update_user" class="btn">Update User</button>
        <a href="manage_users.php" class="btn btn-danger">Cancel</a>
    </form>
</div>

<script>
    document.getElementById('role').addEventListener('change', function() {
        var departmentGroup = document.getElementById('department-group');
        departmentGroup.style.display = (this.value === 'Department') ? 'block' : 'none';
    });
    document.getElementById('role').dispatchEvent(new Event('change'));
</script>

<?php require_once 'templates/footer.php'; ?>

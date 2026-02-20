<?php
$page_title = "Manage Users";
require_once 'templates/header.php';
require_once '../includes/config.php';

$message = ''; // For feedback messages

// --- Handle Form Submissions ---

// ADD a new user
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_user'])) {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $role = $_POST['role'];
    $department_id = filter_input(INPUT_POST, 'department_id', FILTER_VALIDATE_INT);

    // Validation
    if (empty($username) || empty($email) || empty($password) || empty($role)) {
        $message = '<div class="alert alert-warning">Please fill in all required fields.</div>';
    } elseif ($role === 'Department' && empty($department_id)) {
        $message = '<div class="alert alert-warning">A department must be selected for Department users.</div>';
    } else {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $sql_department_id = ($role === 'Administrator') ? null : $department_id;

        try {
            $sql = "INSERT INTO users (username, email, password, role, department_id) VALUES (?, ?, ?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            if ($stmt->execute([$username, $email, $hashed_password, $role, $sql_department_id])) {
                $message = '<div class="alert alert-success">User created successfully!</div>';
            }
        } catch (PDOException $e) {
            if ($e->errorInfo[1] === 1062) { // Duplicate entry
                $message = '<div class="alert alert-danger">Error: A user with that username or email already exists.</div>';
            } else {
                $message = '<div class="alert alert-danger">Error creating user: ' . $e->getMessage() . '</div>';
            }
        }
    }
}

// DELETE a user
if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET['delete'])) {
    $id_to_delete = $_GET['delete'];
    if ($id_to_delete == $_SESSION['admin_id']) {
        $message = '<div class="alert alert-danger">Action denied: You cannot delete your own account.</div>';
    } else {
        try {
            $sql = "DELETE FROM users WHERE id = ?";
            $stmt = $pdo->prepare($sql);
            if ($stmt->execute([$id_to_delete])) {
                $message = '<div class="alert alert-success">User deleted successfully.</div>';
            }
        } catch (PDOException $e) {
            $message = '<div class="alert alert-danger">Error deleting user: ' . $e->getMessage() . '</div>';
        }
    }
}

// --- Fetch Data from DB ---
$users = $pdo->query("SELECT u.id, u.username, u.email, u.role, d.name as department_name 
                      FROM users u 
                      LEFT JOIN departments d ON u.department_id = d.id 
                      ORDER BY u.username ASC")->fetchAll(PDO::FETCH_ASSOC);

$departments = $pdo->query("SELECT id, name FROM departments ORDER BY name ASC")->fetchAll(PDO::FETCH_ASSOC);
?>

<?php if(!empty($message)) echo $message; ?>

<div class="form-container">
    <h2>Add New User</h2>
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" id="user-form">
        <div class="form-group">
            <label for="username">Username</label>
            <input type="text" name="username" id="username" required>
        </div>
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" name="email" id="email" required>
        </div>
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" name="password" id="password" required>
        </div>
        <div class="form-group">
            <label for="role">Role</label>
            <select name="role" id="role" required>
                <option value="Administrator">Administrator</option>
                <option value="Department" selected>Department</option>
            </select>
        </div>
        <div class="form-group" id="department-group">
            <label for="department_id">Department</label>
            <select name="department_id" id="department_id">
                <option value="">-- Select Department --</option>
                <?php foreach ($departments as $dept): ?>
                    <option value="<?php echo $dept['id']; ?>"><?php echo htmlspecialchars($dept['name']); ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <button type="submit" name="add_user" class="btn">Add User</button>
    </form>
</div>

<div class="table-container">
    <h2>Existing Users</h2>
    <table>
        <thead>
            <tr>
                <th>Username</th>
                <th>Email</th>
                <th>Role</th>
                <th>Department</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($users as $user): ?>
            <tr>
                <td><?php echo htmlspecialchars($user['username']); ?></td>
                <td><?php echo htmlspecialchars($user['email']); ?></td>
                <td><?php echo htmlspecialchars($user['role']); ?></td>
                <td><?php echo htmlspecialchars($user['department_name'] ?? 'N/A'); ?></td>
                <td class="actions">
                    <a href="edit_user.php?id=<?php echo $user['id']; ?>" class="btn">Edit</a>
                    <a href="?delete=<?php echo $user['id']; ?>" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this user?');">Delete</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<script>
    // Show/hide department dropdown based on selected role
    document.getElementById('role').addEventListener('change', function() {
        var departmentGroup = document.getElementById('department-group');
        if (this.value === 'Department') {
            departmentGroup.style.display = 'block';
        } else {
            departmentGroup.style.display = 'none';
        }
    });
    // Trigger change on page load
    document.getElementById('role').dispatchEvent(new Event('change'));
</script>

<?php require_once 'templates/footer.php'; ?>

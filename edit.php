<?php
require_once 'DatabaseMySQL.php';

$db = Database::getInstance();

// Get user ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid user ID");
}

$id = (int) $_GET['id'];

// Fetch user data
$stmt = $db->query("SELECT * FROM users WHERE id = ?", [$id]);
$user = $stmt->fetch();

if (!$user) {
    die("User not found");
}

// Handle form submission
if (isset($_POST['update'])) {

    $name  = htmlspecialchars(trim($_POST['name']));
    $email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);

    if (!empty($name) && filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $updateSql = "UPDATE users SET name = ?, email = ? WHERE id = ?";
        $updated = $db->query($updateSql, [$name, $email, $id]);

        if ($updated) {
            // ✅ Bonus: redirect after update
            header("Location: read.php?updated=1");
            exit;
        } else {
            $error = "Update failed";
        }

    } else {
        $error = "Invalid name or email";
    }
}
?>

<h2>Edit User</h2>

<form method="post">
    <label>Name:</label>
    <input type="text" name="name" required minlength="3"
           value="<?php echo htmlspecialchars($user['name']); ?>">

    <label>Email:</label>
    <input type="email" name="email" required
           value="<?php echo htmlspecialchars($user['email']); ?>">

    <button type="submit" name="update">Update User</button>
</form>

<?php if (!empty($error)): ?>
    <p style="color:red;"><?php echo htmlspecialchars($error); ?></p>
<?php endif; ?>

<form method="post" action="">
    <label>Name:</label>
    <input type="text" name="name" required minlength="3">

    <label>Email:</label>
    <input type="email" name="email" required>

    <button type="submit" name="submit">Create User</button>
</form>

<?php
require_once 'DatabaseMySQL.php';

if (isset($_POST['submit'])) {

    $name  = htmlspecialchars(trim($_POST['name']));
    $email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);

    if (!empty($name) && filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $db = Database::getInstance();
        $sql = "INSERT INTO contacts (name, email) VALUES (?, ?)";
        $result = $db->query($sql, [$name, $email]);

        if ($result) {
            echo "<p style='color:green;'>User created successfully!</p>";
        } else {
            echo "<p style='color:red;'>Failed to create user.</p>";
        }

    } else {
        echo "<p style='color:red;'>Please enter valid data.</p>";
    }
}
?>

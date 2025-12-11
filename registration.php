<?php
// Initialize variables

$name = $email = $password = $confirm_password = "";
$errors = [];
$success_message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize input
    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"];
    $confirm_password = $_POST["confirm_password"];

    // Validate input
    if (empty($name)) $errors[] = "Name is required.";
    if (empty($email)) {
        $errors[] = "Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format.";
    }
    if (empty($password)) {
        $errors[] = "Password is required.";
    } elseif (strlen($password) < 8 || !preg_match("/[\W]/", $password)) {
        $errors[] = "Password must be at least 8 characters and include a special character.";
    }
    if ($password !== $confirm_password) $errors[] = "Passwords do not match.";

    // Proceed if no errors
    if (empty($errors)) {
        $user_file = "users.json";

        // Ensure file exists
        if (!file_exists($user_file)) {
            if (file_put_contents($user_file, json_encode([])) === false) {
                $errors[] = "Unable to create user data file.";
            }
        }

        // Read existing users
        $json_data = file_get_contents($user_file);
        if ($json_data === false) {
            $errors[] = "Error reading user data file.";
        } else {
            $users = json_decode($json_data, true);
            if (!is_array($users)) $users = [];

            // Hash password
            $hashed_password = password_hash("mypassword", PASSWORD_DEFAULT);

            // Create new user
            $new_user = [
                "name" => $name,
                "email" => $email,
                "password" => $hashed_password
            ];

            // Add user and save
            $users[] = $new_user;
            $new_json = json_encode($users, JSON_PRETTY_PRINT);
            if (file_put_contents($user_file, $new_json) === false) {
                $errors[] = "Error writing to user data file.";
            } else {
                $success_message = "Registration successful!";
                $name = $email = $password = $confirm_password = "";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Registration</title>
</head>
<body>
    <h2>Register</h2>
    <form method="POST" action="">
        <label>Name:</label><br>
        <input type="text" name="name" value="<?= htmlspecialchars($name) ?>"><br><br>

        <label>Email:</label><br>
        <input type="email" name="email" value="<?= htmlspecialchars($email) ?>"><br><br>

        <label>Password:</label><br>
        <input type="password" name="password"><br><br>

        <label>Confirm Password:</label><br>
        <input type="password" name="confirm_password"><br><br>

        <input type="submit" value="Register">
    </form>

    <!-- Display errors -->
    <?php if (!empty($errors)): ?>
        <div style="color:red;">
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?= $error ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <!-- Display success -->
    <?php if (!empty($success_message)): ?>
        <div style="color:green;">
            <?= $success_message ?>
        </div>
    <?php endif; ?>
</body>
</html>

<?php 
$errors = [];
$success = ""; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST["name"];
    $email = $_POST["email"];
    $password = $_POST["password"];
    $confirm_password = $_POST["confirm_password"];

    // Validate name 
    if (empty($name)) {
        $errors['name'] = "Name is required";
    } elseif (!preg_match("/^[A-Za-z\s]+$/", $name)) {
        $errors['name'] = "Name must contain only letters";
    }

    // Validate email 
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Invalid email format";
    }

    // Validate password 
    if (strlen($password) < 8) {
        $errors['password'] = "Password must be at least 8 characters";
    } elseif (!preg_match("/[!@#$%^&*]/", $password)) {
        $errors['password'] = "Password must include at least one special character";
    }

    // Confirm password 
    if ($password !== $confirm_password) {
        $errors['confirm_password'] = "Passwords do not match";
    }

    // If no validation errors 
    if (empty($errors)) {

        // File path 
        $file = "users.json";

        // Create file if it does not exist 
        if (!file_exists($file)) {
            file_put_contents($file, "[]");
        }

        // Read existing users 
        $jsonData = file_get_contents($file);
        $users = json_decode($jsonData, true);

        if (!is_array($users)) {
            $users = [];
        }

        // Hash password 
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        // New user entry 
        $newUser = [
            "name" => $name,
            "email" => $email,
            "password" => $hashedPassword
        ];

        // Add user to array 
        $users[] = $newUser;

        // Save back to JSON file 
        $write = file_put_contents($file, json_encode($users, JSON_PRETTY_PRINT));

        if ($write) {
            $success = "Registration successful!";
        } else {
            $errors['file'] = "Error writing to users.json";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Registration Form</title>

<style>
    body {
        font-family: Arial, sans-serif;
        background: #f4f6f9;
        padding: 30px;
    }

    .container {
        width: 90%;
        max-width: 550px;
        margin: 0 auto;
    }

    form {
        width: 100%;
        background: white;
        padding: 25px 30px;
        border-radius: 8px;
        box-shadow: 0 0 10px rgba(0,0,0,0.1);
        box-sizing: border-box;
    }

    form div {
        margin-bottom: 20px;
    }

    label {
        font-weight: bold;
    }

    input {
        width: 100%;
        padding: 10px;
        margin-top: 6px;
        border: 1px solid #ccc;
        border-radius: 5px;
        box-sizing: border-box;
    }

    button {
        width: 100%;
        padding: 12px;
        background: #007bff;
        border: none;
        color: white;
        font-size: 16px;
        border-radius: 5px;
        cursor: pointer;
    }

    button:hover {
        background: #0056b3;
    }

    .error {
        color: red;
        width: 100%;
        font-size: 14px;
        margin-top: 5px;
        display: block;
        box-sizing: border-box;
    }

    .success {
        color: green;
        text-align: center;
        margin-bottom: 10px;
        font-size: 16px;
    }

    h2 {
        text-align: center;
        margin-bottom: 20px;
    }
</style>
</head>

<body>

<div class="container">

<h2>User Registration</h2>

<?php if (!empty($success)) : ?>
    <div class="success"><?= $success ?></div>
<?php endif; ?>

<form action="" method="POST">

    <div>
        <label>Name:</label>
        <input type="text" name="name" 
               value="<?= htmlspecialchars($name ?? '') ?>" 
               placeholder="Enter your name">
        <div class="error"><?= $errors['name'] ?? '' ?></div>
    </div>

    <div>
        <label>Email:</label>
        <input type="email" name="email" 
               value="<?= htmlspecialchars($email ?? '') ?>" 
               placeholder="Enter your email">
        <div class="error"><?= $errors['email'] ?? '' ?></div>
    </div>

    <div>
        <label>Password:</label>
        <input type="password" name="password" placeholder="Enter your password">
        <div class="error"><?= $errors['password'] ?? '' ?></div>
    </div>

    <div>
        <label>Confirm Password:</label>
        <input type="password" name="confirm_password" placeholder="Confirm your password">
        <div class="error"><?= $errors['confirm_password'] ?? '' ?></div>
    </div>

    <div class="error"><?= $errors['file'] ?? '' ?></div>

    <button type="submit">Register</button>

</form>

</div>
</body>
</html>

<?php
session_start();

$loginMessage = "";
$loginSuccess = false;

// Initialize failed attempts
if (!isset($_SESSION["failed_attempts"])) {
    $_SESSION["failed_attempts"] = 0;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    // Hardcoded credentials
    $correctUsername = "admin";
    $correctPassword = "123456";

    if ($username === $correctUsername && $password === $correctPassword) {
        $loginMessage = "Login successful! Welcome, admin.";
        $loginSuccess = true;

        // Reset failed attempts after successful login
        $_SESSION["failed_attempts"] = 0;

    } else {
        $_SESSION["failed_attempts"]++;

        $loginMessage = "Login failed. Invalid username or password.";
    }
}

$failedAttempts = $_SESSION["failed_attempts"];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login Form</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            padding: 40px;
        }

        .login-container {
            max-width: 400px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        h1 {
            text-align: center;
            margin-bottom: 25px;
        }

        label {
            display: block;
            margin-top: 15px;
            margin-bottom: 5px;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 10px;
            box-sizing: border-box;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 16px;
        }

        button {
            width: 100%;
            margin-top: 20px;
            padding: 12px;
            background: #007bff;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
        }

        button:hover {
            background: #0056b3;
        }

        .success {
            margin-top: 20px;
            padding: 12px;
            background: #d4edda;
            color: #155724;
            border-radius: 5px;
        }

        .error {
            margin-top: 20px;
            padding: 12px;
            background: #f8d7da;
            color: #721c24;
            border-radius: 5px;
        }

        .attempts {
            margin-top: 15px;
            text-align: center;
            color: #666;
        }
    </style>
</head>

<body>

<div class="login-container">

    <h1>Login</h1>

    <form method="POST">

        <label for="username">Username</label>
        <input
            type="text"
            id="username"
            name="username"
            placeholder="Enter username"
            required
        >

        <label for="password">Password</label>
        <input
            type="password"
            id="password"
            name="password"
            placeholder="Enter password"
            required
        >

        <button type="submit">Login</button>

    </form>

    <?php if ($loginMessage): ?>

        <div class="<?= $loginSuccess ? 'success' : 'error' ?>">
            <?= htmlspecialchars($loginMessage) ?>
        </div>

    <?php endif; ?>

    <div class="attempts">
        Failed login attempts:
        <strong><?= $failedAttempts ?></strong>
    </div>

</div>

</body>
</html>
```

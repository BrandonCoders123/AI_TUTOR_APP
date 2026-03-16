<?php
session_start();
require_once 'db.php';

if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true) {
    header('location: index.php');
    exit;
}

$username_err = '';
$password_err = '';
$register_success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $pdo = getPDO();
        createUsersTableIfNotExists($pdo);

        $username = trim($_POST['username'] ?? '');
        $password = trim($_POST['password'] ?? '');

        if ($username === '') {
            $username_err = 'Username is required.';
        } elseif (strlen($username) < 3) {
            $username_err = 'Username must be at least 3 characters.';
        }

        if ($password === '') {
            $password_err = 'Password is required.';
        } elseif (strlen($password) < 6) {
            $password_err = 'Password must be at least 6 characters.';
        }

        if ($username_err === '' && $password_err === '') {
            $check = $pdo->prepare('SELECT id FROM users WHERE username = :username LIMIT 1');
            $check->bindValue(':username', $username, PDO::PARAM_STR);
            $check->execute();

            if ($check->fetch()) {
                $username_err = 'This alias is already taken.';
            } else {
                $insert = $pdo->prepare('INSERT INTO users (username, password) VALUES (:username, :password)');
                $insert->bindValue(':username', $username, PDO::PARAM_STR);
                $insert->bindValue(':password', password_hash($password, PASSWORD_DEFAULT), PDO::PARAM_STR);
                $insert->execute();
                $register_success = 'Clearance granted. You may now log in.';
            }
        }
    } catch (PDOException $e) {
        $username_err = 'Database connection failed. Check db.php credentials and database name.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Request Clearance</title>
    <style>
        body { background-color: #0a0a0a; color: #e0e0e0; font-family: 'Courier New', Courier, monospace; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .login-box { background-color: #141414; border: 2px solid #333; border-radius: 8px; padding: 40px; width: 300px; text-align: center; box-shadow: 0 0 15px rgba(0, 0, 0, 0.5); }
        input[type="text"], input[type="password"] { width: 100%; padding: 12px; margin: 10px 0; background-color: #222; border: 1px solid #444; color: #fff; font-family: inherit; border-radius: 4px; box-sizing: border-box; outline: none; }
        input[type="text"]:focus, input[type="password"]:focus { border-color: #ffd700; }
        button { width: 100%; padding: 15px; background-color: #ffd700; color: #000; border: none; font-family: inherit; font-size: 16px; font-weight: bold; text-transform: uppercase; cursor: pointer; margin-top: 15px; border-radius: 4px; transition: background-color 0.3s; }
        button:hover { background-color: #e6c200; }
        .error { color: #ff4444; margin-bottom: 15px; font-size: 14px; }
        .success { color: #00C851; margin-bottom: 15px; font-size: 14px; }
        .link { color: #ffd700; text-decoration: none; font-size: 12px; display: block; margin-top: 25px; transition: color 0.3s; }
        .link:hover { color: #fff; text-decoration: underline; }
    </style>
</head>
<body>
    <div class="login-box">
        <h2 style="color: #ffd700; margin-top: 0; letter-spacing: 2px; text-transform: uppercase;">New Operative</h2>
        <p style="font-size: 12px; color: #888; margin-bottom: 25px;">Create your credentials.</p>

        <?php
        if (!empty($username_err)) echo '<div class="error">' . htmlspecialchars($username_err) . '</div>';
        if (!empty($password_err)) echo '<div class="error">' . htmlspecialchars($password_err) . '</div>';
        if (!empty($register_success)) echo '<div class="success">' . htmlspecialchars($register_success) . '</div>';
        ?>

        <form action="" method="post">
            <input type="text" name="username" placeholder="Choose Username" required autocomplete="off">
            <input type="password" name="password" placeholder="Create Password" required>
            <button type="submit">Create Account</button>
        </form>

        <a href="login.php" class="link">Already have clearance? Log in here.</a>
    </div>
</body>
</html>

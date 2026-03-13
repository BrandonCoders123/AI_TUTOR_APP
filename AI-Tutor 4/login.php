<?php
session_start();

if (isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true) {
    header("location: index.php");
    exit;
}

$login_err = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        // Connect to the exact same SQLite file
        $pdo = new PDO('sqlite:batcomputer.db');
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $username = trim($_POST["username"]);
        $password = trim($_POST["password"]);

        $sql = "SELECT id, username, password FROM users WHERE username = :username";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(":username", $username, PDO::PARAM_STR);
        $stmt->execute();

        if ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $hashed_password = $row["password"];
            
            if (password_verify($password, $hashed_password)) {
                session_regenerate_id();
                $_SESSION["loggedin"] = true;
                $_SESSION["id"] = $row["id"];
                $_SESSION["username"] = $row["username"];
                
                header("location: index.php");
                exit;
            } else {
                $login_err = "Invalid username or password.";
            }
        } else {
            $login_err = "Invalid username or password.";
        }
    } catch(PDOException $e) {
        // If they try to log in before registering, the file won't exist yet
        $login_err = "Database offline. Have you registered an account yet?";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Wayne Enterprises Login</title>
    <style>
        body { background-color: #0a0a0a; color: #e0e0e0; font-family: 'Courier New', Courier, monospace; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .login-box { background-color: #141414; border: 2px solid #333; border-radius: 8px; padding: 40px; width: 300px; text-align: center; box-shadow: 0 0 15px rgba(0, 0, 0, 0.5); }
        input[type="text"], input[type="password"] { width: 100%; padding: 12px; margin: 10px 0; background-color: #222; border: 1px solid #444; color: #fff; font-family: inherit; border-radius: 4px; box-sizing: border-box; outline: none; }
        input[type="text"]:focus, input[type="password"]:focus { border-color: #ffd700; }
        button { width: 100%; padding: 15px; background-color: #ffd700; color: #000; border: none; font-family: inherit; font-size: 16px; font-weight: bold; text-transform: uppercase; cursor: pointer; margin-top: 15px; border-radius: 4px; transition: background-color 0.3s; }
        button:hover { background-color: #e6c200; }
        .error { color: #ff4444; margin-bottom: 15px; font-size: 14px; }
        .link { color: #ffd700; text-decoration: none; font-size: 12px; display: block; margin-top: 25px; transition: color 0.3s; }
        .link:hover { color: #fff; text-decoration: underline; }
    </style>
</head>
<body>
    <div class="login-box">
        <h2 style="color: #ffd700; margin-top: 0; letter-spacing: 2px; text-transform: uppercase;">Restricted Access</h2>
        <p style="font-size: 12px; color: #888; margin-bottom: 25px;">Identify yourself.</p>
        
        <?php 
        if(!empty($login_err)) echo '<div class="error">' . $login_err . '</div>';
        ?>

        <form action="" method="post">
            <input type="text" name="username" placeholder="Username" required autocomplete="off">
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Authenticate</button>
        </form>

        <a href="register.php" class="link">Need clearance? Register here.</a>
    </div>
</body>
</html>
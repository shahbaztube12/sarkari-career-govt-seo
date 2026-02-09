<?php
// admin/login.php
ob_start();
session_start();

if (isset($_POST['login'])) {
    $password = $_POST['password'];
    
    // Hardcoded password: admin123
    if ($password === 'admin123') {
        $_SESSION['admin_logged_in'] = true;
        session_regenerate_id(true);
        header("Location: index.php");
        exit;
    } else {
        $error = "Incorrect Password";
    }
}
ob_end_flush();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Sarkari Career Admin Login</title>
    <style>
        body { font-family: sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; background: #e0e0e0; margin: 0; }
        .login-box { background: white; padding: 40px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); width: 300px; text-align: center; border-top: 5px solid #ab0808; }
        h2 { color: #ab0808; }
        input[type="password"] { width: 100%; padding: 12px; margin: 15px 0; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        button { background: #ab0808; color: white; border: none; padding: 12px 20px; border-radius: 4px; cursor: pointer; width: 100%; font-size: 16px; font-weight: bold; }
        button:hover { background: #800000; }
        .error { color: red; margin-bottom: 10px; font-size: 14px; background: #ffe6e6; padding: 10px; border-radius: 4px; }
        .hint { font-size: 12px; color: #666; margin-top: 10px; }
    </style>
</head>
<body>
    <div class="login-box">
        <h2>Admin Login</h2>
        <?php if(isset($error)) echo "<div class='error'>$error</div>"; ?>
        <form method="POST">
            <input type="password" name="password" placeholder="Enter Password" required>
            <button type="submit" name="login">Login to Dashboard</button>
        </form>
    </div>
</body>
</html>

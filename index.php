<?php
session_start();
$error =[
    'login' => $_SESSION['login_error'] ?? '',
    'register' => $_SESSION['register_error'] ?? ''
    ];
    $active_form = $_SESSION['active_form'] ?? 'login';

    session_unset();

    function showError($error) {
        return !empty($error) ?'<p class="error-message">'. $error .'</p>':'';
    }

    function isActive($formname,$activeform) {
        return $formname === $activeform ? 'active' : '';
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>login and register</title>
    <link rel="stylesheet" href="login.css">
</head>
<body>
   
   <div class="container">
    <div class="form-box <?= isActive('login', $active_form); ?>" id="login-form">
        <form action="login_register.php" method="post">
            <h2>Login</h2>
            <?= showError($error['login']); ?>
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" name="login">Login</button>
            <p>dont have an account? <a href="#" onclick="showform('register-form')">Register</a></p>
        </form>


    </div>
     <div class="form-box <?= isActive('register', $active_form); ?>" id="register-form">
        <form action="login_register.php" method="post">
            <h2>Register</h2>
            <?= showError($error['register']); ?>
            <input type="name" name="name" placeholder="name" required>
            <input type="text" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <select name="role" id="">
                <option value="">--select role--</option>
                <option value="user">User</option>
                <option value="admin">Admin</option>
            </select>
            <button type="submit" name="register">Register</button>
            <p>already have an account? <a href="#" onclick="showform('login-form')">Login</a></p>
        </form>


    </div>
   </div>
   <script src="loginscript.js"></script>
</body>
</html>
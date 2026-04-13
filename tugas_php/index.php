<?php

session_start();

$message = "";

if (isset($_POST['login'])){
    
    $username = $_POST['username'];
    $password = $_POST['password'];

    if(isset($_SESSION['user'])){
        if($username == $_SESSION['user']['username'] && $password == $_SESSION['user']['password']){
            $message = 'welcome ' . $username;
        }else {
            $message = "Wrong username/password";
        }
    }else {
        $message = "Wrong username/password";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Form</title>
    <style>
        body {
            font-family: sans-serif;
            display: flex;
            align-items: center;
            height: 100vh;
            justify-content: center;
        }

        form {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .login-container {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        .login-container h1 {
            margin-left: 110px;
        }

        .input-group {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .input-group label {
            width: 110px;
        }

        .input-group input {
            padding: 5px;
            border: 1px solid #ccc;
            border-radius: 4px;
            flex: 1;
        }

        .button-group {
            display: flex;
            align-items: center;
            gap: 20px;
            margin-left: 110px;
        }

        .btn-login{
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            background-color: #28a745;
            color: white;
        }

        .link-register {
            color: #007bff;
            text-decoration: none;
        }
        
    </style>
</head>

<body>

    <div class="login-container">
        <h1>Login</h1>

        <form action="" method="POST">
            <div class="input-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" required>
            </div>
            <div class="input-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>
            <div class="button-group">
                <button type="submit" name="login" class="btn-login">Login</button>
                <a href="register.php" class="link-register">Register</a>
            </div>

            <?php if($message != ""):?>
                <p>
                    <?php echo $message?>
                </p>
            <?php endif;?>

        </form>
    </div>

</body>

</html>
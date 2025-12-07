<?php
session_start();
include 'config/koneksi.php';
if(isset($_SESSION['user'])) header('Location: index.php');

if(isset($_POST['login'])){
    $email = $_POST['email'];
    $pass = md5($_POST['password']);
    $sql = mysqli_query($conn, "SELECT * FROM users WHERE email='$email' AND password='$pass'");
    if(mysqli_num_rows($sql) > 0){
        $_SESSION['user'] = $email;
        header('Location: index.php');
    } else {
        $error = "Email atau password salah";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login | bakul scnd12</title>
    <style>
        body {
            background: #ffffff;
            color: #333;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .login-box {
            background: #f6f8e6;
            border: 2px solid #D4DE95;
            padding: 40px 30px;
            border-radius: 12px;
            box-shadow: 0 0 20px rgba(100, 100, 100, 0.1);
            width: 100%;
            max-width: 400px;
        }
        .login-box h2 {
            margin-bottom: 20px;
            color: #3D4127;
            text-align: center;
        }
        .login-box input {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 8px;
            background: #fff;
            font-size: 16px;
        }
        .login-box button {
            width: 100%;
            padding: 12px;
            background: #636B2F;
            color: white;
            font-weight: bold;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: 0.3s;
        }
        .login-box button:hover {
            background: #4e541f;
        }
        .error {
            color: #ff4d4d;
            margin-top: 10px;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="login-box">
        <h2>Login - <span style="color:#3D4127;">bakul scnd12</span></h2>
        <form method="post">
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" name="login">Login</button>
        </form>
        <?php if(isset($error)) echo "<div class='error'>$error</div>"; ?>
    </div>
</body>
</html>
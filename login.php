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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Bakul Scnd12</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #f6f8e6 0%, #D4DE95 100%);
            font-family: 'Poppins', sans-serif;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            overflow: hidden;
            border: none;
            width: 100%;
            max-width: 400px;
        }
        .login-header {
            background: #636B2F;
            padding: 30px 20px;
            text-align: center;
            color: white;
        }
        .login-header h2 {
            margin: 0;
            font-weight: 600;
            font-size: 24px;
        }
        .login-body {
            padding: 40px 30px;
        }
        .btn-custom {
            background: #636B2F;
            color: white;
            padding: 12px;
            font-weight: 600;
            border-radius: 10px;
            transition: 0.3s;
        }
        .btn-custom:hover {
            background: #4e541f;
            color: white;
            transform: translateY(-2px);
        }
        .form-control {
            padding: 12px;
            border-radius: 10px;
            background-color: #f8f9fa;
            border: 1px solid #eee;
        }
        .form-control:focus {
            box-shadow: none;
            border-color: #636B2F;
        }
    </style>
</head>
<body>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card login-card">
                    <div class="login-header">
                        <h2>BAKUL SCND12</h2>
                        <p class="small mb-0 opacity-75">Sistem Persediaan Thrifting</p>
                    </div>
                    <div class="login-body">
                        <?php if(isset($error)) echo "<div class='alert alert-danger text-center p-2 mb-3 small'>$error</div>"; ?>
                        
                        <form method="post">
                            <div class="mb-3">
                                <label class="form-label text-muted small">Email Address</label>
                                <input type="email" name="email" class="form-control" placeholder="admin@contoh.com" required>
                            </div>
                            <div class="mb-4">
                                <label class="form-label text-muted small">Password</label>
                                <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                            </div>
                            <button type="submit" name="login" class="btn btn-custom w-100">Masuk Sekarang</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>
</html>
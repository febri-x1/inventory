<?php session_start();
include "db.php";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = $_POST['username'];
    $pass = $_POST['password'];
    $q = $conn->query("SELECT * FROM users WHERE username='$user' AND password='$pass'");
    if ($q->num_rows > 0) {
        $_SESSION['login'] = true;
        header("Location: index.html");
    } else {
        $err = "Login gagal";
    }
} ?>
<!DOCTYPE html>
<html>

<head>
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container mt-5">
    <h2>Login</h2>
    <?php if (!empty($err)) echo "<div class='alert alert-danger'>$err</div>"; ?>
    <form method="POST">
        <input name="username" class="form-control mb-2" placeholder="Username" required>
        <input type="password" name="password" class="form-control mb-2" placeholder="Password" required>
        <button class="btn btn-primary">Login</button>
    </form>
</body>

</html>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Petshop Login</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body class="auth-page">
    <main class="auth-wrapper">
        <div class="auth-box">
            <h2>Login</h2>
            <p>Masukan email dan password Anda</p>

            <form action="../../proses/proses_login.php" method="POST">
                <label for="username">Username</label>
                <input type="text" name="username" id="username" placeholder="Enter your username" required>

                <label for="password">Password</label>
                <input type="password" name="password" id="password" placeholder="password" required>

                <a href="#">Forgot Your Password?</a>
                <button type="submit">Login</button>
            </form>

            <p>Don't have an account? <a href="register.php">Register</a></p>
        </div>
    </main>
</body>
</html>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Petshop Login</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body class="halaman" >
    <main>
        <div class="container">
            <h2>Login</h2>

            <form action="../../proses/proses_login.php" method="POST">
                <label for="username">Username</label>
                <input type="text" name="username" id="username" placeholder="Enter your username" required>

                <label for="password">Password</label>
                <input type="password" name="password" id="password" placeholder="password" required>

                <button type="submit">Login</button>
            </form>

            <p style="color: #F5E6CA;">Don't have an account? <a href="register.php" class="hyperlink">Register</a></p>
        </div>
    </main>
</body>
</html>

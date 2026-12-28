<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Petshop Register</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body class="auth-page">
    <main class="auth-wrapper">
        <div class="auth-box">
            <h2>Register</h2>
            <p>Buat akun baru Anda</p>

            <form action="../../proses/proses_register.php" method="POST">
                <label for="nama">Nama Lengkap</label>
                <input type="text" name="nama" id="nama" placeholder="Enter your full name" required>

                <label for="username">Username</label>
                <input type="text" name="username" id="username" placeholder="Enter your username" required>

                <label for="email">Email</label>
                <input type="email" name="email" id="email" placeholder="Enter your email" required>

                <label for="password">Password</label>
                <input type="password" name="password" id="password" placeholder="password" required>

                <button type="submit">Register</button>
            </form>

            <p>Already have an account? <a href="login.php">Login</a></p>
        </div>
    </main>
</body>
</html>

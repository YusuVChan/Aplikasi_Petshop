<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Petshop Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>
    <body>
        <main>
            <h2>Login</h2>
            <p>Masukan email dan password Anda</p>
            <form action="../../proses/proses_login.php" method="POST">
                <div>
                    <label for="username">Username</label><br>
                    <input type="text" name="username" id="username" placeholder="Enter your username" required>
                </div>
                <br>

                <div>
                    <label for="password">Password</label>
                    <a href="#">Forgot Your Password?</a><br>
                    <input type="password" name="password" id="password" placeholder=" password" required>
                </div>
                <br>

                <div>
                    <button type="submit">Login</button>
                </div>
                <br>
            </form>

            <div>
                <p>Don't have an account? <a href="register.php">Register</a></p>
            </div>
        </main>
    </body>
</html>
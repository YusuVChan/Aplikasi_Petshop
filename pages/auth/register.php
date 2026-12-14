<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Petshop Registrasi</title>
</head>
<body>
    
        <div>
            <h2>Create an account</h2>
            <p>Enter your details below to create an account</p>

            <form action="proses_register.php" method="POST">
                <div>
                    <laebl for="nama">Nama Lengkap</labrl><br>
                    <input type="text" id="nama" name="nama_lengkap" required>
                </div>
                <br>

                <div>
                    <label for="email">Email</label><br>
                    <input type="email" id="email" name="email" required>
                </div>
                <br>

                <div>
                    <label for="password">Password</label><br>
                    <input type="password" id="password" name="password" required>
                </div>
                <br>

                <div>
                    <button type="submit">Sign up</button>
                </div>
            </form>

                <p>Already have an account? <a href="login.php">Login</a></p>
        </div>


</body>
</html>
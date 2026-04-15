<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="z_index.css">
</head>
<body>
    
    <h1>Login To Get Inside Of Cashier</h1>

    <form class="login-form" method="POST" action="auth.php">
        <input type="text" name="username" placeholder="username" required><br>
        <input type="password" name="password" placeholder="password" required><br>
        <button type="submit">Login</button>
    </form>

</body>
</html>
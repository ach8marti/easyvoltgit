<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>
    <link rel="stylesheet" href="loginStyle.css">
</head>
<body>
    <div class="login-page">
        <header class="login-header">
            <h1>LOG IN</h1>
        </header>
        <div class="login-form">
        <form action="process_login.php" method="POST">
        <div class="form-group">
        <label for="username">USERNAME:</label>
        <input
            type="text"
            id="username"
            name="username"
            placeholder="Enter your username"
            required
        />
    </div>
    <div class="form-group">
        <label for="password">PASSWORD:</label>
        <input
            type="password"
            id="password"
            name="password"
            placeholder="Enter your password"
            required
        />
    </div>
    <button type="submit" class="login-button">LOG IN</button>
</form>
        </div>
    </div>
</body>
</html>

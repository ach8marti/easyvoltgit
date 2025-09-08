<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create an Account</title>
    <link rel="stylesheet" href="Reg.css">
</head>
<body>
    <div class="register-page">
        <header class="register-header">
            <h1>CREATE AN ACCOUNT</h1>
        </header>
        <div class="register-form">
            <form action="process_register.php" method="POST">
                <div class="form-group">
                    <label for="name">NAME - SURNAME :</label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        placeholder="Ex. John Doe"
                        required
                    />
                </div>
                <div class="form-group">
                    <label for="email">EMAIL :</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="Example@gmail.com"
                        required
                    />
                </div>
                <div class="form-group">
                    <label for="username">USERNAME :</label>
                    <input
                        type="text"
                        id="username"
                        name="username"
                        placeholder="Ex. John"
                        required
                    />
                </div>
                <div class="form-group">
                    <label for="password">PASSWORD :</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Type Password Here"
                        required
                    />
                </div>
                <div class="form-group">
                    <label for="dob">DOB :</label>
                    <input
                        type="date"
                        id="dob"
                        name="dob"
                        required
                    />
                </div>
                <a href="Login.php">
                    <button type="submit" class="register-button">CREATE ACCOUNT</button>
                </a>
                <div class="login-link">
                <p>Already have an account? <a href="login.php">Log in</a></p>
                </div>
            </form>
        </div>
    </div>
</body>
</html>


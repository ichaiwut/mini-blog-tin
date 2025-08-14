
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=\, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

    <div>
        <form action="login_process.php" method="post">
            <h2>login</h2>
            <div>
                <label for="username">Username</label>
                <input type="text" name="username" required>
            </div>
            <div>
                <label for="password">Password</label>
                <input type="password" name="password" required>
            </div>
            <div>
                <button type="submit" name="login_btn">
                    Login
                </button>
                <a href="register_page.php">register</a>
            </div>
        </form>
    </div>

</body>
</html>
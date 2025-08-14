<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=\, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
    <div>
        <form action="register_process.php" method="post">
            <h2>login</h2>
            <div>
                <label for="username">Username</label>
                <input type="text" name="username"required>
            </div>
            <div>
                <label for="email">Email</label>
                <input type="email" name="email" required>
            </div>
            <div>
                <label for="password">Password</label>
                <input type="password" name="password" required>
            </div>
            <div>
                <button type="submit" name="reg_btn">
                    register
                </button>
                <a href="login_page.php">login</a>
            </div>
        </form>
    </div>

</body>
</html>
<?php
session_start();
$errors = isset($_SESSION['errors']) ? $_SESSION['errors'] : [];
unset($_SESSION['errors']);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | Page</title>
    <link rel="stylesheet" href="./style/form.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>



    <div class="container_form">
        <form action="service/register_process.php" method="post" class="reg_form">
            <div class="background-blur"></div>
            <div class="form_title">
                <h2>Sing up</h2>
            </div>

            <?php if (!empty($errors)): ?>
                <div class="error-message">
                    <?php foreach ($errors as $error): ?>
                        <div class="error"><?php echo htmlspecialchars($error); ?></div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
            <!-- username -->
            <div class="form_group">
                <i class="fa-solid fa-user"></i>
                <input type="text" name="username" minlength="5" placeholder="Username">
            </div>
            <!-- email -->
            <div class="form_group">
                <i class="fa-solid fa-envelope"></i>
                <input type="email" name="email" placeholder="Email">
            </div>
            <!-- password -->
            <div class="form_group">
                <i class="fa-solid fa-lock"></i>
                <input type="password" name="password" minlength="6" placeholder="Password">
            </div>
            <!-- confirm password -->
            <div class="form_group">
                <i class="fa-solid fa-lock"></i>
                <input type="password" name="confirm_password" minlength="6" placeholder="Confirm Password">
            </div>
            <!-- submit -->
            <div class="button_form">
                <button type="submit" name="reg_submit"><i class="fa-solid fa-user-plus"></i> &nbsp Register</button>
            </div>
            <!-- ********************************************************** -->
            <div class="link_in_form">
                <p>Already have an account? <a href="login.php">Sing in</a></p>
            </div>
        </form>
        <footer>
            <p>&copy; <?php echo date("Y"); ?> ConnectDB. All rights reserved.</p>
        </footer>
    </div>
    </div>

</body>

</html>
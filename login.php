<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Page</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="./style/form.css?v=999">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>

    

    <div class="container_form">

        <form action="service/login_process.php" method="post" class="reg_form">
        <div class="background-blur"></div>
            <div class="form_title">
                <h2>Login</h2>
            </div>
            <!-- <div class="welcome_title">
                <p>Welcome Back !</p>
            </div> -->

            <?php if (isset($_SESSION['error'])): ?>
                <div class="error-message">
                    <?php
                    echo htmlspecialchars($_SESSION['error']);
                    unset($_SESSION['error']); // Clear the error message after displaying
                    ?>
                </div>
            <?php endif; ?>
            <?php if (isset($_SESSION['success'])): ?>
                <div class="success-message">
                    <?php
                    echo htmlspecialchars($_SESSION['success']);
                    unset($_SESSION['success']); // Clear the success message after displaying
                    ?>
                </div>
            <?php endif; ?>

            <!-- username -->
            <div class="form_group">
                <i class="fa-solid fa-user"></i>
                <input type="text" name="username" placeholder="Username" >
            </div>
            <!-- password -->
            <div class="form_group">
                <i class="fa-solid fa-lock"></i>
                <input type="password" name="password" placeholder="Password">
            </div>
            <!-- fogot password -->
            <!-- <div class="forgot_password">
                <p><a href="#">Forgot password ?</a></p>
            </div> -->
            <!-- submit -->
            <div class="button_form">
                <button type="submit" name="login_submit"><i class="fa-solid fa-right-to-bracket"></i>&nbsp Sing in</button>
            </div>
            <!-- ********************************************************** -->
            <div class="link_in_form">
                <p>don't have an account ? <a href="register.php">Sing up</a></p>
            </div>
        </form>
        <footer>
            <p>&copy; <?php echo date("Y"); ?>  ConnectDB. All rights reserved.</p>
        </footer>
    </div>
    </div>

</body>

</html>
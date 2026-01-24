<?php
session_start();

// ถ้าไม่ได้ล็อกอินให้กลับไปหน้า login
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
// log out code
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile | page</title>
    <link rel="stylesheet" href="./style/index.css?v=9">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
</head>
<body>
    <header>
        <div class="header_bar">
            <div class="logo">
                <h2>WEBBLOG</h2>
            </div>
            
            <nav class="main-nav">
                <ul>
                    <li><a href="index.php" class="nav-link ">Home</a></li>
                    <li><a href="#" class="nav-link">Blog</a></li>
                </ul>
            </nav>
            
            <div class="user-actions">
                <?php if (isset($_SESSION['username'])) : ?>
                    <?php
                        $displayName = htmlspecialchars($_SESSION['username']);
                        $avatarUrl = isset($_SESSION['profile_image']) && $_SESSION['profile_image']
                            ? htmlspecialchars($_SESSION['profile_image'])
                            : 'https://ui-avatars.com/api/?name=' . urlencode($_SESSION['username']) . '&background=7AB2D3&color=fff';
                    ?>
                    <div class="user-dropdown">
                        <button class="user-btn" id="userBtn" aria-haspopup="true" aria-expanded="false">
                            <img src="<?php echo $avatarUrl; ?>" alt="Profile" class="profile-photo" />
                            <span class="user-name"><?php echo $displayName; ?></span>
                            <span class="chevron"><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#e3e3e3"><path d="M480-360 280-560h400L480-360Z"/></svg></span>
                        </button>
                        <div class="dropdown-menu" role="menu">
                            <a href="edit_profile.php" class="dropdown-item">Edit Profile</a>
                            <a href="index.php?logout=1" class="dropdown-item logout">Logout</a>
                        </div>
                    </div>
                <?php endif ?>
            </div>
        </div>
    </header>
    <main class="edit-profile-container">
        <?php if (isset($_SESSION['success'])): ?>
            <div class="success-message">
                <?php echo htmlspecialchars($_SESSION['success']); unset($_SESSION['success']); ?>
            </div>
        <?php endif; ?>
        <?php if (isset($_SESSION['error'])): ?>
            <div class="error-message">
                <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
            </div>
        <?php endif; ?>

        <h1 class="page-title">Edit your profile</h1>

        <form class="edit-profile-form" action="service/edit_profile_process.php" method="POST" enctype="multipart/form-data">
            <div class="profile-top">
                <img src="<?php echo $avatarUrl; ?>" alt="Current Avatar" class="profile-photo large">
                <label class="file-label">
                    <input type="file" name="avatar" accept="image/*">
                    Change Avatar
                </label>
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" placeholder="Your username" value="<?php echo htmlspecialchars($_SESSION['username'] ?? ''); ?>">
                </div>
                <div class="form-group">
                    <label for="email">Email address</label>
                    <input type="email" id="email" name="email" placeholder="name@example.com" required>
                </div>
                <div class="form-group">
                    <label for="current_password">Current password</label>
                    <input type="password" id="current_password" name="current_password" placeholder="Enter your current password" autocomplete="current-password">
                </div>
                <div class="form-group">
                    <label for="password">New password</label>
                    <input type="password" id="password" name="password" placeholder="Leave blank to keep current" autocomplete="new-password">
                </div>
                <div class="form-group">
                    <label for="confirm_password">Confirm new password</label>
                    <input type="password" id="confirm_password" name="confirm_password" placeholder="Confirm new password" autocomplete="new-password">
                </div>
            </div>

            <div class="button_form">
                <button type="submit" name="save_profile">Save changes</button>
            </div>
        </form>
    </main>

    <script src="scripts/main.js"></script>

</body>
</html>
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
    <title>Home | page</title>
    <link rel="stylesheet" href="./style/index.css?=v9">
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
                    <li><a href="index.php" class="nav-link active">Home</a></li>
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
    <script src="scripts/main.js"></script>
</body>
</html>
<?php
    include("back/include/config.php");

    if (isset($_SESSION["token"]["time"])) {
        $sql = "SELECT profile_pic FROM apk_users where user_id=:i";
        $con = $db->prepare($sql);
        $con->bindValue(":i", $_SESSION["token"]["user"], PDO::PARAM_INT);
        $con->execute();
        $data = $con->fetchAll(PDO::FETCH_ASSOC);
        $profile_pic = 'data:image/png;base64,' . base64_encode($data["0"]['profile_pic']);
    }
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name=description content="Activity tracker app to track your daily activities.">
    <link rel="stylesheet" href="css/main.css">
    <title>Flowstate</title>
    <link rel="icon" type="image/png" href="css/img/firma_small_logo_final.png">
    <script src="js/home/home.js" defer></script>
</head>
<body>
    <header class="header">
        <nav>
            <a href="home.php">
                <img src="css/img/logo.png" alt="Logo" class="logo">
            </a>
            <ul>
                <li class="selected">
                    <a href="home.php">
                        <div class="icon home_img"></div>
                        <p>Home</p>
                    </a>
                </li>
                <li>
                    <a href="activity.php">
                        <div class="icon activity_img"></div>
                        <p>Activity</p>
                    </a>
                </li>
                <li>
                    <a href="history.php">
                        <div class="icon history_img"></div>
                        <p>History</p>
                    </a>
                </li>
                <?php if (!isset($_SESSION["token"]["time"])) { ?>
                    <li>
                        <a href="login/login.php">
                            <div class="icon login_img"></div>
                            <p>Login</p>
                        </a>
                    </li>
                <?php } ?>
                <?php if (isset($_SESSION["token"]["time"])) { ?>
                    <li>
                        <a href="">
                            <img src="<?= $profile_pic; ?>" alt="Profile Picture" class="profile_pic">
                            <p><?= user_data($db, "username"); ?></p>
                        </a>
                    </li>
                <?php } ?>
                <li>
                    <a href="">
                        <div class="icon settings_img"></div>
                    </a>
                </li>
            </ul>
        </nav>
        <hr>
    </header>
    <main class="main">

    </main>
    <footer class="footer">
        <hr>
        <div>
            <img src="css/img/logo.png" alt="Logo" class="logo">
        </div>
        <div>
            <p class="subtitle">Social Media:</p>
            <a href="https://facebook.com">Facebook</a>
            <a href="https://instagram.com">Instagram</a>
            <a href="https://linkedin.com">LinkedIn</a>
        </div>
        <div>
            <p class="subtitle">Contact:</p>
            <p>flowtime@email.com</p>
        </div>
        <p><span>Copyright</span> © 2026 All rights reserved</p>
    </footer>
</body>
</html>
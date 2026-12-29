<?php
include("back/include/config.php");
include("back/activity/render_activities.php");
timeout();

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
    <link rel="stylesheet" href="css/specific/activity.css">
    <title>Flowstate</title>
    <link rel="icon" type="image/png" href="css/img/firma_small_logo_final.png">
    <script src="js/nav.js" defer></script>
    <script src="js/login_dropdown.js" defer></script>
    <script src="js/include/functions.js"></script>
    <script src="js/dialog.js"></script>
    <script src="js/select_profile_pic.js"></script>
    <script src="js/activities.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            document.querySelectorAll(".link").forEach((link) => {
                link.addEventListener("click", (event) => {
                    event.preventDefault();
                    getLink(event.currentTarget);
                });
            });
            //document.querySelectorAll(".form").forEach((form) => {
            //    form.addEventListener("submit", (event) => {
            //        event.preventDefault();
            //        getData(event.target);
            //    });
            //});
        });
    </script>
    <!-- TEMPORARY STYLING FOR ACTIVITY CARDS -->
    <style>
        .card-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 16px; margin-bottom: 16px; }
        .card { padding: 16px; border: 1px solid #ccc; border-radius: 8px; }
        .bar-row { display: flex; align-items: center; gap: 12px; margin-bottom: 8px; }
        .track { flex: 1; height: 16px; background: #ddd; overflow: hidden; }
        .fill { width: 0; height: 100%; }
        .clock { min-width: 9ch; font-variant-numeric: tabular-nums; }
        .clock.over { color: red; }
    </style>
</head>
<body>
<dialog id="change_password" class="modal flex_column">
    <p class="subtitle text_center">Change your password</p>
    <p class="text_center">You will be able to change to your original password anytime.</p>
    <hr>
    <form action="back/login/change_password.php" method="POST" class="form">
        <label for="old_password">Current Password</label>
        <input type="password" name="old_password" id="old_password" class="password">
        <label for="password_1">New Password</label>
        <input type="password" name="password_1" id="password_1" class="password">
        <label for="password_2">Confirm New Password</label>
        <input type="password" name="password_2" id="password_2" class="password">
        <hr>
        <div class="flex_row">
            <a href="#" class="button close_modal center_inside">Close</a>
            <input type="submit" value="Apply" class="button">
        </div>
    </form>
</dialog>
<dialog id="change_username" class="modal flex_column">
    <p class="subtitle text_center">Change your username</p>
    <p class="text_center">You can change your username anytime you want.</p>
    <hr>
    <form action="back/login/change_username.php" method="POST" class="form">
        <label for="new_username">New Username</label>
        <input type="text" name="new_username" id="new_username">
        <hr>
        <div class="flex_row">
            <a href="#" class="button close_modal center_inside">Close</a>
            <input type="submit" value="Apply" class="button">
        </div>
    </form>
</dialog>
<dialog id="change_profile_pic" class="modal flex_column">
    <p class="subtitle text_center">Change your profile picture</p>
    <p class="text_center">You can change your profile picture anytime you want. Only supports .png files!</p>
    <hr>
    <form action="back/login/change_profile_pic.php" method="POST" enctype="multipart/form-data" class="form">
        <label for="new_profile_pic">New Profile Picture</label>
        <input type="file" accept="image/png" name="new_profile_pic" id="new_profile_pic" required>
        <div class="profile_pic_preview"></div>
        <label for="zoom_slider" class="zoom_slider_hide">Zoom</label>
        <input type="range" name="zoom" min="1" max="7" step="0.01" value="0" class="zoom_slider_hide" id="zoom_slider">
        <input type="hidden" name="x" value="50">
        <input type="hidden" name="y" value="50">
        <hr>
        <div class="flex_row">
            <a href="#" class="button close_modal center_inside">Close</a>
            <input type="submit" value="Apply" class="button">
        </div>
    </form>
</dialog>
<dialog id="create_activity" class="modal flex_column">
    <p class="subtitle text_center">Create new activity</p>
    <p class="text_center">Create new activity to better track your day.</p>
    <hr>
    <form action="back/activity/create_activity.php" method="POST" class="form">
        <label for="activity_name">Name</label>
        <input type="text" name="activity_name" id="activity_name">
        <div class="flex_row">
            <div>
                <label for="activity_category">Category</label>
                <select name="activity_category" id="activity_category">
                    <option value="Sport">Sport</option>
                    <option value="Game">Game</option>
                    <option value="Study">Study</option>
                    <option value="Health">Health</option>
                </select>
            </div>
            <div>
                <label for="activity_type">Type</label>
                <select name="activity_type" id="activity_type">
                    <option value="Positive">Positive</option>
                    <option value="Negative">Negative</option>
                </select>
            </div>
        </div>
        <div class="flex_row">
            <div>
                <label for="activity_time_hr">Max Time (Hours))</label>
                <input type="number" min="0" name="activity_time_hr" id="activity_time_hr">
            </div>
            <div>
                <label for="activity_time_min">Max Time (Minutes)</label>
                <input type="number" min="0" max="59" name="activity_time_min" id="activity_time_min">
            </div>
        </div>
        <label for="activity_period">Per Period</label>
        <select name="activity_period" id="activity_period">
            <option value="Day">Day</option>
            <option value="Week">Week</option>
            <option value="Month">Month</option>
        </select>
        <hr>
        <div class="flex_row">
            <a href="#" class="button close_modal center_inside">Close</a>
            <input type="submit" value="Apply" class="button">
        </div>
    </form>
</dialog>
<header class="header">
    <nav>
        <a href="home.php">
            <img src="css/img/logo.png" alt="Logo" class="logo">
        </a>
        <ul>
            <li>
                <a href="home.php">
                    <div class="icon home_img"></div>
                    <p>Home</p>
                </a>
            </li>
            <li class="selected">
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
                <li class="dropdown_wrap">
                    <a href="#" class="dropdown_toggle">
                        <img src="<?= $profile_pic; ?>" alt="Profile picture" class="profile_pic avatar">
                        <p class="bold_username"><?= user_data($db, "username"); ?></p>
                    </a>
                    <div class="dropdown login_dropdown">
                        <div class="flex_row">
                            <a href="#change_profile_pic" class="modal_open">
                                <img src="<?= $profile_pic; ?>" alt="Profile Picture" class="profile_pic avatar">
                            </a>
                            <a href="#change_username" class="modal_open">
                                <div class="icon edit_icon_img"></div>
                                <p><?= user_data($db, "username"); ?></p>
                            </a>
                        </div>
                        <a href="#change_password" class="modal_open flex_row">
                            <div class="icon edit_icon_img"></div>
                            <p>Change Password</p>
                        </a>
                        <hr>
                        <a href="back/login/logout.php" class="link">Log out</a>
                    </div>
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
    <div>
        <a href="#create_activity" class="button create_new_activity modal_open flex_row">
            <div class="icon cross_img"></div>
            <p>New Activity</p>
        </a>
    </div>
    <div>
        <h2>My progress bars</h2>
        <div id="bar-list">
            <!-- !!!ADD USER ID INSTEAD OF TESTING NUMBER -->
            <?php echo renderCards(getActivityTable($db, 3)); ?>
        </div>
    </div>
    <div>

    </div>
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
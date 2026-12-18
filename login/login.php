<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="../css/main.css">
    <link rel="stylesheet" href="../css/specific/login.css">
    <title>Flowstate</title>
    <script src="../js/include/functions.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            document.querySelector(".form").addEventListener("submit", (event) => {
                event.preventDefault();
                getData(event.target);
            });
        });
    </script>
</head>
<body>
    <main>
        <div>
            <a href="../home.php" title="Back" class="arrow_back">
                <div class="arrow_back_img"></div>
            </a>
            <p class="subtitle">Login</p>
            <p>Login to use Flowstate in its full potencial</p>
            <form action="../back/login/login_back.php" method="post" class="form">
                <label for="email">Email</label>
                <input type="text" name="email" id="email">
                <label for="password_1">Password</label>
                <input type="password" name="password_1" id="password_1" class="password">
                <input type="submit" value="Login" class="button">
            </form>
            <p>Dont have an account yet?</p>
            <a href="register.php">Register here</a>
        </div>
    </main>
</body>
</html>
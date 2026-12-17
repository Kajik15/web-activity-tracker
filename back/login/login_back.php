<?php
include("../include/config.php");
#-----------------------------------------------------------------------------------------------------------------------------------
    if (sizeof($_POST) == 2 and isset($_POST["email"]) and isset($_POST["password_1"])) {
        if (filter_var($_POST["email"], FILTER_VALIDATE_EMAIL)) {
            $_SESSION["login"]["prefill"]["email"] = $_POST["email"];
            $sql = "SELECT * FROM apk_users where email=:e";
            $con = $db->prepare($sql);
            $con->bindValue(":e", $_POST["email"], PDO::PARAM_STR);
            $con->execute();
            $data = $con->fetchAll(PDO::FETCH_ASSOC);
            if (!empty($data)) {
                $hash = function_hash($_POST["password_1"], $_POST["email"]);
                if ($data["0"]["password"] == $hash) {
                    $_SESSION["token"]["time"] = time();
                    $_SESSION["token"]["user"] = $data["0"]["user_id"];
                    $_SESSION["toast"]["info"] = "Succesfully logged in!";
                    header("location: ../../home.php");
                    exit;
                }else {
                    $_SESSION["toast"]["error"] = "Login failed!";
                }
            }else {
                $_SESSION["toast"]["error"] = "Login failed!";
            }
        }else {
            $_SESSION["toast"]["error"] = "Email adress is not valid!";
        }
    }else {
        $_SESSION["toast"]["error"] = "Please fill in all required fields!";
    }
#-----------------------------------------------------------------------------------------------------------------------------------
    header("location: ../../login/login.php");
?>
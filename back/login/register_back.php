<?php
    include("../include/config.php");
#-----------------------------------------------------------------------------------------------------------------------------------
    // Send info to register backend, keep user at login.php

    if (sizeof($_POST) == 4 and isset($_POST["email"]) and isset($_POST["username"]) and isset($_POST["password_1"]) and isset($_POST["password_2"])) {
        if (filter_var($_POST["email"], FILTER_VALIDATE_EMAIL)) {
            $_SESSION["register"]["prefill"]["email"] = $_POST["email"];
            $sql = "SELECT * FROM apk_users";
            $con = $db->prepare($sql);
            $con->execute();
            $data = $con->fetchAll(PDO::FETCH_ASSOC);
            if (!empty($data)) {
                foreach ($data as $key => $value) {
                    foreach ($data[$key] as $check_key => $check_value) {
                        if ($check_key == "email" and $check_value == $_POST["email"]) {
                            $_SESSION["toast"]["error"] = "Registration failed!";
                            header("location: ../../login/register.php");
                            exit;
                        }
                    }
                }
            }
            if (strlen($_POST["username"]) >= 4 and strlen($_POST["username"]) < 33) {
                $_SESSION["register"]["prefill"]["username"] = $_POST["username"];
                if (strlen($_POST["password_1"]) >= 6) {
                    if ($_POST["password_1"] == $_POST["password_2"]) {
                        $hash = function_hash($_POST["password_1"], $_POST["email"]);
                        $defaultPath = '../../css/img/default_profile.png';
                        $sql = "INSERT INTO apk_users (user_id, email, username, password, time_of_creation, profile_pic) VALUES (null, :e, :u, :p, null, :a)";
                        $con = $db->prepare($sql);
                        $con->bindValue(":e", $_POST["email"], PDO::PARAM_STR);
                        $con->bindValue(":p", $hash, PDO::PARAM_STR);
                        $con->bindValue(":u", $_POST["username"], PDO::PARAM_STR);
                        $con->bindValue(":a", file_get_contents($defaultPath), PDO::PARAM_LOB);
                        $con->execute();
                        $_SESSION["token"]["time"] = time();
                        //Getting user id
                        $sql = "SELECT * FROM apk_users where email=:e";
                        $con = $db->prepare($sql);
                        $con->bindValue(":e", $_POST["email"], PDO::PARAM_STR);
                        $con->execute();
                        $data = $con->fetchAll(PDO::FETCH_ASSOC);
                        $_SESSION["token"]["user"] = $data["0"]["user_id"];
                        //
                        $_SESSION["toast"]["info"] = "Succesfully registered!";
                        header("location: ../../home.php");
                        exit;
                    }else{
                        $_SESSION["toast"]["error"] = "Passwords do not match!";
                    }
                }else {
                    $_SESSION["toast"]["error"] = "Password needs to be atleast 6 characters long!";
                }
            }else {
                $_SESSION["toast"]["error"] = "Username needs to be 4 to 20 characters long!";
            }
        }else {
            $_SESSION["toast"]["error"] = "Email adress is not valid!";
        }
    }else {
        $_SESSION["toast"]["error"] = "Please fill in all required fields!";
    }
#-----------------------------------------------------------------------------------------------------------------------------------
// Echo info at login.php, script will receive info from this page
    header("location: ../../login/register.php");
?>
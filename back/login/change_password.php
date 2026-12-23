<?php
include("../include/config.php");
timeout();

if (isset($_POST["old_password"]) and isset($_POST["password_1"]) and isset($_POST["password_2"]) and $_POST["old_password"] != "" and $_POST["password_1"] != "" and $_POST["password_2"] != "") {
    $sql = "SELECT * FROM apk_users where user_id=:i";
    $con = $db->prepare($sql);
    $con->bindValue(":i", $_SESSION["token"]["user"], PDO::PARAM_INT);
    $con->execute();
    $data = $con->fetchAll(PDO::FETCH_ASSOC);
    if (!empty($data)) {
        $hash = function_hash($_POST["old_password"], $data["0"]["email"]);
        if ($data["0"]["password"] == $hash) {
            if (strlen($_POST["password_1"]) >= 6) {
                if ($_POST["password_1"] == $_POST["password_2"]) {
                    if ($_POST["password_1"] != $_POST["old_password"]) {
                        $hash = function_hash($_POST["password_1"], $data["0"]["email"]);
                        $sql = "UPDATE apk_users SET password = :p WHERE user_id = :i";
                        $con = $db->prepare($sql);
                        $con->bindValue(":i", $_SESSION["token"]["user"], PDO::PARAM_INT);
                        $con->bindvalue(":p", $hash, PDO::PARAM_STR);
                        $con->execute();
                        $_SESSION["toast"]["info"] = "Password was succesfuly changed!";
                    }else {
                        $_SESSION["toast"]["info"] = "Password unchanged, your new password is the same as your current one!";
                    }
                }else{
                    $_SESSION["toast"]["error"] = "Passwords do not match!";
                }
            }else {
                $_SESSION["toast"]["error"] = "Password needs to be atleast 6 characters long!";
            }
        }else {
            $_SESSION["toast"]["error"] = "Old password was incorrect!";
        }
    }else {
        $_SESSION["toast"]["error"] = "Password change failed!";
    }
}else {
    $_SESSION["toast"]["error"] = "Please fill in all required fields for password change!";
}
header("location: ../../home.php");
?>

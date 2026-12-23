<?php
include("../include/config.php");
timeout();

if (isset($_POST["new_username"])) {
    if (strlen($_POST["new_username"]) >= 4 and strlen($_POST["new_username"]) < 33) {
        $sql = "SELECT * FROM apk_users where user_id=:i";
        $con = $db->prepare($sql);
        $con->bindValue(":i", $_SESSION["token"]["user"], PDO::PARAM_INT);
        $con->execute();
        $data = $con->fetchAll(PDO::FETCH_ASSOC);
        if ($data["0"]["username"] != $_POST["new_username"]) {
            $sql = "UPDATE apk_users SET username = :u WHERE user_id = :i";
            $con = $db->prepare($sql);
            $con->bindValue(":i", $_SESSION["token"]["user"], PDO::PARAM_INT);
            $con->bindvalue(":u", $_POST["new_username"], PDO::PARAM_STR);
            $con->execute();
            $_SESSION["toast"]["info"] = "Username was succesfuly changed!";
        }else {
            $_SESSION["toast"]["info"] = "Username unchanged, your new username is the same as your current one!";
        }
    }else {
        $_SESSION["toast"]["error"] = "Username needs to be 4 to 20 characters long!";
    }
}
header("location: ../../home.php");
?>

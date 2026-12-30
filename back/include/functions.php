<?php
#-----------------------------------------------------------------------------------------------------------------------------------
    function function_hash($password, $email) {
        $password_hash = hash('sha256', $password);
        $email_hash = hash('sha512', $email);
        $HASH = (substr($password_hash, 3, 0)).((substr($password_hash, 0, -4).(substr($email_hash, 2, -2))));
        return $HASH;
    }
#-----------------------------------------------------------------------------------------------------------------------------------
function timeout() {
    if (isset($_SESSION["token"]["time"])) {
        $_SESSION["token"]["time"] = time();
        return;
    }
    header("Location: ../web-activity-tracker/login/login.php");
}
#-----------------------------------------------------------------------------------------------------------------------------------
#-----------------------------------------------------------------------------------------------------------------------------------
function user_data($db, string $field = "username") {
    $sql = "SELECT * FROM apk_users where user_id=:id";
    $con = $db->prepare($sql);
    $con->bindValue(":id", $_SESSION["token"]["user"], PDO::PARAM_INT);
    $con->execute();
    $data = $con->fetchAll(PDO::FETCH_ASSOC);
    return $data["0"][$field];
}
?>
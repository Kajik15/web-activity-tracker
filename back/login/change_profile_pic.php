<?php
include("../include/config.php");
timeout();

if (isset($_FILES["new_profile_pic"])) {
    if ($_FILES["new_profile_pic"]["error"] === UPLOAD_ERR_OK) {
        if ($_FILES["new_profile_pic"]["size"] < 2*1024*1024) {
            if ($_FILES["new_profile_pic"]["type"] == "image/png") {

                $tmp = $_FILES["new_profile_pic"]["tmp_name"];
                $img = imagecreatefrompng($tmp);
                [$w, $h] = getimagesize($tmp);
                $size = max(1, (int)(min($w, $h) / max(1, min(4, (float)($_POST["zoom"] ?? 1)))));
                $img = imagecrop($img, [
                    "x" => (int)(($w - $size) * max(0, min(100, (float)($_POST["x"] ?? 50))) / 100),
                    "y" => (int)(($h - $size) * max(0, min(100, (float)($_POST["y"] ?? 50))) / 100),
                    "width" => $size,
                    "height" => $size
                ]);
                $img = imagescale($img, 512, 512);
                imagesavealpha($img, true);
                imagepng($img, $tmp);

                $sql = "UPDATE apk_users SET profile_pic = :p WHERE user_id = :i";
                $con = $db->prepare($sql);
                $con->bindValue(':p', file_get_contents($_FILES['new_profile_pic']['tmp_name']), PDO::PARAM_LOB);
                $con->bindValue(":i", $_SESSION["token"]["user"], PDO::PARAM_INT);
                $con->execute();
                $_SESSION["toast"]["info"] = "Profile picture was succesfully updated!";
            }else {
                $_SESSION["toast"]["error"] = "Profile picture only supports type png for now. Use online converter instead!";
            }
        }else {
            $_SESSION["toast"]["error"] = "File reached the allowed limit! (Max: 2MB)";
        }
    }else {
        switch ($_FILES["new_profile_pic"]["error"]) {
            case UPLOAD_ERR_INI_SIZE:
                $_SESSION["toast"]["error"] = "File was too big to upload!";
                break;
            case UPLOAD_ERR_NO_FILE:
                $_SESSION["toast"]["error"] = "No file was detected!";
                break;
            default:
                $_SESSION["toast"]["error"] = "File upload went wrong, please try again!";
        }
    }
}else {
    $_SESSION["toast"]["error"] = "Changing profile picture failed, please try again!";
}
header("location: ../../home.php");
?>

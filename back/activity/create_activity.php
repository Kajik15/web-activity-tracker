<?php
include("../include/config.php");
timeout();

if (isset($_POST["activity_name"]) and isset($_POST["activity_category"]) and isset($_POST["activity_type"]) and isset($_POST["activity_time_hr"]) and isset($_POST["activity_time_min"]) and isset($_POST["activity_period"])) {
    if ($_POST["activity_name"] != "" and strlen($_POST["activity_name"]) < 65 ) {
        if (in_array($_POST["activity_category"], ["Sport", "Game", "Study", "Health"])) {
            if (in_array($_POST["activity_type"], ["Positive", "Negative"])) {
                if ($_POST["activity_type"] == "Positive") {$_POST["activity_type"] = 1;}
                if ($_POST["activity_type"] == "Negative") {$_POST["activity_type"] = 0;}
                if ($_POST["activity_time_hr"] == "") {$_POST["activity_time_hr"] = 0;}
                if (is_numeric($_POST["activity_time_hr"]) and $_POST["activity_time_hr"] >= 0) {
                    if ($_POST["activity_time_min"] == "") {$_POST["activity_time_min"] = 0;}
                    if (is_numeric($_POST["activity_time_min"]) and $_POST["activity_time_min"] >= 0 and $_POST["activity_time_min"] <= 59) {
                        if (in_array($_POST["activity_period"], ["Day", "Week", "Month"])) {
                            if ($_POST["activity_time_hr"] != 0 or $_POST["activity_time_min"] != 0) {
                                $time = sprintf("%02d:%02d:00", $_POST["activity_time_hr"], $_POST["activity_time_min"]);
                                $sql = "INSERT INTO apk_activity (activity_id, user_id, activity_name, category, type, max_time, period) VALUES (null, :i, :n, :c, :t, :m, :p)";
                                $con = $db->prepare($sql);
                                $con->bindValue(":i", $_SESSION["token"]["user"], PDO::PARAM_INT);
                                $con->bindValue(":n", $_POST["activity_name"], PDO::PARAM_STR);
                                $con->bindValue(":c", $_POST["activity_category"], PDO::PARAM_STR);
                                $con->bindValue(":t", $_POST["activity_type"], PDO::PARAM_INT);
                                $con->bindValue(":m", $time, PDO::PARAM_STR);
                                $con->bindValue(":p", $_POST["activity_period"], PDO::PARAM_STR);
                                $con->execute();
                                $_SESSION["toast"]["info"] = "New activity succesfully created!";
                            }else {
                                $_SESSION["toast"]["error"] = "Time needs to be set (both hour and minutes cant be 0)!";
                            }
                        }else {
                            $_SESSION["toast"]["error"] = "Period isnt a valid time period!";
                        }
                    }else {
                        $_SESSION["toast"]["error"] = "Hour has to be a positive number between 0 and 59!";
                    }
                }else {
                    $_SESSION["toast"]["error"] = "Hour has to be a positive number or 0!";
                }
            }else {
                $_SESSION["toast"]["error"] = "Type isnt a valid type!";
            }
        }else {
            $_SESSION["toast"]["error"] = "Category isnt a valid category!";
        }
    }else {
        $_SESSION["toast"]["error"] = "Actvity name must be between 0 and 64 characters long!";
    }
}else {
    $_SESSION["toast"]["error"] = "One or more fields failded to send!";
}
header("location: ../../activity.php");
?>

<?php
include("../include/config.php");
timeout();

unset($_SESSION["token"]["time"]);
unset($_SESSION["token"]["user"]);
header("location: ../../home.php");
?>

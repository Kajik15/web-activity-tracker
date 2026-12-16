<?php
    include("db.php");
    include("functions.php");

    $folderHash = substr(hash('sha512', __DIR__), 0, 13);
    session_name('APP_' . $folderHash);
    session_start();
?>
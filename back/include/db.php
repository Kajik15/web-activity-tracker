<?php
    $host = '127.0.0.1';
    $dbname = 'babinkr25';
    $username = 'babinkr25';
    $password = 'tyNHBiUb';

    try {
        $db = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
        $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

    } catch (PDOException $e) {
        die("Connecting to database failed: " . $e->getMessage());
    }
?>
<?php
#-----------------------------------------------------------------------------------------------------------------------------------
    function function_hash($password, $email) {
        $password_hash = hash('sha256', $password);
        $email_hash = hash('sha512', $email);
        $HASH = (substr($password_hash, 3, 0)).((substr($password_hash, 0, -4).(substr($email_hash, 2, -2))));
        return $HASH;
    }
#-----------------------------------------------------------------------------------------------------------------------------------
?>
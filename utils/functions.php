<?php

    require_once "../config/database.php";
    function isEmailExists($email){
        $query = database()->prepare("select * from users where email=?");
        $query->execute([$email]);
        $num_rows = $query->rowCount();
        return $num_rows;
    }

    function verifyPassword($email,$password){
        $stmt = database()->prepare("select hash from users where email=?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        return password_verify($password,$user['hash']);
    }
?>
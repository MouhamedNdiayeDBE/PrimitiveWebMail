<?php
    function emailExists($email){
        require_once "../config/database.php";
        $query = database()->prepare("select * from users where email=?");
        $query->execute($email);
        $num_rows = $query->rowCount();
        return $num_rows;
    }

    
?>
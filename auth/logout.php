<?php
    require_once "login.php";

    if($_SERVER['REQUEST_METHOD'] === "GET"){

        if(isset($_SESSION['user']) and !empty($_SESSION['user'])){
            session_destroy();
            unset($_SESSION['user']);
        }
    }
?>
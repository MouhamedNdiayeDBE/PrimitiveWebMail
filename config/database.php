<?php
    function database(){
        $host = "localhost";
        $user = "root";
        $password = "";
        $dbname = "primitiveWebMail";

        $dsn = "mysql:host=$host;dbname=$dbname";

        $con = new PDO($dsn,$user,$password);
        return $con;
    }
?>
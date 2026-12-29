<?php 
    function connect_db(){
        $host = 'localhost';
        $user = 'root';
        $pass = '';
        $db_name ='university_course_registration';

        $connection = mysqli_connect($host,$user,$pass,$db_name);

        if(!$connection){
            die("Databas connection failed");
        }
        $connection->set_charset("utf8mb4");
        return $connection;

    }

?>
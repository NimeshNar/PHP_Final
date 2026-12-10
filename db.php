<?php

session_start();
$conn = new mysqli("localhost","root","","restaurant_db");

if(!$conn){
    echo "Database Not Connected";
}

?>
<?php
$conn = mysqli_connect("localhost","root","abhi123","gym_project");
if(!$conn){
    die("Database Connection Failed");
}
session_start();
?>
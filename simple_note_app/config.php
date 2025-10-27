<?php

$servername = 'localhost';
$username   = 'root';
$password   = '';
$db_name    = 'simple_note-app';

//contect database
$conn = mysqli_connect($servername,$username,$password,$db_name);
//connection cheack
if(!$conn){
    die("Database not connect". mysqli_connect_error());
}

?>
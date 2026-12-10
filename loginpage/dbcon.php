<?php

//database connection
$conn= new mysqli('localhost','root','','hms');
if($conn->connect_error)
{
   die('Connection Failed: '.$conn->connect_error);
}
?>
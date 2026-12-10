<?php


$servername="localhost:3306";

$uname="root";

$pass="";

$db="hms";


$conn=mysqli_connect($servername,$uname,$pass,$db);


if(!$conn)
{

    die("Connection Failed");

}


$sql = "SELECT * FROM hms_appointments";
$query = $conn->query($sql);

echo "$query->num_rows";
?>
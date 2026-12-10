<?php
session_start();

//connect to database
$conn = mysqli_connect("localhost","root","","hms");

//check connection
if (!$conn) {
  die("Connection failed: " . mysqli_connect_error());
}

//get username and password from form
$email = $_POST["email"];
$password = $_POST["password"];

//query the database for matching username and password
$sql = "SELECT * FROM hms_users WHERE email='$email' AND password='$password'";
$result = mysqli_query($conn, $sql);

//check if a matching record was found
if (mysqli_num_rows($result) == 1) {
  //set session variable to indicate that the user is logged in
  $_SESSION["loggedin"] = true;
  //redirect to the dashboard page
  header("C:\xampp\htdocs\loginpage\dashboard.php");
} else {
  //display error message and redirect to login page
  echo "Invalid username or password. Please try again.";
}
//close database connection
mysqli_close($conn);
?>
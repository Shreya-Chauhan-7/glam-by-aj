<?php 
session_start();

$conn = new mysqli('localhost','root','','hms');

$name = $_POST['f_name'];
$email = $_POST['email'];
$phoneno = $_POST['ph_no'];
$mk_type = $_POST['mk_type'];
$date = date('Y-m-d',strtotime($_POST['date']));
$slot = $_POST['slot'];

  //Database connection

if($conn->connect_error)
{
    die('Connection Failed:'.$conn->connect_error);
}
else
{
    $query = "INSERT INTO `hms_appointments` (`f_name`,`email`,`ph_no`,`mk_type`,`appointment_date`,`slot`) VALUES ('$name','$email','$phoneno','$mk_type','$date','$slot');";
    

    if(preg_match('/^[0-9]{10}+$/', $phoneno))
    {
      if( filter_var($email, FILTER_VALIDATE_EMAIL))
      {
        $query_run=mysqli_query($conn,$query);
      if ($query_run) 
      {
        
        header("Location: address.html");
        exit(0);
      }
      else 
      {
        $alert="<script>alert('registration not done successfully...');</script>";
        $_SESSION['message'] = $alert;
        header("Location: registration.php");
        exit(0);
      }

      }
      else
      {
        $alert="<script>alert('Invalid Email ID');</script>";
      $_SESSION['message'] = $alert;
      header("Location: registration.php");
      exit(0);

      }
      
    }
    else 
    {
      $alert="<script>alert('Invalid Phone number');</script>";
      $_SESSION['message'] = $alert;
      header("Location: registration.php");
      exit(0);
    }
    
    
    
    $conn->close();
}
?>
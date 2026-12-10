<?php
session_start();
$conn = mysqli_connect("localhost","root","","hms");

if(isset($_POST['stud_delete_btn']))
{
    $id = $_POST['delete_stud_id'];

    $query = "DELETE FROM hms_appoimtments WHERE id='$id' ";
    $query_run = mysqli_query($conn, $query);

    if($query_run)
    {
        $_SESSION['status'] = "Data Deleted Successfully";
        header("Location: delete-data-by-id.php");
    }
    else
    {
        $_SESSION['status'] = "Data Not Deleted";
        header("Location: delete-data-by-id.php");
    }
}
session_end();

?>
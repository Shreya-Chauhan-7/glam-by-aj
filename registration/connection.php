<?php
 
$conn = "";
  
try {
    $servername = "localhost:3306";
    $dbname = "hms";
    $username = "adam@phpzag.com";
    $password = "123";
  
    $conn = new PDO(
        "mysql:host=$servername; dbname=hms",
        $username, $password
    );
     
   $conn->setAttribute(PDO::ATTR_ERRMODE,
                    PDO::ERRMODE_EXCEPTION);
}
catch(PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}
 
?>
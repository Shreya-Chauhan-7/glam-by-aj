<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="registration.css">
    <title>Registration</title>
    <script src="validate.js"></script>

</head>
<body>
    <div class="container">
        <?php include('message.php');?>
        
        <form action= "aj.php" method="post">
            <h1>Register Yourself</h1>
            <div class="content">
                <div class="inbox">
                    <label for="name"> Full Name</label>
                    <input type="text" placeholder="Enter Full Name" name="f_name" required>  
                </div>

                <div class="inbox">
                    <label for="email">Email-ID</label>
                    <input type="email" placeholder="Enter Valid Email-ID"  name="email" required>  
                </div>
                
                <div class="inbox">
                    <label for="phoneno">Phone Number</label>
                    <input type="tel" placeholder="Enter Your Phone Number" size="10" maxlength="10" name="ph_no" required min="10" max="11">  
                </div>
                <div class="inbox">
                <label for="date"> Your Date Of Birth</label>
                <input type="date" id="date" name="date" required>
            </div>
                <div class="inbox">
                <label for="Password">Create Password</label>
                <input type="Password" placeholder="Create Your Password" size="10" maxlength="10" name="Password" required min="10" max="11">  
                <div class="gender-catgory">
                </div>
            </div>
<br>
            <div class="alert">
                <p><b>NOTE* <br>Please fill in all the mandatory details .</b></p>
            </div>

            <div class="button-container">
                <button type="submit">Register</button>
            </div>
             
        </form>
    </div>

</body>
</html>
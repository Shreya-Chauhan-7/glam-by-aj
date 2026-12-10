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
        <?php include('message.php');       ?>
        
        <form action= "aj.php" method="post">
            <h1>Book An Appointment</h1>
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
                
                

                <span class="gender-title">Type Of Makeup</span>
                <div class="gender-catgory">
                    <input type="radio" name="mk_type" value="Bridal Makeup" id="Bridal" required>
                    <label for="mk_type">Bridal Makeup</label>
                    <input type="radio" name="mk_type" value="Classic Makeup" id="Classic">
                    <label for="mk_type">Classic Makeup</label>
                    <input type="radio" name="mk_type" value="Party Makeup" id="Party">
                    <label for="mk_type">Party Makeup</label>
                </div>
            </div>
            
            <div class="inbox">
                <label for="date">Book your date</label>
                <input type="date" id="date" name="date" required>
            </div>

            <div class="inbox">
            <label for="slot">Book your slot <br><br>
                <select name="slot" required>
                    <option value="Morning">Morning</option>
                    <option value="Afternoon">Afternoon</option>
                    <option value="Evening">Evening</option>
                </select></label>
              </div>
<br>
            <div class="alert">
                <p><b>NOTE* <br>Cancelation not applicable. Kindly contact the artist for any queries.</b></p>
            </div>

            <div class="button-container">
                <button type="submit">BOOK</button>
            </div>
             
        </form>
    </div>

</body>
</html>
<?php
session_start();
error_reporting(0);
include('dbcon.php');

  ?>
<!DOCTYPE HTML>
<html>
<head>
<title> All Appointment</title>
<h1><div class="box-topic"><b>Total Appointments</div></h1>
						
					<h1>	<div class="indicator">
             <?php include 'count.php';?> </b></h1>
<?php
    include "dbcon.php";
$qry="select * from hms_appointments";
      
$cnt = 1;
        
$result=mysqli_query($conn,$qry);

        
          
echo"<table class='table table-bordered table-hover'>
  
<thead>            
<tr>
 <br>               
<th>id</th>
                  
<th>Name</th>
                  
<th>Email</th>
                  
<th>Phone Number</th>
                  
<th>Makeup Type</th>
<th>Date</th>  
<th>Slot</th>
<th>status</th>                     
</tr>           
</thead>";
              
            
while($row=mysqli_fetch_array($result))
{
            
            
	echo"<tbody> 
               
                
	<td>".$cnt."</div></td>
					
	<td>".$row['f_name']."</div></td>
					
	<td>".$row['email']."</div></td>
	
	<td>".$row['ph_no']."</div></td>
	<td>".$row['mk_type']."</div></td>
	<td>".$row['appointment_date']."</div></td>
	<td>".$row['slot']."</div></td>  
	<td>".$row['status']."</div></td>                   
	
	
	</tbody>";
			  
	$cnt++;  
	}
           
?></tbody> </table> 
					</div>
				</div>
			</div>
		</div>
		<!--footer-->
		 <?php include_once('footer.php');?>
        <!--//footer-->
	</div>
	<!-- Classie -->
		<script src="js/classie.js"></script>
		<script>
			var menuLeft = document.getElementById( 'cbp-spmenu-s1' ),
				showLeftPush = document.getElementById( 'showLeftPush' ),
				body = document.body;
				
			showLeftPush.onclick = function() {
				classie.toggle( this, 'active' );
				classie.toggle( body, 'cbp-spmenu-push-toright' );
				classie.toggle( menuLeft, 'cbp-spmenu-open' );
				disableOther( 'showLeftPush' );
			};
			
			function disableOther( button ) {
				if( button !== 'showLeftPush' ) {
					classie.toggle( showLeftPush, 'disabled' );
				}
			}
		</script>
	<!--scrolling js-->
	<script src="js/jquery.nicescroll.js"></script>
	<script src="js/scripts.js"></script>
	<!--//scrolling js-->
	<!-- Bootstrap Core JavaScript -->
	<script src="js/bootstrap.js"> </script>
</body>
</html>
<?php 
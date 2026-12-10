<!DOCTYPE html>
<!-- Designined by CodingLab | www.youtube.com/codinglabyt -->
<html lang="en" dir="ltr">
  <head>
    <meta charset="UTF-8">
    <!--<title> Responsiive Admin Dashboard | CodingLab </title>-->
    <link rel="stylesheet" href="style1.css">
    <!-- Boxicons CDN Link -->
    <link href='https://unpkg.com/boxicons@2.0.7/css/boxicons.min.css' rel='stylesheet'>
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
<style>

</style>   
</head>
<body>
       <br><br>
    <div class="home-content">
      <div class="overview-boxes">
        <div class="box">
          <div class="right-side">
          <div class="form-group">
                                        <label>From Date</label>
                                        <input type="date" name="from_date" value="<?php if(isset($_GET['from_date'])){ echo $_GET['from_date']; } ?>" class="form-control">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>To Date</label>
                                        <input type="date" name="to_date" value="<?php if(isset($_GET['to_date'])){ echo $_GET['to_date']; } ?>" class="form-control">
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Click to Search</label> <br>
                                      <button type="submit" class="btn btn-primary">Search</button>
                                    </div>
                                </div>
                            </div>
            
            
            <div class="indicator">
             <?php include 'count.php';?> 
              
            </div>
          </div>
          
        </div>
          
              
            </div>
          </div>
          
        </div>
  
              
            </div>
          </div>
          
        </div>
        
      </div>

          <?php


include "dbcon.php";
      
$qry="select * from hms_appointments";
      
$cnt = 1;
        
$result=mysqli_query($conn,$qry);

        
          
echo"<table class='table table-bordered table-hover'>
 <br> <br>      
<thead>            
<tr>
                  
<th>#</th>
                  
<th>Name</th>
                  
<th>Email</th>
                  
<th>Phone Number</th>
                  
<th>Makeup Type</th>
<th>Date</th>  
<th>Slot</th>  
<th>status</th>                   
</tr>           
</thead>";
              
<?php 
$con = mysqli_connect("localhost","root","","hms");

if(isset($_GET['from_date']) && isset($_GET['to_date']))
{
    $from_date = $_GET['from_date'];
    $to_date = $_GET['to_date'];

    $query = "SELECT * FROM hms_appointments WHERE appointment_date BETWEEN '$from_date' AND '$to_date' ";
    $query_run = mysqli_query($con, $query);

    if(mysqli_num_rows($query_run) > 0)
    {
        foreach($query_run as $row)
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
<td><a href='test_del.php?id=".$row['id']."'>Delete</a></td>               


</tbody>";
          
$cnt++;  
}
}
    }
  
?>
          
        </div>
    </div>
  </section>

  <script>
   let sidebar = document.querySelector(".sidebar");
let sidebarBtn = document.querySelector(".sidebarBtn");
sidebarBtn.onclick = function() {
  sidebar.classList.toggle("active");
  if(sidebar.classList.contains("active")){
  sidebarBtn.classList.replace("bx-menu" ,"bx-menu-alt-right");
}else
  sidebarBtn.classList.replace("bx-menu-alt-right", "bx-menu");
}
 </script>

</body>
</html>
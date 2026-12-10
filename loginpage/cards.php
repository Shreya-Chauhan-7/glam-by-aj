<html>
<head> 
  <br>  <br><h3><b><u><center>ADMIN DASHBOARD</center></b></u></h3>
<meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
  <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.1/dist/jquery.slim.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
  <link rel="stylesheet" href="cards.css">

  </style>
<script type="text/javascript">
function validate()
{
alert("Choose a dish")
}
</script>
</head>
<body> <br> <br><br>
<div class="row">
  <div class="col-sm-6">
    <div class="card">
      <div class="card-body">
        <h5 class="card-title">Total Appointments</h5>
        <p class="card-text">View total registered appointments.</p>
        <a href="allappointment.php" class="btn btn-primary">View</a>
      </div>
    </div>
  </div>
  <br>
  <div class="col-sm-6">
    <div class="card">
      <div class="card-body">
        <h5 class="card-title">Search Appointments</h5>
        <p class="card-text">Search appointment according to the dates u prefer.</p>
        <a href="../search/index.php" class="btn btn-primary">Search</a>
      </div>
    </div>
  </div>
<br> 
<br>  <div class="col-sm-6">
    <div class="card">
      <div class="card-body">
        <h5 class="card-title">Delete Appointments</h5>
        <p class="card-text">Delete the appointments you want.</p>
        <a href="view.php" class="btn btn-primary">Delete</a>
      </div>
    </div>
  </div>
</div>

</body>
</html>
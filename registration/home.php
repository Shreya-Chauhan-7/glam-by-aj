<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Glam by AJ Makeover</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
  <link rel="stylesheet" type="text/css" href="https://unpkg.com/boxicons@2.0.7/css/boxicons.min.css ">
  <link rel="stylesheet" href="home.css">
  <link rel="stylesheet" href="about.css">
  <script>   
    function welcome() {   
    window.open("registration.php");  
    }  
    </script>
</head>

<body>
  <header class="header">
    <a href="#" class="logo">AJ<span> Makeover</span></a>
    

    <nav class="nav-items">
      
      <a href="#">Home</a>
      <a href="our service.php"target="_blank">Our Services</a>
      <a href="..\newcart\cart.php"target="_blank">Our Products</a>
      <a href="#contactus">Contact Us</a><br>
      <a href="#aboutus">About Us</a>
      <br> 
      <a href="..\loginpage\index.php" target="_blank">AdminLogin</a>
    </nav>
  </header>
  <main>
    <div class="intro">
      <h1>Glam By AJ Makeover</h1>
      <p>Womens Beauty Parlour.</p>
      <button onclick="welcome()">Get an appointment</button>
    </div>
      <div id="aboutus" class="navbar background">
        <nav class="navbar background">
          <div class="start">  <h1> <ul> <u> About us</u></ul></h1>
          </div>  
    </nav>
      <div class="about-us">
          <div class="about-us-text">
            <p>Established 3 years ago in 2020 , Glam By AJ Makeover is located in Koparkhairne, Thane.
                At Glam By AJ Makeover, we have confidence in excellence with a heart. We have made a beauty studio that offers the most noteworthy quality benefits in a setting that is more advantageous for the earth, our visitors, and our staff.
                We celebrate women in their real, most raw, authentic brilliance, who believe in themselves and are ready to step into the look they love.
                We offer services like general makeup services, fashion makeup, bridal makeup, etc.
                We also provide makeup courses to help individuals with interest, dedication & passion in the world of makeup & build a career & profession out of it. 
                The professional makeup courses we offer will enable students get a grasp on the minutest details of makeup and detailed curriculum will help one grow in the makeup industry. Makeup classes are going to be fun and full of hands-on training with our expert.</p>
          </div>
          <img src="hi.jpg" alt="me">
        </div>
      </div>
  </main>
  <footer class="footer">
    <div class="copy">© 2023 GlambyAJMakeover</div>
    <div class="bottom-links">
        <div id="contactus" class="links">
          <span>Contact</span>
          <a href="tel:91376 84074">
            <i class="fa fa-phone"></i> 91376 84074
          </a>
        </div>
      <div class="links">
        <span>Social Links</span>
        <a href="#"><i class="fab fa-facebook"></i></a>
        <a href="#"><i class="fab fa-twitter"></i></a>
        <a href="https://instagram.com/glam_by_aj_makeover?igshid=YmMyMTA2M2Y=" target="_blank"><i class="fab fa-instagram"></i></a>
      </div>
    </div>
  </footer>
</body>

</html>
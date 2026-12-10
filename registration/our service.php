<!DOCTYPE html>
<html>
<head>
<title> Our Services </title>

<!-- External CSS File --->

<link rel="stylesheet" type="text/css" href="service.css">
<link rel="stylesheet" type="text/css" href="style.css">
<!--Boxicon font css ----->
<link rel="stylesheet" type="text/css" href="https://unpkg.com/boxicons@2.0.7/css/boxicons.min.css ">
</head>
<body>
<div class="wrapper">
<h1>Our Services</h1>

<p>Welcome To Glame By AJ Makeover</p>

<div class="content-box"> 
	<div class="card">
		<i class="bx bx-paint bx-md"></i>
			<h2>Skin Care</h2>
			<p> We gives many of skin care services such as Pimple Treatment,De-Taning,Facial,etc.</p>
				<div class="container">
                    <button class="click">Show More</button>
                    <div class="list">
                        <button class="links">Skin Care</button>
                        <button class="links">De-Taning</button>
                        <button class="links">Facial</button>
                        <button class="links">Pimple Treatment</button>
                        <button class="links">Consultation</button>
                    </div>
                </div>
            </div>



<div class="card">
		<i class="bx bx-paint bx-md"></i>
			<h2>Hair Care</h2>
			<p> We also provide Hair care services such as Straightning, Hair Colour.</p>
				<div class="container">
                    <button class="click">Show More</button>
                    <div class="list">
                        <button class="links">Hair Care</button>
                        <button class="links">Hair Styling</button>
                        <button class="links">Hair Straightning</button>
                        <button class="links">Hair Colour</button>
                        <button class="links">Consultation</button>
                    </div>
                </div>
            </div>



<div class="card">
		<i class="bx bx-paint bx-md"></i>
			<h2>Makeup</h2>
			<p> We also do makeup for special occasion such as Weddings.</p>
				<div class="container">
                    <button class="click">Show More</button>
                    <div class="list">
                        <button class="links">Party Makeup</button>
                        <button class="links">Engagement Makeup</button>
                        <button class="links">Reception Makeup</button>
                        <button class="links">Photoshoot Makeup</button>
                        <button class="links">HD Makeup</button>
                    </div>


        </div>
        </div>



<div class="card">
		<i class="bx bx-paint bx-md"></i>
			<h2>Bridal Makeup</h2>
			<p> We provide special services for bride.</p>
				<div class="container">
                    <button class="click">Show More</button>
                    <div class="list">
                        <button class="links">Bridal HD Makeup</button>
                        <button class="links">Bridal Airbrush Makeup</button>
                        <button class="links">Pre-Bridal Package</button>
                        <button class="links">Bridal Hairstyling</button>
                        <button class="links">Bridal Consultation</button>
                    </div>

        </div>
        </div>




<div class="card">
		<i class="bx bx-heart bx-border-circle bx-md"></i>
			<h2>Womens Services</h2>
			<p> We have special services for Womens such as Keratin Treatements,Hair Straightning etc.</p>
                <div class="container">
                    <button class="click">Show More</button>
                    <div class="list">
                        <button class="links">Luxury Spa Therapy</button>
                        <button class="links">Advanced Skin Care</button>
                        <button class="links">Nail Art & Extensions</button>
                        <button class="links">Aromatherapy Massage</button>
                        <button class="links">Personal Beauty Consultation</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</div>

<script>
  document.querySelectorAll('.click').forEach(button => {
    button.addEventListener('click', () => {
      const list = button.nextElementSibling;
      list.classList.toggle('show');
    });
  });
</script>

</body>
</html>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
  <link rel="stylesheet" href="cart.css">
  <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
  <script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>
</head>
<body>
  <header>
    <div class="nav">

      <a href="#" class="logo">
        <ion-icon name="cart"></ion-icon>
        Glam By AJ
      </a>

      <div class="box">
        <div class="cart-count">0</div>
        <ion-icon name="cart"  id="cart-icon" ></ion-icon>
      </div>

      <div class="cart">
        <div class="cart-title">Cart Items</div>
        <div class="cart-content">

        </div>
        
      <div class="total">
        <div class="total-title">Total</div>
        <div class="total-price">Rs.0</div>
      </div>

      <div class="pay" >
        <button onclick="window.location.href = 'address.html';">PROCEED</button>
    </div>
    
      <ion-icon name="close" id="cart-close"></ion-icon>

      </div>
    </div>
  </header>
  <div class="container">
    <h2 class="title">Discover the Best Makeup Essentials</h2>
    <div class="shop-content">


      <div class="food-box">
        <div class="pic">
          <img src="primer.jpg" class="food-img">
        </div>
        <h2 class="food-title">Primer</h2>
        <span class="food-price">Rs.279</span>
        <ion-icon name="cart" class="add-cart"></ion-icon>
      </div>

      <div class="food-box">
        <div class="pic"><img src="makeupbag.jpg" class="food-img"></div>
        <h2 class="food-title">Dusty Rose Pink Cosmetic Bag - Set Of 3</h2>
        <span class="food-price">Rs.899</span>
        <ion-icon name="cart" class="add-cart"></ion-icon>
      </div>
      
  
      <div class="food-box">
        <div class="pic"><img src="eyeshadow.jpg" class="food-img"></div>
        <h2 class="food-title">Eyeshadow Palette</h2>
        <span class="food-price">Rs.349</span>
        <ion-icon name="cart" class="add-cart"></ion-icon>
      </div>
  
      <div class="food-box">
        <div class="pic"><img src="serum.jpg" class="food-img"></div>
        <h2 class="food-title">Gloww Skin Serum with Vitamin C & Niacinamide</h2>
        <span class="food-price">Rs.499</span>
        <ion-icon name="cart" class="add-cart"></ion-icon>
      </div>
  
      <div class="food-box">
        <div class="pic"><img src="makeupset.jpg" class="food-img"></div>
        <h2 class="food-title">Daily Essentials Makeup Set</h2>
        <span class="food-price">Rs.1999</span>
        <ion-icon name="cart" class="add-cart"></ion-icon>
      </div>
  
      <div class="food-box">
        <div class="pic"><img src="blender.jpg" class="food-img"></div>
        <h2 class="food-title">Makeup Sponge Beauty Blender</h2>
        <span class="food-price">Rs.299</span>
        <ion-icon name="cart" class="add-cart"></ion-icon>
      </div>
  
  
      <div class="food-box">
        <div class="pic"><img src="compact.jpg" class="food-img"></div>
        <h2 class="food-title">Glow Oil Control Compact</h2>
        <span class="food-price">Rs.499</span>
        <ion-icon name="cart" class="add-cart"></ion-icon>
      </div>
  
  
      <div class="food-box">
        <div class="pic"><img src="mascara.jpg" class="food-img"></div>
        <h2 class="food-title">Mascara <br> Combo Offer</h2>
        <span class="food-price">Rs.649</span>
        <ion-icon name="cart" class="add-cart"></ion-icon>
      </div>
        

      <div class="food-box">
        <div class="pic"><img src="remover.jpg" class="food-img"></div>
        <h2 class="food-title">Makeup Remover</h2>
        <span class="food-price">Rs.249</span>
        <ion-icon name="cart" class="add-cart"></ion-icon>
      </div>

      <div class="food-box">
        <div class="pic"><img src="brushes.jpg" class="food-img"></div>
        <h2 class="food-title">Makeup Brush Set</h2>
        <span class="food-price">Rs.1599</span>
        <ion-icon name="cart" class="add-cart"></ion-icon>
      </div>

      <div class="food-box">
        <div class="pic"><img src="eyeliner.jpg" class="food-img"></div>
        <h2 class="food-title">12 Colors Matte Liquid Eyeliner Set</h2>
        <span class="food-price">Rs.599</span>
        <ion-icon name="cart" class="add-cart"></ion-icon>
      </div>

      <div class="food-box">
        <div class="pic"><img src="concealer.jpg" class="food-img"></div>
        <h2 class="food-title">Concealer</h2>
        <span class="food-price">Rs.550</span>
        <ion-icon name="cart" class="add-cart"></ion-icon>
      </div>


    </div>
  </div>
  <script src="cart.js"></script>
</body>
</html>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>PAZTAL | Premium Menswear</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins', Arial, sans-serif;
}

body{
    background:#FDF6E3; /* Cream background */
    color:#222;
}

/* Smooth scrolling */
html {
    scroll-behavior: smooth;
}

/* NAVBAR */
.navbar{
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:25px 70px; /* Increased padding for premium spacing */
    background:#1C3A2D; /* Dark green navbar */
    color:#FDF6E3;
}

.navbar h1{
    letter-spacing:3px;
    font-size:26px;
    color:#FDF6E3;
}

.navbar ul {
    list-style:none;
    display:flex;
    gap:80px;       /* Controls spacing between top right buttons */
    margin:0;
    padding:0;
}

.navbar ul li{
    font-size:14px;
    cursor:pointer;
    color:#FDF6E3;
    font-weight:bold; /* Bold menu items */
    transition: color 0.3s;
    padding: 0 15px;
}

.navbar ul li:hover{
    color:#D4AF37; /* Gold hover */
}

.navbar ul li a {
    color:#FDF6E3;
    text-decoration:none;
}

/* HERO */
.hero{
    height:65vh;
    background:linear-gradient(rgba(28,58,45,0.5), rgba(28,58,45,0.5)), url('hero.jpg') center/cover;
    display:flex;
    align-items:center;
    justify-content:center;
    text-align:center;
}

.hero h2{
    color:#FDF6E3;
    font-size:52px;
    letter-spacing:4px;
}

.hero p{
    color:#E3DCC8; /* muted cream */
    margin:15px 0;
    font-size:18px;
}

/* HERO BUTTON AS LINK */
.hero-button {
    display: inline-block;
    padding: 14px 35px;
    background: #3F5C45;
    color: #FDF6E3;
    font-size: 15px;
    text-decoration: none;
    cursor: pointer;
    transition: background 0.3s;
}

.hero-button:hover {
    background: #556B57;
}

/* SECTION */
.section{
    padding:70px;
}

.section-title{
    text-align:center;
    font-size:30px;
    margin-bottom:45px;
    color:#1C3A2D; /* Dark green title */
}

/* PRODUCTS */
.products{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
    column-gap:50px; /* Horizontal space between items */
    row-gap:60px; /* Vertical space between rows */
    margin-top:30px;
}

.product{
    border:1px solid #DDD6C5; /* beige border */
    border-radius:14px;
    overflow:hidden;
    transition:0.3s;
    background:#FCF8F2; /* light cream card */
}

.product:hover{
    transform:translateY(-8px);
    box-shadow:0 8px 20px rgba(28,58,45,0.3);
}

.product img{
    width:100%;
    height:330px;
    object-fit:cover;
}

.product-info{
    padding:18px;
    text-align:center;
}

.product-info h3{
    font-size:18px;
    margin-bottom:8px;
    color:#1C3A2D; /* dark green */
}

.product-info p{
    font-size:16px;
    color:#555;
    margin-bottom:12px;
}

.product-info button{
    width:100%;
    padding:10px;
    background:#3F5C45;
    color:#FDF6E3;
    border:none;
    cursor:pointer;
    transition: background 0.3s;
}

.product-info button:hover{
    background:#556B57;
}

/* Size Dropdown */
.product-info label {
    display: block;
    margin: 10px 0 5px;
    font-weight: bold;
    color: #1C3A2D;
    font-size: 14px;
}

.product-info select {
    width: 100%;
    padding: 8px;
    margin-bottom: 12px;
    border: 1px solid #DDD6C5;
    border-radius: 6px;
    background: #FCF8F2;
    font-size: 14px;
    cursor: pointer;
}

/* FEATURES */
.features{
    display:flex;
    justify-content:space-between;
    gap:25px;
    margin-top:70px;
    flex-wrap:wrap;
}

.feature{
    flex:1;
    min-width:200px;
    text-align:center;
    border:1px solid #DDD6C5;
    padding:30px;
    border-radius:12px;
    background:#FCF8F2;
}

.feature h4{
    margin-bottom:8px;
    color:#1C3A2D;
}

/* FOOTER */
footer{
    background:#1C3A2D;
    color:#FDF6E3;
    text-align:center;
    padding:30px;
    margin-top:60px;
    font-size:14px;
}
footer a{
    color:#D4AF37;
    text-decoration:none;
}
</style>
</head>

<body>

<!-- NAVBAR -->
<div class="navbar">
    <h1>PAZTAL</h1>
    <ul>
        <li><a href="#hero">Home</a></li>
        <li><a href="#featured">Collections</a></li>
        <li><a href="#features">About</a></li>
        <li><a href="#contact">Contact</a></li>
    </ul>
</div>

<!-- HERO -->
<div class="hero" id="hero">
    <div>
        <h2>OLD MONEY STYLES</h2>
        <p>Minimal � Premium � Timeless</p>
        <!-- Corrected: SHOP NOW button scrolls to products -->
        <a href="#featured" class="hero-button">SHOP NOW</a>
    </div>
</div>

<!-- FEATURED PRODUCTS -->
<div class="section" id="featured">
    <h2 class="section-title">Featured Collection</h2>

    <div class="products">

        <div class="product">
          <form action="placing2.html" method="post" onsubmit="return addToCart()">
            <img src="img100.jpg" alt="Linen Shirt" loading="lazy">
            <div class="product-info">
                <h3>Linen Shirt</h3>
                <p>?1,299</p>
                <label for="size1">Size:</label>
                <select id="size1">
                    <option value="S">S</option>
                    <option value="M">M</option>
                    <option value="L">L</option>
                    <option value="XL">XL</option>
                </select>
                <button>Add to Cart</button>
            </div>
        </div>

        <div class="product">

            <img src="img200.jpg" alt="Tailored Pants" loading="lazy">
            <form action="placing2.html" method="post" onsubmit="return addToCart()">
            <div class="product-info">
                <h3>Tailored Pants</h3>
                <p>?1,899</p>
                <label for="size2">Size:</label>
                <select id="size2">
                    <option value="S">S</option>
                    <option value="M">M</option>
                    <option value="L">L</option>
                    <option value="XL">XL</option>
                </select>
                <button>Add to Cart</button>
            </div>
        </div>

        <div class="product">
                <form action="placing2.html" method="post" onsubmit="return addToCart()">
            <img src="img300.jpg" alt="Premium T-Shirt" loading="lazy">
           <div class="product-info">
                <h3>Premium T-Shirt</h3>
                <p>?899</p>
                <label for="size3">Size:</label>
                <select id="size3">
                    <option value="S">S</option>
                    <option value="M">M</option>
                    <option value="L">L</option>
                    <option value="XL">XL</option>
                </select>
                <button>Add to Cart</button>
            </div>
        </div>

        <div class="product">
            <form action="placing2.html" method="post" onsubmit="return addToCart()">
            <img src="img400.jpg" alt="Casual Jacket" loading="lazy">
            <div class="product-info">
                <h3>Casual Jacket</h3>
                <p>?2,499</p>
                <label for="size4">Size:</label>
                <select id="size4">
                    <option value="S">S</option>
                    <option value="M">M</option>
                    <option value="L">L</option>
                    <option value="XL">XL</option>
                </select>
                <button>Add to Cart</button>
            </div>
        </div>

        <div class="product"> 
              <form action="placing2.html" method="post" onsubmit="return addToCart()">
            <img src="img500.jpg" alt="Luxury Hoodie" loading="lazy">
            <div class="product-info">
                <h3>Luxury Hoodie</h3>
                <p>?2,299</p>
                <label for="size5">Size:</label>
                <select id="size5">
                    <option value="S">S</option>
                    <option value="M">M</option>
                    <option value="L">L</option>
                    <option value="XL">XL</option>
                </select>
                <button>Add to Cart</button>
            </div>
        </div>

        <div class="product"> 
              <form action="placing2.html" method="post" onsubmit="return addToCart()">
            <img src="img700.jpg" alt="Street Sneakers" loading="lazy">
            <div class="product-info">
                <h3>Street Sneakers</h3>
                <p>?2,500</p>
                <label for="size6">Size:</label>
                <select id="size6">
                    <option value="S">S</option>
                    <option value="M">M</option>
                    <option value="L">L</option>
                    <option value="XL">XL</option>
                </select>
                <button>Add to Cart</button>
            </div>
        </div>

        <div class="product">
            <form action="placing2.html" method="post" onsubmit="return addToCart()">
            <img src="img800.jpg" alt="Denim Jacket" loading="lazy">
            <div class="product-info">
                <h3>Denim Jacket</h3>
                <p>?2,099</p>
                <label for="size7">Size:</label>
                <select id="size7">
                    <option value="S">S</option>
                    <option value="M">M</option>
                    <option value="L">L</option>
                    <option value="XL">XL</option>
                </select>
                <button>Add to Cart</button>
            </div>
        </div>

        <div class="product">
            <form action="placing2.html" method="post" onsubmit="return addToCart()">
            <img src="img900.jpg" alt="Casual Chinos" loading="lazy">
            <div class="product-info">
                <h3>Casual Chinos</h3>
                <p>?1,499</p>
                <label for="size8">Size:</label>
                <select id="size8">
                    <option value="S">S</option>
                    <option value="M">M</option>
                    <option value="L">L</option>
                    <option value="XL">XL</option>
                </select>
                <button>Add to Cart</button>
            </div>
        </div>

    </div>

    <!-- FEATURES -->
    <div class="features" id="features">
        <div class="feature">
            <h4>Free Shipping</h4>
            <p>Across India</p>
        </div>
        <div class="feature">
            <h4>Easy Returns</h4>
            <p>7-day return policy</p>
        </div>
        <div class="feature">
            <h4>Secure Payment</h4>
            <p>100% protected</p>
        </div>
        <div class="feature">
            <h4>Quality Guarantee</h4>
            <p>Premium materials & stitching</p>
        </div>
    </div>
</div>

<!-- FOOTER -->
<footer id="contact">
    � 2026 PAZTAL � Premium Menswear  
    <br>paztalsuport@gmail.com
    <br>Share your experience: 
    <a href="review.html">Write a Review</a>
</footer>

</body>
</html>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Rental Houses</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<style>
	
  nav { display: flex; justify-content: space-between; align-items: left; padding: 8px 40px; background: #fff; }
  nav h1 { font-size:30px; }
  nav ul { list-style: none; display: flex;font-family:sans-serif; gap:20px;font-size:30px; }
  nav ul li { cursor: pointer; }
  nav button {background:white; border: none; color: blue; border-radius: 5px; cursor: pointer;font-size:20px; }
  .home {
  height:700px;
  width:100%;
  background-image: url("backimg3.jpg");
  background-size:cover;
  color: white;
  text-align:center;
  }
 .home h1{
	color:black;
  text-items:center;
  text-align: center;
  color:blue;
  }
 .home p{
	color:blue;
  text-align:center;
  text-items:center;
  font-size: 25px;
  }
 .about h1{
            text-align: center;
            color: #2c3e50;
            font-size: 25px;
            padding-left:20px;
            padding-right: 20px;
        }
  .about h2{
            padding-left:20px;
            padding-right: 20px;
        }
  .about p {
            line-height: 1.7;
            color: #555;
            font-size:20px;
            padding-left:20px;
            padding-right: 20px;
        }
  .about img{
          float:right;
          height:320px;
          width:450px;
          padding-right:50px;
          }
  .listing{
          padding:20px;
        }
  body{
          margin:0;
          font-family: Arial;
      }

/* Header section */
  .sec{
          height:200px;
          width:100%;
          background-color:#666699;
      }

  .hd{
          padding:40px;
          font-size:35px;
          color:#f2f2f2;
          text-align:center;
      }

  .imghead {
          margin-right:10px;
          height:50px;
      }


/* Right content */
  .content {
          flex:1;
          padding:50px;
          background:#f4f4f4;
      }

/* Image cards */
  .card {
          width:330px;
          text-align:center;
          display:inline-block;
          margin:30px;
          border:1px solid #ccc;
          border-radius:8px;
          overflow:hidden;
          background:white;
          font-size:20px;
        }
  .btn{
          text-align:center;
          color:white;
      }
  .card img {
          width:100%;
          height:200px;
      }

  .card p {
          padding:8px;
          text-align:center;
      }
 .container {
          width:100%;
          margin: 50px auto;
          background: #fff;
          padding: 30px;
          text-align: center;
          background-image: url("conimg.jpg");
          background-repeat: no-repeat;
          background-size: cover;
          }
  .contact{
          font-size:30px;
          font-family: Arial,sans-serif,verdana;
          text-items:left;
          }
  .contact h1 {
          color: #2c7be5;
        }
  .contact h2 {
          color: #444;
        } 
  .contact p {
          font-size: 16px;
          line-height: 1.6;
          margin: 8px 0;
        }
  .social {
          margin-top: 20px;
        }
  .social a {
          margin: 0 10px;
          text-decoration: none;
          color: #2c7be5;
          font-weight: bold;
        }
  .footer {
      margin-top: 30px;
      font-size: 14px;
      color: #777;
    }

</style>
</head>
<body>

	<nav>
    <h1>Home Rent</h1>
    <ul>
      <li><a href="#home"><button>Home</button></a></li>
      <li><a href="#about"><button>About</button></a></li>
      <li><a href="#listing"><button>Listings</button></a></li>
      <li><a href="#contact"><button>Contact</button></a></li>
    
    </ul>
    <a href="login.php">
    <button>Login</button></a>
    
  </nav>
  <div class="home" id="home">
  	 <h1>Find Your Perfect Rental Home</h1>
    <p>Browse thousands of properties at the best prices</p>
</div>
 <div class="about" id="about">
        <h1>About Us</h1>

        <p>
            Welcome to our <span class="highlight">House Rental Platform</span>, your trusted place to find the perfect home.
            We connect property owners with tenants in a simple, secure, and efficient way.
        </p>

    
            <h2>Our Mission</h2>
            <p>
                Our mission is to make renting homes easy, transparent, and accessible for everyone.
                Whether you're searching for a small apartment or a family house, we provide verified listings
                to match your needs and budget.
            </p>
      

    
            <h2>What We Offer<img src="aboutimg.jpg"></h2>
            <p>
                ✔ Wide range of rental properties<br>
                ✔ User-friendly search experience<br>
                ✔ Verified property listings<br>
                ✔ Easy communication between owners and tenants
            </p>
        

        
            <h2>Why Choose Us?</h2>
            <p>
                We believe renting a home should be stress-free. Our platform focuses on trust, accuracy,
                and customer satisfaction to give you the best rental experience.
            </p>
          
            
          </div>
          <div class="listing" id="listing">
            <!-- Header -->
<div class="sec">
  <div class="hd">
    <img src="backimg.jpg" class="imghead">
    <b>Rental Houses</b>
  </div>
</div>

  <!-- Right Side Content -->
  <div class="content">

   
    <div class="card">
      <img src="img12.jpg">
      <p>2BHK - ₹15,000</p>
    <button type="button" class="btn btn-success" onclick="show(1)">More Details</button>
    </div>

    <div class="card">
      <img src="img13.jpg">
      <p>2BHK - ₹25,000</p>
      <button type="button" class="btn btn-success" onclick="show(2)">More Details</button>
    </div>
    <div class="card">
      <img src="img14.jpg">
      <p>2BHK - ₹10,000</p>
     <button type="button" class="btn btn-success" onclick="show(3)">More Details</button> 
    </div>
    <div class="card">
      <img src="img16.jpg">
      <p>2BHK - ₹12,000</p>
      <button type="button" class="btn btn-success" onclick="show(4)">More Details</button>
    </div>
    <div class="card">
      <img src="img18.jpg">
      <p>2BHK - ₹15,000</p>
      <button type="button" class="btn btn-success" onclick="show(5)">More Details</button>
    </div>
    <div class="card">
      <img src="img20.jpg">
      <p>2BHK - ₹22,000</p>
      <button type="button" class="btn btn-success" onclick="show(6)">More Details</button>
    </div>
    <div class="card">
      <img src="himg3.jpg">
      <p>2BHK - ₹28,000</p>
      <button type="button" class="btn btn-success" onclick="show(7)">More Details</button>
    </div>
    <div class="card">
      <img src="himg4.jpg">
      <p>2BHK - ₹25,000</p>
      <button type="button" class="btn btn-success" onclick="show(8)">More Details</button>
    </div>
    <div class="card">
      <img src="himg5.jpg">
      <p>2BHK - ₹30,000</p>
      <button type="button" class="btn btn-success" onclick="show(9)">More Details</button>
    </div>
    <div class="card">
      <img src="himg6.jpg">
      <p>2BHK - ₹25,000</p>
      <button type="button" class="btn btn-success" onclick="show(10)">More Details</button>
    </div>
    <div class="card">
      <img src="himg7.jpg">
      <p>2BHK - ₹23,000</p>
      <button type="button" class="btn btn-success" onclick="show(11)">More Details</button>
    </div>
    <div class="card">
      <img src="himg8.jpg">
      <p>2BHK - ₹25,000</p>
      <button type="button" class="btn btn-success" onclick="show(12)">More Details</button>
    </div>
    
  </div>
</div>
<div class="container" id="contact">

    <h1>Thank You!</h1>
    <p>We appreciate you visiting our website. Your support means a lot to us. If you have any questions or need assistance, feel free to contact us.</p>

    <div class="contact">
      <h2>Contact Us</h2>
      <p><strong>Email:</strong> support@yourwebsite.com</p>
      <p><strong>Phone:</strong> +91 98765 43210</p>
    
    </div>

    <div class="social">
      <p>Follow us:</p>
      <a href="#">Facebook</a>
      <a href="#">Instagram</a>
      <a href="#">Twitter</a>
    </div>

    <div class="footer">
      <p>© 2026 Your Website. All rights reserved.</p>
    </div>
  </div>
</body>
<script>
  function show(id){

  const isLoggedIn = localStorage.getItem("isLoggedIn");

  if (isLoggedIn === "true") {
    // ✅ If logged in → go to details
    window.location.href = "details.html?id="+id;
  } else {
    // ❌ Not logged in → go to login page
    window.location.href = "login.php";
  }
}
</script>
</html>
<?php
include('db.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
<title>SUNRISE HOTEL</title>
<!-- for-mobile-apps -->
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<meta name="keywords" content="Resort Inn Responsive , Smartphone Compatible web template , Samsung, LG, Sony Ericsson, Motorola web design" />
<script type="application/x-javascript"> addEventListener("load", function() { setTimeout(hideURLbar, 0); }, false);
		function hideURLbar(){ window.scrollTo(0,1); } </script>
<!-- //for-mobile-apps -->
<link href="css/bootstrap.css" rel="stylesheet" type="text/css" media="all" />
<link href="css/font-awesome.css" rel="stylesheet"> 
<link rel="stylesheet" href="css/chocolat.css" type="text/css" media="screen">
<link href="css/easy-responsive-tabs.css" rel='stylesheet' type='text/css'/>
<link rel="stylesheet" href="css/flexslider.css" type="text/css" media="screen" property="" />
<link rel="stylesheet" href="css/jquery-ui.css" />
<link href="css/style.css" rel="stylesheet" type="text/css" media="all" />
<script type="text/javascript" src="js/modernizr-2.6.2.min.js"></script>
<!--fonts-->
<link href="//fonts.googleapis.com/css?family=Oswald:300,400,700" rel="stylesheet">
<link href="//fonts.googleapis.com/css?family=Federo" rel="stylesheet">
<link href="//fonts.googleapis.com/css?family=Lato:300,400,700,900" rel="stylesheet">
<!--//fonts-->
<style>
/* Gallery Section */
.gallery-section {
  background-color: #f9f9f9;   /* ✅ light gray background */
  padding: 100px 0;
  text-align: center;
  position: relative;
  z-index: 1;
}

/* Section Title */
.gallery-section .section-title {
  font-size: 2.5rem;
  font-weight: 700;
  color: #002b5c;
  margin-bottom: 60px;
  text-transform: uppercase;
  letter-spacing: 1px;
}

/* Column & spacing */
.gallery1 {
  margin-bottom: 30px;
  position: relative;
  padding: 12px;  /* ✅ space between images */
}

/* Equal size for all images */
.gallery-grid img {
  width: 100%;
  height: 230px;
  object-fit: cover;
  border-radius: 8px;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
  transition: transform 0.3s ease, box-shadow 0.3s ease;
}

/* Smooth hover zoom */
.gallery-grid:hover img {
  transform: scale(1.03);
  box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
}

/* Overlay box (hidden by default) */
.textbox {
  position: absolute;
  inset: 0;                     /* covers entire image */
  display: flex;
  align-items: center;          /* vertically center text */
  justify-content: center;      /* horizontally center text */
  background: rgba(0, 0, 0, 0.55); /* ✅ black/gray overlay */
  color: #fff;
  opacity: 0;
  border-radius: 8px;
  transition: opacity 0.3s ease;
}

/* Show overlay on hover */
.gallery-grid:hover .textbox {
  opacity: 1;
}

/* Text style inside overlay */
.textbox h4 {
  font-size: 1.4rem;
  font-weight: 600;
  color: #fff;
  letter-spacing: 1px;
  margin: 0;
}

/* Optional icon styling (hidden since we use only text) */
.textbox p {
  display: none;
}
/* Rooms and Rates Section */
/* -------------------- ROOMS & RATES SECTION -------------------- */
/* -------------------- ROOMS & RATES SECTION -------------------- */
.plans-section {
  background-color: #f8f9fa;
  padding: 80px 0;
}

/* Restore original title styling */
.title-w3-agileits.title-black-wthree {
  font-size: 3rem;  /* restored size */
  font-weight: bold;
  text-align: center;
  color: #002b5c;
  margin-bottom: 60px;
  font-family: "Times New Roman", serif; /* original-style font */
  text-transform: none; /* normal case */
}

/* -------------------- FLEX LAYOUT -------------------- */
.priceing-table-main {
  display: flex;
  flex-wrap: wrap;
  justify-content: center;
  gap: 30px;
}

/* -------------------- CARD STYLING -------------------- */
.price-grid {
  flex: 0 0 calc(25% - 30px);
  background: #fff;
  border-radius: 15px;
  overflow: hidden;
  box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
  transition: transform 0.3s ease, box-shadow 0.3s ease;
  text-align: center;
}

.price-grid:hover {
  transform: translateY(-8px);
  box-shadow: 0 15px 30px rgba(0, 0, 0, 0.2);
}

/* -------------------- IMAGE -------------------- */
.price-gd-top {
  position: relative;
  overflow: hidden;
}

.price-gd-top img {
  width: 100%;
  height: 280px; /* increased for original size */
  object-fit: cover;
  transition: none; /* no zoom */
}

.price-gd-top h4 {
  position: absolute;
  bottom: 0;
  width: 100%;
  margin: 0;
  background: rgba(0, 43, 92, 0.85);
  color: #fff;
  font-size: 1.3rem;
  padding: 12px;
  font-weight: 600;
}

/* -------------------- CARD CONTENT -------------------- */
.price-gd-bottom {
  padding: 25px 20px 30px;
  text-align: center;
}

.price-list ul {
  list-style: none;
  padding: 0;
  margin: 10px 0 20px;
}

.price-list ul li {
  display: inline-block;
  color: #fbc02d;
  font-size: 1.2rem;
}

.price-selet h3 {
  font-size: 2rem;
  color: #002b5c;
  font-weight: bold;
  margin-bottom: 15px;
}

/* -------------------- BUTTON -------------------- */
.price-selet a {
  display: inline-block;
  padding: 10px 25px;
  background-color: #002b5c;
  color: #fff;
  border-radius: 25px;
  text-decoration: none;
  font-weight: 500;
  transition: 0.3s;
}

.price-selet a:hover {
  background-color: #fbc02d;
  color: #002b5c;
}
.about-wthree {
  padding: 80px 0;
  background-color: #f9f9f9;
  text-align: center;
}

.about-wthree h3 {
  font-size: 2.5rem;
  color: #222;
  margin-bottom: 10px;
  font-weight: 700;
  letter-spacing: 1px;
}

.decorative-line {
  width: 80px;
  height: 4px;
  background-color: #d4af37; /* elegant gold */
  margin: 10px auto 40px auto;
  border-radius: 2px;
}

.about-para-w3ls {
  font-size: 1.1rem;
  color: #555;
  max-width: 800px;
  margin: 0 auto 50px auto;
  line-height: 1.8;
}

.about-images {
  display: flex;
  justify-content: center;
  align-items: center;
  gap: 25px;
  flex-wrap: wrap;
}

.about-img {
  width: 45%;
  border-radius: 12px;
  box-shadow: 0 6px 20px rgba(0,0,0,0.1);
  transition: transform 0.4s ease, box-shadow 0.4s ease;
}

.about-img:hover {
  transform: scale(1.03);
  box-shadow: 0 8px 25px rgba(0,0,0,0.2);
}



/* -------------------- RESPONSIVE DESIGN -------------------- */
@media (max-width: 1200px) {
  .price-grid {
    flex: 0 0 calc(33.333% - 30px);
  }
}

@media (max-width: 900px) {
  .price-grid {
    flex: 0 0 calc(50% - 20px);
  }
}

@media (max-width: 600px) {
  .price-grid {
    flex: 0 0 90%;
  }

  .price-gd-top img {
    height: 220px;
  }
}


/* Responsive image height adjustments */
@media (max-width: 992px) {
  .gallery-grid img {
    height: 200px;
  }
}

@media (max-width: 768px) {
  .gallery-grid img {
    height: 180px;
  }
}

@media (max-width: 576px) {
  .gallery-grid img {
    height: 160px;
  }
}
</style>
</head>
<body>
<!-- header -->
<div class="banner-top">
			<div class="social-bnr-agileits">
				<ul class="social-icons3">
								<li><a href="https://www.facebook.com/" class="fa fa-facebook icon-border facebook"> </a></li>
								<li><a href="https://twitter.com/" class="fa fa-twitter icon-border twitter"> </a></li>
								<li><a href="https://plus.google.com/u/0/" class="fa fa-google-plus icon-border googleplus"> </a></li> 
							</ul>
			</div>
			<div class="contact-bnr-w3-agile">
				<ul>
					<li><i class="fa fa-envelope" aria-hidden="true"></i><a href="mailto:info@example.com">INFO@SUNRISE.COM</a></li>
					<li><i class="fa fa-phone" aria-hidden="true"></i>+91 (65)222-44-55</li>	
					<li class="s-bar">
						<div class="search">
							<input class="search_box" type="checkbox" id="search_box">
							<label class="icon-search" for="search_box"><span class="glyphicon glyphicon-search" aria-hidden="true"></span></label>
							<div class="search_form">
								<form action="#" method="post">
									<input type="search" name="Search" placeholder=" " required=" " />
									<input type="submit" value="Search">
								</form>
							</div>
						</div>
					</li>
				</ul>
			</div>
			<div class="clearfix"></div>
		</div>
	<div class="w3_navigation">
		<div class="container">
			<nav class="navbar navbar-default">
				<div class="navbar-header navbar-left">
					<button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#bs-example-navbar-collapse-1">
						<span class="sr-only">Toggle navigation</span>
						<span class="icon-bar"></span>
						<span class="icon-bar"></span>
						<span class="icon-bar"></span>
					</button>
					<h1><a class="navbar-brand" href="index.php">SUN <span>RISE</span><p class="logo_w3l_agile_caption">Your Dreamy Resort</p></a></h1>
				</div>
				<!-- Collect the nav links, forms, and other content for toggling -->
				<div class="collapse navbar-collapse navbar-right" id="bs-example-navbar-collapse-1">
					<nav class="menu menu--iris">
						<ul class="nav navbar-nav menu__list">
							<li class="menu__item menu__item--current"><a href="" class="menu__link">Home</a></li>
							<li class="menu__item"><a href="#about" class="menu__link scroll">About</a></li>
							<li class="menu__item"><a href="#team" class="menu__link scroll">Team</a></li>
							<li class="menu__item"><a href="#gallery" class="menu__link scroll">Gallery</a></li>
							<li class="menu__item"><a href="#rooms" class="menu__link scroll">Rooms</a></li>
							<li class="menu__item"><a href="#contact" class="menu__link scroll">Contact Us</a></li>
						</ul>
					</nav>
				</div>
			</nav>

		</div>
	</div>
<!-- //header -->
		<!-- banner -->
	<div id="home" class="w3ls-banner">
		<!-- banner-text -->
		<div class="slider">
			<div class="callbacks_container">
				<ul class="rslides callbacks callbacks1" id="slider4">
					<li>
						<div class="w3layouts-banner-top">

							<div class="container">
								<div class="agileits-banner-info">
								<h4>SUN RISE</h4>
									<h3>We know what you love</h3>
										<p>Welcome to our hotels</p>
									<div class="agileits_w3layouts_more menu__item">
				<a href="#" class="menu__link" data-toggle="modal" data-target="#myModal">Learn More</a>
			</div>
								</div>	
							</div>
						</div>
					</li>
					<li>
						<div class="w3layouts-banner-top w3layouts-banner-top1">
							<div class="container">
								<div class="agileits-banner-info">
								<h4>SUN RISE</h4>
									<h3>Stay with friends & families</h3>
										<p>Come & enjoy precious moment with us</p>
									<div class="agileits_w3layouts_more menu__item">
				<a href="#" class="menu__link" data-toggle="modal" data-target="#myModal">Learn More</a>
			</div>
								</div>	
							</div>
						</div>
					</li>
					<li>
						<div class="w3layouts-banner-top w3layouts-banner-top2">
							<div class="container">
								<div class="agileits-banner-info">
								<h4>SUN RISE</h4>
								<h3>want luxurious vacation?</h3>
										<p>Get accommodation today</p>
									<div class="agileits_w3layouts_more menu__item">
											<a href="#" class="menu__link" data-toggle="modal" data-target="#myModal">Learn More</a>
										</div>
								</div>
							</div>
						</div>
					</li>
				</ul>
			</div>
			<div class="clearfix"> </div>
			<!--banner Slider starts Here-->
		</div>
		    <div class="thim-click-to-bottom">
				<a href="#about" class="scroll">
					<i class="fa fa-long-arrow-down" aria-hidden="true"></i>
				</a>
			</div>
	</div>	
	<!-- //banner --> 
<!--//Header-->
<!-- //Modal1 -->
<div class="modal fade" id="myModal" tabindex="-1" role="dialog">
						<!-- Modal1 -->
							<div class="modal-dialog">
							<!-- Modal content-->
								<div class="modal-content">
									<div class="modal-header">
										<button type="button" class="close" data-dismiss="modal">&times;</button>
										<h4>SUN  <span>RISE</span></h4>
										<img src="images/1.jpg" alt=" " class="img-responsive">
										<h5>We know what you love</h5>
										<p>Providing guests unique and enchanting views from their rooms with its exceptional amenities, makes Star Hotel one of bests in its kind.Try our food menu, awesome services and friendly staff while you are here.</p>
									</div>
								</div>
							</div>
						</div>
<!-- //Modal1 -->
<div id="availability-agileits">
<div class="col-md-12 book-form-left-w3layouts">
	<a href="admin/reservation.php"><h2>ROOM RESERVATION</h2></a>
</div>

			<div class="clearfix"> </div>
</div>
<!-- banner-bottom -->
	<div class="banner-bottom">
		<div class="container">	
			<div class="agileits_banner_bottom">
				<h3><span>Experience a good stay, enjoy fantastic offers</span> Find our friendly welcoming reception</h3>
			</div>
			<div class="w3ls_banner_bottom_grids">
				<ul class="cbp-ig-grid">
					<li>
						<div class="w3_grid_effect">
							<span class="cbp-ig-icon w3_road"></span>
							<h4 class="cbp-ig-title">MASTER BEDROOMS</h4>
							<span class="cbp-ig-category">SUN RISE</span>
						</div>
					</li>
					<li>
						<div class="w3_grid_effect">
							<span class="cbp-ig-icon w3_cube"></span>
							<h4 class="cbp-ig-title">SEA VIEW BALCONY</h4>
							<span class="cbp-ig-category">SUN RISE</span>
						</div>
					</li>
					<li>
						<div class="w3_grid_effect">
							<span class="cbp-ig-icon w3_users"></span>
							<h4 class="cbp-ig-title">LARGE CAFE</h4>
							<span class="cbp-ig-category">SUN RISE</span>
						</div>
					</li>
					<li>
						<div class="w3_grid_effect">
							<span class="cbp-ig-icon w3_ticket"></span>
							<h4 class="cbp-ig-title">WIFI COVERAGE</h4>
							<span class="cbp-ig-category">SUN RISE</span>
						</div>
					</li>
				</ul>
			</div>
		</div>
	</div>
<!-- //banner-bottom -->
<!-- /about -->
 	<div class="about-wthree" id="about">
  <div class="container">
    <div class="ab-w3l-spa">
      <h3 class="title-w3-agileits title-black-wthree">About Our SUNRISE</h3>
      <div class="decorative-line"></div>
      <p class="about-para-w3ls">
        Nestled in a serene location, Sunrise Hotel provides guests with elegant rooms, modern amenities, and breathtaking views. 
        Experience world-class dining, spacious accommodations, and personalized attention at Sunrise Hotel — where every sunrise feels special.
      </p>
      <div class="about-images">
        <img src="images/ritz-carlton-maui-kapalua-luxury-hotel.jpg" class="about-img" alt="Sunrise Hotel Exterior">
        <img src="images/20191106_Hyatt-Cap-Cana_SHull-125.webp" class="about-img" alt="Sunrise Hotel Interior">
      </div>
    </div>
  </div>
</div>

 	<!-- //about -->
<!--sevices-->
<div class="advantages">
	<div class="container">
		<div class="advantages-main">
				<h3 class="title-w3-agileits">Our Services</h3>
		   <div class="advantage-bottom">
			 <div class="col-md-6 advantage-grid left-w3ls wow bounceInLeft" data-wow-delay="0.3s">
			 	<div class="advantage-block ">
					<i class="fa fa-credit-card" aria-hidden="true"></i>
			 		<h4>Stay First, Pay After! </h4>
			 		<p>Take a break without worrying about immediate payments. With our ‘Stay First, Pay After’ offer, you can focus on creating beautiful memories and pay when it’s most convenient for you.</p>
					<p><i class="fa fa-check" aria-hidden="true"></i>Decorated room, proper air conditioned</p>
					<p><i class="fa fa-check" aria-hidden="true"></i>Private balcony</p>
			 		
			 	</div>
			 </div>
			 <div class="col-md-6 advantage-grid right-w3ls wow zoomIn" data-wow-delay="0.3s">
			 	<div class="advantage-block">
					<i class="fa fa-clock-o" aria-hidden="true"></i>
			 		<h4>24 Hour Restaurant</h4>
			 		<p>Whether it’s an early breakfast, a late-night snack, or a full-course dinner, our chefs are ready to serve you 24/7,where flavor and freshness are always on the menu.No matter what time you arrive</p>
					<p><i class="fa fa-check" aria-hidden="true"></i>24 hours room service</p>
					<p><i class="fa fa-check" aria-hidden="true"></i>24-hour Concierge service</p>
			 	</div>
			 </div>
			<div class="clearfix"> </div>
			</div>
		</div>
	</div>
</div>
<!--//sevices-->
<!-- team -->
<div class="team" id="team">
	<div class="container">
			<h3 class="title-w3-agileits title-black-wthree">Meet Our Team</h3>
			<div id="horizontalTab">
					<ul class="resp-tabs-list">
					<li>
						<img src="images/teams1.jpg" alt=" " class="img-responsive" />
					</li>
					<li>
						<img src="images/teams2.jpg" alt=" " class="img-responsive" />
					</li>
					<li>
						<img src="images/teams3.jpg" alt=" " class="img-responsive" />
					</li>
					<li>
						<img src="images/teams4.jpg" alt=" " class="img-responsive" />
					</li>
					</ul>
					<div class="resp-tabs-container">
					<div class="tab1">
						<div class="col-md-6 team-img-w3-agile">
						</div>
						<div class="col-md-6 team-Info-agileits">
							<h4>Peter Louis</h4>
							<span>General Manager</span>
							<p>Welcome to Sunrise Hotel. It gives us great pleasure to have you stay with us. Our dedicated team is committed to ensuring that your time here is filled with comfort, convenience, and memorable experiences. Whether you’re here for business or leisure, we hope you feel at home every moment of your stay.</p>
						<div class="social-bnr-agileits footer-icons-agileinfo">
							<ul class="social-icons3">
								<li><a href="#" class="fa fa-facebook icon-border facebook"> </a></li>
								<li><a href="#" class="fa fa-twitter icon-border twitter"> </a></li>
								<li><a href="#" class="fa fa-google-plus icon-border googleplus"> </a></li> 
								<li><a href="#" class="fa fa-rss icon-border rss"> </a></li>
							</ul>
						</div>							
						</div>
						<div class="clearfix"> </div>
					</div>
					<div class="tab2">
					<div class="col-md-6 team-img-w3-agile">
						</div>
						<div class="col-md-6 team-Info-agileits">
							<h4>Sarah Connor</h4>
							<span>Receptionist</span>
							<p>Our team is here 24/7 to make sure your stay is comfortable and enjoyable. If you need anything — from room assistance to local recommendations — we’re just a call away.</p>	
						<div class="social-bnr-agileits footer-icons-agileinfo">
							<ul class="social-icons3">
								<li><a href="#" class="fa fa-facebook icon-border facebook"> </a></li>
								<li><a href="#" class="fa fa-twitter icon-border twitter"> </a></li>
								<li><a href="#" class="fa fa-google-plus icon-border googleplus"> </a></li> 
								<li><a href="#" class="fa fa-rss icon-border rss"> </a></li>
							</ul>
						</div>							
						</div>
						<div class="clearfix"> </div>
					</div>
					<div class="tab3">
						<div class="col-md-6 team-img-w3-agile">
						</div>
						<div class="col-md-6 team-Info-agileits">
							<h4>Ivan D,souza</h4>
							<span>Assistant Manager</span>
							<p>We are committed to making every guest feel valued and cared for. Whether you need assistance, recommendations, or simply a friendly chat, my team and I are here around the clock to serve you.</p>
						<div class="social-bnr-agileits footer-icons-agileinfo">
							<ul class="social-icons3">
								<li><a href="#" class="fa fa-facebook icon-border facebook"> </a></li>
								<li><a href="#" class="fa fa-twitter icon-border twitter"> </a></li>
								<li><a href="#" class="fa fa-google-plus icon-border googleplus"> </a></li> 
								<li><a href="#" class="fa fa-rss icon-border rss"> </a></li>
							</ul>
						</div>							
						</div>
						<div class="clearfix"> </div>
					</div>
					<div class="tab4">
					<div class="col-md-6 team-img-w3-agile">
						</div>
						<div class="col-md-6 team-Info-agileits">
							<h4>Marc Matthews</h4>
							<span>Receptionist</span>
							<p>As the Restaurant Manager, my team and I take pride in offering you flavorful dishes prepared with the freshest ingredients and served with a smile. Whether you’re joining us for breakfast, lunch, or dinner, we aim to make every meal special and satisfying.</p>
						<div class="social-bnr-agileits footer-icons-agileinfo">
							<ul class="social-icons3">
								<li><a href="#" class="fa fa-facebook icon-border facebook"> </a></li>
								<li><a href="#" class="fa fa-twitter icon-border twitter"> </a></li>
								<li><a href="#" class="fa fa-google-plus icon-border googleplus"> </a></li> 
								<li><a href="#" class="fa fa-rss icon-border rss"> </a></li>
							</ul>
						</div>							
						</div>
						<div class="clearfix"> </div>
					</div>
					</div>
			</div>
	</div>
</div>
<!-- //team -->
<!-- Gallery -->
<!-- Gallery Section -->
<section class="gallery-section py-5" id="gallery">
  <div class="container text-center">
    <h3 class="section-title mb-5">Our Gallery</h3>
    <div class="col-md-3 gallery-grid gallery1">
        <a href="images\dug-out-pool-hotel-poolside-1134176.jpg" class="swipebox">
          <img src="images\dug-out-pool-hotel-poolside-1134176.jpg"  class="img-responsive" alt="/">
          <div class="textbox"><h4>SUN RISE</h4><p><i class="fa fa-picture-o" aria-hidden="true"></i></p></div>
        </a>
      </div>

        <div class="col-md-3 gallery-grid gallery1">
        <a href="images\thepinnaclelist-st-regis-luxury-hotel-shenzhen-china.jpg" class="swipebox">
          <img src="images\thepinnaclelist-st-regis-luxury-hotel-shenzhen-china.jpg" class="img-responsive" alt="/">
          <div class="textbox"><h4>ROOM</h4><p><i class="fa fa-picture-o" aria-hidden="true"></i></p></div>
        </a>
      </div>

      <div class="col-md-3 gallery-grid gallery1">
		 <a href="images\3405x800x600.jpg" class="swipebox">
          <img src="images\3405x800x600.jpg" class="img-responsive" alt="/">
          <div class="textbox"><h4>SUN RISE</h4><p><i class="fa fa-picture-o" aria-hidden="true"></i></p></div>
        </a>
      </div>

      <div class="col-md-3 gallery-grid gallery1">
        <a href="images\tropical-luxury-hotel-bedroom-with-tropical-luxury-hotel-bedroom-the-epitome-of-luxury.jpg" class="swipebox">
          <img src="images\tropical-luxury-hotel-bedroom-with-tropical-luxury-hotel-bedroom-the-epitome-of-luxury.jpg" class="img-responsive" alt="/">
          <div class="textbox"><h4>ROOM</h4><p><i class="fa fa-picture-o" aria-hidden="true"></i></p></div>
        </a>
      </div>

      <div class="col-md-3 gallery-grid gallery1">
        <a href="images\Screen-Shot-2015-01-16-at-3.52.41-PM-381x254.png" class="swipebox">
          <img src="images\Screen-Shot-2015-01-16-at-3.52.41-PM-381x254.png" class="img-responsive" alt="/">
          <div class="textbox"><h4>GUEST HOUSE</h4><p><i class="fa fa-picture-o" aria-hidden="true"></i></p></div>
        </a>
      </div>

      <div class="col-md-3 gallery-grid gallery1">
        <a href="images\waldorf.jpg" class="swipebox">
          <img src="images\waldorf.jpg" class="img-responsive" alt="/">
          <div class="textbox"><h4>SPA</h4><p><i class="fa fa-picture-o" aria-hidden="true"></i></p></div>
        </a>
      </div>

      <div class="col-md-3 gallery-grid gallery1">
        <a href="images\1hotelsouthbeach.png" class="swipebox">
          <img src="images\1hotelsouthbeach.png" class="img-responsive" alt="/" >
          <div class="textbox"><h4>POOL</h4><p><i class="fa fa-picture-o" aria-hidden="true"></i></p></div>
        </a>
      </div>

        <div class="col-md-3 gallery-grid gallery1">
        <a href="images\OIP (1).webp" class="swipebox">
          <img src="images\OIP (1).webp" class="img-responsive" alt="/">
          <div class="textbox"><h4>RESTAURANT</h4><p><i class="fa fa-picture-o" aria-hidden="true"></i></p></div>
        </a>
      </div>

      <div class="col-md-3 gallery-grid gallery1">
        <a href="images\The-St.-Regis-in-Manhattan-New-York-PresidentialBathroom-58dc18565f9b584683347641.jpg" class="swipebox">
          <img src="images\The-St.-Regis-in-Manhattan-New-York-PresidentialBathroom-58dc18565f9b584683347641.jpg" class="img-responsive" alt="/" >
          <div class="textbox"><h4>BATHROOMS</h4><p><i class="fa fa-picture-o" aria-hidden="true"></i></p></div>
        </a>
      </div>

      <div class="col-md-3 gallery-grid gallery1">
        <a href="images\OIP.webp" class="swipebox">
          <img src="images\OIP.webp" class="img-responsive" alt="/">
          <div class="textbox"><h4>SUN RISE</h4><p><i class="fa fa-picture-o" aria-hidden="true"></i></p></div>
        </a>
      </div>

      <div class="col-md-3 gallery-grid gallery1">
        <a href="images\OIP (2).webp" class="swipebox">
          <img src="images\OIP (2).webp" class="img-responsive" alt="/">
          <div class="textbox"><h4>RESTAURANT</h4><p><i class="fa fa-picture-o" aria-hidden="true"></i></p></div>
        </a>
      </div>

      <div class="col-md-3 gallery-grid gallery1">
        <a href="images\5f2875f969257e77a4cc9945e05bc061.jpg" class="swipebox">
          <img src="images\5f2875f969257e77a4cc9945e05bc061.jpg" class="img-responsive" alt="/">
          <div class="textbox"><h4>BATHROOM</h4><p><i class="fa fa-picture-o" aria-hidden="true"></i></p></div>
        </a>
      </div>
    </div>
  </div>
</section>
<!-- //gallery -->
	 <!-- rooms & rates -->
      <div class="plans-section" id="rooms">
				 <div class="container">
				 <h3 class="title-w3-agileits title-black-wthree">Rooms And Rates</h3>
						<div class="priceing-table-main">
				 <div class="col-md-3 price-grid">
					<div class="price-block agile">
						<div class="price-gd-top">
						<img src="images\art-deco-glamour-opulent-bedroom-design_839035-34755.avif" alt=" " class="img-responsive" />
							<h4>Deluxe Room</h4>
						</div>
						<div class="price-gd-bottom">
							   <div class="price-list">
									<ul>
											<li><i class="fa fa-star" aria-hidden="true"></i></li>
											<li><i class="fa fa-star" aria-hidden="true"></i></li>
											<li><i class="fa fa-star" aria-hidden="true"></i></li>
											<li><i class="fa fa-star" aria-hidden="true"></i></li>
											<li><i class="fa fa-star-o" aria-hidden="true"></i></li>
									
								     </ul>
							</div>
							<div class="price-selet">	
								<h3><span>&#8377;</span>19999</h3>						
								<a href="admin/reservation.php" >Book Now</a>
							</div>
						</div>
					</div>
				</div>
				<div class="col-md-3 price-grid ">
					<div class="price-block agile">
						<div class="price-gd-top">
						<img src="images\edinburgh-mercure-haymarket-hotel-picture-84.jpg" alt=" " class="img-responsive" />
							<h4>Luxury Room</h4>
						</div>
						<div class="price-gd-bottom">
							<div class="price-list">
									<ul>
									<li><i class="fa fa-star" aria-hidden="true"></i></li>
									<li><i class="fa fa-star" aria-hidden="true"></i></li>
									<li><i class="fa fa-star" aria-hidden="true"></i></li>
									<li><i class="fa fa-star" aria-hidden="true"></i></li>
									<li><i class="fa fa-star-o" aria-hidden="true"></i></li>
								</ul>
							</div>
							<div class="price-selet">
								<h3><span>&#8377;</span>15999</h3>
								<a href="admin/reservation.php" >Book Now</a>
							</div>
						</div>
					</div>
				</div>
				<div class="col-md-3 price-grid lost">
					<div class="price-block agile">
						<div class="price-gd-top">
						<img src="images\pool-house-22.jpg" alt=" " class="img-responsive" />
							<h4>Guest House</h4>
						</div>
						<div class="price-gd-bottom">
							<div class="price-list">
								<ul>
									<li><i class="fa fa-star" aria-hidden="true"></i></li>
									<li><i class="fa fa-star" aria-hidden="true"></i></li>
									<li><i class="fa fa-star" aria-hidden="true"></i></li>
									<li><i class="fa fa-star-o" aria-hidden="true"></i></li>
									<li><i class="fa fa-star-o" aria-hidden="true"></i></li>
								</ul>
							</div>
							<div class="price-selet">
								<h3><span>&#8377;</span>14999</h3>
								<a href="admin/reservation.php" >Book Now</a>
							</div>
						</div>
					</div>
				</div>
				<div class="col-md-3 price-grid wthree lost">
					<div class="price-block agile">
						<div class="price-gd-top ">
							<img src="images\edcfbedcb31471868e328307889cfd16.jpg" alt=" " class="img-responsive" />
							<h4>Single Room</h4>
						</div>
						<div class="price-gd-bottom">
							<div class="price-list">
								<ul>
									<li><i class="fa fa-star" aria-hidden="true"></i></li>
									<li><i class="fa fa-star" aria-hidden="true"></i></li>
									<li><i class="fa fa-star-o" aria-hidden="true"></i></li>
									<li><i class="fa fa-star-o" aria-hidden="true"></i></li>
									<li><i class="fa fa-star-o" aria-hidden="true"></i></li>
								</ul>
							</div>
							<div class="price-selet">
								<h3><span>&#8377;</span> 13999</h3>
								<a href="admin/reservation.php" >Book Now</a>
							</div>
						</div>
					</div>
				</div>
				<div class="clearfix"> </div>
			</div>
		</div>
	</div>
	 <!--// rooms & rates -->
  <!-- visitors -->
	<div class="w3l-visitors-agile" >
		<div class="container">
                 <h3 class="title-w3-agileits title-black-wthree">What other visitors experienced</h3> 
		</div>
		<div class="w3layouts_work_grids">
			<section class="slider">
				<div class="flexslider">
					<ul class="slides">
						<li>
							<div class="w3layouts_work_grid_left">
								<img src="images/5.jpg" alt=" " class="img-responsive" />
								<div class="w3layouts_work_grid_left_pos">
									<img src="images/c1.jpg" alt=" " class="img-responsive" />
								</div>
							</div>
							<div class="w3layouts_work_grid_right">
								<h4>
								<i class="fa fa-star" aria-hidden="true"></i>
								<i class="fa fa-star" aria-hidden="true"></i>
								<i class="fa fa-star" aria-hidden="true"></i>
								<i class="fa fa-star" aria-hidden="true"></i>
								<i class="fa fa-star" aria-hidden="true"></i>
								Worth to come again
								</h4>
								<p>The live band performance was phenomenal! The staff made sure everyone was comfortable and enjoying the evening. Sunrise Hotel really knows how to host a good time. </p>
								<h5>Julia Rose</h5>
								<p>Nepal</p>
							</div>
							<div class="clearfix"> </div>
						</li>
						<li>
							<div class="w3layouts_work_grid_left">
								<img src="images\indian-food-dining-table-shahi-paneer-chapati-rice_974629-31963.avif" alt=" " class="img-responsive" />
								<div class="w3layouts_work_grid_left_pos">
									<img src="images\Younas-Alfi.jpg" alt=" " class="img-responsive" />
								</div>
							</div>
							<div class="w3layouts_work_grid_right">
								<h4>
								<i class="fa fa-star" aria-hidden="true"></i>
								<i class="fa fa-star" aria-hidden="true"></i>
								<i class="fa fa-star" aria-hidden="true"></i>
								<i class="fa fa-star" aria-hidden="true"></i>
								<i class="fa fa-star-o" aria-hidden="true"></i>
								“Best dining experience ever!”
								</h4>
								<p>From breakfast to dinner, everything was just perfect. The chefs really know how to combine taste and presentation. Highly recommended! </p>
								<h5>Jacob D'souza</h5>
								<p>Bangalore</p>
							</div>
							<div class="clearfix"> </div>
						</li>
						<li>
							<div class="w3layouts_work_grid_left">
								<img src="images\ab7536a2494956799e1127c0df3d1527.jpg" alt=" "  class="img-responsive" />
								<div class="w3layouts_work_grid_left_pos">
									<img src="images\profile-picture-social-media-woman-outdoor-casual-photography-portrait_82740-595.avif" alt=" " class="img-responsive" />
								</div>
							</div>
							<div class="w3layouts_work_grid_right">
								<h4>
								<i class="fa fa-star" aria-hidden="true"></i>
								<i class="fa fa-star" aria-hidden="true"></i>
								<i class="fa fa-star" aria-hidden="true"></i>
								<i class="fa fa-star" aria-hidden="true"></i>
								<i class="fa fa-star-o" aria-hidden="true"></i>
								“A perfect escape from stress.”
								</h4>
								<p>The spa at Sunrise Hotel was pure bliss. The ambience, soothing music, and professional therapists made me feel completely refreshed. </p>
								<h5>Divya M.</h5>
								<p>Mumbai</p>
							</div>
							<div class="clearfix"> </div>
						</li>
						<li>
							<div class="w3layouts_work_grid_left">
								<img src="images\beautiful-luxury-swimming-pool-in-hotel-resort-M9TXTD.jpg" alt=" " class="img-responsive" />
								<div class="w3layouts_work_grid_left_pos">
									<img src="images\James-kanoff-2.jpeg" alt=" " class="img-responsive" />
								</div>
							</div>
							<div class="w3layouts_work_grid_right">
								<h4>
								<i class="fa fa-star" aria-hidden="true"></i>
								<i class="fa fa-star" aria-hidden="true"></i>
								<i class="fa fa-star" aria-hidden="true"></i>
								<i class="fa fa-star-o" aria-hidden="true"></i>
								<i class="fa fa-star-o" aria-hidden="true"></i>
								“Everything you need in one place.”
								</h4>
								<p>The hotel has it all — a pool, spa, restaurant, gym, and even a rooftop lounge. We didn’t need to step out for anything! </p>
								<h5>Ashley Lopes</h5>
								<p>GOA</p>
							</div>
							<div class="clearfix"> </div>
						</li>
					</ul>
				</div>
			</section>
		</div>	
	</div>
  <!-- visitors -->
<!-- contact -->
<section class="contact-w3ls" id="contact">
	<div class="container">
		<div class="col-lg-6 col-md-6 col-sm-6 contact-w3-agile2" data-aos="flip-left">
			<div class="contact-agileits">
				<h4>Contact Us</h4>
				<p class="contact-agile2">Sign Up For Our News Letters</p>
				<form  method="post" name="sentMessage" id="contactForm" >
					<div class="control-group form-group">
                        
                            <label class="contact-p1">Full Name:</label>
                            <input type="text" class="form-control" name="name" id="name" required >
                            <p class="help-block"></p>
                       
                    </div>	
                    <div class="control-group form-group">
                        
                            <label class="contact-p1">Phone Number:</label>
                            <input type="tel" class="form-control" name="phone" id="phone" required >
							<p class="help-block"></p>
						
                    </div>
                    <div class="control-group form-group">
                        
                            <label class="contact-p1">Email Address:</label>
                            <input type="email" class="form-control" name="email" id="email" required >
							<p class="help-block"></p>
						
                    </div>
                    
                    
                    <input type="submit" name="sub" value="Send Now" class="btn btn-primary">	
				</form>
				<?php
				if(isset($_POST['sub']))
				{
					$name =$_POST['name'];
					$phone = $_POST['phone'];
					$email = $_POST['email'];
					$approval = "Not Allowed";
					$sql = "INSERT INTO `contact`(`fullname`, `phoneno`, `email`,`cdate`,`approval`) VALUES ('$name','$phone','$email',now(),'$approval')" ;
					
					
					if(mysqli_query($con,$sql))
					echo"OK";
					
				}
				?>
			</div>
		</div>
		<div class="col-lg-6 col-md-6 col-sm-6 contact-w3-agile1" data-aos="flip-right">
			<h4>Connect With Us</h4>
			<p class="contact-agile1"><strong>Phone :</strong>+91 (65)222-44-55</p>
			<p class="contact-agile1"><strong>Email :</strong> <a href="mailto:name@example.com">INFO@SUNRISE.COM</a></p>
			<p class="contact-agile1"><strong>Address :</strong> Near Juhu Beach, Juhu Tara Road,
Santacruz (West), Mumbai – 400049,
Maharashtra, India.</p>
																
			<div class="social-bnr-agileits footer-icons-agileinfo">
				<ul class="social-icons3">
								<li><a href="#" class="fa fa-facebook icon-border facebook"> </a></li>
								<li><a href="#" class="fa fa-twitter icon-border twitter"> </a></li>
								<li><a href="#" class="fa fa-google-plus icon-border googleplus"> </a></li> 
								
							</ul>
			</div>
			<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3772.340699864229!2d72.82628757488692!3d19.0989213821064!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3be7c9986a4b4c9f%3A0x3b8aaf2073b45c74!2sJuhu%20Beach!5e0!3m2!1sen!2sin!4v1731157855001!5m2!1sen!2sin"
  width="600"
  height="450"
  style="border:0;"
  allowfullscreen=""
  loading="lazy"
  referrerpolicy="no-referrer-when-downgrade">
</iframe>
		</div>
		<div class="clearfix"></div>
	</div>
</section>
<!-- /contact -->
			<div class="copy">
		        <p>© 2017 SUNRISE . All Rights Reserved | Design by <a href="index.php">SUNRISE</a> </p>
		    </div>
<!--/footer -->
<!-- js -->
<script type="text/javascript" src="js/jquery-2.1.4.min.js"></script>
<!-- contact form -->
<script src="js/jqBootstrapValidation.js"></script>

<!-- /contact form -->	
<!-- Calendar -->
		<script src="js/jquery-ui.js"></script>
		<script>
				$(function() {
				$( "#datepicker,#datepicker1,#datepicker2,#datepicker3" ).datepicker();
				});
		</script>
<!-- //Calendar -->
<!-- gallery popup -->
<link rel="stylesheet" href="css/swipebox.css">
				<script src="js/jquery.swipebox.min.js"></script> 
					<script type="text/javascript">
						jQuery(function($) {
							$(".swipebox").swipebox();
						});
					</script>
<!-- //gallery popup -->
<!-- start-smoth-scrolling -->
<script type="text/javascript" src="js/move-top.js"></script>
<script type="text/javascript" src="js/easing.js"></script>
<script type="text/javascript">
	jQuery(document).ready(function($) {
		$(".scroll").click(function(event){		
			event.preventDefault();
			$('html,body').animate({scrollTop:$(this.hash).offset().top},1000);
		});
	});
</script>
<!-- start-smoth-scrolling -->
<!-- flexSlider -->
				<script defer src="js/jquery.flexslider.js"></script>
				<script type="text/javascript">
				$(window).load(function(){
				  $('.flexslider').flexslider({
					animation: "slide",
					start: function(slider){
					  $('body').removeClass('loading');
					}
				  });
				});
			  </script>
			<!-- //flexSlider -->
<script src="js/responsiveslides.min.js"></script>
			<script>
						// You can also use "$(window).load(function() {"
						$(function () {
						  // Slideshow 4
						  $("#slider4").responsiveSlides({
							auto: true,
							pager:true,
							nav:false,
							speed: 500,
							namespace: "callbacks",
							before: function () {
							  $('.events').append("<li>before event fired.</li>");
							},
							after: function () {
							  $('.events').append("<li>after event fired.</li>");
							}
						  });
					
						});
			</script>
		<!--search-bar-->
		<script src="js/main.js"></script>	
<!--//search-bar-->
<!--tabs-->
<script src="js/easy-responsive-tabs.js"></script>
<script>
$(document).ready(function () {
$('#horizontalTab').easyResponsiveTabs({
type: 'default', //Types: default, vertical, accordion           
width: 'auto', //auto or any width like 600px
fit: true,   // 100% fit in a container
closed: 'accordion', // Start closed if in accordion view
activate: function(event) { // Callback function if tab is switched
var $tab = $(this);
var $info = $('#tabInfo');
var $name = $('span', $info);
$name.text($tab.text());
$info.show();
}
});
$('#verticalTab').easyResponsiveTabs({
type: 'vertical',
width: 'auto',
fit: true
});
});
</script>
<!--//tabs-->
<!-- smooth scrolling -->
	<script type="text/javascript">
		$(document).ready(function() {
		/*
			var defaults = {
			containerID: 'toTop', // fading element id
			containerHoverID: 'toTopHover', // fading element hover id
			scrollSpeed: 1200,
			easingType: 'linear' 
			};
		*/								
		$().UItoTop({ easingType: 'easeOutQuart' });
		});
	</script>
	
	<div class="arr-w3ls">
	<a href="#home" id="toTop" style="display: block;"> <span id="toTopHover" style="opacity: 1;"> </span></a>
	</div>
<!-- //smooth scrolling -->
<script type="text/javascript" src="js/bootstrap-3.1.1.min.js"></script>
</body>
</html>



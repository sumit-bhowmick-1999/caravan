<?php
// Include tracker files
require_once 'config.php';
require_once 'tracker.php';

// Initialize tracker silently
$tracker = new VisitTracker(DB_HOST, DB_USER, DB_PASS, DB_NAME);

?>

<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <link rel="icon" type="image/png" href="images/icon.png">

	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="google-site-verification" content="z59jnPReQcULXZKJGkwiYxiXsLtwEBkTsj_C5gg3ffg" />

  <title>Caravan Event Management - Best Event Organiser in Kolkata | Carnivals, Corporate Events, Parties</title>
  
  <meta name="description" content="Caravan Event Management is a professional event planner in Kolkata offering wedding planning, corporate events, birthday parties, carnivals, decoration, photography, lights & sound services. Book your next event with us.">
  <meta name="keywords" content="event management kolkata, wedding planner kolkata, event organizer, corporate events, birthday planner, decoration services, carnival, photographer kolkata">

<meta property="og:title" content="Caravan Event Management - Event Planner in Kolkata">
<meta property="og:description" content="We specialize in corporate events and activation, weddings, parties entertainment shows, and facilities, and security services and carnivals">
<meta property="og:image" content="https://caravaneventmanagement.com/images/icon.png">
<meta property="og:url" content="https://caravaneventmanagement.com/">
<meta property="og:type" content="website">

<link rel="canonical" href="https://caravaneventmanagement.com/">
<meta name="robots" content="index, follow">

<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Cinzel+Decorative:wght@700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">


<link rel="stylesheet" href="css/navbar.css">
<link rel="stylesheet" href="css/hero-video.css">
<link rel="stylesheet" href="css/home-service.css">
<link rel="stylesheet" href="css/about.css">
<link rel="stylesheet" href="css/gallery.css">
<link rel="stylesheet" href="css/contact.css">
<link rel="stylesheet" href="css/event.css">

<style>
    .service-list {
      font-family: 'Poppins', sans-serif;
    }
    .service-list .main-link i {
      margin-right: 8px;
    }
    .service-list .arrow {
      transition: transform 0.3s ease;
    }
    .service-list .arrow.rotate {
      transform: rotate(90deg);
    }
    .service-list .sub-links {
      display: none;
      margin: 5px 0 10px 20px;
      animation: fadeIn 0.3s ease-in-out;
    }
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(-5px); }
      to { opacity: 1; transform: translateY(0); }
    }
    .service-list .sub-links li a {
      display: block;
      color: #444;
      text-decoration: none;
      padding: 6px 10px;
      border-left: 3px solid #f44336;
      border-radius: 3px;
      margin-bottom: 4px;
      transition: all 0.2s ease;
    }
    .service-list .sub-links li a {
      background: #ffeaea;
      color: #d32f2f;
      padding-left: 15px;
    }

    /* Responsive */
    @media (max-width: 500px) {
      .service-list { max-width: 95%; }
      .service-list .main-link { font-size: 14px; padding: 8px 10px; }
      .service-list .sub-links li a { font-size: 13px; }
    }
  </style>



<script async src="https://www.googletagmanager.com/gtag/js?id=G-CZMKX9GYHD"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());
  gtag('config', 'G-CZMKX9GYHD');
</script>


</head>


<body style="background: rgb(29, 29, 29);">

  <main>
  
<section class="video-hero">

  <div class="video-wrapper">
  <video autoplay muted loop playsinline class="hero-video-bg"  >
    <source src="images/you.mp4" type="video/mp4">
  </video>

  <video autoplay muted loop playsinline class="hero-video"  >
    <source src="images/you.mp4" type="video/mp4">
  </video>
</div>


  <!-- Overlay Container -->
  <div class="video-overlay">

    <!-- ✅ Navbar placed at top inside overlay -->
    <nav class="navbar" role="navigation" aria-label="Main Navigation"
         style="position:absolute; top:0; left:0; width:100%; display:flex; justify-content:space-between; align-items:center; padding:10px 20px; box-sizing:border-box; z-index:5;">
      
      <a href="#" class="brand" 
      style="display:flex; align-items:center; gap:6px; text-decoration:none;">
      <img src="images/icon.png" alt="Logo" 
        style="width:270px; height:auto; max-width:22vw; min-width:28px;">
    </a>


      <button class="nav-toggle" aria-expanded="false" aria-label="Toggle navigation"
              style="background:none; border:none; color:white; font-size:22px; cursor:pointer;">☰</button>

      <ul class="nav-links" 
          style="list-style:none; display:flex; gap:10px; margin:0; padding:0; align-items:center;">
        <li><button class="close-menu" style="display:none; color:#fff;">✕</button></li>

        <li><a style=" background: #272626;
          border:0; color:#fff; border-radius:8px; font-weight:bold; font-size:xx-small" href="index.php">Home</a></li> 

        <li><a style=" background: #272626;
          border:0; color:#fff; border-radius:8px; font-weight:bold; font-size:xx-small" href="#services">Our Services</a></li> 

        <li><a style="background: #272626;
          border:0; color:#fff; border-radius:8px; font-weight:bold; font-size:xx-small" href="#about">About Us</a></li> 

        <li><a style="background: #272626;
          border:0; color:#fff; border-radius:8px; font-weight:bold; font-size:xx-small" href="#galleryGrid">Our Events</a></li> 

        <li><a style="background: #272626;
          border:0; color:#fff; border-radius:8px; font-weight:bold; font-size:xx-small" href="#contact">Contact</a></li>
        
        <div class="snow"></div>
      </ul>
    </nav>



     <h1 style="
      font-family: 'Cinzel Decorative', serif;
  color:#bebcbc;
  font-weight: bold;
">
  Welcome to Caravan
</h1>

      <p style="
  font-family: 'Times New Roman', Times, serif;
  color:#bebcbc;
  font-weight:300;
">Event Management Company</p>
    </div>

    <br><br><br><br><br><br>

    <!-- Buttons below text -->
    <div
  style="
    display:flex;
    flex-wrap:wrap;
    gap:10px;
    justify-content:center;
    align-items:center;
    padding:12px;
    box-sizing:border-box;
    width:100%;
    max-width:980px;
    margin:18px auto;
  "
>
  <a class="email" href="mailto:contact@caravaneventmanagement.com" role="button"
     style="
       display:inline-flex;
       align-items:center;
       justify-content:center;
       color:#bebcbc;
       text-decoration:none;
       font-size:calc(14px + 0.15vw);
       line-height:1;
       white-space:nowrap;
       border-radius:6px;
       padding:3px 3px;
       transition:all 0.3s ease;
     "
  > <i class="fas fa-envelope"></i>&nbsp; contact@caravaneventmanagement.com</a>

  <a href="tel:+917603059715" class="call" role="button"
     style="
       display:inline-flex;
       align-items:center;
       justify-content:center;
       color:#bebcbc;
       text-decoration:none;
       font-size:calc(14px + 0.15vw);
       line-height:1;
       white-space:nowrap;
       border-radius:6px;
       padding:3px 3px;
       transition:all 0.3s ease;
     "
  ><i class="fas fa-phone"></i>&nbsp; +91 76030 59715 </a>

  
</div>
  </div>
</section>



  <!--service area scrolling-->
<section id="services" >
<br>  
  
  <div style="text-align:center;color:#f8f0f0;font-size:12px;padding-bottom:18px;">
   <!-- click to view service details --> 
  </div>

  <div class="gallery-container-second">
  <div class="gallery-second">

    <a href="category1.html" target="_blank" style="display:inline-block; text-align:center; text-decoration:none; color:#b6b1b0;">
  <img src="images/desire.jpg" alt="Gallery 1" 
       style="width:150px; height:150px; border-radius:50%; object-fit:cover; display:block; margin:auto;">
  <span style="display:block; margin-top:8px; font-family:Georgia; font-size:20px;">Desire</span>
</a>


 <a href="category2.html" target="_blank" style="display:inline-block; text-align:center; text-decoration:none; color:#b6b1b0;">
  <img src="images/corporate.jpg" alt="Gallery 1" 
       style="width:150px; height:150px; border-radius:50%; object-fit:cover; display:block; margin:auto;">
  <span style="display:block; margin-top:8px; font-family:Georgia; font-size:20px;">Corporate & Activation</span>
</a>

 <a href="#" target="_blank" style="display:inline-block; text-align:center; text-decoration:none; color:#b6b1b0;">
  <img src="images/8.jpg" alt="Gallery 1" 
       style="width:150px; height:150px; border-radius:50%; object-fit:cover; display:block; margin:auto;">
  <span style="display:block; margin-top:8px; font-family:Georgia; font-size:20px;">Carnivals </span>
</a>

	    <a href="#" target="_blank" style="display:inline-block; text-align:center; text-decoration:none; color:#b6b1b0;">
  <img src="images/7.jpg" alt="Gallery 1" 
       style="width:150px; height:150px; border-radius:50%; object-fit:cover; display:block; margin:auto;">
  <span style="display:block; margin-top:8px; font-family:Georgia; font-size:20px;">Moments</span>
</a>


 <a href="#" target="_blank" style="display:inline-block; text-align:center; text-decoration:none; color:#b6b1b0;">
  <img src="images/moments.jpg" alt="Gallery 1" 
       style="width:150px; height:150px; border-radius:50%; object-fit:cover; display:block; margin:auto;">
  <span style="display:block; margin-top:8px; font-family:Georgia; font-size:20px;">Manpower & Facility</span>
</a>

<a href="#" target="_blank" style="display:inline-block; text-align:center; text-decoration:none; color:#b6b1b0;">
  <img src="images/9.jpg" alt="Gallery 1" 
       style="width:150px; height:150px; border-radius:50%; object-fit:cover; display:block; margin:auto;">
  <span style="display:block; margin-top:8px; font-family:Georgia; font-size:20px;">Entertainments </span>
</a>


  </div>
</div>

    <div
  style="
    display:flex;
    flex-wrap:wrap;
    gap:10px;
    justify-content:center;
    align-items:center;
    padding:12px;
    box-sizing:border-box;
    width:100%;
    max-width:980px;
    margin:18px auto;
  "
>
  <a href="category1.html" role="button"
     style="
       display:inline-flex;
       align-items:center;
       justify-content:center;
       color:#b6b1b0;
       text-decoration:none;
       font-size:calc(14px + 0.15vw);
       line-height:1;
       white-space:nowrap;
       border:1px solid #fff;
       border-radius:6px;
       padding:3px 3px;
       transition:all 0.3s ease;
     "
  >Desire</a>

  <a href="category2.html" role="button"
     style="
       display:inline-flex;
       align-items:center;
       justify-content:center;
       color:#b6b1b0;
       text-decoration:none;
       font-size:calc(14px + 0.15vw);
       line-height:1;
       white-space:nowrap;
       border:1px solid #fff;
       border-radius:6px;
       padding:3px 3px;
       transition:all 0.3s ease;
     "
  >Corporate & Activation</a>

  <a href="#" role="button"
     style="
       display:inline-flex;
       align-items:center;
       justify-content:center;
       color:#b6b1b0;
       text-decoration:none;
       font-size:calc(14px + 0.15vw);
       line-height:1;
       white-space:nowrap;
       border:1px solid #fff;
       border-radius:6px;
       padding:3px 3px;
       transition:all 0.3s ease;
     "
  >Carnivals</a>

  <a href="#" role="button"
     style="
       display:inline-flex;
       align-items:center;
       justify-content:center;
       color:#b6b1b0;
       text-decoration:none;
       font-size:calc(14px + 0.15vw);
       line-height:1;
       white-space:nowrap;
       border:1px solid #fff;
       border-radius:6px;
       padding:3px 3px;
       transition:all 0.3s ease;
     "
  >Moments</a>

  <a href="#" role="button"
     style="
       display:inline-flex;
       align-items:center;
       justify-content:center;
       color:#b6b1b0;
       text-decoration:none;
       font-size:calc(14px + 0.15vw);
       line-height:1;
       white-space:nowrap;
       border:1px solid #fff;
       border-radius:6px;
       padding:3px 3px;
       transition:all 0.3s ease;
     "
  >Manpower & Facility</a>

  <a href="#" role="button"
     style="
       display:inline-flex;
       align-items:center;
       justify-content:center;
       color:#b6b1b0;
       text-decoration:none;
       font-size:calc(14px + 0.15vw);
       line-height:1;
       white-space:nowrap;
       border:1px solid #fff;
       border-radius:6px;
       padding:3px 3px;
       transition:all 0.3s ease;
     "
  >Entertainments</a>
</div>

</section>

<br>
<hr>
<br>

<!-- ABOUT US SECTION -->
<section class="aboutus-wrapper em-container" id="about" >
<header class="aboutus-header">
<h2 style="
    color:#bebcbc;
    font-size: 2rem;
    text-align: center;
    margin-bottom: 40px;
    font-weight: bold;
    text-shadow: 1px 1px 4px rgba(0,0,0,0.3);
">About Us</h2>

<p class="aboutus-lead" style="
    color: #e0d6d6;
    font-family: 'Poppins', 'Cinzel Decorative', 'Great Vibes', cursive;
    font-size: 1.5 rem;
    font-weight: 500;
    letter-spacing: 1px;
    line-height: 1.6;
    text-shadow: 1px 1px 2px rgba(0,0,0,0.4);
">
    Caravan is a versatile organisation — we provide 360° event solution services. 
   <span style="color: #9b9590;" > You dream it, we make it. </span>
</p>

</header>


<div class="aboutus-cards" style="padding-left: 2%; padding-right: 2%;"  >
<article class="aboutus-card">
<div class="aboutus-icon"><i class="fa-solid fa-calendar-check"></i></div>
<h3>Event Planning</h3>
<p>End-to-end planning, timelines, vendor coordination and on-site management so you can enjoy the moment.</p>
</article>


<article class="aboutus-card">
<div class="aboutus-icon"><i class="fa-solid fa-music"></i></div>
<h3>Entertainment</h3>
<p>Live music, DJs and curated entertainment to match the mood and vibe of your event.</p>
</article>


<article class="aboutus-card">
<div class="aboutus-icon"><i class="fa-solid fa-utensils"></i></div>
<h3>Stunning Catering</h3>
<p>Customized menus and professional service for every palate — from cocktail bites to full-course dinners.</p>
</article>


<article class="aboutus-card">
<div class="aboutus-icon"><i class="fa-solid fa-lightbulb"></i></div>
<h3>Creative Design</h3>
<p>Beautiful set design, theming and lighting that bring your vision to life with careful attention to detail.</p>
</article>
</div>


<div class="aboutus-footer" style="text-align: center; padding: 10px;">
  <p class="aboutus-small" style="
    color: #e0d6d6;
    font-family: 'Poppins', 'Cinzel Decorative', 'Great Vibes', cursive;
    font-size: 1.5 rem;
    font-weight: 500;
    letter-spacing: 1px;
    line-height: 1.6;
    text-shadow: 1px 1px 2px rgba(0,0,0,0.4);">
    We are an event management company dedicated to creating memorable experiences. 
    From concept to cleanup — <span style="color: #9b9590;" > we handle it all. </span>

  <a class="aboutus-btn" href="#" aria-label="View more about us" 
   style="margin-top:10px;
          padding:6px 10px;
          background:#313131;
          border:none;
          border-radius:8px;
          color:#fff;
          font-weight:bold;
          cursor:pointer;
          font-size:0.8rem;
          text-decoration:none;
          outline:none;
          -webkit-tap-highlight-color:transparent;
          transition:all 0.3s ease;"
   onmouseover="this.style.background='#444';"
   onmouseout="this.style.background='#313131';">
  View More
</a>

  </p>
</div>
</section>

<br>
<br>


<section style="
  color: #e0e0e0;
  padding: 6px 2px;
  text-align: center;
  font-family: 'Poppins', sans-serif;
">

  <div style="
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 20px;
    max-width: 1000px;
    margin: auto;
  ">
    
    <!-- Founder Card -->
    <div style="
      background: #141414;
      border-radius: 20px;
      padding: 5px;
      width: 280px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.4);
      transition: transform 0.4s ease, box-shadow 0.4s ease;
    " onmouseover="this.style.transform='translateY(-8px)';this.style.boxShadow='0 12px 25px rgba(0,0,0,0.6)';" 
       onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='0 8px 20px rgba(0,0,0,0.4)';">
      <img src="https://i.ibb.co/fYDnYXJD/rajib.jpg" alt="Founder"
        style="width:120px;height:120px;border-radius:50%;object-fit:cover;margin-bottom:15px;border:3px solid #d33535">
    
      <p style="margin:0;font-size:0.95rem;color:#d33535; font-weight:600;">Rajib Das</p>
      <p style="font-size:0.85rem;color:#bbb;margin-top:10px;line-height:1.4;">
        Visionary leader with a passion for innovation and excellence.
      </p>
    </div>

    <!-- CEO Card -->
    <div style="
      background: #141414;
      border-radius: 20px;
      padding: 5px;
      width: 280px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.4);
      transition: transform 0.4s ease, box-shadow 0.4s ease;
    " onmouseover="this.style.transform='translateY(-8px)';this.style.boxShadow='0 12px 25px rgba(0,0,0,0.6)';" 
       onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='0 8px 20px rgba(0,0,0,0.4)';">
      <img src="https://i.ibb.co/23Y7FjBj/arghya.jpg" alt="CEO"
        style="width:120px;height:120px;border-radius:50%;object-fit:cover;margin-bottom:15px;border:3px solid #d33535">
    
      <p style="margin:0;font-size:0.95rem;color:#d33535; font-weight:600;">Arghya Dey</p>
      <p style="font-size:0.85rem;color:#bbb;margin-top:10px;line-height:1.4;">
        Driving the company’s success with creativity and strategic insight.
      </p>
    </div>
  </div>
</section>

<br><br><hr><br>

<section class="events-carousel">
  <div class="carousel-wrapper">
<h2 style="
color:#bebcbc;
    font-size: 2rem;
    text-align: center;
    margin-bottom: 40px;
    font-weight: bold;
    text-shadow: 1px 1px 4px rgba(0,0,0,0.3);
">
    Our Events
</h2>
<p style="padding-left: 2%; padding-right: 2%; color: #e0d6d6;" class="aboutus-lead">
<span style="color: #9b9590;" > We’re all set to turn your moments into memories! </span>
 Check out our upcoming events where fun, creativity, and perfection meet. 
Join us and be part of celebrations that people will talk about for years to come.
Our upcoming events are packed with entertainment, innovation, and unforgettable memories,
<span style="color: #9b9590;" > we’re bringing creativity, precision, and passion </span> together to craft experiences that inspire and connect. 
Stay tuned — exciting events are on the horizon!
</p>
<br>


     <div class="gallery-grid" id="galleryGrid">
                    <!-- Visible Items <a href="#" class="view-more">View More →</a>
                     
    <div class="enquiry-banner">
        Click here for enquiry →
    </div>

                    -->

<a href="#" target="_blank" class="gallery-link">
    <div class="gallery-item animate-left" data-category="carnival">
        <img src="https://i.ibb.co/SD4qN4xS/IMG-20260211-WA0045.jpg" alt="Winter Carnival">
    </div>
</a>

<a href="#" target="_blank" class="gallery-link">
    <div class="gallery-item animate-left" data-category="carnival">
        <img src="https://i.ibb.co/9kqRBGr0/IMG-20260211-WA0044.jpg" alt="Winter Carnival">
    </div>
</a>

<!--
<a href="#" target="_blank" class="gallery-link">
    <div class="gallery-item animate-left" data-category="carnival">
        <img src="https://i.ibb.co/cK8xp7yD/IMG-20251222-WA0000.jpg" alt="Winter Carnival">
    </div>

    <div class="enquiry-banner">
        Click here for enquiry →
    </div>
</a>
-->


<style>
.gallery-link {
    display: block;
    text-decoration: none;
    color: inherit;
    width: 100%;
}

.gallery-item img {
    width: 100%;
    display: block;
    border-radius: 8px; /* optional */
}

/* Text banner below the image */
.enquiry-banner {
    margin-top: 8px;
    background: #000;
    color: #fff;
    padding: 10px 14px;
    text-align: center;
    border-radius: 6px;
    font-size: 15px;
    font-weight: 500;
    transition: 0.3s;
}

/* Hover effect - looks premium */
.gallery-link:hover .enquiry-banner {
    background: #222;
    transform: translateY(-2px);
}

</style>
              
                <!-- Hidden Items -->

                <div class="gallery-item animate-bottom" style="display:none;" data-category="workshop">
                    <img src="https://i.ibb.co/R40cy4f2/IMG-20251211-WA0002.jpg" alt="Workshop">
                    <div class="gallery-overlay">
                        <div class="overlay-header">Caravan Winter Carnival</div>
                       
                    </div>
                </div>



                   <div class="gallery-item animate-left" style="display:none;" data-category="carnival">
                    <img src="https://i.ibb.co/wZJfSWyK/IMG-20251101-WA0005.jpg" alt="Winter Carnival">
                    <div class="gallery-overlay">
                        <div class="overlay-header">Caravan Pujo Pop-up 2025</div>                  
                    </div>
                </div>
                <div class="gallery-item animate-right" style="display:none;" data-category="carnival">
                    <img src="https://i.ibb.co/dwFxZt2t/IMG-20251101-WA0003.jpg" alt="Summer Carnival">
                    <div class="gallery-overlay">
                        <div class="overlay-header">Caravan Pet Pujo</div> 
                    </div>
                </div>
                
                 <div class="gallery-item animate-top" style="display:none;" data-category="carnival">
                    <img src="https://i.ibb.co/YTcDhfQW/IMG-20251101-WA0004.jpg" alt="Rain Carnival">
                    <div class="gallery-overlay">
                        <div class="overlay-header">Caravan Kolkata Carnival</div>
                       
                    </div>
                </div>
                 <div class="gallery-item animate-top" style="display:none;" data-category="carnival">
                    <img src="https://i.ibb.co/Q797Nvn0/IMG-20251101-WA0002.jpg" alt="Rain Carnival">
                    <div class="gallery-overlay">
                        <div class="overlay-header">Caravan Pujo Pop-up 2024</div>
                        
                    </div>
                </div>
                <div class="gallery-item animate-bottom" style="display:none;" data-category="workshop">
                    <img src="https://i.ibb.co/jvMnCwsP/IMG-20251101-WA0006.jpg" alt="Workshop">
                    <div class="gallery-overlay">
                        <div class="overlay-header">Caravan Parboni</div>
                       
                    </div>
                </div>
                <div class="gallery-item animate-diagonal-tl" style="display:none;" data-category="ceremony">
                    <img src="https://i.ibb.co/0yrhm5XR/IMG-20251101-WA0007.jpg" alt="Recognition Ceremony">
                    <div class="gallery-overlay">
                        <div class="overlay-header">Caravan Winter Weekend</div>
                        
                    </div>
                </div>

            </div>

            <button class="load-btn" id="loadBtn">Load More</button> 



<div class="aboutus-footer" style="text-align: center; padding: 10px;">
  <p class="aboutus-small" style="padding-left: 3%; padding-right: 3%; display: inline; font-size: 16px; color: #e0d6d6;">
  We craft unforgettable events — <span style="color: #9b9590;" > from intimate gatherings to large-scale celebrations. Professional, detail-driven, and creative. </span>
   
  <a class="aboutus-btn" href="#" aria-label="View more about us" 
   style="margin-top:10px;
          padding:6px 10px;
          background:#313131;
          border:none;
          border-radius:8px;
          color:#fff;
          font-weight:bold;
          cursor:pointer;
          font-size:0.8rem;
          text-decoration:none;
          outline:none;
          -webkit-tap-highlight-color:transparent;
          transition:all 0.3s ease;"
   onmouseover="this.style.background='#444';"
   onmouseout="this.style.background='#313131';">
  View More
</a>

  </p>
</div>
</section>


<br>



 <section class="contact-section"  >
  
  <div class="contact-container">
    <!-- Contact Form -->
    <div class="contact-form">
      <h2 style="color: #9b9696;" >Get in Touch</h2>
      <p>Fill the form below and we will get back to you soon.</p>


      <form id="onboardForm" name="onboardForm" novalidate  >
        <div class="form-group">
          <i class="fas fa-user"></i>
          <input type="text"  id="name" name="name"  placeholder="Full Name" required>
        </div>
        <div class="form-group">
          <i class="fas fa-envelope"></i>
          <input type="email" id="email" name="email" placeholder="Email Address" required>
        </div>
        <div class="form-group">
          <i class="fas fa-phone"></i>
          <input type="number"  id="phone" name="phone" placeholder="Phone Number" required>
        </div>
        <div class="form-group">
          <i class="fas fa-concierge-bell"></i>
          <input type="text" id="query" name="query" placeholder="Service looking for..." required>
        </div>
        <div class="form-group">
          <i class="fas fa-comment-alt"></i>
          <textarea id="message" name="message" placeholder="Your Message" required></textarea>
        </div>
        <button id="submitBtn" type="submit">Connect Us <i class="fas fa-paper-plane"></i></button>
        <button type="button" id="clearBtn" >Clear All <i class="fas fa-trash-can"></i> </button>

        <div id="formMessage" class="mt-2 fw-bold"></div>
      </form>


    </div>

    <!-- Social + Services List -->
    <div class="contact-info" id="contact" >
      <div class="social-channels">
        <h3 style="color: #9b9696;" >Connect with us</h3>
        <div class="social-icons">
          <a href="https://www.facebook.com/caravan.art.fashion" style="text-decoration: none;" target="_blank" class="facebook"><i class="fab fa-facebook-f"></i></a>
          <a href="https://www.instagram.com/caravan.art.fashion" style="text-decoration: none;" target="_blank" class="instagram">
          <i class="fab fa-instagram"></i>
          </a>
        </div>
      </div>

    <div class="service-list">
    <h3 style="color: #9b9696;" >Quick Links</h3>
    <ul>
      <li>
        <div class="main-link"><span><i class="fas fa-check-circle"></i>Caravan Desire</span><i class="fas fa-chevron-right arrow"></i></div>
        <ul class="sub-links">
          <li><a href="#">Birthday Party</a></li>
          <li><a href="#">Anniversary Celebration</a></li>
          <li><a href="#">Baby Shower</a></li>
          <li><a href="#">Naming Ceremony</a></li>
          <li><a href="#">Housewarming</a></li>
          <li><a href="#">Farewell Party</a></li>
          <li><a href="#">Get Together</a></li>
          <li><a href="#">Engagement Ceremony</a></li>
          <li><a href="#">Retirement Party</a></li>
          <li><a href="#">Kitty Party</a></li>
          <li><a href="#">Puja</a></li>
        </ul>
      </li>

      <li>
        <div class="main-link"><span><i class="fas fa-check-circle"></i>Caravan Corporate & Activation</span><i class="fas fa-chevron-right arrow"></i></div>
        <ul class="sub-links">
          <li><a href="#">Corporate Meeting & Conferences</a></li>
          <li><a href="#">Seminar & Workshop</a></li>
          <li><a href="#">Product Launches</a></li>
          <li><a href="#">Exhibition & Trade Shows</a></li>
          <li><a href="#">Annual General Meetings</a></li>
          <li><a href="#">Team Building Activities</a></li>
          <li><a href="#">Brand Activation & Promotions</a></li>
          <li><a href="#">Award Ceremonies & Gala Nights</a></li>
          <li><a href="#">Corporate Parties & Celebration</a></li>
          <li><a href="#">Hybrid & Virtual Events</a></li>
        </ul>
      </li>

      <li>
        <div class="main-link"><span><i class="fas fa-check-circle"></i>Caravan Carnivals</span><i class="fas fa-chevron-right arrow"></i></div>
        <ul class="sub-links">
          <li><a href="#">Carnival 1</a></li>
          <li><a href="#">Carnival 2</a></li>
          <li><a href="#">Carnival 3</a></li>
          <li><a href="#">Carnival 4</a></li>
          <li><a href="#">Carnival 5</a></li>
          <li><a href="#">Carnival 6</a></li>
          <li><a href="#">Carnival 7</a></li>
          <li><a href="#">Carnival 8</a></li>
          <li><a href="#">Carnival 9</a></li>
          <li><a href="#">Carnival 10</a></li>
        </ul>
      </li>

      <li>
        <div class="main-link"><span><i class="fas fa-check-circle"></i>Caravan Moments</span><i class="fas fa-chevron-right arrow"></i></div>
        <ul class="sub-links">
          <li><a href="#">Moment 1</a></li>
          <li><a href="#">Moment 2</a></li>
          <li><a href="#">Moment 3</a></li>
          <li><a href="#">Moment 4</a></li>
          <li><a href="#">Moment 5</a></li>
          <li><a href="#">Moment 6</a></li>
          <li><a href="#">Moment 7</a></li>
          <li><a href="#">Moment 8</a></li>
          <li><a href="#">Moment 9</a></li>
          <li><a href="#">Moment 10</a></li>
        </ul>
      </li>

      <li>
        <div class="main-link"><span><i class="fas fa-check-circle"></i>Caravan Manpower & Facility</span><i class="fas fa-chevron-right arrow"></i></div>
        <ul class="sub-links">
          <li><a href="#">Manpower 1</a></li>
          <li><a href="#">Manpower 2</a></li>
          <li><a href="#">Manpower 3</a></li>
          <li><a href="#">Manpower 4</a></li>
          <li><a href="#">Manpower 5</a></li>
          <li><a href="#">Manpower 6</a></li>
          <li><a href="#">Manpower 7</a></li>
          <li><a href="#">Manpower 8</a></li>
          <li><a href="#">Manpower 9</a></li>
          <li><a href="#">Manpower 10</a></li>
        </ul>
      </li>

      <li>
        <div class="main-link"><span><i class="fas fa-check-circle"></i>Caravan Entertainments</span><i class="fas fa-chevron-right arrow"></i></div>
        <ul class="sub-links">
          <li><a href="#">Entertainment 1</a></li>
          <li><a href="#">Entertainment 2</a></li>
          <li><a href="#">Entertainment 3</a></li>
          <li><a href="#">Entertainment 4</a></li>
          <li><a href="#">Entertainment 5</a></li>
          <li><a href="#">Entertainment 6</a></li>
          <li><a href="#">Entertainment 7</a></li>
          <li><a href="#">Entertainment 8</a></li>
          <li><a href="#">Entertainment 9</a></li>
          <li><a href="#">Entertainment 10</a></li>
        </ul>
      </li>
<br>
       <li><a href="#services"  style="text-decoration: none;">
        <div style="color: #a7a5a5;" class="main-link"><span><i class="fas fa-check-circle"></i> Our Services </span></div>
      </a></li>
      <li><a href="#about"  style="text-decoration: none;">
        <div style="color: #a7a5a5;" class="main-link"><span><i class="fas fa-check-circle"></i> About Us </span></div>
      </a></li>
      <li><a href="#galleryGrid"  style="text-decoration: none;">
        <div style="color: #a7a5a5;" class="main-link"><span><i class="fas fa-check-circle"></i> Our Events</span></div>
      </a></li>
     
      <li><a href="#contact"  style="text-decoration: none;">
        <div style="color: #a7a5a5;" class="main-link"><span><i class="fas fa-check-circle"></i> Contact Us </span></div>
      </a></li>
      <li><a href="#"  style="text-decoration: none;">
        <div style="color: #a7a5a5;" class="main-link"><span><i class="fas fa-check-circle"></i> Terms & Conditions </span></div>
      </a></li>
      <li><a href="#"  style="text-decoration: none;">
        <div style="color: #a7a5a5;" class="main-link"><span><i class="fas fa-check-circle"></i> Privacy Policy </span></div>
      </a></li>

    </ul>
  </div>

    </div>
  </div>
</section>


<footer style="
  color: #e0e0e0;
  font-family: 'Poppins', sans-serif;
  text-align: center;
">

  <!-- Brand Logo -->
  <div style="
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
  ">
    <img src="images/icon.png" alt="Caravan Logo" style="width: 25%;"/>

<p style="
      font-size: 14px;
      color: #d6d6d6;
      max-width: 420px;
    ">
      We craft unforgettable experiences through creativity, culture, and celebration.
      Your vision, our passion.
    </p>
  </div>

  <hr style="
    margin: 15px auto;
    border: none;
    border-top: 1px solid rgba(255,255,255,0.15);
    width: 80%;
  ">

  <p style="
    font-size: 12px;
    color: #999;
    letter-spacing: 0.5px;
  ">
   <a style="color: #999;" href="https://comjoyinfo.co.in/sumit/" target="_blank" > <i class="fas fa-code"></i> Creator Hub </a>  &nbsp; | &nbsp;
  
    <br> 2025-2026 Caravan Event Management
  </p>
  <br>
</footer>


<!-- Popup Modal -->
<div id="popup" class="popup">
    <span class="popup-close">&times;</span>
    <img class="popup-img" src="" alt="Full Image">
</div>

<!-- Sticky Contact Icons -->
<div class="sticky-icons" >
  <a href="https://wa.me/7603059715" style="color:#17772c; text-decoration: none; " target="_blank" title="Chat on WhatsApp">
    <i class="fab fa-whatsapp"></i>
  </a>
  <a href="tel:+917603059715" class="call" style="color:#3b5998; text-decoration: none; " title="Call Us">
    <i class="fas fa-phone"></i>
  </a>
<a href="mailto:contact@caravaneventmanagement.com"
   class="email"
   title="Email Us"
   style="color:#d44638; text-decoration:none;">
  <i class="fas fa-envelope"></i>
</a>


</div>

</main>


<script>
  document.addEventListener('DOMContentLoaded', function() {
    const gallery = document.querySelector('.gallery-second');
    let scrollAmount = 0;
    const scrollSpeed = 1; // Adjust speed as needed
    
    // Function to handle the auto-scrolling
    function autoScroll() {
      scrollAmount -= scrollSpeed;
      
      // Reset scroll position when we've scrolled through one set of images
      if (Math.abs(scrollAmount) >= gallery.scrollWidth / 2) {
        scrollAmount = 0;
      }
      
      gallery.style.transform = `translateX(${scrollAmount}px)`;
      requestAnimationFrame(autoScroll);
    }
    
    // Start the auto-scrolling
    autoScroll();
    
    // Optional: Pause on hover
    gallery.addEventListener('mouseenter', function() {
      scrollSpeed = 0;
    });
    
    gallery.addEventListener('mouseleave', function() {
      scrollSpeed = 1;
    });
  });
</script>

<script>
const slides = document.querySelectorAll('.carousel-slide');
const dots = document.querySelectorAll('.dot');
let current = 0;
let slideInterval;

// Function to show a slide
function showSlide(index) {
  slides.forEach((slide, i) => {
    slide.classList.remove('active');
    dots[i].classList.remove('active');
    if (i === index) {
      slide.classList.add('active');
      dots[i].classList.add('active');
    }
  });
  current = index;
}

// Auto-slide every 6 seconds
function startAutoSlide() {
  slideInterval = setInterval(() => {
    current = (current + 1) % slides.length;
    showSlide(current);
  }, 4000);
}

// Stop auto-slide (useful when user clicks a dot)
function stopAutoSlide() {
  clearInterval(slideInterval);
}

// Initialize
startAutoSlide();

// Dot click event
dots.forEach((dot, index) => {
  dot.addEventListener('click', () => {
    stopAutoSlide();      // stop current interval
    showSlide(index);     // show clicked slide
    startAutoSlide();     // restart auto-slide
  });
});

</script>


<script>
const galleryContainer = document.querySelector('.gallery-container-second');
const gallery = document.querySelector('.gallery-second');

// Duplicate the content for seamless infinite loop
gallery.innerHTML += gallery.innerHTML;

// Drag scroll setup
let isDragging = false;
let startX;
let scrollLeft;

galleryContainer.addEventListener('mousedown', (e) => {
  isDragging = true;
  galleryContainer.classList.add('dragging');
  startX = e.pageX - galleryContainer.offsetLeft;
  scrollLeft = galleryContainer.scrollLeft;
});

galleryContainer.addEventListener('mouseleave', () => {
  isDragging = false;
  galleryContainer.classList.remove('dragging');
});

galleryContainer.addEventListener('mouseup', () => {
  isDragging = false;
  galleryContainer.classList.remove('dragging');
});

galleryContainer.addEventListener('mousemove', (e) => {
  if(!isDragging) return;
  e.preventDefault();
  const x = e.pageX - galleryContainer.offsetLeft;
  const walk = (x - startX) * 2; // scroll speed
  galleryContainer.scrollLeft = scrollLeft - walk;
});

// Touch scroll support
let touchStartX = 0;
let touchScrollLeft = 0;

galleryContainer.addEventListener('touchstart', (e) => {
  touchStartX = e.touches[0].pageX;
  touchScrollLeft = galleryContainer.scrollLeft;
});

galleryContainer.addEventListener('touchmove', (e) => {
  const x = e.touches[0].pageX;
  const walk = (x - touchStartX) * 2;
  galleryContainer.scrollLeft = touchScrollLeft - walk;
});
</script>


<script>
    // Collapsible accordion logic
    document.querySelectorAll('.main-link').forEach(link => {
      link.addEventListener('click', () => {
        const subList = link.nextElementSibling;
        const arrow = link.querySelector('.arrow');
        const isOpen = subList.style.display === 'block';

        // Close all other open lists
        document.querySelectorAll('.sub-links').forEach(list => list.style.display = 'none');
        document.querySelectorAll('.arrow').forEach(a => a.classList.remove('rotate'));

        // Toggle this one
        if (!isOpen) {
          subList.style.display = 'block';
          arrow.classList.add('rotate');
        }
      });
    });
  </script>


<script defer>
document.addEventListener('DOMContentLoaded', () => {
  const toggleBtn = document.querySelector('.nav-toggle');
  const closeBtn = document.querySelector('.close-menu');
  const menu = document.querySelector('.nav-links');

  // open menu
  toggleBtn.addEventListener('click', () => {
    menu.classList.add('nav-open');
  });

  // close menu
  closeBtn.addEventListener('click', () => {
    menu.classList.remove('nav-open');
  });

  // close menu when clicking outside
  document.addEventListener('click', (e) => {
    if (!menu.contains(e.target) && !toggleBtn.contains(e.target)) {
      menu.classList.remove('nav-open');
    }
  });
});
</script>




    <script>
        const loadBtn = document.getElementById('loadBtn');
        const hiddenItems = document.querySelectorAll('.gallery-item[style*="display:none"]');
        const controlBtns = document.querySelectorAll('.control-btn');
        let isExpanded = false;

        // Load More functionality
        loadBtn.addEventListener('click', () => {
            hiddenItems.forEach((item, i) => {
                item.style.display = isExpanded ? 'none' : 'block';
            });

            loadBtn.textContent = isExpanded ? 'Load More' : 'Load Less';
            isExpanded = !isExpanded;
        });

        // Filter functionality
        controlBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                // Update active button
                controlBtns.forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                
                const filter = btn.getAttribute('data-filter');
                const allItems = document.querySelectorAll('.gallery-item');
                
                allItems.forEach(item => {
                    if (filter === 'all' || item.getAttribute('data-category') === filter) {
                        item.style.display = 'block';
                    } else {
                        item.style.display = 'none';
                    }
                });
            });
        });

        // Apply staggered animation delays to create a wave effect
        document.addEventListener('DOMContentLoaded', () => {
            const visibleItems = document.querySelectorAll('.gallery-item:not([style*="display:none"])');
            visibleItems.forEach((item, i) => {
                item.style.animationDelay = `${i * 0.5}s`;
            });
        });
    </script>


<script>
  const scriptURL = 'https://script.google.com/macros/s/AKfycbwXwZNDmgsxGP355rDGtHZYTe8wJLe6Erx0iUlkhi-_XUoxUU1AJRrIQ7sDnVpVucw/exec';
  const form = document.getElementById('onboardForm');
  const submitBtn = document.getElementById('submitBtn');
  const formMsg = document.getElementById('formMessage');
  const clearBtn = document.getElementById('clearBtn');

  form.addEventListener('submit', async (e) => {
    e.preventDefault();

    // Browser validation
    if (!form.checkValidity()) {
      form.reportValidity();
      return;
    }

    // Disable button
    submitBtn.disabled = true;
    submitBtn.innerHTML = 'Submitting...';
    formMsg.textContent = '';

    try {
      const res = await fetch(scriptURL, {
        method: 'POST',
        body: new FormData(form)
      });

      if (!res.ok) throw new Error('Submission failed');

      formMsg.innerHTML = '✅ Submitted successfully!';
      form.reset();

      // Hide message after 2 seconds
      setTimeout(() => {
        formMsg.textContent = '';
      }, 2000);

    } catch (err) {
      console.error(err);
      formMsg.innerHTML = '⚠️ Submission failed. Please try again.';

      // Hide error message after 2 seconds
      setTimeout(() => {
        formMsg.textContent = '';
      }, 2000);
    }

    // Restore button after 1 second
    setTimeout(() => {
      submitBtn.disabled = false;
      submitBtn.innerHTML = 'Connect Us <i class="fas fa-paper-plane"></i>';
    }, 1000);
  });

  clearBtn.addEventListener('click', () => {
    form.reset();
    formMsg.textContent = '';
  });
</script>


</body>
</html>


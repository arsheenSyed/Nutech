<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title> Nutech Contracts | MEP Services | Electrical Services | Interior Fitouts | Clean Room </title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous"/>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/lipis/flag-icons@7.2.3/css/flag-icons.min.css"/>
<!-- fontawesome icons --> 

<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet"/>

<!-- index.css -->

<link rel="stylesheet" href="./css/index.css" />
<link rel="stylesheet" href="./css/contact.css" />
<!-- Roboto -->
<link rel="preconnect" href="https://fonts.googleapis.com" />
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
<link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&display=swap" rel="stylesheet"/>

<!-- Poppins -->
<link rel="preconnect" href="https://fonts.googleapis.com" />
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
<link href="https://fonts.googleapis.com/css2? family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&display=swap" rel="stylesheet"/>

<!-- odometer  -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/odometer.js/0.4.8/themes/odometer-theme-default.min.css"/>

<!-- bebase bueue -->
<link rel="preconnect" href="https://fonts.googleapis.com" />
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
<link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&display=swap" rel="stylesheet" />

<!-- slider -->
<link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css"/>

<!-- Recaptcha JS --> 
<script src="https://www.google.com/recaptcha/api.js?onload=onloadCallback" async defer></script>
<style>
.phone-wrapper {
    display: flex;
}

@media (max-width: 575px) {
.form-container .form-group {
    flex-direction: column;/* width: 100%; */
}
}
.phone-wrapper {
    display: flex;
    align-items: center;
    gap: 10px;
    width: 100%;
    border: 1px solid #ccc;
    padding: 8px;
    border-radius: 5px;
    position: relative;
    background: #fff;
}
.dropdown-toggle {
    display: flex;
    align-items: center;
    gap: 6px;
    cursor: pointer;
    background: none;
    border: none;
    font-size: 14px;
    padding: 0;
    white-space: nowrap;
}
.flag-icon {
    width: 1.5em;
    height: 1em;
}
.arrow {
    border: solid #000;
    border-width: 0 1px 1px 0;
    display: none;
    padding: 4px;
    transform: rotate(45deg);
    margin-left: 4px;
    margin-top: 2px;
}
input[type="tel"] {
    flex: 1;
    border: none;
    outline: none;
    font-size: 14px;
}
.dropdown-list {
    position: absolute;
    top: 100%;
    left: 0;
    right: 0;
    max-height: 220px;
    overflow-y: auto;
    background: white;
    border: 1px solid #ccc;
    z-index: 1000;
    list-style: none;
    padding: 0;
    margin: 5px 0 0 0;
    border-radius: 4px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
}
.dropdown-list li {
    padding: 8px 12px;
    font-size: 14px;
    display: flex;
    align-items: center;
    gap: 10px;
    cursor: pointer;
}
.dropdown-list li:hover {
    background-color: #f0f0f0;
}
.hidden {
    display: none;
}
input[type="tel"]:focus {
    width: 100%;
}
</style>
</head>
<?php include "src/helper.php"; ?>
<body onload="onload_script();"><!-- Top Bar -->
<div class="nutech-navbar-wrapper">
  <div class="container">
    <div class="nutech-navbar">
      <div class="nutech-logo"><a href="./index.html"><img src="./gallery/logos/nav-logo.png" alt="" srcset=""></a></div>
      <div class="nutech-menu-toggle" id="nutechToggleBtn"> <i class="fas fa-bars" id="nutechToggleIcon"></i> </div>
    </div>
  </div>
  
  <!-- Overlay -->
  <div class="nutech-overlay" id="nutechOverlay"></div>
  
  <!-- Sidebar -->
  <div class="nutech-sidebar" id="nutechSidebar"> 
    <!-- Main Menu -->
    <ul class="nutech-menu visible" id="nutechMainMenu">
      <li><a href="./index.html">Home</a></li>
      <li><a href="./about.html">About</a></li>
      <li><a href="./solutions.html">Solutions</a></li>
      <li id="nutechOpenServices"> Sectors <i class="fas fa-angle-right"></i> </li>
      <li><a href="./projects111.html">Projects</a></li>
      <li><a href="./careers.html">Careers</a></li>
      <li id="nutechOpenProjects"> Contact <i class="fas fa-angle-right"></i> </li>
    </ul>
    
    <!-- Services Submenu -->
    <ul class="nutech-submenu" id="nutechServicesSubmenu">
      <li class="nutech-back" id="nutechBackFromServices"> <i class="fas fa-angle-left"></i> Back </li> <li> <a href="./infrastructure.html"> <img src="./gallery/homeVideos/infrastructure.png"  alt="Infrastructure "/>  <h6>Infrastructure</h6>  </a> </li>
      <li> <a href="./interior-fit-outs.html"> <img src="./gallery/homeVideos/interior-fitouts.png"  alt="Infrastructure "/>
        <h6>Interior Fitouts</h6>
        </a> </li>
      <li> <a href="./data-center.html"> <img src="./gallery/homeVideos/data-center.png"  alt="Infrastructure "/>
        <h6>Data Center</h6>
        </a> </li>
      <li> <a href="./renewable-energy.html"> <img src="./gallery/homeVideos/renewable-energy.png"  alt="Infrastructure "/>
        <h6>Renewable Energy</h6>
        </a> </li>
      <li> <a href="./transmission-distribution.html"> <img src="./gallery/homeVideos/tranmission-distribution.png"  alt="Infrastructure "/>
        <h6>Transmission & Distribution</h6>
        </a> </li>
      <li> <a href="./cleaning-room.html"> <img src="./gallery/homeVideos/clean-room.png"  alt="Infrastructure "/>
        <h6>Clean Rooms</h6>
        </a> </li>
    </ul>
    
    <!-- Projects Submenu -->
    <ul class="nutech-submenu" id="nutechProjectsSubmenu">
      <li class="nutech-back" id="nutechBackFromProjects"> <i class="fas fa-angle-left"></i> Back </li>
      <li> <a href="./contact.php">Contact Us</a></li>
      <li><a href="./vendor-registration.php">Vendor Registration</a></li>
    </ul>
  </div>
</div>
	
<nav class="navbar navbar-expand-xl navbar-light cust-navbar home-navbar">
  <div class="container"> <a class="navbar-brand" href="index.html"><img class="logo-img" src="./gallery/logos/nav-logo.png"/></a> 
    <!--    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" 
aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation" > <span class="navbar-toggler-icon"></span> </button> -->
    <button
        id="hamburger-outer"
        class="navbar-toggler"
        type="button"
        data-bs-toggle="collapse"
        data-bs-target="#navbarSupportedContent"
        aria-controls="navbarSupportedContent"
        aria-expanded="false"
        aria-label="Toggle navigation"
      >
    <div class="hamburger" id="hamburger">
      <div class="bar"></div>
      <div class="bar"></div>
      <div class="bar"></div>
    </div>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item active1"> <a class="nav-link active" href="./index.html">Home</a> </li>
        <li class="nav-item"><a class="nav-link" href="./about.html">About </a></li> 
        <li class="nav-item active1"> <a class="nav-link active" href="./solutions.html">Solutions</a> </li>
        <li class="nav-item cust-dropdown" id="drop-1"> <a class="nav-link" href="#">Sectors<i class="fas fa-chevron-down"></i></a><!-- mega dropdown section -->
          <div class="mega-dropdown">
            <div class="container">
              <div class="row">
                <div class="mega-col col-md-4 col-sm-4 col-xs-4 col-xl-4 col-lg-4">
                  <div class="dropdown-section"> <a href="./infrastructure.html"> <img src="./gallery/homeVideos/infrastructure.png"                         alt="Infrastructure "/>
                    <h4>Infrastructure</h4>
                    </a> </div>
                </div>
                <div class="mega-col col-md-4 col-sm-4 col-xs-4 col-xl-4 col-lg-4">
                  <div class="dropdown-section"> <a href="./interior-fit-outs.html"> <img
                          src="./gallery/homeVideos/interior-fitouts.png"
                          alt="Interior fit outs"/>
                    <h4>Interior Fit Outs</h4>
                    </a> </div>
                </div>
                <div class="mega-col col-md-4 col-sm-4 col-xs-4 col-xl-4 col-lg-4">
                  <div class="dropdown-section"> <a href="./data-center.html"> <img
                          src="./gallery/homeVideos/data-center.png"
                          alt="Data Center"/>
                    <h4>Data Center</h4>
                    </a> </div>
                </div>
                <div class="mega-col col-md-4 col-sm-4 col-xs-4 col-xl-4 col-lg-4">
                  <div class="dropdown-section"> <a href="./renewable-energy.html"
                        ><img
                          src="./gallery/homeVideos/renewable-energy.png"
                          alt="Renewable Energy"/>
                    <h4>Renewable Energy</h4>
                    </a> </div>
                </div>
                <div class="mega-col col-md-4 col-sm-4 col-xs-4 col-xl-4 col-lg-4">
                  <div class="dropdown-section"> <a href="./transmission-distribution.html"> <img
                          src="./gallery/homeVideos/tranmission-distribution.png"
                          alt="Transmission & Distribution"/>
                    <h4>Transmission & Distribution</h4>
                    </a> </div>
                </div>
                <div class="mega-col col-md-4 col-sm-4 col-xs-4 col-xl-4 col-lg-4">
                  <div class="dropdown-section"> <a href="./cleaning-room.html"> <img
                          src="./gallery/homeVideos/clean-room.png"
                          alt="Cleaning Room"/>
                    <h4>Clean Room</h4>
                    </a> </div>
                </div>
              </div>
            </div>
          </div>
        </li>
        <li class="nav-item"> <a class="nav-link" href="./projects111.html">Projects </a> </li>
        <li class="nav-item"><a class="nav-link" href="./csr-initiatives.html">CSR Initiatives</a></li>
        <!-- <li class="nav-item"> <a class="nav-link" href="./press-release.html">Press Release </a> </li>-->
        
        <li class="nav-item"><a class="nav-link" href="./careers.html">Careers</a></li>
        <!--<li class="nav-item"> <a class="nav-link" href="./careers.html">Career </a> </li>-->
        <li class="nav-item dropdown-top-heading"  id="drop-2"> <a class="nav-link" href="#"> Contact <i class="fas fa-chevron-down"></i></a>
          <div class="dropdown-1">
            <div class="container">
              <ul>
                <li><a href="contact.php">Contact</a></li>
                <li> <a href="vendor-registration.php">Vendor Registration</a> </li>
              </ul>
            </div>
          </div>
        </li>
      </ul>
    </div>
  </div>
</nav>
<!--Header navbar End--> 
<!-- Breadcrumb Section Start -->
<style>
      .cust-navbar {
        background-color: black !important;
      }
      .dropdown-1 a {
        color: rgb(0, 0, 0) !important;
        text-decoration: none;
      }
    </style>
<script>
      window.addEventListener("scroll", function () {
        let navbar = document.querySelector(".cust-navbar");
        if (window.scrollY > 50) {
          navbar.classList.add("scrolled");
        } else {
          navbar.classList.remove("scrolled");
        }
      });
    </script>
<style>
      .scrolled {
        background-color: black !important;
        transition: background-color 0.3s ease-in-out;
      }
    </style>
<div class="container-hero-body">
  <div class="container-hero contact-container-hero"> 
    <!-- Background GIF -->
    <div class="background"> <img src="./gallery/hero-contact.jpg" alt="Contact" /> </div>
    <!-- Black Overlay -->
    <div class="overlay"></div>
    <!-- Content (Buttons) -->
    <div class="content">
      <h1 class="underline-text">Contact us</h1>
    </div>
  </div>
</div>
<!-- Breadcrumb Section End --> 

<!-- contact -->
<div class="form-container">
  <div class="title-container">
    <div class="small-text">Get in Touch</div>
    <div class="main-title">We’re here to help</div>
  </div>
  <form method="post" action="<?php echo base_url(); ?>contact_submit.php">
    <!-- Row 1: Name & Email -->
    <div class="form-group">
      <input required type="text" name="name" id="name" placeholder="Name" maxlength="64" />
      <input required type="email" name="email" id="email" placeholder="Email" maxlength="64" />
    </div>
    
    <!-- Row 2: Phone & Subject -->
    <div class="form-group">
      <div class="phone-wrapper" id="phone-wrapper">
        <button id="selectedCountry" class="dropdown-toggle"> <i class="fi fi-in" id="default-flag"></i> <span id="selectedCode">+91</span> </button>
        <input type="tel" name="mobile" id="mobile" placeholder="Mobile" required maxlength="10" minlength="10" />
        <ul id="countryList" class="dropdown-list hidden">
        </ul>
      </div>
      <input required type="text" name="subject" id="subject" placeholder="Subject" maxlength="255" />
    </div>
    
    <!-- Row 3: Message -->
    <textarea style="margin-bottom: 10px;" maxlength="2048" class="message" name="message" id="message" placeholder="Your Message..." required></textarea>
    <div style="float: left; margin-right: 10px;" class="g-recaptcha" data-callback="recaptchaCallback" data-sitekey="<?php echo RECAPTCHA_SITE_KEY; ?>"></div>
    <div style="float: left;">
      <button type="submit" class="submit-btn" onclick="animateButton()"> Submit <span>→</span> </button>
    </div>
  </form>
</div>
<!-- contact --> 

<!-- aadresses -->

<div class="add-grid-container">
  <div class="title-container">
    <div class="small-text">Where We Operate</div>
    <div class="main-title"> Connecting you globally, one office at a time. </div>
  </div>
  <div class="grid-container-add">
    <div class="grid-item-add"> <i class="fas fa-map-marker-alt icon"></i>
      <div class="title-add">New Delhi</div>
      <div class="info"> <i class="fas fa-map-pin"></i> Plot-56, Pocket-1, Jasola Vihar, New
        Delhi - 110025 </div>
      <div class="info"><i class="fas fa-phone"></i> +91-98100 45028</div>
      <div class="info"> <i class="fas fa-envelope"></i> info@nutechcontracts.com </div>
    </div>
    <div class="grid-item-add"> <i class="fas fa-map-marker-alt icon"></i>
      <div class="title-add">Pune, Bombay</div>
      <div class="info"> <i class="fas fa-map-pin"></i>Shop No 87, S No 9/2, J J Chambers,
        Yerwada, Pune, Maharashtra, 411006 </div>
      <div class="info"><i class="fas fa-phone"></i> +91-98100 45028</div>
      <div class="info"> <i class="fas fa-envelope"></i> info@nutechcontracts.com </div>
    </div>
    <div class="grid-item-add"> <i class="fas fa-map-marker-alt icon"></i>
      <div class="title-add">Hyderabad</div>
      <div class="info"> <i class="fas fa-map-pin"></i> First Floor, 1-87/12, Rai Durg
        Shaikpet, Hyderabad, Hyderabad, Telangana, 500008 </div>
      <div class="info"><i class="fas fa-phone"></i> +33 123 456 789</div>
      <div class="info"> <i class="fas fa-envelope"></i> info@nutechcontracts.com </div>
    </div>
    <!--<div class="grid-item-add">
          <i class="fas fa-map-marker-alt icon"></i>
          <div class="title-add">Chennai</div>
          <div class="info">
            <i class="fas fa-map-pin"></i> 101 Road, Berlin
          </div>
          <div class="info"><i class="fas fa-phone"></i> +49 987 654 321</div>
          <div class="info">
            <i class="fas fa-envelope"></i> info@nutechcontracts.com
          </div>
        </div>-->
    <div class="grid-item-add"> <i class="fas fa-map-marker-alt icon"></i>
      <div class="title-add">Banglore</div>
      <div class="info"> <i class="fas fa-map-pin"></i> Unit No 204, 2nd Floor, Sofia Choice,
        St Mark Road, Bangalore-560001. </div>
      <div class="info"><i class="fas fa-phone"></i> +81 345 678 901</div>
      <div class="info"> <i class="fas fa-envelope"></i> info@nutechcontracts.com </div>
    </div>
    <!--        <div class="grid-item-add coming-soon">
          <i class="fas fa-map-marker-alt icon"></i>
          <div class="title-add">Coming Soon: Dubai</div>
          <div class="info">Stay tuned for updates!</div>
        </div>
        <div class="grid-item-add coming-soon">
          <i class="fas fa-map-marker-alt icon"></i>
          <div class="title-add">Coming Soon: Qatar</div>
          <div class="info">Stay tuned for updates!</div>
        </div>
        <div class="grid-item-add coming-soon">
          <i class="fas fa-map-marker-alt icon"></i>
          <div class="title-add">Coming Soon: Toronto</div>
          <div class="info">Stay tuned for updates!</div>
        </div>--> 
  </div>
</div>

<!-- addresses --> 

<!-- map -->
<div class="map">
  <iframe
        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3504.9809173453104!2d77.29254827549998!3d28.540293288263488!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x390ce402dab02af3%3A0xb1dcf0b3f1d17c0!2sNutech%20Contracts%20Pvt%20Ltd!5e0!3m2!1sen!2sin!4v1740705877264!5m2!1sen!2sin"
        allowfullscreen=""
        loading="lazy"
      ></iframe>
</div>

<!-- map -->
<!-- Footer Start Here -->
<footer class="footer">
  <div class="container">
    <div class="row">
      <div class="col-footer col-md-6 col-sm-6 col-xs-12 col-lg-3 col-xl-3 company-description">
        <h4>Nutech</h4>
        <p>Nutech delivers innovative, sustainable solutions in Interior Fit-outs, Renewable Energy, Data Centers, Clean Rooms, and Transmission & Distribution. We specialize in providing comprehensive 360° project solutions, offering a full range of MEP (Mechanical, Electrical, and Plumbing) as well as Civil and Interior services for both multinational corporations and domestics.</p>
      </div>
      <div class="col-footer col-md-6 col-sm-6 col-xs-12 col-lg-4 col-xl-4 contact">
        <!-- <h4>Address</h4> -->
         
        <p><b>Head Office</b></p>
        <p class="footer-adresses-block">  <span><i class="fas fa-map-marker-alt"></i></span> <span>Plot-56, Pocket-1, Jasola Vihar, New Delhi - 110025 </span> </p>     
       
       <p><b>Branch Office</b></p>
        <p class="footer-adresses-block"> <span><i class="fas fa-map-marker-alt"></i></span> <span>Shop No 87, S No 9/2, J J Chambers, Yerwada, Pune, Maharashtra, 411006 </span> </p>
     
        <p class="footer-adresses-block"> <span><i class="fas fa-map-marker-alt"></i></span> <span>First Floor, 1-87/12, Rai Durg Shaikpet, Hyderabad, Telangana, 500008 </span> </p>
     
        <p class="footer-adresses-block"> <span><i class="fas fa-map-marker-alt"></i></span> <span>Unit No 204, 2nd Floor, Sofia Choice, St Mark Road, Bangalore-560001.  </span> </p>
      </div>
      <div class="col-footer col-md-6 col-sm-6 col-xs-12 col-lg-2 col-xl-2 quick-links">
        <h4>Quick Links</h4>
        <ul>
          <li><a href="csr-initiatives.html">CSR Initiatives</a></li><!--  <li><a href="press-release.html">Press Release</a></li>-->
          <li><a href="solutions.html">Solutions</a></li>
		  <li><a href="projects.html">Projects</a></li>
			<li><a href="careers.html">Career</a></li>
          <li><a href="clients.html">Our Clients</a></li>
          <li><a href="contact.php">Contact Us</a></li>
        </ul>
      </div>
      <div class="col-footer col-md-6 col-sm-6 col-xs-12 col-lg-3 col-xl-3 follow">
        <h4>Contact Us</h4>
         <p><i class="fas fa-phone" style="transform: scaleX(-1);"></i> <span>+91-98100 45028</span></p>
           <p><i class="fas fa-phone" style="transform: scaleX(-1);"></i> <span>+91-81308 02381</span></p>
        <p><i class="fas fa-envelope"></i> <span>info@nutechcontracts.com </span></p>
        <br><h4>Follow Us at</h4>
	<ul class="social-icons">
          <li> <a href="#"><i class="fab fa-linkedin"></i></a> </li>
          <li> <a href="#"><i class="fab fa-twitter"></i></a> </li>
          <li> <a href="#"><i class="fab fa-facebook"></i></a> </li>
          <li> <a href="#"><i class="fab fa-instagram"></i></a> </li>
        </ul>
      </div>
    </div>
  </div>
</footer>
<div class="footer-bottom">
  <p>&copy; 2025 Nutech Contracts Pvt. Ltd. All Rights Reserved.</p>
</div>
<script src="./sidebar.js"></script>
<!-- Footer End Here --><script src="./sidebar.js"></script> 
<script>
   const countries = [
        {
          name: "Afghanistan",
          dial_code: "+93",
          code: "AF",
          flag: "fi fi-af",
        },
        {
          name: "Åland Islands",
          dial_code: "+358",
          code: "AX",
          flag: "fi fi-ax",
        },
        {
          name: "Albania",
          dial_code: "+355",
          code: "AL",
          flag: "fi fi-al",
        },
        {
          name: "Algeria",
          dial_code: "+213",
          code: "DZ",
          flag: "fi fi-dz",
        },
        {
          name: "American Samoa",
          dial_code: "+1684",
          code: "AS",
          flag: "fi fi-as",
        },
        {
          name: "Andorra",
          dial_code: "+376",
          code: "AD",
          flag: "fi fi-ad",
        },
        {
          name: "Angola",
          dial_code: "+244",
          code: "AO",
          flag: "fi fi-ao",
        },
        {
          name: "Anguilla",
          dial_code: "+1264",
          code: "AI",
          flag: "fi fi-ai",
        },
        {
          name: "Antarctica",
          dial_code: "+672",
          code: "AQ",
          flag: "fi fi-aq",
        },
        {
          name: "Antigua and Barbuda",
          dial_code: "+1268",
          code: "AG",
          flag: "fi fi-ag",
        },
        {
          name: "Argentina",
          dial_code: "+54",
          code: "AR",
          flag: "fi fi-ar",
        },
        {
          name: "Armenia",
          dial_code: "+374",
          code: "AM",
          flag: "fi fi-am",
        },
        {
          name: "Aruba",
          dial_code: "+297",
          code: "AW",
          flag: "fi fi-aw",
        },
        {
          name: "Australia",
          dial_code: "+61",
          code: "AU",
          flag: "fi fi-au",
        },
        {
          name: "Austria",
          dial_code: "+43",
          code: "AT",
          flag: "fi fi-at",
        },
        {
          name: "Azerbaijan",
          dial_code: "+994",
          code: "AZ",
          flag: "fi fi-az",
        },
        {
          name: "Bahamas",
          dial_code: "+1242",
          code: "BS",
          flag: "fi fi-bs",
        },
        {
          name: "Bahrain",
          dial_code: "+973",
          code: "BH",
          flag: "fi fi-bh",
        },
        {
          name: "Bangladesh",
          dial_code: "+880",
          code: "BD",
          flag: "fi fi-bd",
        },
        {
          name: "Barbados",
          dial_code: "+1246",
          code: "BB",
          flag: "fi fi-bb",
        },
        {
          name: "Belarus",
          dial_code: "+375",
          code: "BY",
          flag: "fi fi-by",
        },
        {
          name: "Belgium",
          dial_code: "+32",
          code: "BE",
          flag: "fi fi-be",
        },
        {
          name: "Belize",
          dial_code: "+501",
          code: "BZ",
          flag: "fi fi-bz",
        },
        {
          name: "Benin",
          dial_code: "+229",
          code: "BJ",
          flag: "fi fi-bj",
        },
        {
          name: "Bermuda",
          dial_code: "+1441",
          code: "BM",
          flag: "fi fi-bm",
        },
        {
          name: "Bhutan",
          dial_code: "+975",
          code: "BT",
          flag: "fi fi-bt",
        },
        {
          name: "Bolivia, Plurinational State of bolivia",
          dial_code: "+591",
          code: "BO",
          flag: "fi fi-bo",
        },
        {
          name: "Bosnia and Herzegovina",
          dial_code: "+387",
          code: "BA",
          flag: "fi fi-ba",
        },
        {
          name: "Botswana",
          dial_code: "+267",
          code: "BW",
          flag: "fi fi-bw",
        },
        {
          name: "Bouvet Island",
          dial_code: "+47",
          code: "BV",
          flag: "fi fi-bv",
        },
        {
          name: "Brazil",
          dial_code: "+55",
          code: "BR",
          flag: "fi fi-br",
        },
        {
          name: "British Indian Ocean Territory",
          dial_code: "+246",
          code: "IO",
          flag: "fi fi-io",
        },
        {
          name: "Brunei Darussalam",
          dial_code: "+673",
          code: "BN",
          flag: "fi fi-bn",
        },
        {
          name: "Bulgaria",
          dial_code: "+359",
          code: "BG",
          flag: "fi fi-bg",
        },
        {
          name: "Burkina Faso",
          dial_code: "+226",
          code: "BF",
          flag: "fi fi-bf",
        },
        {
          name: "Burundi",
          dial_code: "+257",
          code: "BI",
          flag: "fi fi-bi",
        },
        {
          name: "Cambodia",
          dial_code: "+855",
          code: "KH",
          flag: "fi fi-kh",
        },
        {
          name: "Cameroon",
          dial_code: "+237",
          code: "CM",
          flag: "fi fi-cm",
        },
        {
          name: "Canada",
          dial_code: "+1",
          code: "CA",
          flag: "fi fi-ca",
        },
        {
          name: "Cape Verde",
          dial_code: "+238",
          code: "CV",
          flag: "fi fi-cv",
        },
        {
          name: "Cayman Islands",
          dial_code: "+ 345",
          code: "KY",
          flag: "fi fi-ky",
        },
        {
          name: "Central African Republic",
          dial_code: "+236",
          code: "CF",
          flag: "fi fi-cf",
        },
        {
          name: "Chad",
          dial_code: "+235",
          code: "TD",
          flag: "fi fi-td",
        },
        {
          name: "Chile",
          dial_code: "+56",
          code: "CL",
          flag: "fi fi-cl",
        },
        {
          name: "China",
          dial_code: "+86",
          code: "CN",
          flag: "fi fi-cn",
        },
        {
          name: "Christmas Island",
          dial_code: "+61",
          code: "CX",
          flag: "fi fi-cx",
        },
        {
          name: "Cocos (Keeling) Islands",
          dial_code: "+61",
          code: "CC",
          flag: "fi fi-cc",
        },
        {
          name: "Colombia",
          dial_code: "+57",
          code: "CO",
          flag: "fi fi-co",
        },
        {
          name: "Comoros",
          dial_code: "+269",
          code: "KM",
          flag: "fi fi-km",
        },
        {
          name: "Congo",
          dial_code: "+242",
          code: "CG",
          flag: "fi fi-cg",
        },
        {
          name: "Congo, The  Democratic Republic of the Congo",
          dial_code: "+243",
          code: "CD",
          flag: "fi fi-cd",
        },
        {
          name: "Cook Islands",
          dial_code: "+682",
          code: "CK",
          flag: "fi fi-ck",
        },
        {
          name: "Costa Rica",
          dial_code: "+506",
          code: "CR",
          flag: "fi fi-cr",
        },
        {
          name: "Cote d'Ivoire",
          dial_code: "+225",
          code: "CI",
          flag: "fi fi-ci",
        },
        {
          name: "Croatia",
          dial_code: "+385",
          code: "HR",
          flag: "fi fi-hr",
        },
        {
          name: "Cuba",
          dial_code: "+53",
          code: "CU",
          flag: "fi fi-cu",
        },
        {
          name: "Cyprus",
          dial_code: "+357",
          code: "CY",
          flag: "fi fi-cy",
        },
        {
          name: "Czech Republic",
          dial_code: "+420",
          code: "CZ",
          flag: "fi fi-cz",
        },
        {
          name: "Denmark",
          dial_code: "+45",
          code: "DK",
          flag: "fi fi-dk",
        },
        {
          name: "Djibouti",
          dial_code: "+253",
          code: "DJ",
          flag: "fi fi-dj",
        },
        {
          name: "Dominica",
          dial_code: "+1767",
          code: "DM",
          flag: "fi fi-dm",
        },
        {
          name: "Dominican Republic",
          dial_code: "+1849",
          code: "DO",
          flag: "fi fi-do",
        },
        {
          name: "Ecuador",
          dial_code: "+593",
          code: "EC",
          flag: "fi fi-ec",
        },
        {
          name: "Egypt",
          dial_code: "+20",
          code: "EG",
          flag: "fi fi-eg",
        },
        {
          name: "El Salvador",
          dial_code: "+503",
          code: "SV",
          flag: "fi fi-sv",
        },
        {
          name: "Equatorial Guinea",
          dial_code: "+240",
          code: "GQ",
          flag: "fi fi-gq",
        },
        {
          name: "Eritrea",
          dial_code: "+291",
          code: "ER",
          flag: "fi fi-er",
        },
        {
          name: "Estonia",
          dial_code: "+372",
          code: "EE",
          flag: "fi fi-ee",
        },
        {
          name: "Ethiopia",
          dial_code: "+251",
          code: "ET",
          flag: "fi fi-et",
        },
        {
          name: "Falkland Islands (Malvinas)",
          dial_code: "+500",
          code: "FK",
          flag: "fi fi-fk",
        },
        {
          name: "Faroe Islands",
          dial_code: "+298",
          code: "FO",
          flag: "fi fi-fo",
        },
        {
          name: "Fiji",
          dial_code: "+679",
          code: "FJ",
          flag: "fi fi-fj",
        },
        {
          name: "Finland",
          dial_code: "+358",
          code: "FI",
          flag: "fi fi-fi",
        },
        {
          name: "France",
          dial_code: "+33",
          code: "FR",
          flag: "fi fi-fr",
        },
        {
          name: "French Guiana",
          dial_code: "+594",
          code: "GF",
          flag: "fi fi-gf",
        },
        {
          name: "French Polynesia",
          dial_code: "+689",
          code: "PF",
          flag: "fi fi-pf",
        },
        {
          name: "French Southern Territories",
          dial_code: "+262",
          code: "TF",
          flag: "fi fi-tf",
        },
        {
          name: "Gabon",
          dial_code: "+241",
          code: "GA",
          flag: "fi fi-ga",
        },
        {
          name: "Gambia",
          dial_code: "+220",
          code: "GM",
          flag: "fi fi-gm",
        },
        {
          name: "Georgia",
          dial_code: "+995",
          code: "GE",
          flag: "fi fi-ge",
        },
        {
          name: "Germany",
          dial_code: "+49",
          code: "DE",
          flag: "fi fi-de",
        },
        {
          name: "Ghana",
          dial_code: "+233",
          code: "GH",
          flag: "fi fi-gh",
        },
        {
          name: "Gibraltar",
          dial_code: "+350",
          code: "GI",
          flag: "fi fi-gi",
        },
        {
          name: "Greece",
          dial_code: "+30",
          code: "GR",
          flag: "fi fi-gr",
        },
        {
          name: "Greenland",
          dial_code: "+299",
          code: "GL",
          flag: "fi fi-gl",
        },
        {
          name: "Grenada",
          dial_code: "+1473",
          code: "GD",
          flag: "fi fi-gd",
        },
        {
          name: "Guadeloupe",
          dial_code: "+590",
          code: "GP",
          flag: "fi fi-gp",
        },
        {
          name: "Guam",
          dial_code: "+1671",
          code: "GU",
          flag: "fi fi-gu",
        },
        {
          name: "Guatemala",
          dial_code: "+502",
          code: "GT",
          flag: "fi fi-gt",
        },
        {
          name: "Guernsey",
          dial_code: "+44",
          code: "GG",
          flag: "fi fi-gg",
        },
        {
          name: "Guinea",
          dial_code: "+224",
          code: "GN",
          flag: "fi fi-gn",
        },
        {
          name: "Guinea-Bissau",
          dial_code: "+245",
          code: "GW",
          flag: "fi fi-gw",
        },
        {
          name: "Guyana",
          dial_code: "+592",
          code: "GY",
          flag: "fi fi-gy",
        },
        {
          name: "Haiti",
          dial_code: "+509",
          code: "HT",
          flag: "fi fi-ht",
        },
        {
          name: "Heard Island and Mcdonald Islands",
          dial_code: "+0",
          code: "HM",
          flag: "fi fi-hm",
        },
        {
          name: "Holy See (Vatican City State)",
          dial_code: "+379",
          code: "VA",
          flag: "fi fi-va",
        },
        {
          name: "Honduras",
          dial_code: "+504",
          code: "HN",
          flag: "fi fi-hn",
        },
        {
          name: "Hong Kong",
          dial_code: "+852",
          code: "HK",
          flag: "fi fi-hk",
        },
        {
          name: "Hungary",
          dial_code: "+36",
          code: "HU",
          flag: "fi fi-hu",
        },
        {
          name: "Iceland",
          dial_code: "+354",
          code: "IS",
          flag: "fi fi-is",
        },
        {
          name: "India",
          dial_code: "+91",
          code: "IN",
          flag: "fi fi-in",
        },
        {
          name: "Indonesia",
          dial_code: "+62",
          code: "ID",
          flag: "fi fi-id",
        },
        {
          name: "Iran, Islamic Republic of Persian Gulf",
          dial_code: "+98",
          code: "IR",
          flag: "fi fi-ir",
        },
        {
          name: "Iraq",
          dial_code: "+964",
          code: "IQ",
          flag: "fi fi-iq",
        },
        {
          name: "Ireland",
          dial_code: "+353",
          code: "IE",
          flag: "fi fi-ie",
        },
        {
          name: "Isle of Man",
          dial_code: "+44",
          code: "IM",
          flag: "fi fi-im",
        },
        {
          name: "Israel",
          dial_code: "+972",
          code: "IL",
          flag: "fi fi-il",
        },
        {
          name: "Italy",
          dial_code: "+39",
          code: "IT",
          flag: "fi fi-it",
        },
        {
          name: "Jamaica",
          dial_code: "+1876",
          code: "JM",
          flag: "fi fi-jm",
        },
        {
          name: "Japan",
          dial_code: "+81",
          code: "JP",
          flag: "fi fi-jp",
        },
        {
          name: "Jersey",
          dial_code: "+44",
          code: "JE",
          flag: "fi fi-je",
        },
        {
          name: "Jordan",
          dial_code: "+962",
          code: "JO",
          flag: "fi fi-jo",
        },
        {
          name: "Kazakhstan",
          dial_code: "+7",
          code: "KZ",
          flag: "fi fi-kz",
        },
        {
          name: "Kenya",
          dial_code: "+254",
          code: "KE",
          flag: "fi fi-ke",
        },
        {
          name: "Kiribati",
          dial_code: "+686",
          code: "KI",
          flag: "fi fi-ki",
        },
        {
          name: "Korea, Democratic People's Republic of Korea",
          dial_code: "+850",
          code: "KP",
          flag: "fi fi-kp",
        },
        {
          name: "Korea, Republic of South Korea",
          dial_code: "+82",
          code: "KR",
          flag: "fi fi-kr",
        },
        {
          name: "Kosovo",
          dial_code: "+383",
          code: "XK",
          flag: "fi fi-xk",
        },
        {
          name: "Kuwait",
          dial_code: "+965",
          code: "KW",
          flag: "fi fi-kw",
        },
        {
          name: "Kyrgyzstan",
          dial_code: "+996",
          code: "KG",
          flag: "fi fi-kg",
        },
        {
          name: "Laos",
          dial_code: "+856",
          code: "LA",
          flag: "fi fi-la",
        },
        {
          name: "Latvia",
          dial_code: "+371",
          code: "LV",
          flag: "fi fi-lv",
        },
        {
          name: "Lebanon",
          dial_code: "+961",
          code: "LB",
          flag: "fi fi-lb",
        },
        {
          name: "Lesotho",
          dial_code: "+266",
          code: "LS",
          flag: "fi fi-ls",
        },
        {
          name: "Liberia",
          dial_code: "+231",
          code: "LR",
          flag: "fi fi-lr",
        },
        {
          name: "Libyan Arab Jamahiriya",
          dial_code: "+218",
          code: "LY",
          flag: "fi fi-ly",
        },
        {
          name: "Liechtenstein",
          dial_code: "+423",
          code: "LI",
          flag: "fi fi-li",
        },
        {
          name: "Lithuania",
          dial_code: "+370",
          code: "LT",
          flag: "fi fi-lt",
        },
        {
          name: "Luxembourg",
          dial_code: "+352",
          code: "LU",
          flag: "fi fi-lu",
        },
        {
          name: "Macao",
          dial_code: "+853",
          code: "MO",
          flag: "fi fi-mo",
        },
        {
          name: "Macedonia",
          dial_code: "+389",
          code: "MK",
          flag: "fi fi-mk",
        },
        {
          name: "Madagascar",
          dial_code: "+261",
          code: "MG",
          flag: "fi fi-mg",
        },
        {
          name: "Malawi",
          dial_code: "+265",
          code: "MW",
          flag: "fi fi-mw",
        },
        {
          name: "Malaysia",
          dial_code: "+60",
          code: "MY",
          flag: "fi fi-my",
        },
        {
          name: "Maldives",
          dial_code: "+960",
          code: "MV",
          flag: "fi fi-mv",
        },
        {
          name: "Mali",
          dial_code: "+223",
          code: "ML",
          flag: "fi fi-ml",
        },
        {
          name: "Malta",
          dial_code: "+356",
          code: "MT",
          flag: "fi fi-mt",
        },
        {
          name: "Marshall Islands",
          dial_code: "+692",
          code: "MH",
          flag: "fi fi-mh",
        },
        {
          name: "Martinique",
          dial_code: "+596",
          code: "MQ",
          flag: "fi fi-mq",
        },
        {
          name: "Mauritania",
          dial_code: "+222",
          code: "MR",
          flag: "fi fi-mr",
        },
        {
          name: "Mauritius",
          dial_code: "+230",
          code: "MU",
          flag: "fi fi-mu",
        },
        {
          name: "Mayotte",
          dial_code: "+262",
          code: "YT",
          flag: "fi fi-yt",
        },
        {
          name: "Mexico",
          dial_code: "+52",
          code: "MX",
          flag: "fi fi-mx",
        },
        {
          name: "Micronesia, Federated States of Micronesia",
          dial_code: "+691",
          code: "FM",
          flag: "fi fi-fm",
        },
        {
          name: "Moldova",
          dial_code: "+373",
          code: "MD",
          flag: "fi fi-md",
        },
        {
          name: "Monaco",
          dial_code: "+377",
          code: "MC",
          flag: "fi fi-mc",
        },
        {
          name: "Mongolia",
          dial_code: "+976",
          code: "MN",
          flag: "fi fi-mn",
        },
        {
          name: "Montenegro",
          dial_code: "+382",
          code: "ME",
          flag: "fi fi-me",
        },
        {
          name: "Montserrat",
          dial_code: "+1664",
          code: "MS",
          flag: "fi fi-ms",
        },
        {
          name: "Morocco",
          dial_code: "+212",
          code: "MA",
          flag: "fi fi-ma",
        },
        {
          name: "Mozambique",
          dial_code: "+258",
          code: "MZ",
          flag: "fi fi-mz",
        },
        {
          name: "Myanmar",
          dial_code: "+95",
          code: "MM",
          flag: "fi fi-mm",
        },
        {
          name: "Namibia",
          dial_code: "+264",
          code: "NA",
          flag: "fi fi-na",
        },
        {
          name: "Nauru",
          dial_code: "+674",
          code: "NR",
          flag: "fi fi-nr",
        },
        {
          name: "Nepal",
          dial_code: "+977",
          code: "NP",
          flag: "fi fi-np",
        },
        {
          name: "Netherlands",
          dial_code: "+31",
          code: "NL",
          flag: "fi fi-nl",
        },
        {
          name: "Netherlands Antilles",
          dial_code: "+599",
          code: "AN",
          flag: "fi fi-nl",
        },
        {
          name: "New Caledonia",
          dial_code: "+687",
          code: "NC",
          flag: "fi fi-nc",
        },
        {
          name: "New Zealand",
          dial_code: "+64",
          code: "NZ",
          flag: "fi fi-nz",
        },
        {
          name: "Nicaragua",
          dial_code: "+505",
          code: "NI",
          flag: "fi fi-ni",
        },
        {
          name: "Niger",
          dial_code: "+227",
          code: "NE",
          flag: "fi fi-ne",
        },
        {
          name: "Nigeria",
          dial_code: "+234",
          code: "NG",
          flag: "fi fi-ng",
        },
        {
          name: "Niue",
          dial_code: "+683",
          code: "NU",
          flag: "fi fi-nu",
        },
        {
          name: "Norfolk Island",
          dial_code: "+672",
          code: "NF",
          flag: "fi fi-nf",
        },
        {
          name: "Northern Mariana Islands",
          dial_code: "+1670",
          code: "MP",
          flag: "fi fi-mp",
        },
        {
          name: "Norway",
          dial_code: "+47",
          code: "NO",
          flag: "fi fi-no",
        },
        {
          name: "Oman",
          dial_code: "+968",
          code: "OM",
          flag: "fi fi-om",
        },
        {
          name: "Pakistan",
          dial_code: "+92",
          code: "PK",
          flag: "fi fi-pk",
        },
        {
          name: "Palau",
          dial_code: "+680",
          code: "PW",
          flag: "fi fi-pw",
        },
        {
          name: "Palestinian Territory, Occupied",
          dial_code: "+970",
          code: "PS",
          flag: "fi fi-ps",
        },
        {
          name: "Panama",
          dial_code: "+507",
          code: "PA",
          flag: "fi fi-pa",
        },
        {
          name: "Papua New Guinea",
          dial_code: "+675",
          code: "PG",
          flag: "fi fi-pg",
        },
        {
          name: "Paraguay",
          dial_code: "+595",
          code: "PY",
          flag: "fi fi-py",
        },
        {
          name: "Peru",
          dial_code: "+51",
          code: "PE",
          flag: "fi fi-pe",
        },
        {
          name: "Philippines",
          dial_code: "+63",
          code: "PH",
          flag: "fi fi-ph",
        },
        {
          name: "Pitcairn",
          dial_code: "+64",
          code: "PN",
          flag: "fi fi-pn",
        },
        {
          name: "Poland",
          dial_code: "+48",
          code: "PL",
          flag: "fi fi-pl",
        },
        {
          name: "Portugal",
          dial_code: "+351",
          code: "PT",
          flag: "fi fi-pt",
        },
        {
          name: "Puerto Rico",
          dial_code: "+1939",
          code: "PR",
          flag: "fi fi-pr",
        },
        {
          name: "Qatar",
          dial_code: "+974",
          code: "QA",
          flag: "fi fi-qa",
        },
        {
          name: "Romania",
          dial_code: "+40",
          code: "RO",
          flag: "fi fi-ro",
        },
        {
          name: "Russia",
          dial_code: "+7",
          code: "RU",
          flag: "fi fi-ru",
        },
        {
          name: "Rwanda",
          dial_code: "+250",
          code: "RW",
          flag: "fi fi-rw",
        },
        {
          name: "Reunion",
          dial_code: "+262",
          code: "RE",
          flag: "fi fi-fr",
        },
        {
          name: "Saint Barthelemy",
          dial_code: "+590",
          code: "BL",
          flag: "fi fi-bl",
        },
        {
          name: "Saint Helena, Ascension and Tristan Da Cunha",
          dial_code: "+290",
          code: "SH",
          flag: "fi fi-sh",
        },
        {
          name: "Saint Kitts and Nevis",
          dial_code: "+1869",
          code: "KN",
          flag: "fi fi-kn",
        },
        {
          name: "Saint Lucia",
          dial_code: "+1758",
          code: "LC",
          flag: "fi fi-lc",
        },
        {
          name: "Saint Martin",
          dial_code: "+590",
          code: "MF",
          flag: "fi fi-mf",
        },
        {
          name: "Saint Pierre and Miquelon",
          dial_code: "+508",
          code: "PM",
          flag: "fi fi-pm",
        },
        {
          name: "Saint Vincent and the Grenadines",
          dial_code: "+1784",
          code: "VC",
          flag: "fi fi-vc",
        },
        {
          name: "Samoa",
          dial_code: "+685",
          code: "WS",
          flag: "fi fi-ws",
        },
        {
          name: "San Marino",
          dial_code: "+378",
          code: "SM",
          flag: "fi fi-sm",
        },
        {
          name: "Sao Tome and Principe",
          dial_code: "+239",
          code: "ST",
          flag: "fi fi-st",
        },
        {
          name: "Saudi Arabia",
          dial_code: "+966",
          code: "SA",
          flag: "fi fi-sa",
        },
        {
          name: "Senegal",
          dial_code: "+221",
          code: "SN",
          flag: "fi fi-sn",
        },
        {
          name: "Serbia",
          dial_code: "+381",
          code: "RS",
          flag: "fi fi-rs",
        },
        {
          name: "Seychelles",
          dial_code: "+248",
          code: "SC",
          flag: "fi fi-sc",
        },
        {
          name: "Sierra Leone",
          dial_code: "+232",
          code: "SL",
          flag: "fi fi-sl",
        },
        {
          name: "Singapore",
          dial_code: "+65",
          code: "SG",
          flag: "fi fi-sg",
        },
        {
          name: "Slovakia",
          dial_code: "+421",
          code: "SK",
          flag: "fi fi-sk",
        },
        {
          name: "Slovenia",
          dial_code: "+386",
          code: "SI",
          flag: "fi fi-si",
        },
        {
          name: "Solomon Islands",
          dial_code: "+677",
          code: "SB",
          flag: "fi fi-sb",
        },
        {
          name: "Somalia",
          dial_code: "+252",
          code: "SO",
          flag: "fi fi-so",
        },
        {
          name: "South Africa",
          dial_code: "+27",
          code: "ZA",
          flag: "fi fi-za",
        },
        {
          name: "South Sudan",
          dial_code: "+211",
          code: "SS",
          flag: "fi fi-ss",
        },
        {
          name: "South Georgia and the South Sandwich Islands",
          dial_code: "+500",
          code: "GS",
          flag: "fi fi-gs",
        },
        {
          name: "Spain",
          dial_code: "+34",
          code: "ES",
          flag: "fi fi-es",
        },
        {
          name: "Sri Lanka",
          dial_code: "+94",
          code: "LK",
          flag: "fi fi-lk",
        },
        {
          name: "Sudan",
          dial_code: "+249",
          code: "SD",
          flag: "fi fi-sd",
        },
        {
          name: "Suriname",
          dial_code: "+597",
          code: "SR",
          flag: "fi fi-sr",
        },
        {
          name: "Svalbard and Jan Mayen",
          dial_code: "+47",
          code: "SJ",
          flag: "fi fi-dk",
        },
        {
          name: "Swaziland",
          dial_code: "+268",
          code: "SZ",
          flag: "fi fi-sz",
        },
        {
          name: "Sweden",
          dial_code: "+46",
          code: "SE",
          flag: "fi fi-se",
        },
        {
          name: "Switzerland",
          dial_code: "+41",
          code: "CH",
          flag: "fi fi-ch",
        },
        {
          name: "Syrian Arab Republic",
          dial_code: "+963",
          code: "SY",
          flag: "fi fi-sy",
        },
        {
          name: "Taiwan",
          dial_code: "+886",
          code: "TW",
          flag: "fi fi-tw",
        },
        {
          name: "Tajikistan",
          dial_code: "+992",
          code: "TJ",
          flag: "fi fi-tj",
        },
        {
          name: "Tanzania, United Republic of Tanzania",
          dial_code: "+255",
          code: "TZ",
          flag: "fi fi-tz",
        },
        {
          name: "Thailand",
          dial_code: "+66",
          code: "TH",
          flag: "fi fi-th",
        },
        {
          name: "Timor-Leste",
          dial_code: "+670",
          code: "TL",
          flag: "fi fi-tl",
        },
        {
          name: "Togo",
          dial_code: "+228",
          code: "TG",
          flag: "fi fi-tg",
        },
        {
          name: "Tokelau",
          dial_code: "+690",
          code: "TK",
          flag: "fi fi-tk",
        },
        {
          name: "Tonga",
          dial_code: "+676",
          code: "TO",
          flag: "fi fi-to",
        },
        {
          name: "Trinidad and Tobago",
          dial_code: "+1868",
          code: "TT",
          flag: "fi fi-tt",
        },
        {
          name: "Tunisia",
          dial_code: "+216",
          code: "TN",
          flag: "fi fi-tn",
        },
        {
          name: "Turkey",
          dial_code: "+90",
          code: "TR",
          flag: "fi fi-tr",
        },
        {
          name: "Turkmenistan",
          dial_code: "+993",
          code: "TM",
          flag: "fi fi-tm",
        },
        {
          name: "Turks and Caicos Islands",
          dial_code: "+1649",
          code: "TC",
          flag: "fi fi-tc",
        },
        {
          name: "Tuvalu",
          dial_code: "+688",
          code: "TV",
          flag: "fi fi-tv",
        },
        {
          name: "Uganda",
          dial_code: "+256",
          code: "UG",
          flag: "fi fi-ug",
        },
        {
          name: "Ukraine",
          dial_code: "+380",
          code: "UA",
          flag: "fi fi-ua",
        },
        {
          name: "United Arab Emirates",
          dial_code: "+971",
          code: "AE",
          flag: "fi fi-ae",
        },
        {
          name: "United Kingdom",
          dial_code: "+44",
          code: "GB",
          flag: "fi fi-gb",
        },
        {
          name: "United States",
          dial_code: "+1",
          code: "US",
          flag: "fi fi-us",
        },
        {
          name: "Uruguay",
          dial_code: "+598",
          code: "UY",
          flag: "fi fi-uy",
        },
        {
          name: "Uzbekistan",
          dial_code: "+998",
          code: "UZ",
          flag: "fi fi-uz",
        },
        {
          name: "Vanuatu",
          dial_code: "+678",
          code: "VU",
          flag: "fi fi-vu",
        },
        {
          name: "Venezuela, Bolivarian Republic of Venezuela",
          dial_code: "+58",
          code: "VE",
          flag: "fi fi-ve",
        },
        {
          name: "Vietnam",
          dial_code: "+84",
          code: "VN",
          flag: "fi fi-vn",
        },
        {
          name: "Virgin Islands, British",
          dial_code: "+1284",
          code: "VG",
          flag: "fi fi-vg",
        },
        {
          name: "Virgin Islands, U.S.",
          dial_code: "+1340",
          code: "VI",
          flag: "fi fi-vi",
        },
        {
          name: "Wallis and Futuna",
          dial_code: "+681",
          code: "WF",
          flag: "fi fi-wf",
        },
        {
          name: "Yemen",
          dial_code: "+967",
          code: "YE",
          flag: "fi fi-ye",
        },
        {
          name: "Zambia",
          dial_code: "+260",
          code: "ZM",
          flag: "fi fi-zm",
        },
        {
          name: "Zimbabwe",
          dial_code: "+263",
          code: "ZW",
          flag: "fi fi-zw",
        },
      ];

 const dropdown = document.getElementById("countryList");
      const defaultFlag = document.getElementById("default-flag");
      const toggleBtn = document.getElementById("selectedCountry");
      const selectedCode = document.getElementById("selectedCode");
      // const input = document.getElementById("phone-ten");
      // const warning = document.getElementById("warning");
      // let warningTimeout;





   toggleBtn.addEventListener("click", (e) => {
        e.stopPropagation(); // Prevent body click
        dropdown.classList.toggle("hidden");
      });

  countries.forEach((country) => {
        const li = document.createElement("li");
        li.innerHTML = `
        <i class="${country.flag}"></i>
        ${country.dial_code} - ${country.name}
      `;
        li.addEventListener("click", () => {
          toggleBtn.innerHTML = `
          <i class='${country.flag}'></i>
          <span id="selectedCode">${country.dial_code}</span>
          <span class="arrow"></span>
        `;
          dropdown.classList.add("hidden");
        });
        dropdown.appendChild(li);
      });


  document.addEventListener("click", () => {
        dropdown.classList.add("hidden");
      });



</script>    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM"
      crossorigin="anonymous"></script> 
<script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script> 
<script>
      /*  // script.js
      document.addEventListener("DOMContentLoaded", () => {
        const dropdown = document.querySelector(".cust-dropdown");
        const dropdownTitle = document.querySelector(".dropdown-title");
        const megaDropdown = document.querySelector(".mega-dropdown");

        let timeout; // Timeout variable for delay handling

        // Show dropdown with delay
        const showDropdown = () => {
          clearTimeout(timeout); // Clear any previous hiding timeout
          megaDropdown.style.display = "flex";
          dropdownTitle.classList.add("active");
        };

        // Hide dropdown with delay
        const hideDropdown = () => {
          timeout = setTimeout(() => {
            megaDropdown.style.display = "none";
            dropdownTitle.classList.remove("active");
          }, 500); // Delay hiding by 200ms
        };

        // Add event listeners
        dropdown.addEventListener("mouseenter", showDropdown);
        dropdown.addEventListener("mouseleave", hideDropdown);
        megaDropdown.addEventListener("mouseenter", showDropdown);
        megaDropdown.addEventListener("mouseleave", hideDropdown);
      });

      */

      // ------------------------------------ Odometer ------------------------------------

      // Odometer Elements
      const odometerElement = document.getElementById("odometer");
      const odometerElement2 = document.getElementById("odometer2");
      const odometerElement3 = document.getElementById("odometer3");
      const odometerElement4 = document.getElementById("odometer4");

      // Intersection Observer API
      const observer = new IntersectionObserver(
        (entries) => {
          entries.forEach((entry) => {
            if (entry.isIntersecting) {
              // Start Odometer Animations when the section is visible
              odometerElement.innerHTML = 17; // Replace with your target number
              odometerElement2.innerHTML = 500;
              odometerElement3.innerHTML = 20;
              odometerElement4.innerHTML = 700;

              // Unobserve the elements once animation is triggered to prevent repetition
              observer.unobserve(odometerElement);
              observer.unobserve(odometerElement2);
              observer.unobserve(odometerElement3);
              observer.unobserve(odometerElement4);
            }
          });
        },
        { threshold: 0.5 } // Trigger when 50% of the element is visible
      );

      // Observe Odometer Elements
      observer.observe(odometerElement);
      observer.observe(odometerElement2);
      observer.observe(odometerElement3);
      observer.observe(odometerElement4);

      // ------------------------------------ Odometer ------------------------------------

      // -------------------------- swiper -------------------------------------------------

      const swiper = new Swiper(".swiper", {
        loop: true,
        autoplay: {
          delay: 4000,
          disableOnInteraction: false,
        },
        pagination: {
          el: ".swiper-pagination",
          clickable: true,
        },
      });

      var swiper2 = new Swiper(".logo-slider", {
        slidesPerView: 5,
        spaceBetween: 30,
        loop: true,
        autoplay: {
          delay: 2500,
          disableOnInteraction: false,
        },
        breakpoints: {
          640: {
            slidesPerView: 2,
            spaceBetween: 20,
          },
          768: {
            slidesPerView: 3,
            spaceBetween: 30,
          },
          1024: {
            slidesPerView: 5,
            spaceBetween: 30,
          },
        },
      });
    </script> 
<script src="https://cdnjs.cloudflare.com/ajax/libs/odometer.js/0.4.8/odometer.min.js"></script>
</body>
</html>
<script type="text/javascript">
function onload_script() {
    const queryString = window.location.search;
    const urlParams = new URLSearchParams(queryString);
    const msg = urlParams.get('msg');
    if(msg !== undefined && msg !== null && msg.length > 0) {
        alert(msg);
    }
} // end function onload_script()
</script>
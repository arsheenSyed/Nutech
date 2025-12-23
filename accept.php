<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title> Nutech Contracts | MEP Services | Electrical Services | Interior Fitouts | Clean Room </title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous"/>

    <!-- fontawesome icons -->

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet"/>

    <!-- index.css -->

    <link rel="stylesheet" href="./css/index.css" />
    <link rel="stylesheet" href="./css/projects.css" />
    <link rel="stylesheet" href="./css/contact.css" />
    <link rel="stylesheet" href="./css/accept.css" />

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
    <link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css"/><link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
    <!-- Recaptcha JS -->
    <script src="https://www.google.com/recaptcha/api.js?onload=onloadCallback" async defer></script>
  </head>
  <?php 
  include "src/helper.php"; 
  $country_list = getCountryData();
  ?>
  <body>
    <!--Header navbar Start--><!-- Top Bar -->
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

    <!--Header navbar End-->
    <!-- Breadcrumb Section Start -->
    <div class="container-hero-body">
      <div class="container-hero contact-container-hero">
        <!-- Background GIF -->
        <div class="background">
          <img
            src="./gallery/about-section.jpg"
            alt="About Nutech Contracts "/>
        </div>
        <!-- Black Overlay -->
        <div class="overlay"></div>
        <div class="content">
          <h1 class="underline-text">Register Here!</h1>
        </div>
      </div>
    </div>
    <!-- Breadcrumb Section End -->

    <section>
      <div class="container container-fields">
        <!-- <h2>Registration Form</h2> -->
        <form method="post" action="<?php echo base_url(); ?>vendor_registration_submit.php">

        <div class="form-group">
          <label>Name Of The Company *</label>
          <input required type="text" name="name_of_company" id="name_of_company" maxlength="128" placeholder="Name Of The Company" />
        </div>

        <div class="form-group">
          <label>Current Business Experience *</label>
          <input required type="text" name="current_business_experience" id="current_business_experience" maxlength="128" placeholder="Current Business Experience" />
        </div>

        <div class="form-group">
          <label>Type of Organization *</label>
          <select required name="type_of_organization" id="type_of_organization">
            <option value="">Select</option>
            <option value="Manufacturers">Manufacturers</option>
            <option value="Dealers">Dealers</option>
            <option value="Wholesalers">Wholesalers</option>
            <option value="Service Providers">Service Providers</option>
            <option value="Maintenance Providers">Maintenance Providers</option>
            <option value="Other">Other</option>
          </select>
        </div>

        <div class="form-group">
          <label>Type of Supply/Product *</label>
          <textarea required name="type_of_supply_product" id="type_of_supply_product" maxlength="2048" placeholder="Type of Supply/Product"></textarea>
        </div>

        <div class="form-group">
          <label>Association Status *</label>
          <select required name="association_status" id="association_status">
            <option value="">Select</option>
            <option value="New Vendor">New Vendor</option>
            <option value="Existing Vendor">Existing Vendor</option>
          </select>
        </div>

        <div class="form-section">
          <!-- <h2>Address Details</h2> -->

          <div class="form-group">
            <label>Name of Contact Person *</label>
            <input required type="text" name="name_of_contact_person" id="name_of_contact_person" maxlength="64" placeholder="Contact Person Name" />
          </div>

          <div class="form-group">
            <label>City / District *</label>
            <input required type="text" name="city_district" id="city_district" maxlength="128" placeholder="City / District Name" />
          </div>

          <div class="form-group">
            <label>Postal Code *</label>
            <input required type="text" name="postal_code" id="postal_code" minlength="6" maxlength="6" placeholder="Postal Code" />
          </div>

          <div class="form-group">
            <label>Country *</label>
            <select required name="country_name" id="country_name">
              <option value="">Select Country</option>
              <?php
              foreach($country_list as $country_name) {
                echo '<option value="'.$country_name.'">'.$country_name.'</option>';
              }
              ?>
            </select>
          </div>

          <div class="form-group">
            <label>State *</label>
            <input required type="text" name="state_name" id="state_name" maxlength="128" placeholder="State Name" />
          </div>

          <div class="form-group">
            <label>Landmark</label>
            <input type="text" name="landmark" id="landmark" maxlength="128" placeholder="Landmark" />
          </div>
        </div>

        <div class="form-section">
          <!-- <h2>Contact Details</h2> -->

          <div class="form-group">
            <label>Mobile Number 1 *</label>
            <div class="phone-group">
              <input required style="width: 100px; margin-right: 10px;" type="text" name="dial_code_1" id="dial_code_1" maxlength="5" placeholder="Dial Code">
              <input required type="text" name="mobile_1" id="mobile_1" placeholder="Mobile" minlength="8" maxlength="12" />
            </div>
          </div>

          <div class="form-group">
            <label>Mobile Number 2</label>
            <div class="phone-group">
              <input style="width: 100px; margin-right: 10px;" type="text" name="dial_code_2" id="dial_code_2" maxlength="5" placeholder="Dial Code">
              <input type="text" name="mobile_2" id="mobile_2" placeholder="Mobile" minlength="8" maxlength="12" />
            </div>
          </div>

          <div class="form-group">
            <label>Vendor Email *</label>
            <input required type="text" name="vendor_email" id="vendor_email" maxlength="64" placeholder="Vendor Email" />
          </div>
        </div>
        <br>
        <div style="float: left; margin-right: 10px;" class="g-recaptcha" data-callback="recaptchaCallback" data-sitekey="<?php echo RECAPTCHA_SITE_KEY; ?>"></div>
        <div style="float: left;">
          <button type="submit" class="submit-btn">
            Submit <span>→</span>
          </button>
        </div>

      </form>
      </div>
    </section>
    <!-- footer -->
    <footer class="footer">
      <div class="container">
        <div class="row">
          <div class="col col-md-3 col-sm-3 col-xs-3 col-sm-3 company-description"
          >
            <h4>Nutech</h4>
            <p>
              Nutech delivers innovative, sustainable solutions in Interior
              Fit-outs, Renewable Energy, Data Centers, Clean Rooms, and
              Transmission & Distribution.
            </p>
          </div>
          <div class="col col-md-3 col-sm-3 col-xs-3 col-sm-3 contact">
            <h4>Contact</h4>
            <p><i class="fas fa-phone"></i> <span>+91-98100 45028</span></p>
            <p>
              <i class="fas fa-envelope"></i>
              <span>info@nutechcontracts.com </span>
            </p>
            <p>
              <i class="fas fa-map-marker-alt"></i>
              <span>Plot-56, Pocket-1, Jasola Vihar, New Delhi - 110025</span>
            </p>
          </div>
          <div class="col col-md-3 col-sm-3 col-xs-3 col-sm-3 quick-links">
            <h4>Quick Links</h4>
            <ul>
              <li><a href="csr-initiatives.html">CSR Initiatives</a></li><!--  <li><a href="press-release.html">Press Release</a></li>-->
              <li><a href="careers.php">Career</a></li>
              <li><a href="clients.html">Our Clients</a></li>
              <li><a href="contact.php">Contact Us</a></li>
            </ul>
          </div>
          <div class="col col-md-3 col-sm-3 col-xs-3 col-sm-3 follow">
            <h4>Follow Us</h4>
            <ul class="social-icons">
              <li>
                <a href="#"><i class="fab fa-linkedin"></i></a>
              </li>
              <li>
                <a href="#"><i class="fab fa-twitter"></i></a>
              </li>
              <li>
                <a href="#"><i class="fab fa-facebook"></i></a>
              </li>
              <li>
                <a href="#"><i class="fab fa-instagram"></i></a>
              </li>
            </ul>
          </div>
        </div>
      </div>
    </footer>
    <div class="footer-bottom">
      <p>&copy; 2025 Nutech Contracts Pvt. Ltd. All rights reserved.</p>
    </div>

    <!-- footer -->

    <script>
      const countries = [
        { name: "India", code: "+91" },
        { name: "United States", code: "+1" },
        { name: "United Kingdom", code: "+44" },
        { name: "Canada", code: "+1" },
        { name: "Australia", code: "+61" },
        { name: "Germany", code: "+49" },
        { name: "France", code: "+33" },
        { name: "China", code: "+86" },
        { name: "Japan", code: "+81" },
      ];

      const countrySelect = document.getElementById("countrySelect");
      const phoneCode1 = document.getElementById("phoneCode1");
      const phoneCode2 = document.getElementById("phoneCode2");

      countries.forEach((country) => {
        let option = new Option(country.name, country.name);
        countrySelect.add(option);

        let phoneOption = new Option(
          `${country.name} (${country.code})`,
          country.code
        );
        phoneCode1.add(phoneOption);
        phoneCode2.add(phoneOption.cloneNode(true));
      });

      countrySelect.addEventListener("change", function () {
        let selectedCountry = countries.find((c) => c.name === this.value);
        if (selectedCountry) {
          phoneCode1.value = selectedCountry.code;
          phoneCode2.value = selectedCountry.code;
        }
      });
    </script>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <script>
      var map = L.map("map").setView([20.5937, 78.9629], 5); // Center of India

      L.tileLayer(
        "https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png",
        {
          attribution: "&copy; <a href='https://carto.com/'>CartoDB</a>",
        }
      ).addTo(map);

      // Custom red icon
      var redIcon = L.icon({
        iconUrl:
          "https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-red.png",
        iconSize: [25, 41],
        iconAnchor: [12, 41],
        popupAnchor: [1, -34],
        shadowUrl:
          "https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.3.1/images/marker-shadow.png",
        shadowSize: [41, 41],
      });

      // Locations
      var locations = [
        { name: "Delhi", coords: [28.7041, 77.1025] },
        { name: "Bangalore", coords: [12.9716, 77.5946] },
        { name: "Hyderabad", coords: [17.385, 78.4867] },
        { name: "Mumbai", coords: [19.076, 72.8777] },
      ];

      // Add markers
      locations.forEach(function (location) {
        L.marker(location.coords, { icon: redIcon })
          .addTo(map)
          .bindPopup("<b>" + location.name + "</b>")
          .openPopup();
      });
    </script>    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM"
      crossorigin="anonymous"></script>
    <script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>
    <script>
      /*    // script.js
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

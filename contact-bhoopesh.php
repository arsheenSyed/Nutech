<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>
      Nutech Contracts | MEP Services | Electrical Services | Interior Fitouts |
      Clean Room
    </title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous"/>

    <!-- fontawesome icons -->

    <!-- <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"
      integrity="sha512-zTyRWYUGB9Rq45DTfrWWeF1Uwukccae+G1ou5mo/jF88OftomBzRMPzzIPKoEnYjOrqMSQoKRAEJlAyb1JNuGg=="
      crossorigin="anonymous"
      referrerpolicy="no-referrer"
    /> -->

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
  </head>
  <?php include "src/helper.php"; ?>
  <body onload="onload_script();">
    <!--Header navbar Start-->
    <nav class="navbar navbar-expand-lg navbar-light cust-navbar">
      <div class="container"> <a class="navbar-brand" href="index.html"><img class="logo-img" src="./gallery/logos/nav-logo.png"/></a>    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" 
aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation" > <span class="navbar-toggler-icon"></span> </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
          <ul class="navbar-nav me-auto mb-2 mb-lg-0">
            <li class="nav-item active1">
              <a class="nav-link active" href="./index.html">Home</a>
            </li>
             <li class="nav-item"><a class="nav-link" href="./about.html">About </a></li> 

            <li class="nav-item active1">
              <a class="nav-link active" href="./solutions.html">Solutions</a>
            </li> <li class="nav-item cust-dropdown"> <a class="nav-link" href="#">Sectors<i class="fas fa-chevron-down"></i></a><!-- mega dropdown section -->
              <div class="mega-dropdown">
                <div class="container">
                  <div class="row">
                    <div class="mega-col col-md-4 col-sm-4 col-xs-4 col-xl-4 col-lg-4">
                      <div class="dropdown-section"> <a href="./infrastructure.html"> <img src="./gallery/dropdown/infrastructure.webp"                         alt="Infrastructure "/> <h4>Infrastructure</h4> </a> </div>
                    </div>
                    <div class="mega-col col-md-4 col-sm-4 col-xs-4 col-xl-4 col-lg-4">
                      <div class="dropdown-section">
                        <a href="./interior-fit-outs.html">
                          <img
                            src="./gallery/dropdown/interior.webp"
                            alt="Interior fit outs"
                          />
                          <h4>Interior Fit Outs</h4>
                        </a>
                      </div>
                    </div>
                    <div class="mega-col col-md-4 col-sm-4 col-xs-4 col-xl-4 col-lg-4">
                      <div class="dropdown-section">
                        <a href="./data-center.html">
                          <img
                            src="./gallery/dropdown/datacenter.webp"
                            alt="Data Center"
                          />
                          <h4>Data Center</h4>
                        </a>
                      </div>
                    </div>
                    <div class="mega-col col-md-4 col-sm-4 col-xs-4 col-xl-4 col-lg-4">
                      <div class="dropdown-section">
                        <a href="./renewable-energy.html"
                          ><img
                            src="./gallery/dropdown/solar.webp"
                            alt="Renewable Energy"
                          />
                          <h4>Renewable Energy</h4>
                        </a>
                      </div>
                    </div>

                    <div class="mega-col col-md-4 col-sm-4 col-xs-4 col-xl-4 col-lg-4">
                      <div class="dropdown-section">
                        <a href="./transmission-distribution.html">
                          <img
                            src="./gallery/dropdown/transmission.webp"
                            alt="Transmission & Distribution"
                          />
                          <h4>Transmission & Distribution</h4>
                        </a>
                      </div>
                    </div>

                    <div class="mega-col col-md-4 col-sm-4 col-xs-4 col-xl-4 col-lg-4">
                      <div class="dropdown-section">
                        <a href="./cleaning-room.html">
                          <img
                            src="./gallery/dropdown/cleaningroom.webp"
                            alt="Cleaning Room"
                          />
                          <h4>Clean Room</h4>
                        </a>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </li>
              <li class="nav-item"> <a class="nav-link" href="./projects.html">Projects </a> </li>        <li class="nav-item"> <a class="nav-link" href="./csr-initiatives.html">CSR Initiatives</a> </li>
            <!--<!--<li class="nav-item">
              <a class="nav-link" href="./press-release.html">Press Release </a>
            </li>-->--><!--   <li class="nav-item"> <a class="nav-link" href="./careers.php">Career </a> </li>-->
            <li class="nav-item dropdown-top-heading">
              <a class="nav-link" href="./contact.php">
                Contact <i class="fas fa-chevron-down"></i
              ></a>

              <div class="dropdown-1">
                <div class="container">
                  <ul>
                    <li><a href="contact.php">Contact</a></li>
                    <li>
                      <a href="vendor-registration.php">Vendor Registration</a>
                    </li>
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
        <div class="background">
          <img src="./gallery/hero-contact.jpg" alt="Contact" />
        </div>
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
          <input type="text" name="mobile" id="mobile" placeholder="Mobile" required maxlength="10" minlength="10" />
          <input required type="text" name="subject" id="subject" placeholder="Subject" maxlength="255" />
        </div>

        <!-- Row 3: Message -->
        <textarea style="margin-bottom: 10px;" maxlength="2048" class="message" name="message" id="message" placeholder="Your Message..." required></textarea>

        <div style="float: left; margin-right: 10px;" class="g-recaptcha" data-callback="recaptchaCallback" data-sitekey="<?php echo RECAPTCHA_SITE_KEY; ?>"></div>
        <div style="float: left;">
          <button type="submit" class="submit-btn" onclick="animateButton()">
            Submit <span>→</span>
          </button>
        </div>
        
      </form>
    </div>
    <!-- contact -->

    <!-- aadresses -->

    <div class="add-grid-container">
      <div class="title-container">
        <div class="small-text">Where We Operate</div>
        <div class="main-title">
          Connecting you globally, one office at a time.
        </div>
      </div>
      <div class="grid-container-add">
        <div class="grid-item-add">
          <i class="fas fa-map-marker-alt icon"></i>
          <div class="title-add">New Delhi</div>
          <div class="info">
            <i class="fas fa-map-pin"></i> Plot-56, Pocket-1, Jasola Vihar, New
            Delhi - 110025
          </div>
          <div class="info"><i class="fas fa-phone"></i> +91-98100 45028</div>
          <div class="info">
            <i class="fas fa-envelope"></i> info@nutechcontracts.com
          </div>
        </div>
        <div class="grid-item-add">
          <i class="fas fa-map-marker-alt icon"></i>
          <div class="title-add">Pune, Bombay</div>
          <div class="info">
            <i class="fas fa-map-pin"></i>Shop No 87, S No 9/2, J J Chambers,
            Yerwada, Pune, Maharashtra, 411006
          </div>
          <div class="info"><i class="fas fa-phone"></i> +91-98100 45028</div>
          <div class="info">
            <i class="fas fa-envelope"></i> info@nutechcontracts.com
          </div>
        </div>
        <div class="grid-item-add">
          <i class="fas fa-map-marker-alt icon"></i>
          <div class="title-add">Hyderabad</div>
          <div class="info">
            <i class="fas fa-map-pin"></i> First Floor, 1-87/12, Rai Durg
            Shaikpet, Hyderabad, Hyderabad, Telangana, 500008
          </div>
          <div class="info"><i class="fas fa-phone"></i> +33 123 456 789</div>
          <div class="info">
            <i class="fas fa-envelope"></i> info@nutechcontracts.com
          </div>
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
        <div class="grid-item-add">
          <i class="fas fa-map-marker-alt icon"></i>
          <div class="title-add">Banglore</div>
          <div class="info">
            <i class="fas fa-map-pin"></i> Unit No 204, 2nd Floor, Sofia Choice,
            St Mark Road, Bangalore-560001.
          </div>
          <div class="info"><i class="fas fa-phone"></i> +81 345 678 901</div>
          <div class="info">
            <i class="fas fa-envelope"></i> info@nutechcontracts.com
          </div>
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
    <!-- footer -->
    <footer class="footer">
      <div class="container">
        <div class="row">
          <div
            class="col col-md-3 col-sm-3 col-xs-3 col-sm-3 company-description"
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

    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
      integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM"
      crossorigin="anonymous"
    ></script>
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
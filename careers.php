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
    <!-- css -->
    <link rel="stylesheet" href="./css/careers.css" />

    <!-- Recaptcha JS -->
    <script src="https://www.google.com/recaptcha/api.js?onload=onloadCallback" async defer></script>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>

  </head>
  <?php include "src/helper.php"; ?>
  <body>

    <!-- start modal "Apply Job" -->
    <div id="modal_apply_job" class="modal" role="dialog">
      <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content modal-xl">
          <div class="modal-header">
            <h5 class="modal-title">Apply For Job</h5>
          </div>
          <form id="frm_apply_job" method="post" action="<?php echo base_url(); ?>career_submit.php" enctype="multipart/form-data">
            <div class="modal-body">
              <div class="row">
                <div class="col-md-6">
                  <label>Job Title *</label>
                  <input readonly required class="form-control" style="margin-bottom: 10px;" type="text" name="job_title" id="job_title" placeholder="Job Title" value="" />

                  <label>Job Location *</label>
                  <input readonly required class="form-control" style="margin-bottom: 10px;" type="text" name="location" id="location" placeholder="Job Location" value="" />
                </div>
                <div class="col-md-6">

                  <label>Name *</label>
                  <input required class="form-control" style="margin-bottom: 10px;" type="text" name="name" id="name" placeholder="Name" maxlength="64" />
                  
                  <label>Email *</label>
                  <input required class="form-control" style="margin-bottom: 10px;" type="email" name="email" id="email" placeholder="Email" maxlength="64" />
                  
                  <label>Mobile *</label>
                  <input required class="form-control" style="margin-bottom: 10px;" type="text" name="mobile" id="mobile" placeholder="Mobile" maxlength="10" minlength="10" />
                </div>
              </div>
            </div>
            <div class="modal-footer">
              <button id="btn_apply_job" type="submit" class="btn btn-primary">Apply Job</button>
              &nbsp;&nbsp;&nbsp;&nbsp;
              <button id="btn_dismiss_apply_job" type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <!-- end modal "Apply Job" -->

    <!--Header navbar Start-->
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
        </div> </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item active1"> <a class="nav-link active" href="./index.html">Home</a> </li>
         <li class="nav-item"><a class="nav-link" href="./about.html">About </a></li> 
        <li class="nav-item active1"> <a class="nav-link active" href="./solutions.html">Solutions</a> </li>
        <li class="nav-item cust-dropdown" id="drop-1"> <a class="nav-link" href="#"
                >Sectors<i class="fas fa-chevron-down"></i
              ></a><!-- mega dropdown section -->
          <div class="mega-dropdown">
            <div class="container">
              <div class="row">
                <div class="mega-col col-md-4 col-sm-4 col-xs-4 col-xl-4 col-lg-4">
                  <div class="dropdown-section"> <a href="./infrastructure.html"> <img src="./gallery/homeVideos/infrastructure.png"                         alt="Infrastructure "/> <h4>Infrastructure</h4> </a> </div>
                </div>
                <div class="mega-col col-md-4 col-sm-4 col-xs-4 col-xl-4 col-lg-4">
                  <div class="dropdown-section"> <a href="./interior-fit-outs.html"> <img
                          src="./gallery/homeVideos/interior-fitouts.png"
                          alt="Interior fit outs"
                        />
                    <h4>Interior Fit Outs</h4>
                    </a> </div>
                </div>
                <div class="mega-col col-md-4 col-sm-4 col-xs-4 col-xl-4 col-lg-4">
                  <div class="dropdown-section"> <a href="./data-center.html"> <img
                          src="./gallery/homeVideos/data-center.png"
                          alt="Data Center"
                        />
                    <h4>Data Center</h4>
                    </a> </div>
                </div>
                <div class="mega-col col-md-4 col-sm-4 col-xs-4 col-xl-4 col-lg-4">
                  <div class="dropdown-section"> <a href="./renewable-energy.html"
                        ><img
                          src="./gallery/homeVideos/renewable-energy.png"
                          alt="Renewable Energy"
                        />
                    <h4>Renewable Energy</h4>
                    </a> </div>
                </div>
                <div class="mega-col col-md-4 col-sm-4 col-xs-4 col-xl-4 col-lg-4">
                  <div class="dropdown-section"> <a href="./transmission-distribution.html"> <img
                          src="./gallery/homeVideos/tranmission-distribution.png"
                          alt="Transmission & Distribution"
                        />
                    <h4>Transmission & Distribution</h4>
                    </a> </div>
                </div>
                <div class="mega-col col-md-4 col-sm-4 col-xs-4 col-xl-4 col-lg-4">
                  <div class="dropdown-section"> <a href="./cleaning-room.html"> <img
                          src="./gallery/homeVideos/clean-room.png"
                          alt="Cleaning Room"
                        />
                    <h4>Clean Room</h4>
                    </a> </div>
                </div>
              </div>
            </div>
          </div>
        </li>
          <li class="nav-item"> <a class="nav-link" href="./projects.html">Projects </a> </li>
        <li class="nav-item"><a class="nav-link" href="./csr-initiatives.html">CSR Initiatives</a></li><!-- <li class="nav-item"> <a class="nav-link" href="./press-release.html">Press Release </a> </li>-->
        <!--<li class="nav-item"> <a class="nav-link" href="./careers.html">Career </a> </li>-->
        <li class="nav-item dropdown-top-heading"  id="drop-2"> <a class="nav-link" href="./contact.html"> Contact <i class="fas fa-chevron-down"></i></a>
          <div class="dropdown-1">
            <div class="container">
              <ul> <li><a href="contact.php">Contact</a></li> <li> <a href="vendor-registration.php">Vendor Registration</a> </li>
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

    <!-- Breadcrumb Section Start -->
    <div class="container-hero-body">
      <div class="container-hero contact-container-hero">
        <!-- Background GIF -->
        <div class="background">
          <img src="./gallery/hero-career3.jpg" alt="Career" />
        </div>
        <!-- Black Overlay -->
        <div class="overlay"></div>
        <div class="content">
          <h1 class="underline-text">Careers</h1>
        </div>
      </div>
    </div>
    <!-- Breadcrumb Section End -->

    <!-- jobs -->
    <div class="container all-jobs-container">
      <div class="all-jobs">
        <div class="sidebar">
          <h3>Select Location</h3>
          <div class="location-group">
            <label>India</label>
            <div class="checkbox-container">
              <div>
                <!-- <input type="checkbox" value="all" id="all" />
                <label for="all">All</label> -->
              </div>
              <div>
                <input type="checkbox" value="hyderabad" id="hyderabad" />
                <label for="hyderabad">Hyderabad</label>
              </div>
              <div>
                <input type="checkbox" value="delhi" id="delhi" />
                <label for="delhi">Delhi</label>
              </div>
              <div>
                <input type="checkbox" value="mumbai" id="mumbai" />
                <label for="mumbai">Mumbai</label>
              </div>
              <div>
                <input type="checkbox" value="bangalore" id="bangalore" />
                <label for="bangalore">Bangalore</label>
              </div>
            </div>
          </div>
        </div>
        <div class="job-listings" id="jobListings">
          <h3>Available Jobs</h3>
          <div class="job" data-location="hyderabad">
            <div class="job-details">
              <h4>Civil Engineer - Hyderabad</h4>
              <div class="job-icons-outer">
                <p>
                  <i class="fas fa-briefcase"></i>
                  <span> <b>Experience:</b> 2+ years </span>
                </p>
                <p>
                  <i class="fas fa-map-marker-alt"></i>
                  <span> <b>Mode:</b> Work from Office</span>
                </p>
                <p>
                  <i class="fas fa-rupee-sign"></i>
                  <span><b>Salary: </b> Handsome </span>
                </p>
                <p>
                  <i class="fas fa-map-pin"></i>
                  <span> <b>Location:</b> Hyderabad</span>
                </p>
              </div>
              <p class="job-description">
                <i class="fas fa-file-alt"></i
                ><span><b> Description:</b></span> Develop and maintain all office Work.
              </p>
            </div>
            <button data-job_title="Civil Engineer - Hyderabad" data-location="Hyderabad" class="apply-btn">Apply</button>
          </div>
          <div class="job" data-location="hyderabad">
            <div class="job-details">
              <h4>IT Analyst - Hyderabad</h4>
              <div class="job-icons-outer">
                <p>
                  <i class="fas fa-briefcase"></i>
                  <span> <b>Experience:</b> 2+ years </span>
                </p>
                <p>
                  <i class="fas fa-map-marker-alt"></i>
                  <span> <b>Mode:</b> Work from Office</span>
                </p>
                <p>
                  <i class="fas fa-rupee-sign"></i>
                  <span><b>Salary: </b> Handsome </span>
                </p>
                <p>
                  <i class="fas fa-map-pin"></i>
                  <span> <b>Location:</b> Hyderabad</span>
                </p>
              </div>
              <p class="job-description">
                <i class="fas fa-file-alt"></i
                ><span><b> Description:</b></span> Develop and maintain all office Work.
              </p>
            </div>
            <button data-job_title="IT Analyst - Hyderabad" data-location="Hyderabad" class="apply-btn">Apply</button>
          </div>
          <div class="job" data-location="delhi">
            <div class="job-details">
              <h4>Junior Engineer - Delhi</h4>
              <div class="job-icons-outer">
                <p>
                  <i class="fas fa-briefcase"></i>
                  <span> <b>Experience:</b> 1+ years </span>
                </p>
                <p>
                  <i class="fas fa-map-marker-alt"></i>
                  <span> <b>Mode:</b> Work from Office</span>
                </p>
                <p>
                  <i class="fas fa-rupee-sign"></i>
                  <span><b>Salary: </b> Handsome </span>
                </p>
                <p>
                  <i class="fas fa-map-pin"></i>
                  <span> <b>Location:</b> Delhi</span>
                </p>
              </div>
              <p class="job-description">
                <i class="fas fa-file-alt"></i
                ><span><b> Description:</b></span> Develop and maintain all office Work.
              </p>
            </div>
            <button data-job_title="Junior Engineer - Delhi" data-location="Delhi" class="apply-btn">Apply</button>
          </div>
          <div class="job" data-location="mumbai">
            <div class="job-details">
              <h4>Data Analyst - Mumbai</h4>
              <div class="job-icons-outer">
                <p>
                  <i class="fas fa-briefcase"></i>
                  <span> <b>Experience:</b> 2+ years </span>
                </p>
                <p>
                  <i class="fas fa-map-marker-alt"></i>
                  <span> <b>Mode:</b> Work from Office</span>
                </p>
                <p>
                  <i class="fas fa-rupee-sign"></i>
                  <span><b>Salary: </b> Handsome </span>
                </p>
              </div>
              <p class="job-description">
                <i class="fas fa-file-alt"></i
                ><span><b> Description:</b></span> Develop and maintain all office Work.
              </p>
            </div>
            <button data-job_title="Data Analyst - Mumbai" data-location="Mumbai" class="apply-btn">Apply</button>
          </div>
          <div class="job" data-location="bangalore">
            <div class="job-details">
              <h4>Cyber Security Expert - Bangalore</h4>
              <div class="job-icons-outer">
                <p>
                  <i class="fas fa-briefcase"></i>
                  <span> <b>Experience:</b> 2+ years </span>
                </p>
                <p>
                  <i class="fas fa-map-marker-alt"></i>
                  <span> <b>Mode:</b> Work from Office</span>
                </p>
                <p>
                  <i class="fas fa-rupee-sign"></i>
                  <span><b>Salary: </b> Handsome </span>
                </p>
                <p>
                  <i class="fas fa-map-pin"></i>
                  <span> <b>Location:</b> Bangalore </span>
                </p>
              </div>
              <p class="job-description">
                <i class="fas fa-file-alt"></i
                ><span><b> Description:</b></span> Develop and maintain all office Work.
              </p>
            </div>
            <button data-job_title="Cyber Security Expert - Bangalore" data-location="Bangalore" class="apply-btn">Apply</button>
          </div>
        </div>
      </div>
    </div>
    <!-- jobs -->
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
      window.onload = function () {
        document
          .querySelectorAll('input[type="checkbox"]')
          .forEach((checkbox) => {
            checkbox.checked = false;
          });

        onload_script();
      };
      const checkboxes = document.querySelectorAll(
        '.checkbox-container input[type="checkbox"]'
      );
      checkboxes.forEach((checkbox) => {
        checkbox.addEventListener("change", function () {
          let selectedLocations = [];
          document
            .querySelectorAll(
              '.checkbox-container input[type="checkbox"]:checked'
            )
            .forEach((cb) => {
              if (cb.value !== "all") selectedLocations.push(cb.value);
            });
          let jobs = document.querySelectorAll(".job");
          jobs.forEach((job) => {
            job.style.display =
              selectedLocations.length === 0 ||
              selectedLocations.includes(job.getAttribute("data-location"))
                ? "block"
                : "none";
          });
        });
      });
    </script>
    <script>
      /*   // script.js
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
      /*observer.observe(odometerElement);
      observer.observe(odometerElement2);
      observer.observe(odometerElement3);
      observer.observe(odometerElement4);*/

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

      // -------------------------- swiper -------------------------------------------------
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

$(document).find(".apply-btn").on("click", function() {
  var job_title = $(this).data('job_title');
  var location = $(this).data('location');
  show_apply_job_form(job_title, location);
});

$(document).find("#btn_dismiss_apply_job").on("click", function() {
  $("#modal_apply_job").modal('hide');
});

function show_apply_job_form(job_title, location) {

  $("#job_title").val(job_title);
  $("#location").val(location);
  $("#name").val("");
  $("#email").val("");
  $("#mobile").val("");

  $("#modal_apply_job").modal('show');
} // end function show_apply_job_form()
</script>
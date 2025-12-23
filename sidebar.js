// function toggleSidebar() {
//   const sidebar = document.getElementById("mySidebar-mobile");
//   const overlay = document.getElementById("overlay-mobile");
//   const hamburger = document.getElementById("hamburger-mobile");

//   sidebar.classList.toggle("active");
//   overlay.classList.toggle("active");

//   hamburger.classList.add("clicked");
//   setTimeout(() => {
//     hamburger.classList.remove("clicked");
//   }, 400);
// }

// document.querySelectorAll(".dropdown-btn-mobile").forEach((button) => {
//   button.addEventListener("click", () => {
//     const dropdown = button.nextElementSibling;
//     const chevron = button.querySelector(".chevron");
//     dropdown.classList.toggle("open");
//     chevron.classList.toggle("rotate");
//   });
// });

const nutechSidebar = document.getElementById("nutechSidebar");
const nutechOverlay = document.getElementById("nutechOverlay");
const nutechToggleBtn = document.getElementById("nutechToggleBtn");
const nutechToggleIcon = document.getElementById("nutechToggleIcon");

const nutechMainMenu = document.getElementById("nutechMainMenu");
const nutechServicesSubmenu = document.getElementById("nutechServicesSubmenu");
const nutechProjectsSubmenu = document.getElementById("nutechProjectsSubmenu");

const nutechOpenServices = document.getElementById("nutechOpenServices");
const nutechOpenProjects = document.getElementById("nutechOpenProjects");
const nutechBackFromServices = document.getElementById(
  "nutechBackFromServices"
);
const nutechBackFromProjects = document.getElementById(
  "nutechBackFromProjects"
);

let sidebarOpen = false;

function toggleSidebar() {
  sidebarOpen = !sidebarOpen;
  nutechSidebar.classList.toggle("active");
  nutechOverlay.classList.toggle("active");
  nutechToggleIcon.classList.toggle("rotate");
  nutechToggleIcon.classList.toggle("fa-bars");
  nutechToggleIcon.classList.toggle("fa-times");

  if (!sidebarOpen) {
    showMainMenu();
  }
}

function showMainMenu() {
  nutechMainMenu.classList.add("visible");
  nutechServicesSubmenu.classList.remove("visible");
  nutechProjectsSubmenu.classList.remove("visible");
}

nutechToggleBtn.addEventListener("click", toggleSidebar);
nutechOverlay.addEventListener("click", toggleSidebar);

nutechOpenServices.addEventListener("click", () => {
  nutechMainMenu.classList.remove("visible");
  nutechServicesSubmenu.classList.add("visible");
});

nutechOpenProjects.addEventListener("click", () => {
  nutechMainMenu.classList.remove("visible");
  nutechProjectsSubmenu.classList.add("visible");
});

nutechBackFromServices.addEventListener("click", showMainMenu);
nutechBackFromProjects.addEventListener("click", showMainMenu);

document.addEventListener("DOMContentLoaded", function () {
  let items = document.querySelectorAll(".timeline-container");

  function checkVisible() {
    let triggerBottom = window.innerHeight * 0.9;
    items.forEach((item) => {
      let boxTop = item.getBoundingClientRect().top;
      if (boxTop < triggerBottom) {
        item.classList.add("show");
      }
    });
  }

  window.addEventListener("scroll", checkVisible);
  checkVisible();
});

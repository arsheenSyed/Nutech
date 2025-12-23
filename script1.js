document.addEventListener("DOMContentLoaded", function () {
  const svg = document.querySelector(".connector");
  const highSideHeading = document.querySelector("#high-side .heading");
  const lowSideHeading = document.querySelector("#low-side .heading");
  const highSideItems = document.querySelectorAll("#high-side .service-item");
  const lowSideItems = document.querySelectorAll("#low-side .service-item");

  function getOffset(element) {
    const rect = element.getBoundingClientRect();
    return {
      x: rect.left + rect.width / 2 + window.scrollX,
      y: rect.top + rect.height / 2 + window.scrollY,
    };
  }

  function drawLine(start, end) {
    let line = document.createElementNS("http://www.w3.org/2000/svg", "line");
    line.setAttribute("x1", start.x);
    line.setAttribute("y1", start.y);
    line.setAttribute("x2", end.x);
    line.setAttribute("y2", end.y);
    line.setAttribute("stroke", "white");
    line.setAttribute("stroke-width", "2");
    svg.appendChild(line);
  }

  function drawConnections() {
    svg.innerHTML = "";

    let highStart = getOffset(highSideHeading);
    let lowStart = getOffset(lowSideHeading);

    highSideItems.forEach((item, index) => {
      let start = getOffset(item);
      let end = getOffset(lowSideItems[index]);

      drawLine(start, end);
    });
  }

  drawConnections();
  window.addEventListener("resize", drawConnections);
  window.addEventListener("scroll", drawConnections);
});

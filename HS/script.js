document.addEventListener("DOMContentLoaded", () => {
  console.log("MediCare script loaded.");
  // Highlight active nav link
  let links = document.querySelectorAll(".nav-link");
  links.forEach(l => {
    if (l.href === window.location.href) {
      l.classList.add("active");
    }
  });
});

// ✅ Typing animation (requires Typed.js CDN)
const typed = new Typed(".multiple-text", {
  strings: ["Web Developer", "YouTube Expert"],
  typeSpeed: 100,
  backSpeed: 50,
  backDelay: 1000,
  startDelay: 500,
  loop: true,
});

// ✅ Dark Mode Toggle
const darkModeToggle = document.getElementById("darkModeToggle");
const body = document.body;

if (darkModeToggle) {
  darkModeToggle.addEventListener("click", () => {
    body.classList.toggle("dark-mode");

    // Toggle icon based on mode
    darkModeToggle.innerHTML = body.classList.contains("dark-mode")
      ? "<i class='bx bx-sun'></i>"
      : "<i class='bx bx-moon'></i>";
  });
}

// ✅ Scroll-based section animation
window.addEventListener("scroll", () => {
  const sections = document.querySelectorAll("section");
  const scrollPos = window.scrollY;

  sections.forEach((section) => {
    const sectionTop = section.offsetTop;
    const sectionHeight = section.offsetHeight;

    if (scrollPos > sectionTop - sectionHeight / 2 && scrollPos < sectionTop + sectionHeight) {
      section.classList.add("visible");
    } else {
      section.classList.remove("visible");
    }
  });
});

// ✅ Touch support for hover effect (on mobile)
document.querySelectorAll(".hover-element").forEach((el) => {
  el.addEventListener("touchstart", function () {
    this.classList.add("hover-effect");
  });
});

// ✅ Ensure scroll animation works on page load
window.dispatchEvent(new Event("scroll")); 
document.addEventListener("DOMContentLoaded", function () {
  // ===== Mobile Menu Logic =====
  const mobileMenuButton = document.getElementById("mobile-menu-button");
  const mobileMenu = document.getElementById("mobile-menu");

  if (mobileMenuButton && mobileMenu) {
    mobileMenuButton.addEventListener("click", function () {
      mobileMenu.classList.toggle("hidden");
    });
  }

  // ===== Initialize AOS (Animate On Scroll) - ONLY for manually added data-aos =====
  if (typeof AOS !== "undefined") {
    AOS.init({
      duration: 800,
      easing: "ease-out-cubic",
      once: true,
      offset: 50,
      disable: false,
    });
  }

  // ===== Header scroll effect =====
  const header = document.querySelector("header");
  if (header) {
    window.addEventListener("scroll", () => {
      if (window.scrollY > 50) {
        header.style.boxShadow = "0 4px 20px rgba(0, 0, 0, 0.1)";
      } else {
        header.style.boxShadow = "0 1px 3px 0 rgba(0, 0, 0, 0.1)";
      }
    });
  }
});

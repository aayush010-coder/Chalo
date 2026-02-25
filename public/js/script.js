// ==========================
// Typing Effect for "Book Your Ride"
// ==========================
const words = ["Time", "Money", "Effort"];
let i = 0;
setInterval(() => {
  const typedText = document.getElementById("typed-text");
  if (typedText) {
    typedText.textContent = words[i];
    i = (i + 1) % words.length;
  }
}, 2000);


// ==========================
// GLOBAL showTab Function (Needed for inline onclick)
// ==========================
window.showTab = function (type) {
  const passenger = document.getElementById("passenger-content");
  const driver = document.getElementById("driver-content");

  if (!passenger || !driver) return;

  passenger.classList.add("hidden");
  driver.classList.add("hidden");

  if (type === "passenger") {
    passenger.classList.remove("hidden");
  } else if (type === "driver") {
    driver.classList.remove("hidden");
  }

  document.querySelectorAll(".tab-btn").forEach(btn => btn.classList.remove("active"));
  const btn = document.querySelector(`.tab-btn[onclick*="${type}"]`);
  if (btn) btn.classList.add("active");
};


// ==========================
// On Page Load
// ==========================
document.addEventListener("DOMContentLoaded", () => {
  // Show default tab
  showTab("passenger");

  // FAQ Toggle
  const faqItems = document.querySelectorAll(".faq-item");
  faqItems.forEach((item) => {
    const question = item.querySelector(".faq-question");

    question.addEventListener("click", () => {
      const isActive = item.classList.contains("active");

      // Collapse all
      faqItems.forEach((other) => {
        other.classList.remove("active");
        const icon = other.querySelector(".faq-icon");
        if (icon) icon.textContent = "+";
      });

      // Toggle this one
      if (!isActive) {
        item.classList.add("active");
        const icon = item.querySelector(".faq-icon");
        if (icon) icon.textContent = "-";
      }
    });
  });

  // SwiperJS for Reviews
  const swiper = new Swiper(".myReviewSwiper", {
    slidesPerView: 3,
    spaceBetween: 30,
    loop: true,
    pagination: {
      el: ".swiper-pagination",
      clickable: true
    },
    breakpoints: {
      0: {
        slidesPerView: 1
      },
      768: {
        slidesPerView: 2
      },
      992: {
        slidesPerView: 3
      }
    }
  });
});

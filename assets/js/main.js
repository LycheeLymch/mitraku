// === INIT AOS (scroll animation) ===
document.addEventListener("DOMContentLoaded", () => {
  if (typeof AOS !== "undefined") {
    AOS.init();
  }
});

// === INIT Swiper (News Section) ===
if (document.querySelector(".myNewsSwiper")) {
  new Swiper(".myNewsSwiper", {
    slidesPerView: 1,
    spaceBetween: 20,
    pagination: { el: ".swiper-pagination", clickable: true },
    breakpoints: {
      768: { slidesPerView: 2 },
      1024: { slidesPerView: 3 },
    },
  });
}

// === INIT Swiper (Partners Section) ===
if (document.querySelector(".partnerSwiper")) {
  new Swiper(".partnerSwiper", {
    slidesPerView: 2,
    spaceBetween: 20,
    loop: true,
    autoplay: { delay: 2500 },
    breakpoints: {
      640: { slidesPerView: 3 },
      1024: { slidesPerView: 4 },
    },
  });
}

// === COUNTER ANIMATION ===
function animateCount(el) {
  const target = +el.getAttribute("data-target");
  let count = 0;
  const increment = target / 200; // speed (200 steps)

  function update() {
    count += increment;
    if (count < target) {
      el.textContent = Math.ceil(count).toLocaleString();
      requestAnimationFrame(update);
    } else {
      el.textContent = target.toLocaleString();
    }
  }
  update();
}

const counters = document.querySelectorAll(".counter");
if (counters.length > 0) {
  const observer = new IntersectionObserver(
    (entries, obs) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          animateCount(entry.target);
          obs.unobserve(entry.target);
        }
      });
    },
    { threshold: 0.5 }
  );

  counters.forEach((counter) => observer.observe(counter));
}

// === MOBILE NAV TOGGLE ===
const navBtn = document.getElementById("navBtn");
const navMenu = document.getElementById("mobileNav");

if (navBtn && navMenu) {
  navBtn.addEventListener("click", () => {
    navMenu.classList.toggle("hidden");
  });
}

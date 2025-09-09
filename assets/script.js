// navbar scolled
document.addEventListener("scroll", function () {
    const navbar = document.querySelector(".navbar");
    if (window.scrollY > 50) { // adjust scroll value as needed
        navbar.classList.add("scrolled");
    } else {
        navbar.classList.remove("scrolled");
    }
});
// / ---------------- Cookie Consent ----------------/
window.addEventListener('load', function () {
    if (window.cookieconsent) {
        window.cookieconsent.run({
            notice_banner_type: "simple",
            consent_type: "express",
            palette: "light",
            language: "en",
            page_load_consent_levels: ["strictly-necessary"],
            notice_banner_reject_button_hide: false,
            preferences_center_close_button_hide: false,
            page_refresh_confirmation_buttons: false,
            website_name: "Ichiran Ramen",
            website_privacy_policy_url: "https://github.com/" // replace with real URL
        });
    }
});
// swiper
// ✅ JavaScript
var swiper = new Swiper(".mySwiper", {
  direction: "vertical",
  loop: true,
  autoplay: {
    delay: 3000, // 3 seconds
    disableOnInteraction: false,
  },
  speed: 1000, // smooth slide speed
  pagination: {
    el: ".swiper-pagination",
    clickable: true,
  },
  effect: "fade", // fade effect
  fadeEffect: {
    crossFade: true,
  },
});
// swiper
var swiper2 = new Swiper(".TmySwiper", {
    navigation: {
        nextEl: ".swiper-button-next",
        prevEl: ".swiper-button-prev",
    },
    autoplay: {
        delay: 2500,
        disableOnInteraction: false,
    },
    loop: true,
});
// contact
 function showThankYou(event) {
    event.preventDefault();

    const form = document.getElementById("contactForm");
    const thankYouCard = document.getElementById("thankYouCard");

    // Hide form and show Thank You
    form.style.display = "none";
    thankYouCard.style.display = "block";
    thankYouCard.classList.add("animate__fadeIn");

    // Hide Thank You after 4s and show form again
    setTimeout(() => {
      thankYouCard.classList.remove("animate__fadeIn");
      thankYouCard.classList.add("animate__fadeOut");
      setTimeout(() => {
        thankYouCard.style.display = "none";
        form.style.display = "block";
        thankYouCard.classList.remove("animate__fadeOut");
      }, 800); // wait for fadeOut animation
    }, 4000);
  }
  // reservation
  function showReservationThankYou(event) {
    event.preventDefault();
    const form = document.getElementById("reservationForm");
    const thankYou = document.getElementById("reservationThankYou");

    form.style.display = "none";
    thankYou.style.display = "block";
    thankYou.classList.add("animate__fadeInUp");

    setTimeout(() => {
      thankYou.classList.remove("animate__fadeInUp");
      thankYou.classList.add("animate__fadeOutDown");

      setTimeout(() => {
        thankYou.style.display = "none";
        form.style.display = "block";
        thankYou.classList.remove("animate__fadeOutDown");
      }, 800);
    }, 4000);
  }
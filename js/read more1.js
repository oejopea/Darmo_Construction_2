// عند تحميل الصفحة أول مرة، أضف حركة الظهور البسيطة
document.addEventListener("DOMContentLoaded", () => {
  const animatedElements = document.querySelectorAll(".fade-in, .slide-up");
  animatedElements.forEach(el => {
    el.classList.add("show");
  });
});

// عند التمرير، فعّل الأنيميشن حسب موضع العنصر
window.addEventListener("scroll", () => {
  const animatedElements = document.querySelectorAll(".fade-in, .slide-up");

  animatedElements.forEach(el => {
    const rect = el.getBoundingClientRect();
    const isVisible = rect.top < window.innerHeight - 100;

    if (isVisible) {
      el.classList.add("show");
    }
  });
});

// تأثير بسيط عند تمرير الخلفية (Parallax Effect)
window.addEventListener("scroll", () => {
  const hero = document.querySelector(".hero");
  if (hero) {
    const offset = window.scrollY * 0.3; // سرعة الحركة
  }
});

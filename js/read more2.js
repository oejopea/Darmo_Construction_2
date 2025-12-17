// عند تحميل الصفحة، أضف حركة الظهور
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
    const isVisible = rect.top < window.innerHeight - 100; // يظهر قبل الوصول للعنصر

    if (isVisible) {
      el.classList.add("show");
    }
  });
});

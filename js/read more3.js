// ظهور العناصر عند التمرير
const slideUpElements = document.querySelectorAll('.slide-up');

function revealOnScroll() {
  const trigger = window.innerHeight * 0.85;
  slideUpElements.forEach(el => {
    const top = el.getBoundingClientRect().top;
    if (top < trigger) {
      el.classList.add('visible');
    }
  });
}

window.addEventListener('scroll', revealOnScroll);
revealOnScroll(); // للتفعيل عند أول تحميل

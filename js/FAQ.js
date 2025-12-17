const faqs = document.querySelectorAll(".faq");

faqs.forEach(faq => {
  const question = faq.querySelector(".question");

  question.addEventListener("click", () => {
    // أغلق كل الأسئلة الأخرى
    faqs.forEach(item => {
      if (item !== faq) {
        item.classList.remove("active");
      }
    });

    // افتح أو أغلق السؤال الحالي
    faq.classList.toggle("active");
  });
});

// Simulated logged-in users
    let users = ["John Smith", "Sarah Johnson", "Michael Brown"];

    // Add usernames to testimonials
    document.querySelectorAll(".testimonial").forEach((testimonial, index) => {
      testimonial.querySelector(".username").textContent = "- " + users[index];
    });

    // Rating system
    document.querySelectorAll(".rating").forEach(rating => {
      rating.querySelectorAll("span").forEach(star => {
        star.addEventListener("click", () => {
          let value = star.getAttribute("data-value");

          rating.querySelectorAll("span").forEach(s => s.classList.remove("active"));

          rating.querySelectorAll("span").forEach(s => {
            if (s.getAttribute("data-value") <= value) {
              s.classList.add("active");
            }
          });

          let display = rating.parentElement.querySelector(".user-rating");
          if (!display) {
            display = document.createElement("p");
            display.classList.add("user-rating");
            rating.parentElement.appendChild(display);
          }
          display.textContent = "You rated us: " + value + " stars ⭐";
        });
      });
    });

    // Slider functionality
    let currentIndex = 0;
    const testimonials = document.querySelectorAll(".testimonial");

    document.getElementById("next").addEventListener("click", () => {
      testimonials[currentIndex].classList.remove("active");
      currentIndex = (currentIndex + 1) % testimonials.length;
      testimonials[currentIndex].classList.add("active");
    });

    document.getElementById("prev").addEventListener("click", () => {
      testimonials[currentIndex].classList.remove("active");
      currentIndex = (currentIndex - 1 + testimonials.length) % testimonials.length;
      testimonials[currentIndex].classList.add("active");
    });
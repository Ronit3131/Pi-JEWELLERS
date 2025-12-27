 const slides = document.getElementById("slides");
    const slideImages = slides.querySelectorAll("img");
    const totalSlides = slideImages.length;
    const slideWidth = slideImages[0].clientWidth;

    const dotsContainer = document.getElementById("dots");
    let index = 0;

    // Create dots
    for (let i = 0; i < totalSlides - 1; i++) {
      const dot = document.createElement("span");
      dot.classList.add("dot");
      if (i === 0) dot.classList.add("active");
      dot.addEventListener("click", () => goToSlide(i));
      dotsContainer.appendChild(dot);
    }
    const dots = document.querySelectorAll(".dot");

    function updateDots() {
      dots.forEach(dot => dot.classList.remove("active"));
      if (index === totalSlides - 1) {
        dots[0].classList.add("active");
      } else {
        dots[index].classList.add("active");
      }
    }

    function nextSlide() {
      index++;
      slides.style.transition = "transform 0.7s ease-in-out";
      slides.style.transform = `translateX(-${index * slideWidth}px)`;

      if (index === totalSlides - 1) {
        setTimeout(() => {
          slides.style.transition = "none";
          index = 0;
          slides.style.transform = `translateX(0px)`;
        }, 700);
      }
      updateDots();
    }

    function prevSlide() {
      if (index === 0) {
        index = totalSlides - 2;
        slides.style.transition = "none";
        slides.style.transform = `translateX(-${index * slideWidth}px)`;
      }
      index--;
      slides.style.transition = "transform 0.7s ease-in-out";
      slides.style.transform = `translateX(-${index * slideWidth}px)`;
      updateDots();
    }

    function goToSlide(i) {
      index = i;
      slides.style.transition = "transform 0.7s ease-in-out";
      slides.style.transform = `translateX(-${index * slideWidth}px)`;
      updateDots();
    }

    document.querySelector(".arrow.right").addEventListener("click", nextSlide);
    document.querySelector(".arrow.left").addEventListener("click", prevSlide);

    setInterval(nextSlide, 3000);
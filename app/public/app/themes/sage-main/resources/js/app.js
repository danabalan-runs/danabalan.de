import Lenis from 'lenis';
import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

// Initialize Lenis for smooth scrolling
const lenis = new Lenis({
  duration: 1.2,
  easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
  direction: 'vertical',
  gestureDirection: 'vertical',
  smooth: true,
  mouseMultiplier: 2,
  smoothTouch: false,
  touchMultiplier: 2,
});

function raf(time) {
  lenis.raf(time);
  requestAnimationFrame(raf);
}

requestAnimationFrame(raf);

const hideOnScroll = document.querySelector('#hide-on-scroll');

if (hideOnScroll) {
  const mm = gsap.matchMedia();

  mm.add('(min-width: 767px)', () => {
    gsap.to(hideOnScroll, {
      opacity: 0,
      scrollTrigger: {
        trigger: hideOnScroll,
        start: 'top center',
        end: '+=85vh',
        scrub: true,
        markers: false,
      },
    });
  });
}

if (typeof window !== 'undefined' && 'IntersectionObserver' in window) {
  document.addEventListener('DOMContentLoaded', () => {
    const featuredImages = document.querySelectorAll('.wp-block-post-featured-image');

    const observer = new IntersectionObserver(
      (entries, observerInstance) => {
        entries.forEach((entry) => {
          if (!entry.isIntersecting) {
            return;
          }

          entry.target.classList.add('is-visible');
          observerInstance.unobserve(entry.target);
        });
      },
      {
        threshold: 0.2,
      }
    );

    featuredImages.forEach((image) => observer.observe(image));
  });
}



// menu toggle

const menuCard = document.getElementById("mobile-menu");
const closeBtn = document.getElementById("burger-menu");

if (menuCard) {
  // 1. Deschide / Închide la click pe butonul burger (X)
  if (closeBtn) {
    closeBtn.addEventListener("click", (e) => {
      e.preventDefault();
      menuCard.classList.toggle("closed");
      closeBtn.classList.toggle("closed");
    });
  }

  // 2. Ascultătorul global pentru click-uri în pagină
  document.addEventListener("click", (event) => {
    // Dacă meniul este deja ascuns, nu facem nimic
    if (menuCard.classList.contains("closed")) return;

    // Verifică dacă s-a dat click pe butonul burger (sau în interiorul lui)
    const clickedBtn = closeBtn && closeBtn.contains(event.target);

    // Verifică dacă s-a dat click pe un link din interiorul meniului mobil
    let clickedMenuLink = false;
    if (event.target && typeof event.target.matches === "function") {
      clickedMenuLink = event.target.matches("#mobile-menu a, #mobile-menu a *");
    }

    // CONDITIA DE ÎNCHIDERE:
    // Închidem meniul dacă:
    // - s-a dat click pe un link din meniu (clickedMenuLink)
    // - SAU dacă s-a dat click complet în afară (NU pe buton și NU în interiorul meniului)
    const clickedInsideMenu = menuCard.contains(event.target);

    if (clickedMenuLink || (!clickedBtn && !clickedInsideMenu)) {
      menuCard.classList.add("closed");
      closeBtn.classList.remove("closed");
    }
  });
}
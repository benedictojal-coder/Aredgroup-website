document.addEventListener('DOMContentLoaded', () => {
    // 1. Scroll-to-Reveal Animation for Market Cards
    const observerOptions = { threshold: 0.2 };
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
            }
        });
    }, observerOptions);

    document.querySelectorAll('.animate-on-scroll').forEach(card => {
        observer.observe(card);
    });

    // 2. Parallax Floating Effect for Background Objects
    window.addEventListener('scroll', () => {
        const scrolled = window.pageYOffset;
        const objLeft = document.querySelector('.obj-left');
        const objRight = document.querySelector('.obj-right');

        if (objLeft) {
            objLeft.style.transform = `translateY(${scrolled * 0.05}px) rotate(${scrolled * 0.02}deg)`;
        }
        if (objRight) {
            objRight.style.transform = `translateY(${scrolled * -0.05}px)`;
        }
    });
});


document.addEventListener('DOMContentLoaded', function() {
    const observerOptions = {
        threshold: 0.1
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
            }
        });
    }, observerOptions);

    const featureItems = document.querySelectorAll('.feature-item');
    featureItems.forEach((item, index) => {
        // Optional: add a slight delay for a staggered effect
        item.style.transitionDelay = `${index * 0.1}s`;
        observer.observe(item);
    });
});


// Simple reveal effect when scrolling into view
const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.style.opacity = "1";
            entry.target.style.transform = "translateY(0)";
        }
    });
});

document.querySelectorAll('.join-marketplace').forEach(el => {
    el.style.opacity = "0";
    el.style.transform = "translateY(20px)";
    el.style.transition = "all 0.8s ease-out";
    observer.observe(el);
});
document.getElementById('trialForm').addEventListener('submit', function(e) {
  const checkboxes = document.querySelectorAll('input[name="apps[]"]:checked');
  
  // Example logic: Ensure at least one app is selected
  if (checkboxes.length === 0) {
    e.preventDefault(); // Stop form submission
    alert('Please select at least one app you would like to test.');
  }
});

// Simple Reveal effect when user scrolls to the FAQ section
document.addEventListener('DOMContentLoaded', () => {
  const faqCards = document.querySelectorAll('.card');

  const revealOnScroll = () => {
    faqCards.forEach((card) => {
      const cardTop = card.getBoundingClientRect().top;
      const triggerPoint = window.innerHeight - 100;

      if (cardTop < triggerPoint) {
        card.style.opacity = '1';
        card.style.transform = 'translateY(0)';
      }
    });
  };

  // Set initial state for animation
  faqCards.forEach(card => {
    card.style.opacity = '0';
    card.style.transform = 'translateY(20px)';
    card.style.transition = 'all 0.5s ease-out';
  });

  window.addEventListener('scroll', revealOnScroll);
  revealOnScroll(); // Run once on load
});


// Automatically update the copyright year
document.addEventListener('DOMContentLoaded', () => {
  const yearSpan = document.getElementById('year');
  if (yearSpan) {
    yearSpan.textContent = new Date().getFullYear();
  }
});
window.addEventListener('DOMContentLoaded', () => {
  const heading = document.querySelector('.fancy-heading');
  heading.classList.add('animate'); // triggers the grow-left highlight effect
});


// Simple accordion toggle without Bootstrap dependency
document.addEventListener('DOMContentLoaded', function() {
  const accordionButtons = document.querySelectorAll('.accordion-button');
  
  accordionButtons.forEach(button => {
    button.addEventListener('click', function() {
      const target = this.getAttribute('data-bs-target');
      const collapseElement = document.querySelector(target);
      const parent = document.querySelector('#faqAccordion');
      
      // Close all other accordion items
      const allCollapses = parent.querySelectorAll('.accordion-collapse');
      const allButtons = parent.querySelectorAll('.accordion-button');
      
      allCollapses.forEach((collapse, index) => {
        if (collapse !== collapseElement) {
          collapse.classList.remove('show');
          allButtons[index].classList.add('collapsed');
        }
      });
      
      // Toggle current item
      if (collapseElement.classList.contains('show')) {
        collapseElement.classList.remove('show');
        this.classList.add('collapsed');
      } else {
        collapseElement.classList.add('show');
        this.classList.remove('collapsed');
      }
    });
  });
});
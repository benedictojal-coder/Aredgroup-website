document.addEventListener('DOMContentLoaded', () => {
    const modal = document.getElementById('partnerModal');
    const openBtn = document.getElementById('btnOpenModal');
    const closeBtn = document.querySelector('.modal-close');

    // Open Modal
    openBtn.addEventListener('click', () => {
        modal.style.display = 'block';
        document.body.style.overflow = 'hidden'; // Prevent scrolling
    });

    // Close Modal via X
    closeBtn.addEventListener('click', () => {
        modal.style.display = 'none';
        document.body.style.overflow = 'auto';
    });

    // Close Modal via Clicking Outside
    window.addEventListener('click', (e) => {
        if (e.target === modal) {
            modal.style.display = 'none';
            document.body.style.overflow = 'auto';
        }
    });
});



document.querySelectorAll('.faq-question').forEach(button => {
    button.addEventListener('click', () => {
        const item = button.parentElement;
        item.classList.toggle('active');
        const icon = button.querySelector('.icon');
        icon.textContent = item.classList.contains('active') ? '−' : '+';
    });
});
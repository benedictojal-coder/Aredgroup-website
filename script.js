document.addEventListener('DOMContentLoaded', () => {
    // Standard initialization with error catching
    try { initMobileMenu(); } catch (e) { console.warn('Mobile menu error:', e); }
    try { initNewSlider(); } catch (e) { console.warn('Slider error:', e); }
    try { handleTabLogic(); } catch (e) { console.warn('Tabs error:', e); }
    
    setTimeout(() => {
        try { initChatbot(); } catch (e) { console.error('Chatbot failed:', e); }
    }, 100);
});

/* ================= MOBILE NAV ================= */
function initMobileMenu() {
    const hamburger = document.querySelector('.hamburger');
    const navLinks = document.querySelector('.nav-links');

    if (!hamburger || !navLinks) return;

    const toggleMenu = () => {
        const isActive = navLinks.classList.toggle('active');
        hamburger.classList.toggle('active');
        // Prevent background scrolling when menu is open
        document.body.style.overflow = isActive ? 'hidden' : '';
    };

    const closeMenu = () => {
        hamburger.classList.remove('active');
        navLinks.classList.remove('active');
        document.body.style.overflow = '';
    };

    hamburger.addEventListener('click', toggleMenu);

    // Close menu when clicking a link (important for single-page apps)
    navLinks.querySelectorAll('a').forEach(link => {
        link.addEventListener('click', (e) => {
            // Don't close if it's a dropdown toggle
            if (!link.classList.contains('dropdown-toggle')) {
                closeMenu();
            }
        });
    });

    // Reset if window is resized to desktop
    window.addEventListener('resize', () => {
        if (window.innerWidth > 768) closeMenu();
    });
}

/* ================= SLIDER + TOUCH SWIPE ================= */
function initNewSlider() {
    const slidesContainer = document.getElementById('slides');
    const slides = document.querySelectorAll('.slider .slide');
    const dots = document.querySelectorAll('.dots .dotBtn');
    const prevBtn = document.getElementById('prevBtn');
    const nextBtn = document.getElementById('nextBtn');

    if (!slides.length || !slidesContainer) return;

    let currentSlide = 0;
    let touchStartX = 0;
    let touchEndX = 0;

    const showSlide = (index) => {
        slides.forEach((s, i) => s.style.display = i === index ? 'block' : 'none');
        dots.forEach((d, i) => d.classList.toggle('active', i === index));
    };

    const changeSlide = (dir) => {
        currentSlide = (currentSlide + dir + slides.length) % slides.length;
        showSlide(currentSlide);
    };

    // Click events
    prevBtn?.addEventListener('click', () => changeSlide(-1));
    nextBtn?.addEventListener('click', () => changeSlide(1));
    dots.forEach((dot, i) => dot.addEventListener('click', () => {
        currentSlide = i;
        showSlide(i);
    }));

    // Touch events for Mobile Swipe
    slidesContainer.addEventListener('touchstart', e => {
        touchStartX = e.changedTouches[0].screenX;
    }, {passive: true});

    slidesContainer.addEventListener('touchend', e => {
        touchEndX = e.changedTouches[0].screenX;
        if (touchStartX - touchEndX > 50) changeSlide(1); // Swipe left
        if (touchEndX - touchStartX > 50) changeSlide(-1); // Swipe right
    }, {passive: true});

    showSlide(0);
}

/* ================= TABS ================= */
function handleTabLogic() {
    window.openTab = function(evt, tabName) {
        const tabContents = document.querySelectorAll('.tab-content');
        const tabButtons = document.querySelectorAll('.tab-btn');
        
        tabContents.forEach(content => content.style.display = 'none');
        tabButtons.forEach(btn => btn.classList.remove('active'));
        
        const target = document.getElementById(tabName);
        if (target) target.style.display = 'block';
        if (evt?.currentTarget) evt.currentTarget.classList.add('active');
    };

    // Data-target logic for tech-tabs
    document.addEventListener('click', (e) => {
        const trigger = e.target.closest('.tab-trigger');
        if (!trigger) return;

        const targetId = trigger.dataset.target;
        const container = trigger.closest('section');
        
        container.querySelectorAll('.tab-pane').forEach(p => p.style.display = 'none');
        container.querySelectorAll('.tab-trigger').forEach(t => t.classList.remove('active'));
        
        document.getElementById(targetId).style.display = 'grid';
        trigger.classList.add('active');
    });
}

// ... initChatbot function remains the same ...






/* ================= CHATBOT ================= */
function initChatbot() {
    const input = document.getElementById("message");
    const messages = document.querySelector(".chat__messages");
    const loading = document.querySelector(".loading");
    const chatWindow = document.querySelector(".chat-window");
    const backendURL = "https://ared-bot-backend.onrender.com/chat";

    if (!input || !messages || !chatWindow) {
        console.warn("⚠️ Chatbot DOM elements not ready yet");
        return;
    }

    console.log("✅ Chatbot initialized successfully");

    let hasOpened = false;

    window.lwhOpenCbotToggleChat = () => {
        const chat = document.querySelector(".chat-window");
        if (!chat) return;
        
        const isShowing = chat.classList.toggle("show");
        
        if (!hasOpened && isShowing) {
            addMessage(
                "Hi there! 👋<br><strong>How can Shiriki help you today?</strong>",
                "bot"
            );
            hasOpened = true;
        }
    };

    window.lwhOpenCbotonFormSubmit = (e) => {
        e.preventDefault();
        const text = input.value.trim();
        if (!text) return;

        addMessage(text, "user");
        input.value = "";
        toggleLoading(true);

        fetch(backendURL, {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ message: text })
        })
        .then(res => {
            if (!res.ok) throw new Error('Network response was not ok');
            return res.json();
        })
        .then(data => addMessage(data.reply || "Sorry, I didn't get that.", "bot"))
        .catch((err) => {
            console.error('Chatbot error:', err);
            addMessage("Sorry, I'm having trouble connecting. Please try again.", "bot");
        })
        .finally(() => toggleLoading(false));
    };

    window.handleEscalateToHuman = () => {
        addMessage("🙋 A spokesperson has been notified and will reach out shortly. Please leave your contact details.", "bot");
    };

    function addMessage(text, type) {
        const wrap = document.createElement("div");
        wrap.className = `chat__messages__${type}`;
        wrap.innerHTML = `<p>${text}</p>`;
        messages.appendChild(wrap);
        messages.scrollTop = messages.scrollHeight;
    }

    function toggleLoading(show) {
        if (loading) loading.style.display = show ? "flex" : "none";
    }
}
<footer class="ared-footer">
    <div class="footer-upper">
        <div class="footer-container">
            <div class="newsletter-card">
                <div class="newsletter-info">
                    <h3>Stay Ahead of the Curve</h3>
                    <p>Get ARED's insights on Edge AI & SME growth directly to your inbox.</p>
                </div>
                <form action="mail.php" method="POST" class="newsletter-field">
                    <input type="email" name="email" placeholder="Enter your business email" required>
                    <button type="submit">Subscribe</button>
                </form>
            </div>
        </div>
    </div>

    <div class="footer-main">
        <div class="footer-container footer-grid">
            <div class="footer-brand">
                <h2 class="footer-logo">ARED<span>.</span></h2>
                <p>Empowering SMEs through decentralized Edge AI and connectivity solutions.</p>
                <div class="social-flex">
                    <a href="https://www.linkedin.com/company/10585597"><i class="fab fa-linkedin-in"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="https://www.youtube.com/@aredgroup9584"><i class="fab fa-youtube"></i></a>
                </div>
            </div>

            <div class="footer-nav-col">
                <h4>Contact</h4>
                <p>84 Grampian Ct, Marietta, GA 30008, USA</p>
                <p><strong>P:</strong> (678) 620-7512</p>
                <p><strong>E:</strong> info@aredgroup.com</p>
            </div>

            <div class="footer-nav-col">
                <h4>Solutions</h4>
                <ul class="footer-links-list">
                    <li><a href="shiriki-edge.php">Shiriki Edge</a></li>
                    <li><a href="shiriki-cloud.php">Shiriki Cloud</a></li>
                    <li><a href="#">SME Analytics</a></li>
                </ul>
            </div>

            <div class="footer-nav-col">
                <h4>Resources</h4>
                <ul class="footer-links-list">
                    <li><a href="#">Case Studies</a></li>
                    <li><a href="#">Technical Docs</a></li>
                    <li><a href="#">Support Center</a></li>
                </ul>
            </div>
        </div>
    </div>

    <div class="footer-bottom">
        <div class="footer-container bottom-flex">
            <p>&copy; 2026 ARED Group. All rights reserved.</p>
            <div class="bottom-links">
                <a href="#">Privacy Policy</a>
                <a href="#">Terms of Service</a>
            </div>
        </div>
    </div>
</footer>

<div class="shiriki-chat-wrapper lwh-open-cbot">
    <div class="chat-trigger" onclick="lwhOpenCbotToggleChat()">
        <div class="pulse-ring"></div>
        <img src="https://cdn-icons-png.flaticon.com/512/4712/4712035.png" alt="Shiriki">
    </div>

    <div class="chat-window chat">
        <div class="chat-header">
            <div class="header-info">
                <div class="chat__status">
                    <span class="status-dot"></span>
                </div>
                <div>
                    <h5 class="header-name">Shiriki Assistant</h5>
                    <small class="header-subtitle">Online & Ready</small>
                </div>
            </div>
            <button class="close-btn" onclick="lwhOpenCbotToggleChat()">&times;</button>
        </div>
        
        <div class="chat-body chat__messages">
            </div>

        <div class="loading" style="display: none;">
            <div class="typing-indicator">
                <span></span><span></span><span></span>
            </div>
            <small>Shiriki is thinking...</small>
        </div>

        <div class="chat-footer">
            <button class="human-escalate" onclick="handleEscalateToHuman()">Talk to a Spokesperson</button>
            <form id="messageForm" onsubmit="lwhOpenCbotonFormSubmit(event)" class="input-wrap">
                <input type="text" id="message" placeholder="Type your message..." required autocomplete="off">
                <button type="submit" id="submit-btn"><i class="fas fa-paper-plane"></i></button>
            </form>
        </div>
    </div>
</div>

<style>
/* --- DESIGN SYSTEM --- */
:root {
    --ared-gold: #F6C302;
    --ared-teal: #165153;
    --midnight: #0a1118;
    --footer-bg: #0f172a;
    --text-muted: #94a3b8;
}

/* --- PREMIUM FOOTER CSS --- */
.ared-footer { background: var(--midnight); color: #fff; font-family: 'Inter', sans-serif; overflow: hidden; }
.footer-container { max-width: 1200px; margin: 0 auto; padding: 0 24px; }

.footer-upper { padding-top: 60px; margin-bottom: -50px; position: relative; z-index: 5; }
.newsletter-card { 
    background: var(--ared-teal); padding: 40px; border-radius: 24px; 
    display: flex; justify-content: space-between; align-items: center;
    box-shadow: 0 20px 50px rgba(0,0,0,0.4);
}
.newsletter-info h3 { font-size: 1.6rem; margin-bottom: 8px; font-weight: 700; color: #fff; }
.newsletter-info p { color: rgba(255,255,255,0.8); font-size: 0.95rem; }

.newsletter-field { display: flex; gap: 12px; }
.newsletter-field input { 
    background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2); 
    padding: 14px 20px; border-radius: 12px; color: #fff; width: 280px; outline: none;
}
.newsletter-field button { 
    background: var(--ared-gold); color: #000; border: none; padding: 14px 28px; 
    border-radius: 12px; font-weight: 700; cursor: pointer; transition: 0.3s ease;
}
.newsletter-field button:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(246, 195, 2, 0.3); }

.footer-main { padding: 120px 0 60px; background: var(--footer-bg); }
.footer-grid { display: grid; grid-template-columns: 1.5fr 1fr 1fr 1fr; gap: 50px; }

.footer-logo { font-size: 2.2rem; font-weight: 800; margin-bottom: 20px; letter-spacing: -1px; }
.footer-logo span { color: var(--ared-gold); }
.footer-brand p { color: var(--text-muted); line-height: 1.7; margin-bottom: 30px; font-size: 0.95rem; }

.social-flex { display: flex; gap: 12px; }
.social-flex a { 
    width: 42px; height: 42px; background: rgba(255,255,255,0.05); 
    display: flex; align-items: center; justify-content: center; 
    border-radius: 12px; color: #fff; transition: 0.3s; text-decoration: none;
}
.social-flex a:hover { background: var(--ared-gold); color: #000; transform: translateY(-3px); }

.footer-nav-col h4 { font-size: 1rem; font-weight: 700; margin-bottom: 25px; color: #fff; text-transform: uppercase; letter-spacing: 1px; }
.footer-nav-col p, .footer-links-list { color: var(--text-muted); font-size: 0.9rem; line-height: 1.8; list-style: none; padding: 0; }
.footer-links-list li { margin-bottom: 12px; }
.footer-nav-col a { color: inherit; text-decoration: none; transition: 0.2s; }
.footer-nav-col a:hover { color: var(--ared-gold); padding-left: 5px; }

.footer-bottom { padding: 30px 0; background: var(--midnight); color: var(--text-muted); font-size: 0.8rem; border-top: 1px solid rgba(255,255,255,0.05); }
.bottom-flex { display: flex; justify-content: space-between; align-items: center; }
.bottom-links a { color: inherit; text-decoration: none; margin-left: 20px; }

/* --- SHIRIKI CHAT CSS --- */
.shiriki-chat-wrapper { position: fixed; right: 30px; bottom: 30px; z-index: 99999; font-family: 'Inter', sans-serif; }
.chat-trigger { 
    width: 75px; height: 75px; background: var(--ared-gold); 
    border-radius: 50%; cursor: pointer; display: flex; 
    align-items: center; justify-content: center; position: relative;
    box-shadow: 0 15px 35px rgba(246, 195, 2, 0.4); transition: 0.3s;
}
.chat-trigger:hover { transform: scale(1.05); }
.chat-trigger img { width: 40px; position: relative; z-index: 2; }

.pulse-ring {
    position: absolute; width: 100%; height: 100%; background: var(--ared-gold); 
    border-radius: 50%; animation: pulse-ared 2.5s infinite; opacity: 0.4;
}
@keyframes pulse-ared { 0% { transform: scale(1); opacity: 0.4; } 100% { transform: scale(1.8); opacity: 0; } }

.chat-window { 
    position: absolute; bottom: 95px; right: 0; width: 380px; height: 580px;
    background: #fff; border-radius: 28px; display: flex; flex-direction: column;
    box-shadow: 0 25px 60px rgba(0,0,0,0.25); overflow: hidden;
    transform-origin: bottom right; transition: 0.5s cubic-bezier(0.19, 1, 0.22, 1);
    opacity: 0; transform: scale(0.9) translateY(30px); pointer-events: none;
}
.chat-window.show { opacity: 1; transform: scale(1) translateY(0); pointer-events: auto; }

.chat-header { background: var(--ared-teal); color: #fff; padding: 25px; display: flex; justify-content: space-between; align-items: center; }
.header-info { display: flex; align-items: center; gap: 12px; }
.status-dot { width: 10px; height: 10px; background: #22c55e; border-radius: 50%; display: block; border: 2px solid rgba(255,255,255,0.2); }
.header-name { margin: 0; font-size: 1.1rem; font-weight: 700; color: #fff; }
.header-subtitle { color: rgba(255,255,255,0.7); font-size: 0.75rem; }
.close-btn { background: none; border: none; color: #fff; font-size: 2rem; cursor: pointer; line-height: 1; opacity: 0.7; transition: 0.3s; }
.close-btn:hover { opacity: 1; }

.chat-body { flex: 1; padding: 20px; overflow-y: auto; background: #f9fafb; display: flex; flex-direction: column; gap: 15px; scroll-behavior: smooth; }

/* User & Bot Bubbles */
.chat__messages__user, .chat__messages__bot { max-width: 85%; width: auto; font-size: 0.92rem; line-height: 1.5; word-wrap: break-word; }
.chat__messages__user { align-self: flex-end; }
.chat__messages__bot { align-self: flex-start; }

.chat__messages__user p { background: var(--ared-teal); color: #fff; padding: 12px 18px; border-radius: 20px 20px 4px 20px; box-shadow: 0 4px 10px rgba(22, 81, 83, 0.2); }
.chat__messages__bot p { background: #fff; color: #1e293b; padding: 12px 18px; border-radius: 20px 20px 20px 4px; border: 1px solid #e5e7eb; box-shadow: 0 2px 5px rgba(0,0,0,0.03); }

/* Loading State */
.loading { padding: 10px 20px; display: flex; align-items: center; gap: 10px; background: #fff; border-top: 1px solid #f3f4f6; color: var(--ared-teal); font-weight: 600; font-size: 0.8rem; }
.typing-indicator span { height: 6px; width: 6px; background: var(--ared-teal); border-radius: 50%; display: inline-block; animation: bounce 1.3s infinite ease-in-out; }
.typing-indicator span:nth-child(2) { animation-delay: 0.2s; }
.typing-indicator span:nth-child(3) { animation-delay: 0.4s; }
@keyframes bounce { 0%, 80%, 100% { transform: scale(0); } 40% { transform: scale(1); } }

.chat-footer { padding: 20px; border-top: 1px solid #f1f5f9; background: #fff; }
.human-escalate { 
    width: 100%; background: #f8fafc; border: 1px solid #e2e8f0; padding: 10px; 
    border-radius: 12px; margin-bottom: 12px; font-weight: 700; color: var(--ared-teal); 
    cursor: pointer; font-size: 0.8rem; transition: 0.3s;
}
.human-escalate:hover { background: #f1f5f9; border-color: var(--ared-teal); }
.input-wrap { display: flex; background: #f3f4f6; border-radius: 16px; padding: 6px 16px; align-items: center; transition: 0.3s; border: 1px solid transparent; }
.input-wrap:focus-within { background: #fff; border-color: var(--ared-gold); box-shadow: 0 0 0 3px rgba(246, 195, 2, 0.1); }
.input-wrap input { flex: 1; border: none; background: none; padding: 12px 0; outline: none; font-size: 0.95rem; color: #1e293b; }
.input-wrap button { background: none; border: none; color: var(--ared-teal); font-size: 1.2rem; cursor: pointer; transition: 0.3s; }
.input-wrap button:hover { color: var(--ared-gold); }

/* RESPONSIVE FIXES */
@media (max-width: 992px) {
    .newsletter-card { flex-direction: column; text-align: center; gap: 25px; }
    .newsletter-field input { width: 100%; }
    .footer-grid { grid-template-columns: 1fr 1fr; }
}
@media (max-width: 600px) {
    .footer-grid { grid-template-columns: 1fr; text-align: center; }
    .footer-nav-col h4::after { left: 50%; transform: translateX(-50%); }
    .bottom-flex { flex-direction: column; gap: 15px; }
    .chat-window { width: 90vw; right: -15px; height: 80vh; }
}
</style>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        if (typeof initChatbot === "function") {
            initChatbot();
        }
    });
</script>
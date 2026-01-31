 <?php include 'includes/header.php'; ?>


  <!DOCTYPE html>
<html lang="en">
<head>
  <script src="script.js"></script>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>ARED Edge for SMEs – 30-day Trial</title>
  <style>
    
  
    
   * {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

:root {
  --dark: #0f172a; 
  --black: #000000;
  --primary: #2563eb;
  --primary-dark: #1d4ed8;
  --primary-light: #3b82f6;
  --accent: #10b981;
  --accent-dark: #059669;
  --bg: #ffffff;
  --bg-secondary: #f8fafc;
  --bg-tertiary: #f1f5f9;
  --text: #0f172a;
  --text-muted: #64748b;
  --border: #e2e8f0;
  --shadow: 0 1px 3px rgba(0,0,0,0.08);
  --shadow-lg: 0 10px 30px rgba(0,0,0,0.1);
}

/* Enhanced Outcome Pills - More Attractive & Visible */
.outcome-pill {
  background: linear-gradient(135deg, var(--primary) 0%, var(--accent) 100%);
  color: white;
  border: none;
  padding: 10px 18px;
  font-size: 14px;
  font-weight: 600;
  box-shadow: 0 4px 12px rgba(37, 99, 235, 0.25);
  transition: all 0.3s ease;
}

.outcome-pill:hover {
  transform: translateY(-2px);
  box-shadow: 0 6px 16px rgba(37, 99, 235, 0.35);
}

.outcome-pill b {
  color: #F6C302;
  font-weight: 700;
}

/* Video Embed Styling */
.video-embed {
  position: relative;
  width: 100%;
  padding-bottom: 56.25%;
  height: 0;
  overflow: hidden;
  border-radius: 12px;
  box-shadow: 0 10px 30px rgba(0,0,0,0.15);
  margin-bottom: 20px;
  border: 3px solid var(--border);
  background: var(--bg-secondary);
}

.video-embed iframe {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  border-radius: 9px;
}

body {
  font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
  line-height: 1.6;
  color: var(--text);
  background: var(--bg);
}

.container {
  max-width: 1280px;
  margin: 0 auto;
  padding: 0 40px;
}

/* Header */
.topbar {
  position: sticky;
  top: 0;
  z-index: 100;
  background: var(--bg);
  border-bottom: 1px solid var(--border);
  padding: 16px 40px;
  box-shadow: var(--shadow);
}

.topbar .container {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 10px;
  flex-wrap: wrap;
}

.brand {
  display: flex;
  align-items: center;
  gap: 12px;
  text-decoration: none;
  color: var(--text);
}

.brand-mark {
  width: 40px;
  height: 40px;
  background: linear-gradient(135deg, var(--primary), var(--accent));
  border-radius: 8px;
}

.brand-title strong {
  display: block;
  font-size: 18px;
  font-weight: 700;
  color: var(--text);
}

.brand-title span {
  font-size: 13px;
  color: var(--text-muted);
}

.top-actions {
  display: flex;
  gap: 8px;
  flex-wrap: wrap;
}

.btn {
  display: inline-block;
  padding: 10px 20px;
  background: var(--bg-tertiary);
  color: var(--text);
  text-decoration: none;
  border-radius: 8px;
  font-weight: 500;
  transition: all 0.2s;
  border: 1px solid var(--border);
  cursor: pointer;
}

.btn:hover {
  background: var(--bg-secondary);
  transform: translateY(-1px);
}

.btn.small {
  padding: 8px 14px !important; /* Padding is inside the button */
  margin: 0 2px !important;    /* Margin is outside the button (Right/Left) */
  font-size: 14px !important;
}

.btn.primary {
  background: var(--primary);
  color: white;
  border-color: var(--primary);
}

.btn.primary:hover {
  background: var(--primary-dark);
  border-color: var(--primary-dark);
}















/* Hero Section - Professional & Polished */
.hero {
  display: grid;
  grid-template-columns: 1.2fr 1fr;
  gap: 80px;
  padding: 100px 40px 80px;
  align-items: start;
  background: linear-gradient(135deg, #10172a  0%, #0f172a 100%);
}






.hero-left {
  display: flex;
  flex-direction: column;
  gap: 32px;
  padding-right: 0;
}

/* Top Badge - Eye-catching */
.pill {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  padding: 10px 20px;
  background: linear-gradient(135deg, var(--primary) 0%, var(--accent) 100%);
  color: white;
  border-radius: 30px;
  font-size: 14px;
  font-weight: 600;
  margin-bottom: 0;
  border: none;
  box-shadow: 0 4px 12px rgba(37, 99, 235, 0.2);
  align-self: flex-start;
}

.pill b {
  color: #F6C302;
}

/* Headline - Strong & Clear */
h1 {
  font-size: clamp(36px, 5vw, 56px);
  line-height: 1.1;
  margin-bottom: 0;
  color: var(--text);
  font-weight: 800;
  letter-spacing: -0.02em;
}

/* Subheadline - Readable & Spaced */
.subhead {
  font-size: 20px;
  line-height: 1.7;
  margin-bottom: 0;
  color: var(--text-muted);
  padding-right: 0;
  max-width: 580px;
}

/* Visual Proof - Images First (before CTAs) */
.imgstrip {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 20px;
  margin: 0;
  order: -1; /* This moves images AFTER the subhead but BEFORE CTAs */
}

.img {
  position: relative;
  background: var(--bg-tertiary);
  border: 2px solid var(--border);
  border-radius: 16px;
  height: 220px;
  overflow: hidden;
  box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
  transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.img:hover {
  transform: translateY(-4px);
  box-shadow: 0 12px 32px rgba(0, 0, 0, 0.12);
}

.img img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

/* Call-to-Actions - Clear Hierarchy */
.hero-ctas {
  display: flex;
  gap: 14px;
  flex-wrap: wrap;
  margin-bottom: 0;
}

.hero-ctas .btn {
  padding: 14px 28px;
  font-size: 16px;
  font-weight: 600;
  border-radius: 10px;
  transition: all 0.3s ease;
}

.hero-ctas .btn.primary {
  background: var(--primary);
  color: white;
  box-shadow: 0 4px 14px rgba(37, 99, 235, 0.3);
}

.hero-ctas .btn.primary:hover {
  background: var(--primary-dark);
  transform: translateY(-2px);
  box-shadow: 0 6px 20px rgba(37, 99, 235, 0.4);
}

/* Outcome Pills - Visual Benefits */
.hero-note {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  gap: 12px;
  margin-bottom: 0;
  padding: 24px;
  background: rgba(37, 99, 235, 0.04);
  border-radius: 12px;
  border: 1px solid rgba(37, 99, 235, 0.1);
}

.hero-note .pill {
  margin: 0;
  background: white;
  color: var(--text);
  border: 1px solid var(--border);
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
  padding: 12px 16px;
  font-size: 13px;
  justify-content: center;
  text-align: center;
}

.hero-note .pill:hover {
  transform: translateY(-2px);
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
  border-color: var(--primary);
}

.hero-note .pill b {
  display: block;
  color: var(--primary);
  margin-bottom: 4px;
  font-size: 14px;
}

/* Fine Print - Subtle but Present */
.muted {
  color: var(--text-muted);
  font-size: 15px;
  padding: 16px 20px;
  background: rgba(100, 116, 139, 0.05);
  border-left: 3px solid var(--primary);
  border-radius: 8px;
  line-height: 1.6;
  font-style: italic;
  margin-top: 0;
}

/* Right Side - Video & Card */
.hero-right {
  display: flex;
  flex-direction: column;
  gap: 28px;
  position: sticky;
  top: 100px;
}

/* Video Embed - Premium Look */
.video-embed {
  position: relative;
  width: 100%;
  padding-bottom: 56.25%;
  height: 0;
  overflow: hidden;
  border-radius: 16px;
  box-shadow: 0 12px 40px rgba(0, 0, 0, 0.15);
  margin-bottom: 0;
  border: 3px solid white;
  background: var(--bg-secondary);
}

.video-embed iframe {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  border-radius: 13px;
}

/* Hero Card - Clean & Organized */
.hero-card {
  background: white;
  border: 1px solid var(--border);
  border-radius: 20px;
  padding: 36px;
  box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
  margin-top: 0;
}

.hero-card h2 {
  font-size: 26px;
  margin-bottom: 24px;
  color: var(--text);
  font-weight: 700;
  line-height: 1.3;
}

.kpis {
  display: flex;
  flex-direction: column;
  gap: 14px;
  margin-bottom: 28px;
}

.kpi {
  padding: 18px;
  background: var(--bg-secondary);
  border-radius: 12px;
  border: 1px solid var(--border);
  transition: all 0.3s ease;
}

.kpi:hover {
  background: white;
  border-color: var(--primary);
  transform: translateX(4px);
  box-shadow: 0 4px 12px rgba(37, 99, 235, 0.1);
}

.kpi strong {
  display: block;
  margin-bottom: 8px;
  color: var(--text);
  font-size: 17px;
  font-weight: 700;
}

.kpi span {
  display: block;
  font-size: 14px;
  color: var(--text-muted);
  line-height: 1.5;
}

.tag {
  display: inline-block;
  margin-top: 10px;
  padding: 6px 12px;
  background: linear-gradient(135deg, rgba(37, 99, 235, 0.15), rgba(16, 185, 129, 0.15));
  border-radius: 20px;
  font-size: 12px;
  font-weight: 700;
  color: var(--primary);
  text-transform: uppercase;
  letter-spacing: 0.5px;
}

/* Responsive Adjustments */
@media (max-width: 968px) {
  .hero {
    grid-template-columns: 1fr;
    gap: 50px;
    padding: 60px 30px;
  }
  
  .hero-right {
    position: static;
  }
  
  .hero-note {
    grid-template-columns: 1fr;
  }
  
  .imgstrip {
    grid-template-columns: 1fr;
  }
}











































































/* Sections */
section {
  padding: 80px 40px;
  border-top: 1px solid var(--border);
}

.section-title {
  max-width: 800px;
  margin: 0 auto 48px;
  text-align: center;
}

.section-title h2 {
  font-size: 36px;
  margin-bottom: 16px;
  color: var(--text);
  font-weight: 700;
}

.section-title p {
  font-size: 18px;
  color: var(--text-muted);
}

/* Cards Grid */
.cards {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
  gap: 24px;
}

.card {
  background: var(--bg-secondary);
  border: 1px solid var(--border);
  border-radius: 16px;
  padding: 32px;
  transition: all 0.3s;
}

.card:hover {
  box-shadow: var(--shadow-lg);
  transform: translateY(-4px);
}

.icon {
  font-size: 40px;
  margin-bottom: 16px;
}

.card h3 {
  font-size: 20px;
  margin-bottom: 12px;
  color: var(--text);
}

.card p {
  color: var(--text-muted);
  line-height: 1.6;
}

/* Timeline */
.timeline {
  max-width: 800px;
  margin: 0 auto;
}

.step {
  display: flex;
  gap: 24px;
  margin-bottom: 40px;
  padding-bottom: 40px;
  border-bottom: 1px solid var(--border);
}

.step:last-child {
  border: none;
  margin-bottom: 0;
  padding-bottom: 0;
}

.num {
  flex-shrink: 0;
  width: 48px;
  height: 48px;
  background: linear-gradient(135deg, var(--primary), var(--accent));
  color: white;
  border-radius: 12px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-weight: 700;
  font-size: 20px;
}

.step h3 {
  font-size: 20px;
  margin-bottom: 8px;
  color: var(--text);
}

.step p {
  color: var(--text-muted);
}

/* Pricing */
.pricing {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 32px;
  max-width: 1000px;
  margin: 0 auto;
}

.price-card {
  background: var(--bg-secondary);
  border: 1px solid var(--border);
  border-radius: 16px;
  padding: 32px;
  box-shadow: var(--shadow);
}

.price-card h3 {
  font-size: 22px;
  margin-bottom: 20px;
  color: var(--text);
}

.price-row {
  display: flex;
  justify-content: space-between;
  padding: 12px 0;
  align-items: center;
}

.divider {
  height: 1px;
  background: var(--border);
  margin: 8px 0;
}

.range {
  width: 100%;
  margin: 16px 0;
  height: 8px;
  border-radius: 4px;
  background: var(--bg-tertiary);
  outline: none;
  -webkit-appearance: none;
}

.range::-webkit-slider-thumb {
  -webkit-appearance: none;
  width: 20px;
  height: 20px;
  border-radius: 50%;
  background: var(--primary);
  cursor: pointer;
}

.estimate {
  background: linear-gradient(135deg, rgba(37, 99, 235, 0.1), rgba(16, 185, 129, 0.1));
  padding: 20px;
  border-radius: 12px;
  text-align: center;
}

.estimate strong {
  display: block;
  font-size: 32px;
  color: var(--primary);
  margin-bottom: 4px;
}

/* Proof */
.proof-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
  gap: 16px;
  margin-bottom: 32px;
}

.proof-card {
  background: var(--bg-secondary);
  border: 1px solid var(--border);
  border-radius: 12px;
  padding: 20px;
}

.proof-card strong {
  display: block;
  margin-bottom: 6px;
  color: var(--text);
}

.proof-card span {
  color: var(--text-muted);
  font-size: 14px;
}

.imgstrip {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 16px;
  margin-bottom: 16px;
}

.img {
  position: relative;
  background: var(--bg-tertiary);
  border: 2px solid var(--border);
  border-radius: 12px;
  height: 200px;
  display: flex;
  align-items: center;
  justify-content: center;
}

.overlay {
  padding: 12px 20px;
  background: rgba(37, 99, 235, 0.9);
  color: white;
  border-radius: 8px;
  font-weight: 600;
}

/* Form */
.form-wrap {
  max-width: 800px;
  margin: 0 auto;
  background: var(--bg-secondary);
  border: 1px solid var(--border);
  border-radius: 16px;
  padding: 48px;
  box-shadow: var(--shadow-lg);
}

.form-head h2 {
  font-size: 32px;
  margin-bottom: 12px;
  color: var(--text);
}

.form-head p {
  color: var(--text-muted);
  margin-bottom: 32px;
}

.fields {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 20px;
  margin-bottom: 20px;
}

label {
  display: block;
  margin-bottom: 8px;
  font-weight: 600;
  color: var(--text);
}

.input,
select,
textarea {
  width: 100%;
  padding: 12px 16px;
  border: 1px solid var(--border);
  border-radius: 8px;
  font-size: 15px;
  background: var(--bg);
  color: var(--text);
  transition: all 0.2s;
}

.input:focus,
select:focus,
textarea:focus {
  outline: none;
  border-color: var(--primary);
  box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
}

textarea {
  resize: vertical;
  min-height: 100px;
}

.checks {
  display: grid;
  gap: 12px;
}

.check {
  display: flex;
  gap: 12px;
  padding: 14px;
  background: var(--bg);
  border: 1px solid var(--border);
  border-radius: 8px;
  cursor: pointer;
  transition: all 0.2s;
}

.check:hover {
  background: var(--bg-secondary);
  border-color: var(--primary);
}

.check input[type="checkbox"] {
  width: 20px;
  height: 20px;
  accent-color: var(--primary);
}

.check div {
  flex: 1;
}

.check span {
  display: block;
  font-size: 13px;
  color: var(--text-muted);
}

.form-actions {
  display: flex;
  gap: 12px;
  margin-top: 24px;
}

.fineprint {
  margin-top: 24px;
  padding-top: 24px;
  border-top: 1px solid var(--border);
  font-size: 13px;
  color: var(--text-muted);
}

/* Footer */
footer {
  background: var(--bg-secondary);
  border-top: 1px solid var(--border);
  padding: 48px 40px;
  margin-top: 80px;
}

.footgrid {
  max-width: 1280px;
  margin: 0 auto;
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 24px;
  flex-wrap: wrap;
}

.whats {
  padding: 12px 24px;
  background: var(--accent);
  color: white;
  text-decoration: none;
  border-radius: 8px;
  font-weight: 600;
  transition: all 0.2s;
}

.whats:hover {
  background: var(--accent-dark);
  transform: translateY(-2px);
}

/* FAQ Section Styles */
#faq {
  padding: 80px 40px;
  background-color: #f8fafc;
}

/* Responsive */
@media (max-width: 968px) {
  .container {
    padding: 0 30px;
  }

  .topbar {
    padding: 16px 30px;
  }

  .hero {
    grid-template-columns: 1fr;
    gap: 40px;
    padding: 60px 30px;
  }

  .hero-left {
    padding-right: 0;
  }

  .subhead {
    padding-right: 0;
  }

  .hero-note {
    padding-right: 0;
  }

  .muted {
    padding-right: 0;
  }

  .pricing {
    grid-template-columns: 1fr;
  }

  .fields {
    grid-template-columns: 1fr;
  }

  h1 {
    font-size: 36px;
  }

  .form-wrap {
    padding: 32px 24px;
  }

  section {
    padding: 60px 30px;
  }

  footer {
    padding: 48px 30px;
  }

  #faq {
    padding: 60px 30px;
  }
}

@media (max-width: 640px) {
  .container {
    padding: 0 20px;
  }

  .topbar {
    padding: 16px 20px;
  }

  .topbar .container {
    flex-direction: column;
    align-items: flex-start;
  }

  .top-actions {
    width: 100%;
    gap: 6px;
  }

  .btn.small {
    flex: 1;
    text-align: center;
    padding: 8px 10px;
    font-size: 13px;
  }

  .hero {
    padding: 40px 20px;
  }

  section {
    padding: 60px 20px;
  }

  footer {
    padding: 40px 20px;
  }

  #faq {
    padding: 60px 20px;
  }
}






    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    



































.top-actions {
  display: flex !important;
  justify-content: flex-end !important; /* Pushes the group to the right */
  gap: 4px !important;                 /* This controls the actual space */
  width: auto !important;               /* Prevents the nav from stretching */
}

.top-actions .btn {
  margin: 0 !important;                 /* Removes any hidden side margins */
}



.hero h1 {
  color: #ffffff; /* white text */
}



























</style>

</head>
<body>
  <div class="container">
    <section class="topbar" aria-label="Top navigation">
      <a class="brand" href="#top">
        <div class="brand-mark" aria-hidden="true"></div>
        <div class="brand-title">
          <strong>ARED Edge for SMEs</strong>
          <span>30‑day trial • Rwanda &amp; Uganda</span>
        </div>
      </a>
      <nav class="top-actions" aria-label="Primary actions">
        <a class="btn small" href="#faq">FAQ</a>
        <a class="btn small" href="#pricing">Pricing after trial</a>
        <a class="btn small" href="https://wa.me/250787664436?text=Hi%20ARED%2C%20I%27m%20interested%20in%20the%2030-day%20SME%20trial.%20Can%20we%20talk%3F" target="_blank" rel="noopener">WhatsApp</a>
        <a class="btn primary small" href="#apply">Start the 30‑day trial</a>
      </nav>
</section>

    <main id="top">
      <div class="hero" role="region" aria-label="Hero">
        <div class="hero-left">
          <div class="pill" aria-label="Offer summary">
            <b>Free 30‑day trial</b> • we install in ~2 hours • no setup fee
          </div>

          <h1>Still Running Your Business the Hard Way?</h1>

          <p class="subhead">
            Switch to one smart device that powers your Wi-Fi, apps, cameras, and ads. No upfront costs. Start your free 30-day trial and simplify everything.
          </p>

          <div class="imgstrip" style="margin-top: 24px;">
            <div class="img"><img src="assets/IMAGES/sme/image1.jpeg" alt="ARED Edge Installation" style="width:100%; height:100%; object-fit:cover; border-radius:12px;"></div>
            <div class="img"><img src="assets/IMAGES/sme/image2.jpeg" alt="ARED Edge Dashboard" style="width:100%; height:100%; object-fit:cover; border-radius:12px;"></div>
          </div>

          <div class="hero-ctas">
            <a class="btn primary" href="#apply">Get the 30‑day trial</a>
            <a class="btn" href="#how">How it works</a>
            <a class="btn" href="https://wa.me/250787664436?text=Hi%20ARED%2C%20I%27m%20interested%20in%20the%2030-day%20SME%20trial.%20My%20business%20type%20is%20____.%20My%20location%20is%20____.%20" target="_blank" rel="noopener">Chat on WhatsApp</a>
          </div>

          <div class="hero-note">
  <span class="pill outcome-pill"><b>Outcome #1:</b> One hardware for many uses</span>
  <span class="pill outcome-pill"><b>Outcome #2:</b> Works offline</span>
  <span class="pill outcome-pill"><b>Outcome #3:</b> No downtime (offline + online)</span>
  <span class="pill outcome-pill"><b>Bonus:</b> AI analytics across apps</span>
</div>

          <p class="muted" style="margin-top:14px; max-width:72ch;">
            (Yes, we know you're tired of buying separate "systems" that don't talk to each other. This is the part where ARED politely says: "Let's stop doing that.")
          </p>
        </div>

        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        <aside class="hero-right" aria-label="One-minute explainer">
  <div class="media">
    <div class="video-embed">
      <iframe 
        width="100%" 
        height="315" 
        src="https://www.youtube.com/embed/jNJSnF4yiHw" 
        title="ARED Edge for SMEs Demo" 
        frameborder="0" 
        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
        allowfullscreen
        style="border-radius: 12px;">
      </iframe>
    </div>
  </div>

          <div class="hero-card">
            <h2>What you'll test in the trial</h2>
            <div class="kpis" role="list">
              <div class="kpi" role="listitem">
                <strong>Any app in the App Store</strong>
                <span>Activate what fits your business (free for 30 days).</span>
                <span class="tag">Full access • no extra cost</span>
              </div>
              <div class="kpi" role="listitem">
                <strong>Offline + Online resilience</strong>
                <span>Keep operating when connectivity is weak.</span>
              </div>
              <div class="kpi" role="listitem">
                <strong>Local data ownership</strong>
                <span>Data stored &amp; processed on‑site (not in the cloud).</span>
              </div>
              <div class="kpi" role="listitem">
                <strong>Unified analytics</strong>
                <span>One dashboard shows what to improve to make more money.</span>
              </div>
            </div>
            <a class="btn primary" href="#apply" style="width:100%; margin-top:2px;">Start trial request</a>
          </div>
        </aside>
      
      
      
      
      
      
      
      
      
      
      
      
      
      
      
      
      
      
      
      
      
      
      
      
      
      
      
      
      
      
      
      
      
      
      
      
      
      
      
      
      
      
      
      
      
      
      
      
      
      
      
      
      
      
      
      
      </div>

      
      
      
      
      
      
      
      
      
      
      
      
      
      
      
      
      
      
      
      
      
      
      
      
      
      
      
      
      
      
      
      
      
      
      
      
      
      <section aria-labelledby="why-title">
        <div class="section-title">
          <h2 id="why-title">Why SMEs choose Edge (instead of "random apps everywhere")</h2>
          <p>
            Most SMEs already have Wi‑Fi, a POS, maybe cameras — but they're separate, fragile, and don't produce clear business insights.
            ARED makes the system <b>one</b>: one box, one dashboard, one place to activate apps.
          </p>
        </div>

        <div class="cards" role="list">
          <div class="card" role="listitem">
            <div class="icon" aria-hidden="true">🏪</div>
            <h3>Stop buying "one device per problem"</h3>
            <p>Wi‑Fi router here, POS tablet there, camera NVR somewhere… then someone asks "why is it not working?" and everyone points fingers. Avoid the chaos: one Edge box runs it all.</p>
          </div>
          <div class="card" role="listitem">
            <div class="icon" aria-hidden="true">🔒</div>
            <h3>Your data stays in your business</h3>
            <p>Data is stored and processed locally. That means better privacy, faster response, and less dependence on unstable internet.</p>
          </div>
          <div class="card" role="listitem">
            <div class="icon" aria-hidden="true">📈</div>
            <h3>Analytics that actually help revenue</h3>
            <p>Instead of "a bunch of dashboards," ARED combines signals from apps and helps you see what to fix: queue time, sales trends, busy hours, repeat customers, Wi‑Fi usage, and more.</p>
          </div>
        </div>
      </section>

      <section id="how" aria-labelledby="how-title">
        <div class="section-title">
          <h2 id="how-title">How the 30‑day trial works (simple)</h2>
          <p>
            You don't need to be technical. We bring the box, install it, show your team the dashboard, and you test what matters.
          </p>
        </div>

        <div class="timeline" role="list">
          <div class="step" role="listitem">
            <div class="num">1</div>
            <div>
              <h3>Request the trial</h3>
              <p>Send your details (name, business, type, location). A sales rep confirms eligibility (SMEs only) and schedules an install.</p>
            </div>
          </div>
          <div class="step" role="listitem">
            <div class="num">2</div>
            <div>
              <h3>We install in ~2 hours</h3>
              <p>You need internet. You don't need a router. For big sites, you may need a switch/repeaters (you can buy those yourself). Power backup is optional but recommended.</p>
            </div>
          </div>
          <div class="step" role="listitem">
            <div class="num">3</div>
            <div>
              <h3>Activate any apps you want (free for 30 days)</h3>
              <p>Wi‑Fi management, POS &amp; order management, AI cameras, queues, and more. Pick what fits your business — not what fits our mood.</p>
            </div>
          </div>
          <div class="step" role="listitem">
            <div class="num">4</div>
            <div>
              <h3>Day 30: decide</h3>
              <p>If you want to continue, you keep the system and start your subscription. If not, we recover the box and your trial ends (no drama).</p>
            </div>
          </div>
          <div class="step" role="listitem">
            <div class="num">5</div>
            <div>
              <h3>You pay after you've used it</h3>
              <p>No upfront fees. After the trial, billing is monthly and billed at month‑end — because trust is built with proof, not promises.</p>
            </div>
          </div>
        </div>
      </section>

      <section aria-labelledby="apps-title">
        <div class="section-title">
          <h2 id="apps-title">The App Store: choose outcomes, not "random apps"</h2>
          <p>
            You start with what you need now — and add more later. Like upgrading a business, not buying a pile of gadgets.
          </p>
        </div>

        <div class="cards" role="list">
          <div class="card" role="listitem">
            <div class="icon" aria-hidden="true">📶</div>
            <h3>Wi‑Fi &amp; customer network</h3>
            <p>Manage access, users, speed, and reliability. Know when usage spikes and where coverage needs improvement.</p>
          </div>
          <div class="card" role="listitem">
            <div class="icon" aria-hidden="true">🧾</div>
            <h3>POS &amp; operations</h3>
            <p>Orders, tables, receipts (including EBM integrations where relevant), and a clear view of sales patterns.</p>
          </div>
          <div class="card" role="listitem">
            <div class="icon" aria-hidden="true">🎥</div>
            <h3>AI cameras &amp; security</h3>
            <p>Local processing + smart analytics (where allowed). Better visibility without sending your video to the cloud.</p>
          </div>
        </div>

        <div class="card" style="margin-top:16px; grid-column: 1/-1;">
          <h3 style="margin-bottom:6px;">What makes this different?</h3>
          <p>
            Traditional setups make you buy separate systems (and separate problems). ARED makes the Edge box the "standard platform."
            Partners can sell repeatable solutions, and you keep customers longer because everything stays stable and upgradeable.
          </p>
        </div>
      </section>

      
      
      
      <section id="pricing" aria-labelledby="pricing-title">
        <div class="section-title">
          <h2 id="pricing-title">Pricing after the trial (transparent, but not scary)</h2>
          <p>
            During the trial you can test everything. After the trial, you pay only for what you keep.
            Typical SME pricing is app‑based (start small, scale up).
          </p>
        </div>

        <div class="pricing">
          <div class="price-card" aria-label="Simple pricing summary">
            <h3>Simple plan logic</h3>
            <div class="price-row"><span>Wi‑Fi Management System</span><span><b>$30</b>/month</span></div>
            <div class="divider"></div>
            <div class="price-row"><span>Add an app (average)</span><span><b>+$20</b>/app/month</span></div>
            <div class="divider"></div>
            <div class="price-row"><span>All‑apps bundle</span><span><b>$100</b>/month</span></div>
            <div class="divider"></div>
            <div class="price-row"><span>Edge Gateway hardware for SMEs</span><span><b>Included</b> (no purchase)</span></div>
      </section>    
            
            
            
            
            
            
            
            
            
            
            
            
            
            
            
            
            
            
            
            
            
            
            
            
            
            
            
            
            
            
            
            
            
            
            
            
            
            
  <section id="apply" aria-labelledby="apply-title">
   <div class="form-wrap" role="region" aria-label="Trial application form">
    <div class="form-head">
      <h2 id="apply-title">Request your 30‑day trial</h2>
      <p>
        This page is for SMEs (Rwanda & Uganda). Government & large enterprise get quotation-based proposals.
        If you’re not sure, apply anyway — we’ll guide you.
      </p>
    </div>

    <form id="trialForm" action="send-mail.php" method="POST">
      <input type="hidden" name="form_type" value="SME 30-Day Trial Request">

      <div class="fields">
        <div>
          <label for="fullName">Full name *</label>
          <input class="input" id="fullName" name="full_name" placeholder="Enter your name" required>
        </div>
        <div>
          <label for="company">Company name *</label>
          <input class="input" id="company" name="company_name" placeholder="Your business name" required>
        </div>

        <div>
          <label for="phone">Phone / WhatsApp *</label>
          <input class="input" id="phone" name="phone_number" placeholder="+250…" required>
        </div>
        <div>
          <label for="email">Email</label>
          <input class="input" id="email" name="email" placeholder="name@company.com" type="email">
        </div>

        <div>
          <label for="smeType">SME type *</label>
          <select id="smeType" name="sme_type" required>
            <option value="" selected disabled>Select SME type</option>
            <option>Hotels</option>
            <option>Restaurant/Coffee Shop</option>
            <option>Outdoor Kiosk</option>
            <option>Coworking space</option>
            <option>Universities</option>
            <option>Retail Malls & Shopping Centers</option>
            <option>Smart Cities</option>
            <option>Salons & Spas</option>
            <option>Hospitals</option>
            <option>Public Location</option>
            <option>Others</option>
          </select>
        </div>

        <div>
          <label for="location">Location (District / City) *</label>
          <input class="input" id="location" name="location" placeholder="e.g., Kigali, Rubavu, Huye…" required>
        </div>

        <div>
          <label for="mainGoal">Your main goal (pick one) *</label>
          <select id="mainGoal" name="main_goal" required>
            <option value="" selected disabled>Select your main goal</option>
            <option>Better Wi‑Fi & customer experience</option>
            <option>Increase sales & improve operations (POS)</option>
            <option>Security & monitoring (cameras)</option>
            <option>Reduce downtime / improve reliability</option>
            <option>Business analytics & decision-making</option>
          </select>
        </div>

        <div>
          <label for="internet">Do you have internet on site? *</label>
          <select id="internet" name="internet_status" required>
            <option value="" selected disabled>Select one</option>
            <option>Yes</option>
            <option>No (not yet)</option>
            <option>Sometimes / unstable</option>
          </select>
        </div>
      </div>

      <div style="margin-top:14px;">
        <label>Apps you want to test (optional)</label>
        <div class="checks">
          <label class="check">
            <input type="checkbox" name="apps[]" value="Wi-Fi Management">
            <div>Wi‑Fi Management <span>Manage users, access, and coverage.</span></div>
          </label>
          <label class="check">
            <input type="checkbox" name="apps[]" value="POS & Orders">
            <div>POS & Orders <span>Sales, tables, order flow, receipts.</span></div>
          </label>
          <label class="check">
            <input type="checkbox" name="apps[]" value="AI Cameras">
            <div>AI Cameras <span>On-site processing + smart insights.</span></div>
          </label>
          <label class="check">
            <input type="checkbox" name="apps[]" value="Queue System">
            <div>Queue System <span>Reduce waiting time, serve faster.</span></div>
          </label>
          <label class="check">
            <input type="checkbox" name="apps[]" value="Analytics Dashboard">
            <div>Analytics Dashboard <span>Unified insights across apps.</span></div>
          </label>
        </div>
      </div>

      <div style="margin-top:14px;">
        <label for="note">Any notes (optional)</label>
        <textarea id="note" name="user_notes" placeholder="Example: site size, number of staff, etc."></textarea>
      </div>

      <div class="form-actions">
        <button class="btn primary" type="submit">Submit trial request</button>
        <a class="btn" href="https://wa.me/250787664436?text=Hi%20ARED..." target="_blank">Or WhatsApp us</a>
      </div>

      <div class="fineprint">
        By submitting, you agree ARED may contact you to schedule installation and support the trial.
      </div>
    </form>
  </div>
</section> 

<section id="faq" aria-labelledby="faq-title">
  <div class="container">
    <div class="section-title">
      <h2 id="faq-title">FAQ (the honest version)</h2>
      <p>Short answers. No corporate poetry.</p>
    </div>

    <div class="cards" role="list">
      <div class="card" role="listitem">
        <h3>Do I need to buy hardware?</h3>
        <p>No for SMEs in this program. We install the Edge box for the trial. If you continue, we keep it installed as part of your subscription.</p>
      </div>

      <div class="card" role="listitem">
        <h3>Do I need internet?</h3>
        <p>Yes. ARED is offline‑first for resilience, but you still need internet for connectivity, updates, and some services.</p>
      </div>

      <div class="card" role="listitem">
        <h3>What if my place is big?</h3>
        <p>You might need extra network gear (switch/repeaters). We’ll advise you. Small sites usually need nothing extra.</p>
      </div>

      <div class="card" role="listitem">
        <h3>What happens on day 30?</h3>
        <p>You decide. Continue with a monthly subscription (pay only for apps you keep), or we recover the box and the trial ends.</p>
      </div>

      <div class="card" role="listitem">
        <h3>Is it complicated to use?</h3>
        <p>No. We install, create your dashboard account, and train your team how to activate apps and read analytics.</p>
      </div>

      <div class="card" role="listitem">
        <h3>Which countries do you cover?</h3>
        <p>Rwanda and Uganda for this trial program. Other countries require separate arrangements.</p>
      </div>
    </div>
  </div>

</section>






<?php include 'includes/footer.php'; ?>
<?php include 'includes/header.php'; ?>
<link rel="stylesheet" href="shiriki-edge.css">
<script src="script.js"></script>

<main class="shiriki-edge-main">
    <section class="hero-section">
        <div class="wave-container">
            <svg class="custom-wave" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none" viewBox="0 0 1440 150">
                <path class="wave-color" d="M 0 26.1978 C 275.76 83.8152 430.707 65.0509 716.279 25.6386 C 930.422 -3.86123 1210.32 -3.98357 1439 9.18045 C 2072.34 45.9691 2201.93 62.4429 2560 26.198 V 172.199 L 0 172.199 V 26.1978 Z">
                    <animate repeatCount="indefinite" fill="freeze" attributeName="d" dur="10s" values="M0 25.9086C277 84.5821 433 65.736 720 25.9086C934.818 -3.9019 1214.06 -5.23669 1442 8.06597C2079 45.2421 2208 63.5007 2560 25.9088V171.91L0 171.91V25.9086Z; M0 86.3149C316 86.315 444 159.155 884 51.1554C1324 -56.8446 1320.29 34.1214 1538 70.4063C1814 116.407 2156 188.408 2560 86.315V232.317L0 232.316V86.3149Z; M0 53.6584C158 11.0001 213 0 363 0C513 0 855.555 115.001 1154 115.001C1440 115.001 1626 -38.0004 2560 53.6585V199.66L0 199.66V53.6584Z; M0 25.9086C277 84.5821 433 65.736 720 25.9086C934.818 -3.9019 1214.06 -5.23669 1442 8.06597C2079 45.2421 2208 63.5007 2560 25.9088V171.91L0 171.91V25.9086Z"></animate>
                </path>
            </svg>
        </div>

        <div class="container hero-flex">
            <div class="hero-content">
                <h1 class="hero-title">At ARED, we're all about supercharging SMEs with digital magic!</h1>
                <p class="hero-description">Dive into our toolbox of apps designed to make your business smoother, smarter, and more savings-savvy. It's time to tackle those challenges head-on and leap ahead in the market race.</p>
                <div class="hero-actions">
                    <a href="SME-promo.php" class="btn-primary">Demo/Free Trial</a>
                    <button id="btnOpenModal" class="btn-secondary">Become a Partner</button>
                </div>
            </div>

            <div class="hero-image-container">
                <img src="assets/IMAGES/shiriki-edge/Group-18659-1536x1214.png.webp" alt="Shiriki Edge Device" class="img-responsive">
            </div>
        </div>
    </section>

    <div id="partnerModal" class="modal-overlay">
        <div class="modal-card">
            <span class="modal-close">&times;</span>
            <h2>Become a Partner</h2>
            <p>Fill out the form below to get started</p>
            <form id="partnerForm" class="custom-form">
                <div class="form-group-row">
                    <input type="text" placeholder="First Name" required>
                    <input type="text" placeholder="Last Name" required>
                </div>
                <input type="email" placeholder="Business Email" required>
                <input type="tel" placeholder="Phone Number">
                <button type="submit" class="btn-primary full-width">Submit Application</button>
            </form>
        </div>
    </div>

    <section class="services-header">
        <div class="container">
            <h2 class="section-title">Our services include:</h2>
        </div>
    </section>

    <section class="services-grid">
        <div class="container">
            <div class="grid-wrapper">
                <div class="service-card">
                    <div class="service-icon-wrap">
                        <img src="assets/IMAGES/marketplace/path1.svg" alt="Token Authentication" class="service-icon">
                    </div>
                    <div class="service-info">
                        <h3>Token/QR Code authentication</h3>
                        <p>This allows customers to easily connect to the WiFi network using a unique code or QR scan.</p>
                    </div>
                </div>
                <div class="service-card">
                    <div class="service-icon-wrap">
                        <img src="assets/IMAGES/marketplace/Digital-Marketplace.svg" alt="Custom Captive Portal" class="service-icon">
                    </div>
                    <div class="service-info">
                        <h3>Custom Captive Portal</h3>
                        <p>Our captive portal can be fully customized to match your brand and provide a seamless user experience.</p>
                    </div>
                </div>
                <div class="service-card">
                    <div class="service-icon-wrap">
                        <img src="assets/IMAGES/marketplace/explore-deploy.svg" alt="Wifi App" class="service-icon">
                    </div>
                    <div class="service-info">
                        <h3>Wifi App</h3>
                        <p>Our mobile app allows customers to easily connect to the WiFi network and access additional features.</p>
                    </div>
                </div>
                <div class="service-card">
                    <div class="service-icon-wrap">
                        <img src="assets/IMAGES/marketplace/obj-1.svg" alt="Offline App Download" class="service-icon">
                    </div>
                    <div class="service-info">
                        <h3>Offline app download</h3>
                        <p>Our system allows customers to download apps offline, providing a better user experience and saving data costs.</p>
                    </div>
                </div>
                <div class="service-card">
                    <div class="service-icon-wrap">
                        <img src="assets/IMAGES/marketplace/obj2.svg" alt="Detail Analytics" class="service-icon">
                    </div>
                    <div class="service-info">
                        <h3>Detail Analytics</h3>
                        <p>Our system provides detailed analytics on usage and performance, allowing you to gain valuable insights.</p>
                    </div>
                </div>
                <div class="service-card">
                    <div class="service-icon-wrap">
                        <img src="assets/IMAGES/marketplace/rocket1.svg" alt="Security Camera Solution" class="service-icon">
                    </div>
                    <div class="service-info">
                        <h3>Security Camera Solution</h3>
                        <p>We also offer a security camera solution that can be integrated with our WiFi system.</p>
                    </div>
                </div>
                <div class="service-card">
                    <div class="service-icon-wrap">
                        <img src="assets/IMAGES/tech/dots.svg" alt="Offline Video Games" class="service-icon">
                    </div>
                    <div class="service-info">
                        <h3>Offline video games</h3>
                        <p>Our system allows customers to download video games offline, providing a better user experience.</p>
                    </div>
                </div>
                <div class="service-card">
                    <div class="service-icon-wrap">
                        <img src="assets/IMAGES/marketplace/path1.svg" alt="Loyalty Program" class="service-icon">
                    </div>
                    <div class="service-info">
                        <h3>Loyalty program</h3>
                        <p>Our loyalty program allows businesses to reward customers for repeat visits and encourage retention.</p>
                    </div>
                </div>
                <div class="service-card">
                    <div class="service-icon-wrap">
                        <img src="assets/IMAGES/marketplace/obj2.svg" alt="Advertisement Engine" class="service-icon">
                    </div>
                    <div class="service-info">
                        <h3>Advertisement engine</h3>
                        <p>Our advertisement engine allows businesses to create and display ads on their captive portal.</p>
                    </div>
                </div>
                <div class="service-card">
                    <div class="service-icon-wrap">
                        <img src="assets/IMAGES/marketplace/path1.svg" alt="Feedback/Rating" class="service-icon">
                    </div>
                    <div class="service-info">
                        <h3>feedback/rating</h3>
                        <p>Our feedback and rating system allows businesses to gather customer feedback and improve experience.</p>
                    </div>
                </div>
                <div class="service-card">
                    <div class="service-icon-wrap">
                        <img src="assets/IMAGES/marketplace/obj-1.svg" alt="Promotion" class="service-icon">
                    </div>
                    <div class="service-info">
                        <h3>promotion</h3>
                        <p>Our Promotion system allows businesses to advertise their brands and improve global presence.</p>
                    </div>
                </div>
            </div> </div>
    </section>

    <section class="services-summary">
        <div class="container">
            <p class="summary-text">
                Our B2B clients enjoy seamless access to our services through an intuitive dashboard, while end-users can connect to the WiFi network through a captive portal or our mobile app. With ARED, dive into our comprehensive suite of applications designed to optimize your business processes, boost your strategic insights, and elevate your cost efficiency. Seize the chance to tackle your challenges head-on and accelerate your advancement in the competitive arena. Prepare for expansion with ARED!
            </p>
        </div>
    </section>


    <section class="industry-intro">
     <div class="container">
        <h2 class="industry-heading">
            For the industry section: ARED is fully attuned to the diverse needs and obstacles that different sectors face in their journey towards digital transformation. To cater to these unique requirements, we present a selection of adaptable solutions, meticulously designed to align with your business's specific needs. Our comprehensive suite of digital applications is perfectly suited for:
        </h2>
     </div>
    </section>



    <section class="industry-grid">
    <div class="container">
        <div class="industry-wrapper">
            <div class="industry-card">
                <div class="industry-icon-wrap">
                    <img src="assets/IMAGES/tech/hotel-booking.webp" alt="Hotels" class="industry-icon">
                </div>
                <h3>Hotels, Restaurants, Cafes</h3>
            </div>

            <div class="industry-card">
                <div class="industry-icon-wrap">
                    <img src="assets/IMAGES/marketplace/obj-1.svg" alt="Outdoor Kiosk" class="industry-icon">
                </div>
                <h3>Outdoor Kiosk</h3>
            </div>

            <div class="industry-card">
                <div class="industry-icon-wrap">
                    <img src="assets/IMAGES/marketplace/Digital-Marketplace.svg" alt="Coworking space" class="industry-icon">
                </div>
                <h3>Coworking space</h3>
            </div>

            <div class="industry-card">
                <div class="industry-icon-wrap">
                    <img src="assets/IMAGES/marketplace/rocket1.svg" alt="Universities" class="industry-icon">
                </div>
                <h3>Universities</h3>
            </div>

            <div class="industry-card">
                <div class="industry-icon-wrap">
                    <img src="assets/IMAGES/marketplace/obj-1.svg" alt="Hospitals" class="industry-icon">
                </div>
                <h3>Hospitals</h3>
            </div>

            <div class="industry-card">
                <div class="industry-icon-wrap">
                    <img src="assets/IMAGES/marketplace/obj2.svg" alt="Retail Malls" class="industry-icon">
                </div>
                <h3>Retail Malls & Shopping Centers</h3>
            </div>

            <div class="industry-card">
                <div class="industry-icon-wrap">
                    <img src="assets/IMAGES/marketplace/Digital-Marketplace.svg" alt="Smart Cities" class="industry-icon">
                </div>
                <h3>Smart Cities</h3>
            </div>

            <div class="industry-card">
                <div class="industry-icon-wrap">
                    <img src="assets/IMAGES/marketplace/path1.svg" alt="Salons & Spas" class="industry-icon">
                </div>
                <h3>Salons & Spas</h3>
            </div>
        </div> </div> 
    </section>

    <section class="benefits-header">
     <div class="container">
        <h2 class="section-title">Why Choose Shiriki Edge<br>Ecosystem?</h2>
     </div>
    </section>  
    
    <section class="benefits-grid">
     <div class="container">
        <div class="benefits-wrapper">
            <div class="benefit-card">
                <div class="benefit-icon-wrap">
                    <img src="assets/IMAGES/marketplace/obj2.svg" alt="Cost-Effective" class="benefit-icon">
                </div>
                <h3>Cost-Effective</h3>
                <p>Save costs with local hosting and decentralized infrastructure.</p>
            </div>

            <div class="benefit-card">
                <div class="benefit-icon-wrap">
                    <img src="assets/IMAGES/marketplace/path1.svg" alt="Customizable" class="benefit-icon">
                </div>
                <h3>Customizable Solutions</h3>
                <p>Activate only the features you need for your business.</p>
            </div>

            <div class="benefit-card">
    <div class="benefit-icon-wrap">
        <img src="assets/IMAGES/marketplace/explore-deploy.svg" alt="Offline Reliability" class="benefit-icon">
    </div>
    <h3>Offline Reliability</h3>
    <p>Provide uninterrupted services even in remote areas.</p>
</div>

            <div class="benefit-card">
                <div class="benefit-icon-wrap">
                    <img src="assets/IMAGES/marketplace/obj-1.svg" alt="AI Insights" class="benefit-icon">
                </div>
                <h3>AI-Driven Insights</h3>
                <p>Make data-driven decisions with advanced analytics.</p>
            </div>

            <div class="benefit-card">
                <div class="benefit-icon-wrap">
                    <img src="assets/IMAGES/marketplace/rocket1.svg" alt="Scalable" class="benefit-icon">
                </div>
                <h3>Scalable</h3>
                <p>Expand your deployment as your needs grow.</p>
            </div>
        </div>
      </div>
    </section>
 


    <section class="comparison-section">
    <div class="container">
        <div class="comparison-grid">
            <div class="comparison-column labels">
                <div class="promo-badge">20% OFF</div>
                <ul class="feature-list">
                    <li><i class="fas fa-qrcode"></i> Token/QR code system</li>
                    <li><i class="fab fa-app-store-ios"></i> Offline digital apps</li>
                    <li><i class="fas fa-compact-disc"></i> Built-in Storage</li>
                    <li><i class="fas fa-file-alt"></i> Extended Documentation</li>
                    <li><i class="fas fa-camera"></i> Security camera system</li>
                </ul>
            </div>

            <div class="comparison-column highlighted">
                <h3>Shiriki Edge</h3>
                <div class="divider"></div>
                <ul class="check-list">
                    <li><i class="fas fa-check-circle"></i></li>
                    <li><i class="fas fa-check-circle"></i></li>
                    <li><i class="fas fa-check-circle"></i></li>
                    <li><i class="fas fa-check-circle"></i></li>
                    <li><i class="fas fa-check-circle"></i></li>
                </ul>
            </div>

            <div class="comparison-column regular">
                <h3>Regular WIFI</h3>
                <div class="divider"></div>
                <ul class="check-list">
                    <li><i class="fas fa-times-circle"></i></li>
                    <li><i class="fas fa-times-circle"></i></li>
                    <li><i class="fas fa-times-circle"></i></li>
                    <li><i class="fas fa-check-circle"></i></li>
                    <li><i class="fas fa-times-circle"></i></li>
                </ul>
            </div>
        </div>
    </div>
</section>



<section id="pricing" class="explore-cta">
    <div class="container explore-flex">
        <div class="explore-text">
            <h2 class="cta-title">Explore Shiriki Edge Today!</h2>
            <p class="cta-subtitle">Empower your business with smarter infrastructure and tailored digital solutions.</p>
        </div>
        <div class="explore-actions">
            <a href="https://shirikihub.com/dashboard" class="btn-primary">Request A Demo</a>
            <!-- Button -->
<a href="#" class="btn-secondary-outline" onclick="openContactModal()">Contact US</a>

<!-- Modal -->
<div id="contactModal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; 
    background: rgba(0,0,0,0.5); justify-content:center; align-items:center;">
  <div style="background:#fff; padding:20px; border-radius:8px; max-width:400px; width:90%; text-align:center;">
    <h4>Contact</h4>
    <p>84 Grampian Ct, Marietta, GA 30008, USA</p>
    <p><strong>P:</strong> (678) 620-7512</p>
    <p><strong>E:</strong> info@aredgroup.com</p>
    <button onclick="closeContactModal()" style="margin-top:15px; padding:8px 15px;">Close</button>
  </div>
</div>

<script>
function openContactModal() {
    document.getElementById('contactModal').style.display = 'flex';
}

function closeContactModal() {
    document.getElementById('contactModal').style.display = 'none';
}
</script>

        
        
        
        
        
        
        
        
        
        
        </div>
    </div>
</section>


<section class="offline-edge-feature">
    <div class="container">
        <div class="feature-content-box">
            <h2 class="feature-main-title">Offline application on the edge</h2>
            <div class="feature-description">
                <p>Introducing our new Offline Application on the Edge feature - a game-changer for businesses in need of reliable and accessible technology, even in areas with limited or no internet connectivity.</p>
                <p>With this feature, key applications can be run directly on our edge box, providing your customers with an uninterrupted experience, regardless of internet availability. Businesses in industries such as hospitality, retail, and transportation can now provide a seamless and enhanced experience to their customers, even in remote locations.</p>
                <h4 class="feature-cta-highlight">Upgrade your business with our offline application feature today!</h4>
            </div>
        </div>
    </div>
</section>



<section class="edge-features-grid">
    <div class="container">
        <div class="edge-wrapper">
            <div class="edge-card">
                <div class="edge-icon-wrap"><i class="fas fa-network-wired"></i></div>
                <h3>Content Distribution Network</h3>
                <p>Get any type of content closer to the users via WIFI offline on our captive or mobile application.</p>
            </div>
            <div class="edge-card">
    <div class="edge-icon-wrap"><img src="assets/IMAGES/shiriki-edge/app-store.png.webp" alt="App Store"></div>
    <h3>App Store</h3>
    <p>Users can finally download or update android apps offline from our localized, high-speed app store.</p>
</div>
            <div class="edge-card">
    <div class="edge-icon-wrap"><img src="assets/IMAGES/shiriki-edge/game-controller.png.webp" alt="Video Games"></div>
    <h3>Video Games</h3>
    <p>Users with low-end smartphones can play video games hosted on our infrastructure without needing internet.</p>
</div>
            <div class="edge-card">
                <div class="edge-icon-wrap"><img src="assets/IMAGES/marketplace/rocket1.svg" alt="Ad Engine"></div>
                <h3>Advertisement Engine</h3>
                <p>Deliver high-impact, localized advertisement experiences to users connected to your WIFI network.</p>
            </div>
            <div class="edge-card">
    <div class="edge-icon-wrap"><img src="assets/IMAGES/shiriki-edge/cctv.png.webp" alt="CCTV"></div>
    <h3>Security Camera</h3>
    <p>Easily add a wireless security system to our edge gateway without requiring any additional software.</p>
</div>
            <div class="edge-card">
                <div class="edge-icon-wrap"><i class="fas fa-compact-disc"></i></div>
                <h3>Additional Storage</h3>
                <p>Securely upload and access photos or videos via the Shiriki app, even when your phone storage is full.</p>
            </div>
        </div>
    </div>
</section>



<section class="faq-section">
  <div class="container">
    <div class="faq-header">
      <img src="assets/IMAGES/shiriki-edge/illustration-3.png.webp" alt="FAQ Illustration" class="faq-img">
      <h2>Frequently Asked Questions</h2>
    </div>
    <div class="faq-grid">

      <div class="faq-item">
        <button class="faq-question">What is the Shiriki Edge Ecosystem? <span class="icon">+</span></button>
        <div class="faq-answer">
          <p>The Shiriki Edge Ecosystem is a decentralized infrastructure solution that combines Wi-Fi, compute power, and storage in one system. It enables businesses, governments, and communities to host applications locally, improve operations, and engage customers efficiently.</p>
        </div>
      </div>

      <div class="faq-item">
        <button class="faq-question">How does the Shiriki Edge Ecosystem work? <span class="icon">+</span></button>
        <div class="faq-answer">
          <p>The ecosystem runs on Shiriki Edge Gateways, compact devices that provide Wi-Fi access, host applications locally, and process data on-site. This reduces dependency on centralized cloud systems, ensuring faster performance and offline reliability.</p>
        </div>
      </div>

      <div class="faq-item">
        <button class="faq-question">Can the Shiriki Edge Ecosystem work without internet? <span class="icon">+</span></button>
        <div class="faq-answer">
          <p>Yes! The Shiriki Edge Ecosystem can run key applications offline by hosting them directly on the edge gateway. This ensures uninterrupted service even in areas with limited or no internet connectivity.</p>
        </div>
      </div>

      <div class="faq-item">
        <button class="faq-question">What types of applications can I use with Shiriki? <span class="icon">+</span></button>
        <div class="faq-answer">
          <p>You can activate a range of modular applications, including:</p>
          <ul>
            <li>Queuing systems for customer management.</li>
            <li>Hospitality management tools (e.g., table and order tracking).</li>
            <li>Feedback and survey tools.</li>
            <li>AI-powered camera systems for analytics.</li>
            <li>Wi-Fi management systems for customer access control.</li>
          </ul>
        </div>
      </div>

      <div class="faq-item">
        <button class="faq-question">How does the AI-powered system help my business? <span class="icon">+</span></button>
        <div class="faq-answer">
          <p>The built-in AI tools analyze data from your applications to:</p>
          <ul>
            <li>Monitor customer behavior.</li>
            <li>Provide insights to optimize operations.</li>
            <li>Suggest improvements for better efficiency and decision-making.</li>
          </ul>
        </div>
      </div>

      <div class="faq-item">
        <button class="faq-question">Is the Shiriki Edge Ecosystem secure? <span class="icon">+</span></button>
        <div class="faq-answer">
          <p>Yes. All data is processed and stored locally on the Shiriki Edge Gateway, ensuring data privacy and compliance with international regulations.</p>
        </div>
      </div>

      <div class="faq-item">
        <button class="faq-question">Can I integrate my own applications into the Shiriki Edge Ecosystem? <span class="icon">+</span></button>
        <div class="faq-answer">
          <p>Yes, the Shiriki Edge Ecosystem supports third-party integrations, allowing you to run custom applications alongside the existing tools.</p>
        </div>
      </div>

      <div class="faq-item">
        <button class="faq-question">How do I get started with Shiriki Edge Ecosystem? <span class="icon">+</span></button>
        <div class="faq-answer">
          <p>Contact us to discuss your needs, and our team will guide you through the setup process, including hardware installation and application activation.</p>
        </div>
      </div>

    </div>
  </div>
</section>


<div class="wifi-solutions">
  <h5>ARED Group’s WiFi Solutions</h5>
  <ul>
    <li><a href="https://aredgroup.com/wp-login.php">Log in</a></li>
    <li><a href="https://aredgroup.com/feed/">Entries feed</a></li>
    <li><a href="https://aredgroup.com/comments/feed/">Comments feed</a></li>
    <li><a href="https://wordpress.org/">WordPress.org</a></li>
  </ul>
</div>


</main>

<script src="shiriki-edge.js"></script>
<?php include 'includes/footer.php'; ?>
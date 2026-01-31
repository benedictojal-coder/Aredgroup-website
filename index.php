
    
    <?php require __DIR__ . "/includes/header.php"; ?>
    








<link rel="stylesheet" href="style.css">
  <script src="script.js"></script>
  <main id="top">
    <!-- HERO -->
    <section class="hero">
      <div class="container">
        <div class="heroGrid">
          <!-- Slider -->
          <div class="slider" aria-label="Top highlights">
            <div class="slides" id="slides">
              <!-- Slide 1: Vision + both funnels -->
              <article class="slide" aria-label="Vision">
                <div class="slideTop">
                  <div class="pillRow">
                    <span class="pill"><span class="dot"></span> Edge Intelligence</span>
                    <span class="pill">Offline-first by design</span>
                    <span class="pill">AI + Apps running locally</span>
                  </div>

                  <h1 class="slideH">Edge Intelligence.<br/>Local Impact.</h1>

                  <p class="slideP">
                    ARED delivers smart edge infrastructure that keeps digital services fast,
                    resilient and available — for SMEs, public spaces, transport fleets,
                    smart buildings and government programs.
                  </p>

                  <ul class="miniList">
                    <li>Run services locally. Sync when it makes sense.</li>
                    <li>Lower latency for users. Higher reliability for operators.</li>
                    <li>Built for real-world constraints: bandwidth, power and scale.</li>
                  </ul>
                </div>

                <div class="slideActions">
                  <a class="btn btnPrimary" id="smeTrialBtn1" href="SME-promo.php" target="_blank">Start 30-day SME trial</a>
                  <a class="btn btnDark" id="partnerBtn1" href="partner-profile.php" target="_blank">Become a deployment partner</a>
                  
                </div>
              </article>

              <!-- Slide 2: Shiriki suite (not "one app") -->
              <article class="slide" aria-label="Shiriki Edge suite">
                <div class="slideTop">
                  <div class="pillRow">
                    <span class="pill"><span class="dot"></span> Shiriki Edge</span>
                    <span class="pill">Modular suite</span>
                    <span class="pill">Plus marketplace add-ons</span>
                  </div>

                  <h2 class="slideH" style="font-size:clamp(2rem,2.4vw + 1rem,2.85rem); margin:0;">
                    Shiriki Edge for SMEs & Venues
                  </h2>

                  <p class="slideP">
                    A suite of on-site applications you can activate per location —
                    from connectivity and experiences to AI and analytics — all running on the edge.
                  </p>

                  <ul class="miniList">
                    <li><strong>Connectivity:</strong> managed Wi-Fi, access control, captive portals.</li>
                    <li><strong>Experiences:</strong> local portals, content hubs, mini-apps.</li>
                    <li><strong>AI & Insights:</strong> AI cameras, chatbots, dashboards and automation.</li>
                  </ul>
                </div>

                <div class="slideActions">
                  <a class="btn btnPrimary" id="shirikiBtn" href="shiriki-edge.php" target="_blank">Explore Shiriki Edge suite</a>
                  <a class="btn btnDark" id="smeTrialBtn2" href="SME-promo.php" target="_blank">Start 30-day trial</a>
                  <a class="btn btnGhost" href="marketplace.php" target="_blank">Marketplace add-ons</a>
                </div>
              </article>

              <!-- Slide 3: Decentralized Cloud Services -->
              <article class="slide" aria-label="Decentralized cloud services">
                <div class="slideTop">
                  <div class="pillRow">
                    <span class="pill"><span class="dot"></span> Decentralized Cloud Services</span>
                    <span class="pill">Deploy without owning hardware</span>
                    <span class="pill">Managed edge fabric</span>
                  </div>

                  <h2 class="slideH" style="font-size:clamp(2rem,2.4vw + 1rem,2.85rem); margin:0;">
                    Deploy applications on a decentralized infrastructure
                  </h2>

                  <p class="slideP">
                    Customers can deploy applications independently using ARED's distributed
                    edge + cloud infrastructure — without buying or managing the hardware layer.
                  </p>

                  <ul class="miniList">
                    <li>Deploy containerized apps close to users for low latency.</li>
                    <li>Managed compute + storage + updates across the fabric.</li>
                    <li>Resilient operation with secure syncing and observability.</li>
                  </ul>
                </div>

                <div class="slideActions">
                  <a class="btn btnPrimary" id="cloudContactBtn" href="#">Talk to ARED about Cloud Services</a>
                  <a class="btn btnGhost" href="shiriki-cloud.php">See Cloud Services details</a>
                </div>
              </article>
            </div>

            <div class="slideNav" aria-label="Slider controls">
              <div class="dots" role="tablist" aria-label="Slides">
                <button class="dotBtn active" aria-label="Slide 1" aria-selected="true" data-slide="0"></button>
                <button class="dotBtn" aria-label="Slide 2" aria-selected="false" data-slide="1"></button>
                <button class="dotBtn" aria-label="Slide 3" aria-selected="false" data-slide="2"></button>
              </div>
              <div class="arrows">
                <button class="arrowBtn" aria-label="Previous slide" id="prevBtn">‹</button>
                <button class="arrowBtn" aria-label="Next slide" id="nextBtn">›</button>
              </div>
            </div>
          </div>

          <!-- Right quick "map" -->
          <aside class="quickCard" aria-label="At a glance">
            <h3>At a glance</h3>
            <p>
              ARED is not "hardware sales." We deliver infrastructure + applications
              that run locally — and scale through partners and a curated marketplace.
            </p>

            <div class="stack" aria-label="Core components">
              <div class="stackItem">
                <span class="stackIcon"></span>
                <div><strong>Edge Infrastructure</strong><br/>Compute + storage + radios (Wi-Fi, LTE/5G optional, LoRa, Zigbee 3.0) as a managed service.</div>
              </div>
              <div class="stackItem">
                <span class="stackIcon"></span>
                <div><strong>Application Suites</strong><br/>Shiriki Edge modules: connectivity, experiences, AI automation, analytics.</div>
              </div>
              <div class="stackItem">
                <span class="stackIcon"></span>
                <div><strong>Decentralized Cloud Services</strong><br/>Deploy apps without managing hardware; orchestration + updates + observability.</div>
              </div>
              <div class="stackItem">
                <span class="stackIcon"></span>
                <div><strong>Invite-only Marketplace</strong><br/>Vetted apps that extend capabilities across locations.</div>
              </div>
            </div>
          </aside>
        </div>
      </div>
    </section>

    <!-- CTA STRIP (SME + Partner) -->
    <section style="padding:0 0 3.6rem;">
      <div class="container">
        <div class="ctaStrip" aria-label="Primary calls to action">
          <div class="left">
            <strong>Two paths to get started</strong>
            <span>SME trial for venues — or deploy & scale with the partner program.</span>
          </div>
          <div class="right">
            <a class="btn btnPrimary" id="smeTrialStripBtn" href="SME-promo.php">Start 30-day SME trial</a>
            <a class="btn btnDark" id="partnerStripBtn" href="partner-profile.php">Partner with ARED</a>
          </div>
        </div>
      </div>
    </section>

    <!-- HOW IT WORKS -->
    <section id="how">
      <div class="container">
        <div class="kicker">How it works</div>
        <h2 class="title">A simple model: run locally, manage centrally, scale everywhere</h2>
        <p class="subtitle">
          ARED combines edge nodes, an edge OS and a decentralized control plane.
          The result is a distributed "edge fabric" where applications can run close to users and remain resilient — even when connectivity is unreliable.
        </p>

        <div class="grid3">
          <div class="darkBlock">
            <h3>1) Edge nodes in the real world</h3>
            <p>
              Deployed in venues, buses, campuses, clinics, smart buildings and public programs.
              Nodes include compute and acceleration (CPU + GPU/NPU) with radios and local storage as part of the service.
            </p>
          </div>
          <div class="darkBlock">
            <h3>2) Edge OS + application suites</h3>
            <p>
              Containerized services and modules run on-site: connectivity, portals, local apps, AI agents (chatbots, camera analytics), data collection and dashboards.
            </p>
          </div>
          <div class="darkBlock">
            <h3>3) Decentralized cloud control plane</h3>
            <p>
              Secure orchestration for deployment, updates, monitoring and syncing — allowing customers to run apps across the fabric without owning the hardware layer.
            </p>
          </div>
        </div>
      </div>
    </section>

    <!-- PILLARS (LIGHT) -->
    <section id="pillars" class="light">
      <div class="container">
        <div class="kicker">What we offer</div>
        <h2 class="title">Three pillars: Suites, Cloud Services, Marketplace</h2>
        <p class="subtitle">
          We keep the homepage clear: you're not choosing "a box." You're choosing outcomes —
          application suites for venues, decentralized cloud services for deployment, and vetted marketplace extensions.
        </p>

        <div class="grid3">
          <article class="card">
            <div class="tag">Suite</div>
            <h3>Shiriki Edge — SME & venue suites</h3>
            <p>
              A modular suite of applications that run locally in your location. Activate what you need today, extend later with marketplace add-ons.
            </p>
            <ul>
              <li>Connectivity & access (Wi-Fi, portals, policies)</li>
              <li>Experiences (local portals, content, mini-apps)</li>
              <li>AI & automation (chatbots, camera analytics, smart-building logic)</li>
              <li>Data & insights (analytics, dashboards, reporting)</li>



              
            </ul>

            <a class="btn btnPrimary" id="smeTrialBtnPillars" href="SME-promo.php">Start 30-day SME trial</a>
            
            
          </article>
          

          <article class="card">
            <div class="tag">Cloud Services</div>
            <h3>Decentralized Cloud Services — deploy without hardware</h3>
            <p>
              Deploy applications on ARED's distributed infrastructure without managing the hardware layer. Ideal for organizations that want hosting + reach across locations.
            </p>
            <ul>
              <li>Deploy containerized apps to the edge fabric</li>
              <li>Managed compute + storage + updates</li>
              <li>Monitoring, observability and secure sync</li>
              <li>Local performance, resilient operation</li>
            </ul>


            <a class="btn btnDark" id="cloudAnchorBtn" href="shiriki-cloud.php">Explore Cloud Services</a>
          </article>

          <article class="card">
            <div class="tag">Ecosystem</div>
            <h3>Invite-only Marketplace — vetted apps that add value</h3>
            <p>
              Selected developers and partners can publish applications after review. Every app must bring measurable value to ARED customers.
            </p>
            <ul>
              <li>Curated catalogue of edge-ready apps</li>
              <li>Extensions for verticals and local markets</li>
              <li>Apply, get reviewed, then publish</li>
              <li>Designed for reliability on the edge</li>
            </ul>


             <a class="btn btnDark" id="marketplaceBtn" href="marketplace.php" target="_blank">Open Marketplace</a>
          </article>
        </div>

        <div style="margin-top:1.4rem; display:flex; flex-wrap:wrap; gap:.7rem;">
          
          
         
        </div>
      </div>
    </section>

    <!-- SME SECTION (NO FORM — FUNNEL ONLY) -->
    <section id="sme">
      <div class="container">
        <div class="kicker">For SMEs & venues</div>
        <h2 class="title">Shiriki Edge is a suite — not a single feature</h2>
        <p class="subtitle">
          The homepage intentionally avoids listing every app.
          Shiriki Edge is modular: customers activate suites that match their venue and goals, then extend over time.
        </p>

        <div class="twoCol">
          <div class="darkBlock">
            <h3>What you get (suite categories)</h3>
            <p style="margin-bottom:.85rem;">
              Instead of "one or two apps," Shiriki Edge is structured in clear categories:
            </p>
            <ul class="miniList" style="color:#cbd5e1;">
              <li><strong>Connectivity & Access:</strong> managed Wi-Fi, portals, policies, tiers.</li>
              <li><strong>Experiences:</strong> local portals, content hubs, venue services, mini-apps.</li>
              <li><strong>AI & Automation:</strong> AI camera analytics, AI chatbot assistants, smart-building logic.</li>
              <li><strong>Data & Insights:</strong> dashboards, analytics, campaign and usage reporting.</li>
              <li><strong>Extensions:</strong> marketplace add-ons vetted by ARED (invite-only).</li>
            </ul>
          </div>

          <div class="darkBlock">
            <h3>30-day trial</h3>
            <p>
              Start with a real deployment in your venue. Explore the suites you need, validate value, then scale through ARED or certified partners.
            </p>
            <div style="margin-top:1rem; display:flex; flex-wrap:wrap; gap:.7rem;">
              <a class="btn btnPrimary" id="smeTrialBtnSmeSection" href="SME-promo.php" target="_blank">Go to SME trial funnel</a>
              
            </div>
            <p style="margin-top:.9rem; font-size:.85rem; color:var(--muted);">
              Tip: On the Shiriki Edge page, list "modules" (not just features) and show how customers can activate more via the marketplace over time.
            </p>
          </div>
        </div>
      </div>
    </section>

    <!-- CLOUD SERVICES (DEDICATED) -->
    <section id="cloud">
      <div class="container">
        <div class="kicker">Decentralized cloud services</div>
        <h2 class="title">Deploy independently — without owning the hardware layer</h2>
        <p class="subtitle">
          This is the missing section you flagged: a clear explanation of how a customer can deploy applications using ARED's decentralized infrastructure as a managed cloud/edge fabric.
        </p>

        <div class="twoCol">
          <div class="darkBlock">
            <h3>What it is</h3>
            <p>
              ARED provides a decentralized infrastructure where customers can deploy applications across a distributed footprint.
              You focus on your app; ARED manages the underlying distributed platform (compute, storage, orchestration and operations).
            </p>
            <p style="margin-top:.85rem;">
              Think of it as "cloud deployment," but closer to users — designed for local performance and resilient operation.
            </p>

            <div style="margin-top:1rem; display:flex; flex-wrap:wrap; gap:.7rem;">
              <a class="btn btnPrimary" id="cloudContactBtn2" 
   href="https://wa.me/250787664436?text=Hi%20ARED%2C%20I%27m%20interested%20in%20the%2030-day%20SME%20trial.%20Can%20we%20talk%3F" 
   target="_blank" rel="noopener">
   Talk to ARED
</a>

              
            </div>
          </div>

          <div class="darkBlock">
            <h3>What it delivers</h3>
            <ul class="miniList" style="color:#cbd5e1;">
              <li><strong>Deployment:</strong> deploy containerized apps across distributed sites.</li>
              <li><strong>Hosting:</strong> managed compute + storage across a decentralized footprint.</li>
              <li><strong>Operations:</strong> updates, monitoring and observability built-in.</li>
              <li><strong>Resilience:</strong> edge-first behavior with secure sync and local continuity.</li>
              <li><strong>Performance:</strong> lower latency by running closer to the end user.</li>
            </ul>

            <p style="margin-top:.9rem; font-size:.85rem; color:var(--muted);">
              Note: If you want, this section can link to a dedicated "Cloud Services" page for deeper technical and commercial details.
            </p>
          </div>
        </div>
      </div>
    </section>

    <!-- MARKETPLACE (INVITE-ONLY) -->
    <section id="marketplace" class="light">
      <div class="container">
        <div class="kicker">Marketplace</div>
        <h2 class="title">Invite-only marketplace for vetted edge applications</h2>
        <p class="subtitle">
          The marketplace is intentionally curated. Developers and partners apply, ARED reviews the application value for customers, then approved apps can be published and deployed across sites.
        </p>

        <div class="grid3">
          <article class="card">
            <div class="tag">Step 1</div>
            <h3>Apply</h3>
            <p>
              Submit your application concept, target customers and deployment requirements.
            </p>
          </article>
          <article class="card">
            <div class="tag">Step 2</div>
            <h3>Review</h3>
            <p>
              ARED evaluates reliability, customer value, security and fit for the edge environment.
            </p>
          </article>
          <article class="card">
            <div class="tag">Step 3</div>
            <h3>Publish</h3>
            <p>
              Approved apps become available as add-ons for ARED customers and partners to deploy.
            </p>
          </article>
        </div>

        <div style="margin-top:1.2rem; display:flex; flex-wrap:wrap; gap:.7rem;">
          <a class="btn btnPrimary" id="marketApplyBtn" href="https://shirikihub.com/dashboard" class="btn-primary">Request A Demo</a>

          
        </div>
      </div>
    </section>

    <!-- WHERE IT'S USED (BREADTH WITHOUT CONFUSION) -->
    <section id="usecases">
      <div class="container">
        <div class="kicker">Use cases</div>
        <h2 class="title">One platform, many environments</h2>
        <p class="subtitle">
          We don't list every application on the homepage. Instead, we show where the platform applies. The same foundation runs different suites and marketplace add-ons depending on the environment.
        </p>

        <div class="grid3">
          <div class="darkBlock">
            <h3>SMEs & venues</h3>
            <p>Retail, hospitality, malls, campuses and clinics using suites for connectivity, experiences, AI and insights.</p>
          </div>
          <div class="darkBlock">
            <h3>Transport & buses</h3>
            <p>Public Wi-Fi, infotainment and on-route experiences that continue working locally with syncing when available.</p>
          </div>
          <div class="darkBlock">
            <h3>Government programs</h3>
            <p>Local service delivery points designed for resilience, performance and operational visibility.</p>
          </div>
          <div class="darkBlock">
            <h3>Smart homes & buildings</h3>
            <p>Edge-driven automation, privacy-friendly AI routines, sensor integration (e.g., Zigbee/LoRa) and on-site services.</p>
          </div>
          <div class="darkBlock">
            <h3>Education & health</h3>
            <p>Local platforms for learning and operational tools that remain usable even under connectivity constraints.</p>
          </div>
          <div class="darkBlock">
            <h3>Large venues</h3>
            <p>High-density environments combining connectivity, experiences, safety and analytics across multiple nodes.</p>
          </div>
        </div>
      </div>
    </section>

    <!-- WHY ARED -->
    <section id="why">
      <div class="container">
        <div class="kicker">Why ARED</div>
        <h2 class="title">A clearer reason to trust the approach</h2>
        <p class="subtitle">
          "Why ARED" belongs on the homepage to reduce friction and increase confidence — especially before asking visitors to start a trial or join as a partner.
        </p>

        <div class="grid3">
          <div class="darkBlock">
            <h3>Resilient by design</h3>
            <p>Local-first services reduce downtime risk and keep critical experiences available when connectivity is unreliable.</p>
          </div>
          <div class="darkBlock">
            <h3>AI at the edge</h3>
            <p>GPU/NPU-enabled nodes run inference locally for faster experiences and practical automation.</p>
          </div>
          <div class="darkBlock">
            <h3>Partner-led scaling</h3>
            <p>Deployment partners build markets and recurring revenue while ARED maintains the platform foundation.</p>
          </div>
        </div>

        <div style="margin-top:1.2rem; display:flex; flex-wrap:wrap; gap:.7rem;">
          
        </div>
      </div>
    </section>

    <!-- PARTNERS (NO FORM — FUNNEL ONLY) -->
    <section id="partners">
      <div class="container">
        <div class="kicker">Deployment partners</div>
        <h2 class="title">Scale to new markets through partners</h2>
        <p class="subtitle">
          Partners help ARED expand into new countries by deploying and operating the infrastructure locally,
          packaging suites for customers, and building vertical offers.
        </p>

        <div class="twoCol">
          <div class="darkBlock">
            <h3>Who it's for</h3>
            <p style="margin-bottom:.85rem;">System integrators, ISPs/MSPs, and local operators with strong distribution and execution capability.</p>
            <ul class="miniList" style="color:#cbd5e1;">
              <li>Deploy and manage edge sites in your market.</li>
              <li>Package Shiriki suites for SMEs, public programs and smart buildings.</li>
              <li>Build recurring revenue through subscriptions and services.</li>
            </ul>
          </div>

          <div class="darkBlock">
            <h3>How it works</h3>
            <ul class="miniList" style="color:#cbd5e1;">
              <li><strong>Explore:</strong> align on market, verticals and commercial approach.</li>
              <li><strong>Pilot:</strong> deploy an initial set of sites and validate the model.</li>
              <li><strong>Scale:</strong> structure territory, targets, and operational playbooks.</li>
            </ul>

            <div style="margin-top:1rem; display:flex; flex-wrap:wrap; gap:.7rem;">
              <a class="btn btnPrimary" id="partnerBtn2" href="partner-profile.php">Go to partner funnel</a>
              <a class="btn btnGhost" href="#marketplace">Marketplace ecosystem</a>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- INSIGHTS -->
    <section id="insights" class="light">
      <div class="container">
        <div class="kicker">Insights</div>
        <h2 class="title">From the edge</h2>
        <p class="subtitle">
          Short, focused insights that explain the "why" behind edge computing, AI, SME digitization and decentralized infrastructure in Africa.
        </p>

        <div class="grid3">
          <article class="card blogCard">
            <div class="blogMeta">Edge AI • Smart buildings</div>
            <h3><a href="#">Why "local AI" matters for Africa</a></h3>
            <p>How edge inference improves speed, reliability and privacy compared to cloud-only deployments.</p>
          </article>
          <article class="card blogCard">
            <div class="blogMeta">SMEs • Experiences</div>
            <h3><a href="#">Shiriki Edge as modular suites</a></h3>
            <p>Why the best SME platforms are structured as modules that grow with the venue over time.</p>
          </article>
          <article class="card blogCard">
            <div class="blogMeta">Infrastructure • Ecosystem</div>
            <h3><a href="#">Why the marketplace is invite-only</a></h3>
            <p>How curation protects customer trust and ensures apps actually deliver value in real-world conditions.</p>
          </article>
        </div>

        <div style="margin-top:1.2rem; display:flex; gap:.7rem; flex-wrap:wrap;">
          <a class="btn btnPrimary" id="blogBtn" href="#">View all blog posts</a>
          <a class="btn btnDark" href="#top">Back to top</a>
        </div>
      </div>
    </section>

    <!-- FINAL CTA STRIP -->
    <section style="padding:0 0 4rem;">
      <div class="container">
        <div class="ctaStrip" aria-label="Final call to action">
          <div class="left">
            <strong>Ready to start?</strong>
            <span>Run the 30-day SME trial — or join as a partner to scale in your market.</span>
          </div>
          <div class="right">
            <a class="btn btnPrimary" id="smeTrialFinalBtn" href="SME-promo.php">Start SME trial</a>
            <a class="btn btnDark" id="partnerFinalBtn" href="partner-profile.php">Partner with ARED</a>
          </div>
        </div>
      </div>
    </section>



    <section id="team" class="section container" style="padding: 80px 0;">
    <div style="text-align:center; margin-bottom:50px;">
        <h4 style="color:var(--primary); text-transform:uppercase; letter-spacing:2px; font-size: 0.9rem;">Our Leadership</h4>
        <h2 style="font-size:2.5rem;">The Minds Behind ARED</h2>
    </div>
    <div class="team-grid">
        <div class="team-card">
            <div class="team-img-wrapper">
                <img src="assets/IMAGES/team/henri.webp" alt="Henri">
            </div>
            <h4>Henri Nyakarundi</h4>
            <h6>CEO</h6>
        </div>
        <div class="team-card">
            <div class="team-img-wrapper">
                <img src="assets/IMAGES/team/kendrick.webp" alt="Kendrick">
            </div>
            <h4>Kendrick Wright</h4>
            <h6>Head of Cloud Systems</h6>
        </div>
        <div class="team-card">
            <div class="team-img-wrapper">
                <img src="assets/IMAGES/team/babila.webp" alt="Babila">
            </div>
            <h4>Babila Tata</h4>
            <h6>Embedded Lead</h6>
        </div>
    </div>
</section>


<section id="awards" class="section container awards-section" style="padding: 60px 0;">
    <h2 style="font-size:2.5rem; color:var(--primary); text-align: center; margin-bottom: 40px;">Our Awards</h2>
    <div class="awards-grid" style="display: flex; flex-wrap: wrap; justify-content: center; align-items: center; gap: 40px;">
        <a href="https://africa50innovationchallenge.com/solutions/" target="_blank" rel="noopener" class="award-item"><img src="assets/IMAGES/awards/africa50.png" alt="Africa50 Award" style="max-height: 80px; width: auto;"></a>
        <a href="https://www.youtube.com/watch?v=Pu048qrOcvg" target="_blank" rel="noopener" class="award-item"><img src="assets/IMAGES/awards/google-startups.webp" alt="Google Startups" style="max-height: 80px; width: auto;"></a>
        <a href="https://ctu.ieee.org/bios/l/henri-nyakarundi/" target="_blank" rel="noopener" class="award-item"><img src="assets/IMAGES/awards/ieee.webp" alt="IEEE" style="max-height: 80px; width: auto;"></a>
        <a href="https://prosperafrica.asokoinsight.com/#/investment/deals/63885d42d24fc73299036deb" target="_blank" rel="noopener" class="award-item"><img src="assets/IMAGES/awards/prosper-africa.webp" alt="Prosper Africa" style="max-height: 80px; width: auto;"></a>
        <a href="https://edition.cnn.com/videos/tv/2022/10/05/exp-east-africa-innovators.cnn" target="_blank" rel="noopener" class="award-item"><img src="assets/IMAGES/awards/award-5.png" alt="Award 5" style="max-height: 80px; width: auto;"></a>
    </div>
</section>































</main>

<?php require __DIR__ . "/includes/footer.php"; ?>
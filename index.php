<?php
require_once 'config.php';

// Determine the portal redirect link based on whether they are logged in or not
$portal_link = !empty($_SESSION['logged_in']) ? 'dashboard.php' : 'login.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="MR Solar provides solar installation in Sangli with affordable solutions.">
  <meta name="keywords" content="Solar Sangli, Solar Panel Maharashtra, MR Solar">
  <title>MR Solar – Solar Energy, A Step Towards Your Betterment</title>
  <link rel="icon" type="image/png" href="assets/1.png">
  <link
    href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=DM+Sans:wght@300;400;500;600&display=swap"
    rel="stylesheet">
  <link rel="stylesheet" href="css/landing.css">
</head>

<body>

  <!-- NAV -->
  <nav>
    <a href="#hero" class="nav-logo"><img src="assets/1.png" alt="MR Solar Logo">MR <span>Solar</span></a>
    <ul class="nav-links">
      <li><a href="#why">Why Solar</a></li>
      <li><a href="#services">Services</a></li>
      <li><a href="#process">Process</a></li>
      <li><a href="#contact">Contact</a></li>
    </ul>
    <div class="nav-buttons">
      <a href="<?php echo htmlspecialchars($portal_link); ?>" class="nav-portal-btn">Invoice Portal ↗</a>
      <a href="#contact" class="nav-cta">Get Free Quote</a>
    </div>
    <button class="hamburger" id="hamburger">
      <span></span>
      <span></span>
      <span></span>
    </button>
  </nav>
  <div class="mobile-menu" id="mobileMenu">
    <ul>
      <li><a href="#why">Why Solar</a></li>
      <li><a href="#services">Services</a></li>
      <li><a href="#process">Process</a></li>
      <li><a href="#contact">Contact</a></li>
      <li><a href="<?php echo htmlspecialchars($portal_link); ?>" class="mobile-portal">Invoice Portal ↗</a></li>
      <li><a href="#contact" class="mobile-cta">Get Free Quote</a></li>
    </ul>
  </div>

  <!-- HERO -->
  <section id="hero">
    <div class="grid-bg"></div>
    <div class="rays"></div>
    <div class="sun-bg"></div>

    <div class="hero-content">
      <div class="hero-tag">☀ Solar Energy Sangli, Maharashtra</div>
      <h1 class="hero-title">
        Power Your Home
        <span class="accent">With Sunshine.</span>
      </h1>
      <p class="hero-subtitle">
        MR Solar brings affordable, reliable solar energy solutions to homes and businesses in Sangli and beyond. Cut
        electricity bills, go green, and invest in a cleaner tomorrow.
      </p>
      <div class="hero-btns">
        <a href="#contact" class="btn-primary">Get Free Consultation</a>
        <a href="#why" class="btn-secondary">Learn More →</a>
      </div>
    </div>

    <div class="hero-stats">
      <div class="stat-card">
        <div class="num">25+</div>
        <div class="label">Years Panel Life</div>
      </div>
      <div class="stat-card">
        <div class="num">90%</div>
        <div class="label">Bill Reduction</div>
      </div>
      <div class="stat-card">
        <div class="num">0₹</div>
        <div class="label">Electricity at Peak Sun</div>
      </div>
    </div>
  </section>

  <!-- WHY SOLAR -->
  <section id="why">
    <div class="section-tag">Why Go Solar</div>
    <div class="why-grid">
      <div class="why-visual">
        <div class="solar-circle">
          <div class="solar-icon-big">☀️</div>
        </div>
      </div>
      <div>
        <h2 class="section-title">Solar Energy — A Step Towards Your Betterment</h2>
        <p class="section-sub" style="margin-bottom:36px;">India gets over 300 sunny days a year. Make every ray count.
          Solar power isn't just about saving money — it's a long-term investment in energy independence and
          environmental health.</p>
        <div class="benefits">
          <div class="benefit-item">
            <div class="benefit-icon">💡</div>
            <div class="benefit-text">
              <h4>Slash Your Electricity Bills</h4>
              <p>Generate your own power and reduce your monthly MSEDCL bills by up to 90% from day one.</p>
            </div>
          </div>
          <div class="benefit-item">
            <div class="benefit-icon">🌿</div>
            <div class="benefit-text">
              <h4>Eco-Friendly Energy</h4>
              <p>Zero carbon emissions. Every unit of solar power is a step away from fossil fuels and towards a greener
                future.</p>
            </div>
          </div>
          <div class="benefit-item">
            <div class="benefit-icon">📈</div>
            <div class="benefit-text">
              <h4>Government Subsidies Available</h4>
              <p>Benefit from PM Surya Ghar and MNRE subsidies that dramatically reduce installation costs.</p>
            </div>
          </div>
          <div class="benefit-item">
            <div class="benefit-icon">🔋</div>
            <div class="benefit-text">
              <h4>25-Year Panel Warranty</h4>
              <p>High-quality panels with long-term performance guarantees — a one-time investment that pays back for
                decades.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- SERVICES -->
  <section id="services">
    <div class="services-intro">
      <div>
        <div class="section-tag">What We Offer</div>
        <h2 class="section-title">Our Solar Solutions</h2>
      </div>
      <p class="section-sub" style="max-width:340px;text-align:right;">Complete end-to-end solar installations tailored
        to your needs and budget.</p>
    </div>
    <div class="services-grid">
      <div class="service-card">
        <div class="service-num">01</div>
        <div class="service-icon">🏠</div>
        <h3>Residential Solar</h3>
        <p>Custom rooftop solar systems for homes of all sizes. Net metering enabled. Sell excess power back to the
          grid.</p>
      </div>
      <div class="service-card">
        <div class="service-num">02</div>
        <div class="service-icon">🏭</div>
        <h3>Commercial & Industrial</h3>
        <p>High-capacity solar plants for factories, warehouses, and commercial complexes. Maximize ROI and cut
          overheads.</p>
      </div>
      <div class="service-card">
        <div class="service-num">03</div>
        <div class="service-icon">🌾</div>
        <h3>Agricultural Solar Pumps</h3>
        <p>Solar-powered water pumps for farmers. Irrigate your fields for free using clean, abundant sunlight.</p>
      </div>
      <div class="service-card">
        <div class="service-num">04</div>
        <div class="service-icon">🔧</div>
        <h3>Annual Maintenance (AMC)</h3>
        <p>Regular panel cleaning, inverter check-up, and performance monitoring to ensure your system runs at peak
          efficiency.</p>
      </div>
      <div class="service-card">
        <div class="service-num">05</div>
        <div class="service-icon">🏛</div>
        <h3>Government Scheme Assistance</h3>
        <p>We handle all paperwork for PM Surya Ghar Yojana and MSEDCL net-metering approvals on your behalf.</p>
      </div>
      <div class="service-card">
        <div class="service-num">06</div>
        <div class="service-icon">🔋</div>
        <h3>Battery Storage Systems</h3>
        <p>Add battery backup to your solar setup and enjoy power even during grid outages — 24/7 energy independence.
        </p>
      </div>
    </div>
  </section>

  <!-- ── PROJECTS ── -->
  <section id="projects">

    <div class="projects-intro">
      <div>
        <div class="section-tag">Our Work</div>
        <h2 class="section-title">Our Solar Projects</h2>
      </div>

      <p class="section-sub">
        Explore some of our recent solar installations across residential, commercial, and industrial sectors.
      </p>
    </div>

    <div class="projects-grid">
      <div class="project-card">
        <img src="https://images.unsplash.com/photo-1509395176047-4a66953fd231" alt="Solar Project">
        <div class="project-info">
          <h3>Residential Solar Setup</h3>
          <p>5kW rooftop system for home energy savings.</p>
        </div>
      </div>

      <div class="project-card">
        <img src="https://images.unsplash.com/photo-1592833159155-c62df1b65634" alt="Solar Project">
        <div class="project-info">
          <h3>Commercial Installation</h3>
          <p>20kW system for office building.</p>
        </div>
      </div>

      <div class="project-card">
        <img src="https://images.unsplash.com/photo-1581092918056-0c4c3acd3789" alt="Solar Project">
        <div class="project-info">
          <h3>Industrial Solar Plant</h3>
          <p>Large-scale solar power solution.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- PROCESS -->
  <section id="process">
    <div style="text-align:center;">
      <div class="section-tag">Simple Steps</div>
      <h2 class="section-title">How It Works</h2>
      <p class="section-sub" style="margin: 0 auto 20px;">From your first call to your first free electricity bill — we
        handle everything.</p>
    </div>
    <div class="process-steps">
      <div class="step">
        <div class="step-num">1</div>
        <h4>Free Site Survey</h4>
        <p>We visit your property, assess roof area, shadow analysis, and electricity usage to design the ideal system.
        </p>
      </div>
      <div class="step">
        <div class="step-num">2</div>
        <h4>Custom Proposal</h4>
        <p>Receive a detailed quote with system size, expected savings, payback period, and subsidy details.</p>
      </div>
      <div class="step">
        <div class="step-num">3</div>
        <h4>Installation</h4>
        <p>Our certified team installs your panels and inverter with zero disruption to your daily routine.</p>
      </div>
      <div class="step">
        <div class="step-num">4</div>
        <h4>Switch On & Save</h4>
        <p>Your system goes live. Watch your meter run backward and your bills shrink every month.</p>
      </div>
    </div>
  </section>

  <!-- CONTACT -->
  <section id="contact">
    <div class="section-tag">Reach Out</div>
    <h2 class="section-title">Let's Get You Started</h2>

    <div class="contact-grid">
      <div class="contact-info">
        <p class="section-sub">Ready to make the switch to solar? Contact us today for a free site assessment and
          customised quote.</p>
        <div class="contact-item">
          <div class="contact-icon">📍</div>
          <div>
            <h4>Our Office</h4>
            <p>Plot No. 9, Shri Ekata Colony,<br>Market Yard, Sangli – 416416<br>Maharashtra, India</p>
          </div>
        </div>
        <div class="contact-item">
          <div class="contact-icon">📞</div>
          <div>
            <h4>Call Us</h4>
            <p><a href="tel:9422616067" style="color:var(--sun);text-decoration:none;">94226 16067</a><br>
              <a href="tel:9423040670" style="color:var(--sun);text-decoration:none;">94230 40670</a>
            </p>
          </div>
        </div>
        <div class="contact-item">
          <div class="contact-icon">✉️</div>
          <div>
            <h4>Email</h4>
            <p><a href="mailto:mrsolar1413@gmail.com"
                style="color:var(--sun);text-decoration:none;">mrsolar1413@gmail.com</a></p>
          </div>
        </div>
        <div class="contact-item">
          <div class="contact-icon">🕐</div>
          <div>
            <h4>Working Hours</h4>
            <p>Monday – Saturday: 9:00 AM – 7:00 PM<br>Sunday: By Appointment</p>
          </div>
        </div>
      </div>

      <div>
        <form class="contact-form" action="https://api.web3forms.com/submit" method="POST">
          <input type="hidden" name="access_key" value="2c575b0c-8f84-4096-8a73-74853a676199">
          <div class="form-row">
            <div class="form-group">
              <label>Full Name</label>
              <input type="text" name="Name" placeholder="Your Name" required>
            </div>
            <div class="form-group">
              <label>Phone Number</label>
              <input type="tel" name="Phone" placeholder="Your Mobile" required>
            </div>
          </div>
          <div class="form-group">
            <label>Email Address</label>
            <input type="email" name="Email" placeholder="your@email.com" required>
          </div>
          <div class="form-group">
            <label>Interested In</label>
            <select name="Service_Requested">
              <option>Residential Solar</option>
              <option>Commercial / Industrial</option>
              <option>Agricultural Solar Pump</option>
              <option>Battery Storage</option>
              <option>Maintenance / AMC</option>
              <option>Government Scheme Help</option>
            </select>
          </div>
          <div class="form-group">
            <label>Message</label>
            <textarea name="Message" placeholder="Tell us about your property and electricity usage..." required></textarea>
          </div>
          <button type="submit" class="form-submit">Send Enquiry ☀</button>
        </form>
      </div>
    </div>
  </section>


  <div class="map-container">
    <iframe
      src="https://www.google.com/maps/embed?pb=!1m14!1m12!1m3!1d762.9981079123179!2d74.58660057788686!3d16.85701494929973!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!5e1!3m2!1sen!2sin!4v1775199744083!5m2!1sen!2sin"
      width="100%" height="300" style="border:0; border-radius:12px;" allowfullscreen="" loading="lazy"
      referrerpolicy="no-referrer-when-downgrade">
    </iframe>
  </div>

  <!-- FOOTER -->
  <footer>
    <div>
      <div class="footer-logo">
        <img src="assets/1.png" alt="MR Solar Logo">
        <div>MR <span>Solar</span></div>
      </div>
      <div class="footer-tagline" style="margin-top:6px;">
        Solar Energy – A Step Towards Your Betterment
      </div>
    </div>

    <div class="footer-right">
      <p>© <span id="year"></span> MR Solar, Sangli. All rights reserved.</p>
      <div class="footer-links">
        <a href="<?php echo htmlspecialchars($portal_link); ?>" class="footer-link">Staff Login</a>
      </div>
    </div>
  </footer>

  <a href="#hero" class="float-sun" title="Back to top">☀</a>

  <script>
    document.getElementById("year").textContent = new Date().getFullYear();

    // Mobile Menu Toggle
    const hamburger = document.getElementById("hamburger");
    const mobileMenu = document.getElementById("mobileMenu");

    hamburger.addEventListener("click", () => {
      hamburger.classList.toggle("active");
      mobileMenu.classList.toggle("active");
    });

    // Close menu when a link is clicked
    const mobileLinks = mobileMenu.querySelectorAll("a");
    mobileLinks.forEach(link => {
      link.addEventListener("click", () => {
        hamburger.classList.remove("active");
        mobileMenu.classList.remove("active");
      });
    });

    // Close menu when scrolling
    window.addEventListener("scroll", () => {
      hamburger.classList.remove("active");
      mobileMenu.classList.remove("active");
    });
  </script>

</body>

</html>

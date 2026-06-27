<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>WorkVerra Solutions – Empowering Businesses Worldwide</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;600;700;900&family=Exo+2:wght@300;400;500;600&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="style.css" />
</head>
<body>

<!-- PAGE LOADER -->
<div id="loader">
  <div class="loader-logo">
    <div class="loader-w">W</div>
    <div class="loader-pulse"></div>
  </div>
</div>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg fixed-top" id="mainNav">
  <div class="container">
    <a class="navbar-brand" href="#">
      <span class="brand-work">WORK</span><span class="brand-verra">VERRA</span>
      <span class="brand-sol">SOLUTIONS</span>
    </a>
    <div class="d-flex align-items-center gap-3 ms-auto">
      <button class="navbar-toggler" type="button" id="hamburger">
        <span></span><span></span><span></span>
      </button>
    </div>
    <div class="navbar-collapse" id="navMenu">
      <ul class="navbar-nav ms-auto align-items-center">
        <li class="nav-item"><a class="nav-link" href="#home">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="#services">Services</a></li>
        <li class="nav-item"><a class="nav-link" href="#projects">Portfolio</a></li>
        <li class="nav-item"><a class="nav-link" href="#stats">About</a></li>
        <li class="nav-item"><a class="nav-link" href="#testimonials">Reviews</a></li>
        <li class="nav-item"><a class="nav-link nav-cta" href="#contact">Contact</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- MOBILE MENU OVERLAY -->
<div class="mobile-menu-overlay" id="mobileOverlay">
  <button class="close-mobile" id="closeMobile"><i class="fas fa-times"></i></button>
  <ul>
    <li><a href="#home" class="mob-link">Home</a></li>
    <li><a href="#services" class="mob-link">Services</a></li>
    <li><a href="#projects" class="mob-link">Portfolio</a></li>
    <li><a href="#stats" class="mob-link">About</a></li>
    <li><a href="#testimonials" class="mob-link">Reviews</a></li>
    <li><a href="#contact" class="mob-link">Contact</a></li>
  </ul>
</div>

<!-- HERO -->
<section id="home" class="hero-section">
  <canvas id="particleCanvas"></canvas>
  <div class="hero-content container text-center">
    <div class="hero-logo-wrap">
      <div class="logo-glow-ring"></div>
      <div class="hero-logo-letter">W</div>
      <div class="logo-arrow-up"></div>
    </div>
    <p class="hero-tag reveal">Premium Freelancing & Business Solutions</p>
    <h1 class="hero-heading reveal">Empowering Businesses <span class="glow-text">Worldwide</span></h1>
    <p class="hero-sub reveal">We deliver top-tier talent, cutting-edge design, and scalable tech solutions to fuel your growth.</p>
    <div class="hero-btns reveal">
      <a href="#contact" class="btn-primary-glow ripple">
        <i class="fas fa-users me-2"></i>Hire Top Experts
      </a>
      <a href="#projects" class="btn-outline-glow ripple">
        <i class="fas fa-briefcase me-2"></i>View Portfolio
      </a>
    </div>
    <div class="hero-scroll-hint">
      <div class="scroll-arrow"></div>
    </div>
  </div>
  <div class="hero-grid-overlay"></div>
</section>

<!-- STATS -->
<section id="stats" class="stats-section">
  <div class="container">
    <div class="row g-4 justify-content-center">
      <div class="col-6 col-md-3">
        <div class="stat-card reveal">
          <div class="stat-icon"><i class="fas fa-check-circle"></i></div>
          <div class="stat-num" data-target="1200">0</div>
          <div class="stat-label">Projects Completed</div>
        </div>
      </div>
      <div class="col-6 col-md-3">
        <div class="stat-card reveal">
          <div class="stat-icon"><i class="fas fa-smile"></i></div>
          <div class="stat-num" data-target="850">0</div>
          <div class="stat-label">Happy Clients</div>
        </div>
      </div>
      <div class="col-6 col-md-3">
        <div class="stat-card reveal">
          <div class="stat-icon"><i class="fas fa-globe"></i></div>
          <div class="stat-num" data-target="42">0</div>
          <div class="stat-label">Countries Served</div>
        </div>
      </div>
      <div class="col-6 col-md-3">
        <div class="stat-card reveal">
          <div class="stat-icon"><i class="fas fa-star"></i></div>
          <div class="stat-num" data-target="98">0</div>
          <div class="stat-label">% Satisfaction</div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- SERVICES -->
<section id="services" class="services-section">
  <div class="container">
    <div class="section-header text-center reveal">
      <span class="section-tag">What We Do</span>
      <h2>Our <span class="glow-text">Services</span></h2>
      <p>End-to-end solutions crafted by world-class experts</p>
    </div>
    <div class="row g-4 mt-4">
      <?php
      $services = [
        ["fas fa-code","Web Development","Custom websites, web apps, and e-commerce platforms built with the latest tech stack.","#00c6ff"],
        ["fas fa-database","Data Entry & Management","Accurate, fast, and secure data entry, processing, and management services.","#f7971e"],
        ["fas fa-paint-brush","Graphic Design","Stunning logos, branding, social media graphics, and UI/UX design.","#a855f7"],
        ["fas fa-mobile-alt","App Development","iOS and Android apps that deliver seamless user experiences.","#00c6ff"],
        ["fas fa-search","SEO & Marketing","Data-driven strategies to skyrocket your online visibility.","#f7971e"],
        ["fas fa-headset","Virtual Assistance","Dedicated VAs handling admin, emails, and customer support.","#a855f7"],
      ];
      foreach($services as $s): ?>
      <div class="col-md-6 col-lg-4">
        <div class="service-card reveal" style="--accent:<?= $s[3] ?>">
          <div class="service-icon"><i class="<?= $s[0] ?>"></i></div>
          <h4><?= $s[1] ?></h4>
          <p><?= $s[2] ?></p>
          <div class="service-glow"></div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- PROJECTS -->
<section id="projects" class="projects-section">
  <div class="container">
    <div class="section-header text-center reveal">
      <span class="section-tag">Our Work</span>
      <h2>Featured <span class="glow-text">Projects</span></h2>
      <p>A showcase of work we're proud of</p>
    </div>
    <div class="projects-carousel reveal" id="projectsCarousel">
      <?php
      $projects = [
        ["E-Commerce Platform","Web Development","Built a full-stack marketplace for 10K+ daily users","#00c6ff","fas fa-shopping-cart"],
        ["Brand Identity Suite","Graphic Design","Complete rebranding for a Fortune 500 company","#f7971e","fas fa-palette"],
        ["Data Analytics Dashboard","Data Management","Real-time analytics dashboard processing 1M+ records","#a855f7","fas fa-chart-line"],
        ["Mobile Banking App","App Development","Secure fintech app with 500K+ downloads","#00c6ff","fas fa-mobile-alt"],
        ["SEO Campaign","Digital Marketing","3x organic traffic in 6 months for SaaS client","#f7971e","fas fa-rocket"],
        ["CRM Integration","Web Development","Custom CRM with automated workflows","#a855f7","fas fa-cogs"],
      ];
      foreach($projects as $p): ?>
      <div class="project-card" style="--pc:<?= $p[3] ?>">
        <div class="project-icon"><i class="<?= $p[4] ?>"></i></div>
        <h4><?= $p[0] ?></h4>
        <span class="project-tag"><?= $p[1] ?></span>
        <p><?= $p[2] ?></p>
        <div class="project-overlay">
          <a href="#contact" class="btn-small-glow ripple">Get Similar</a>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <div class="carousel-controls text-center mt-4">
      <button class="carousel-btn" id="prevBtn"><i class="fas fa-chevron-left"></i></button>
      <button class="carousel-btn" id="nextBtn"><i class="fas fa-chevron-right"></i></button>
    </div>
  </div>
</section>

<!-- TESTIMONIALS -->
<section id="testimonials" class="testimonials-section">
  <div class="container">
    <div class="section-header text-center reveal">
      <span class="section-tag">Client Reviews</span>
      <h2>What Clients <span class="glow-text">Say</span></h2>
    </div>
    <div class="testimonials-wrap reveal" id="testimonialsWrap">
      <?php
      $testimonials = [
        ["Sarah Mitchell","CEO, TechNova Inc","WorkVerra delivered beyond expectations. Our e-commerce platform went live 2 weeks early and performance is incredible.","5"],
        ["James Okonkwo","Founder, BrightPath","The graphic design team is phenomenal. They captured our brand vision perfectly on the first draft!","5"],
        ["Maria Gonzalez","Director, DataSync","Fast, accurate, and professional data management services. Saved us 40+ hours weekly.","5"],
        ["Ryan Chen","CTO, LaunchHub","Exceptional web development. The code quality and communication were top-notch throughout.","5"],
      ];
      foreach($testimonials as $t): ?>
      <div class="testimonial-card">
        <div class="testi-stars"><?= str_repeat('<i class="fas fa-star"></i>', (int)$t[3]) ?></div>
        <p class="testi-text">"<?= $t[0] === "Sarah Mitchell" ? $t[2] : $t[2] ?>"</p>
        <div class="testi-author">
          <div class="testi-avatar"><?= strtoupper($t[0][0]) ?></div>
          <div>
            <div class="testi-name"><?= $t[0] ?></div>
            <div class="testi-role"><?= $t[1] ?></div>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <div class="testi-dots text-center mt-3" id="testiDots"></div>
  </div>
</section>

<!-- CONTACT SECTION -->
<section id="contact" class="contact-section">
  <div class="container">
    <div class="section-header text-center reveal">
      <span class="section-tag">Get In Touch</span>
      <h2>Start Your <span class="glow-text">Project</span></h2>
      <p>Tell us about your project and we'll get back within 24 hours</p>
    </div>
    <div class="row g-5 align-items-start mt-2">
      <div class="col-lg-5 reveal">
        <div class="contact-info-wrap">
          <div class="contact-info-item">
            <div class="ci-icon"><i class="fas fa-envelope"></i></div>
            <div><strong>Email</strong><br>info@workverra.com</div>
          </div>
          <div class="contact-info-item">
            <div class="ci-icon"><i class="fas fa-phone"></i></div>
            <div><strong>Phone</strong><br>+1 (555) 123-4567</div>
          </div>
          <div class="contact-info-item">
            <div class="ci-icon"><i class="fas fa-map-marker-alt"></i></div>
            <div><strong>Office</strong><br>Remote-First, Global Team</div>
          </div>
          <div class="social-links mt-4">
            <a href="#" class="social-btn"><i class="fab fa-linkedin"></i></a>
            <a href="#" class="social-btn"><i class="fab fa-twitter"></i></a>
            <a href="#" class="social-btn"><i class="fab fa-instagram"></i></a>
            <a href="#" class="social-btn"><i class="fab fa-upwork"></i></a>
          </div>
        </div>
      </div>
      <div class="col-lg-7 reveal">
        <div class="contact-form-card" id="contactFormCard">
          <div id="formSuccess" class="form-success-msg" style="display:none;">
            <i class="fas fa-check-circle"></i>
            <h4>Message Sent!</h4>
            <p>We'll contact you within 24 hours.</p>
          </div>
          <form id="contactForm" action="submit_contact.php" method="POST">
            <div class="row g-3">
              <div class="col-md-6">
                <div class="form-group-glow">
                  <input type="text" name="name" class="form-control-glow" placeholder="Your Name" required />
                  <span class="form-line"></span>
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-group-glow">
                  <input type="email" name="email" class="form-control-glow" placeholder="Email Address" required />
                  <span class="form-line"></span>
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-group-glow">
                  <input type="tel" name="phone" class="form-control-glow" placeholder="Phone Number" />
                  <span class="form-line"></span>
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-group-glow">
                  <select name="project_type" class="form-control-glow">
                    <option value="">Project Type</option>
                    <option>Web Development</option>
                    <option>Graphic Design</option>
                    <option>Data Entry</option>
                    <option>App Development</option>
                    <option>SEO & Marketing</option>
                    <option>Virtual Assistance</option>
                    <option>Other</option>
                  </select>
                  <span class="form-line"></span>
                </div>
              </div>
              <div class="col-12">
                <div class="form-group-glow">
                  <textarea name="message" class="form-control-glow" rows="4" placeholder="Tell us about your project..." required></textarea>
                  <span class="form-line"></span>
                </div>
              </div>
              <div class="col-12">
                <button type="submit" class="btn-primary-glow w-100 ripple">
                  <i class="fas fa-paper-plane me-2"></i>Send Message
                </button>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- FOOTER -->
<footer class="site-footer">
  <div class="container">
    <div class="row g-4">
      <div class="col-lg-4">
        <div class="footer-brand">
          <span class="brand-work">WORK</span><span class="brand-verra">VERRA</span>
          <span class="brand-sol d-block">SOLUTIONS</span>
        </div>
        <p class="footer-desc">A premium freelancing company delivering world-class digital solutions to businesses globally.</p>
        <div class="social-links">
          <a href="#" class="social-btn"><i class="fab fa-linkedin"></i></a>
          <a href="#" class="social-btn"><i class="fab fa-twitter"></i></a>
          <a href="#" class="social-btn"><i class="fab fa-instagram"></i></a>
          <a href="#" class="social-btn"><i class="fab fa-facebook"></i></a>
        </div>
      </div>
      <div class="col-6 col-lg-2">
        <h5 class="footer-heading">Services</h5>
        <ul class="footer-links">
          <li><a href="#">Web Dev</a></li>
          <li><a href="#">Graphic Design</a></li>
          <li><a href="#">Data Entry</a></li>
          <li><a href="#">App Dev</a></li>
          <li><a href="#">SEO</a></li>
        </ul>
      </div>
      <div class="col-6 col-lg-2">
        <h5 class="footer-heading">Company</h5>
        <ul class="footer-links">
          <li><a href="#">About Us</a></li>
          <li><a href="#">Portfolio</a></li>
          <li><a href="#">Testimonials</a></li>
          <li><a href="#">Blog</a></li>
          <li><a href="admin/login.php">Admin</a></li>
        </ul>
      </div>
      <div class="col-lg-4">
        <h5 class="footer-heading">Contact</h5>
        <p><i class="fas fa-envelope me-2 text-orange"></i>info@workverra.com</p>
        <p><i class="fas fa-phone me-2 text-orange"></i>+1 (555) 123-4567</p>
        <p><i class="fas fa-globe me-2 text-orange"></i>www.workverra.com</p>
      </div>
    </div>
    <div class="footer-bottom">
      <p>&copy; <?= date('Y') ?> WorkVerra Solutions. All Rights Reserved. | Designed with <i class="fas fa-heart text-orange"></i></p>
    </div>
  </div>
</footer>

<!-- FLOATING CONTACT BUTTON -->
<div class="float-contact" id="floatContact">
  <i class="fas fa-comments"></i>
  <span>Contact</span>
</div>

<!-- CONTACT MODAL -->
<div class="contact-modal-overlay" id="contactModal">
  <div class="contact-modal">
    <button class="modal-close" id="closeModal"><i class="fas fa-times"></i></button>
    <h3>Quick <span class="glow-text">Contact</span></h3>
    <p>We respond within 24 hours!</p>
    <form id="quickForm" action="submit_contact.php" method="POST">
      <input type="hidden" name="quick_form" value="1" />
      <div class="form-group-glow mb-3">
        <input type="text" name="name" class="form-control-glow" placeholder="Your Name" required />
      </div>
      <div class="form-group-glow mb-3">
        <input type="email" name="email" class="form-control-glow" placeholder="Email Address" required />
      </div>
      <div class="form-group-glow mb-3">
        <textarea name="message" class="form-control-glow" rows="3" placeholder="Your message..." required></textarea>
      </div>
      <button type="submit" class="btn-primary-glow w-100 ripple">Send <i class="fas fa-paper-plane ms-2"></i></button>
    </form>
  </div>
</div>

<!-- BACK TO TOP -->
<button class="back-to-top" id="backToTop"><i class="fas fa-arrow-up"></i></button>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="script.js"></script>
</body>
</html>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <base href="{{ url('/') }}/">
  <title>Reyhan Yoga Pratama | Web Developer</title>
  <meta content="Personal portfolio of Reyhan Yoga Pratama, a web developer focused on fast and elegant web experiences." name="description">
  <meta content="Reyhan, web developer, Laravel, JavaScript, portfolio" name="keywords">

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Manrope:wght@300;400;500;600;700&display=swap" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/vendor/aos/aos.css" rel="stylesheet">
  <link href="assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
  <link href="assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

  <!-- Main CSS File -->
  <link href="assets/css/main.css" rel="stylesheet">

  <style>
    :root {
      --ink: #2b2723;
      --muted: var(--muted-color);
      --accent: var(--accent-color);
      --line: var(--line-color);
      --surface: var(--surface-color);
      --surface-2: var(--surface-alt-color);
    }
    * { scroll-behavior: smooth; }
    body {
      font-family: 'Manrope', sans-serif;
      color: var(--default-color);
      background:
        radial-gradient(circle at 15% 10%, rgba(255,255,255,0.85) 0%, rgba(255,255,255,0.2) 45%, transparent 70%),
        radial-gradient(circle at 85% 0%, rgba(255,229,199,0.35) 0%, transparent 55%),
        #f7f3ef;
    }
    h1, h2, h3, .brand { font-family: 'Playfair Display', serif; letter-spacing: -0.02em; }
    a { color: inherit; }
    .section { padding: 96px 0; }
    .section-title h2 { font-size: clamp(1.8rem, 3vw, 2.6rem); color: var(--heading-color); }
    .section-title p { color: var(--muted); max-width: 760px; margin: 0 auto; }

    .header { background: transparent; }
    .navmenu ul { background: rgba(255,255,255,0.92); border: 1px solid var(--line); border-radius: 999px; padding: 10px 6px; box-shadow: 0 12px 30px rgba(38,30,20,0.08); }
    .navmenu a { color: var(--muted); }
    .navmenu a.active { color: var(--default-color); }
    .navmenu i { color: inherit; }

    .hero-section {
      position: relative;
      padding: 150px 0 110px;
      overflow: hidden;
      background:
        radial-gradient(circle at 80% 0%, rgba(181,122,56,0.12) 0%, rgba(255,255,255,0.4) 45%, transparent 70%);
    }
    .hero-section::before {
      content: "";
      position: absolute;
      inset: -10% -20% auto auto;
      width: 520px;
      height: 520px;
      background: radial-gradient(circle, rgba(255,255,255,0.7), transparent 70%);
      filter: blur(10px);
      pointer-events: none;
    }
    .hero-kicker { letter-spacing: 0.3em; text-transform: uppercase; color: var(--muted); font-size: 0.75rem; }
    .hero-title { font-size: clamp(2.6rem, 4.2vw, 4.8rem); line-height: 1.02; color: var(--heading-color); }
    .hero-sub { color: var(--muted); font-size: 1.05rem; max-width: 560px; }
    .pill { border: 1px solid var(--line); padding: 6px 14px; border-radius: 999px; font-size: 0.82rem; color: var(--muted); background: rgba(255,255,255,0.9); }

    .card-soft {
      background: var(--surface);
      border: 1px solid var(--line);
      border-radius: 18px;
      padding: 24px;
      box-shadow: 0 18px 40px rgba(38,30,20,0.08);
    }
    .card-soft:hover { border-color: rgba(181,122,56,0.35); }
    .badge-soft { background: rgba(181,122,56,0.12); color: var(--accent); padding: 6px 12px; border-radius: 10px; font-weight: 600; font-size: 0.8rem; }

    .btn-elegant { background: var(--accent); color: var(--contrast-color); padding: 12px 22px; border-radius: 12px; border: none; box-shadow: 0 12px 24px rgba(181,122,56,0.2); }
    .btn-outline-elegant { border: 1px solid rgba(181,122,56,0.6); color: var(--default-color); padding: 12px 22px; border-radius: 12px; background: transparent; }
    .btn-elegant:hover, .btn-outline-elegant:hover { transform: translateY(-1px); }

    .hero-aside { display: flex; flex-direction: column; gap: 18px; }
    .portrait-wrap { position: relative; padding: 28px; background: radial-gradient(circle at 30% 20%, #ffffff 0%, #f7f3ef 55%, #efe7de 100%); border: 1px solid var(--line); border-radius: 24px; display: flex; align-items: center; justify-content: center; min-height: 360px; }
    .portrait-img { width: min(70vw, 280px); height: min(70vw, 280px); border-radius: 50%; object-fit: cover; object-position: center 55%; display: block; margin: 0; box-shadow: 0 18px 40px rgba(38, 30, 20, 0.2); border: 6px solid #f7f3ef; }
    .portrait-tag { position: absolute; bottom: 14px; left: 50%; transform: translateX(-50%); background: rgba(255,255,255,0.92); border: 1px solid var(--line); padding: 6px 14px; border-radius: 999px; font-size: 0.78rem; color: var(--muted); }
    .hero-card { padding: 20px; }
    .hero-meta { display: flex; gap: 12px; flex-wrap: wrap; margin-top: 12px; color: var(--muted); font-size: 0.9rem; }
    .hero-meta i { color: var(--accent); margin-right: 6px; }

    .project-thumb { height: 200px; background: linear-gradient(120deg, #f0e7de, #f9f6f2); border-radius: 12px; border: 1px solid var(--line); }
    .progress { background: transparent; }
    .progress-bar-wrap { background: #f1ece6; border: 1px solid var(--line); }
    .progress-bar { background: var(--accent); }

    .info-item { background: var(--surface-2); border: 1px solid var(--line); border-radius: 14px; padding: 16px; }
    .footer { background: #f1ece6; border-top: 1px solid var(--line); }
    .text-muted { color: var(--muted) !important; }
    .skills .skill, .skills .val { color: var(--heading-color); }
    .contact .form-control { background: #ffffff; border: 1px solid var(--line); color: var(--default-color); }
    .contact .form-control::placeholder { color: #8c857d; }
    .contact button[type=\"submit\"] { background: var(--accent); color: var(--contrast-color); border: none; border-radius: 10px; padding: 10px 18px; }
  </style>
</head>

<body class="index-page">

  <header id="header" class="header d-flex flex-column justify-content-center">
    <i class="header-toggle d-xl-none bi bi-list"></i>
    <nav id="navmenu" class="navmenu">
      <ul>
        <li><a href="#hero" class="active"><i class="bi bi-house navicon"></i><span>Home</span></a></li>
        <li><a href="#about"><i class="bi bi-person navicon"></i><span>About</span></a></li>
        <li><a href="#skills"><i class="bi bi-stars navicon"></i><span>Skills</span></a></li>
        <li><a href="#projects"><i class="bi bi-grid navicon"></i><span>Projects</span></a></li>
        <li><a href="#services"><i class="bi bi-briefcase navicon"></i><span>Services</span></a></li>
        <li><a href="#contact"><i class="bi bi-envelope navicon"></i><span>Contact</span></a></li>
      </ul>
    </nav>
  </header>

  <main class="main">

    <!-- Hero Section -->
    <section id="hero" class="hero-section">
      <div class="container" data-aos="fade-up">
        <div class="row align-items-center gy-4">
          <div class="col-lg-7">
            <p class="hero-kicker">Reyhan Yoga Pratama</p>
            <h1 class="hero-title">Web Developer who builds fast & elegant experiences.</h1>
            <p class="hero-sub">I craft responsive, high-performance websites and web apps with a clean architecture mindset.</p>
            <div class="d-flex gap-3 flex-wrap mt-4">
              <a href="#projects" class="btn-elegant">View Projects</a>
              <a href="#contact" class="btn-outline-elegant">Contact Me</a>
            </div>
            <div class="d-flex gap-2 mt-4 flex-wrap">
              <span class="pill">Laravel</span>
              <span class="pill">JavaScript</span>
              <span class="pill">HTML/CSS</span>
              <span class="pill">Performance</span>
            </div>
          </div>
          <div class="col-lg-5">
            <div class="hero-aside">
              <div class="portrait-wrap">
                <img class="portrait-img" src="assets/img/reyhan.jpg.jpg" alt="Reyhan Yoga Pratama">
                <span class="portrait-tag">Based in Indonesia</span>
              </div>
              <div class="card-soft hero-card">
                <p class="mb-1 badge-soft">Available for work</p>
                <h3 class="mb-2">Let's build something refined.</h3>
                <p class="mb-0 text-muted">Tell me about your product idea or business goals and I'll help translate them into a clean, scalable web solution.</p>
                <div class="hero-meta">
                  <span><i class="bi bi-lightning-charge"></i> Fast delivery</span>
                  <span><i class="bi bi-layers"></i> Clean architecture</span>
                  <span><i class="bi bi-phone"></i> Responsive</span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- About Section -->
    <section id="about" class="about section">
      <div class="container section-title" data-aos="fade-up">
        <h2>About</h2>
        <p>I'm a web developer passionate about building responsive, high-performance, and user-friendly web applications. I possess extensive expertise in both front-end (HTML, CSS, JavaScript) and back-end (Laravel) development. I focus on writing clean code and scalable architecture to deliver effective digital solutions for businesses and others.</p>
      </div>
      <div class="container" data-aos="fade-up" data-aos-delay="100">
        <div class="row gy-4">
          <div class="col-lg-6">
            <div class="card-soft">
              <h3 class="mb-3">Work Principles</h3>
              <ul class="list-unstyled mb-0">
                <li class="mb-2"><i class="bi bi-check-circle me-2"></i>Performance-first development</li>
                <li class="mb-2"><i class="bi bi-check-circle me-2"></i>Elegant, readable code</li>
                <li class="mb-2"><i class="bi bi-check-circle me-2"></i>Responsive by default</li>
                <li><i class="bi bi-check-circle me-2"></i>Clear communication</li>
              </ul>
            </div>
          </div>
          <div class="col-lg-6">
            <div class="card-soft">
              <h3 class="mb-3">Focus</h3>
              <p class="mb-2">I enjoy crafting web experiences that feel refined and load fast on any device.</p>
              <p class="mb-0 text-muted">Open to freelance projects, collaboration, and long-term partnerships.</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Skills Section -->
    <section id="skills" class="skills section">
      <div class="container section-title" data-aos="fade-up">
        <h2>Skills</h2>
        <p>Core technologies I work with and continuously refine.</p>
      </div>
      <div class="container" data-aos="fade-up" data-aos-delay="100">
        <div class="row gy-4">
          <div class="col-lg-6">
            <div class="progress">
              <span class="skill"><span>HTML</span> <i class="val">90%</i></span>
              <div class="progress-bar-wrap">
                <div class="progress-bar" role="progressbar" aria-valuenow="90" aria-valuemin="0" aria-valuemax="100"></div>
              </div>
            </div>
            <div class="progress">
              <span class="skill"><span>CSS</span> <i class="val">85%</i></span>
              <div class="progress-bar-wrap">
                <div class="progress-bar" role="progressbar" aria-valuenow="85" aria-valuemin="0" aria-valuemax="100"></div>
              </div>
            </div>
            <div class="progress">
              <span class="skill"><span>JavaScript</span> <i class="val">80%</i></span>
              <div class="progress-bar-wrap">
                <div class="progress-bar" role="progressbar" aria-valuenow="80" aria-valuemin="0" aria-valuemax="100"></div>
              </div>
            </div>
          </div>
          <div class="col-lg-6">
            <div class="progress">
              <span class="skill"><span>Laravel</span> <i class="val">85%</i></span>
              <div class="progress-bar-wrap">
                <div class="progress-bar" role="progressbar" aria-valuenow="85" aria-valuemin="0" aria-valuemax="100"></div>
              </div>
            </div>
            <div class="progress">
              <span class="skill"><span>API Integration</span> <i class="val">75%</i></span>
              <div class="progress-bar-wrap">
                <div class="progress-bar" role="progressbar" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100"></div>
              </div>
            </div>
            <div class="progress">
              <span class="skill"><span>Performance</span> <i class="val">80%</i></span>
              <div class="progress-bar-wrap">
                <div class="progress-bar" role="progressbar" aria-valuenow="80" aria-valuemin="0" aria-valuemax="100"></div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Projects Section -->
    <section id="projects" class="portfolio section">
      <div class="container section-title" data-aos="fade-up">
        <h2>Projects</h2>
        <p>Selected works. These are placeholders until you add real projects.</p>
      </div>
      <div class="container" data-aos="fade-up" data-aos-delay="100">
        <div class="row gy-4">
          <div class="col-lg-4 col-md-6">
            <div class="card-soft">
              <div class="project-thumb mb-3"></div>
              <h4>Business Landing Page</h4>
              <p class="text-muted">Elegant landing page focused on conversions, speed, and clarity.</p>
              <a href="{{ route('portfolio.details') }}" class="text-decoration-none">View details</a>
            </div>
          </div>
          <div class="col-lg-4 col-md-6">
            <div class="card-soft">
              <div class="project-thumb mb-3"></div>
              <h4>Company Profile</h4>
              <p class="text-muted">Structured content, strong typography, and modern layout.</p>
              <a href="{{ route('portfolio.details') }}" class="text-decoration-none">View details</a>
            </div>
          </div>
          <div class="col-lg-4 col-md-6">
            <div class="card-soft">
              <div class="project-thumb mb-3"></div>
              <h4>Web Application UI</h4>
              <p class="text-muted">Clean interface for internal tools and dashboards.</p>
              <a href="{{ route('portfolio.details') }}" class="text-decoration-none">View details</a>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Services Section -->
    <section id="services" class="services section">
      <div class="container section-title" data-aos="fade-up">
        <h2>Services</h2>
        <p>Ways I can help your business grow with web technology.</p>
      </div>
      <div class="container" data-aos="fade-up" data-aos-delay="100">
        <div class="row gy-4">
          <div class="col-lg-4 col-md-6">
            <div class="card-soft">
              <h3>Web Development</h3>
              <p class="text-muted">Custom websites built with clean code and elegant UI.</p>
            </div>
          </div>
          <div class="col-lg-4 col-md-6">
            <div class="card-soft">
              <h3>Laravel Backend</h3>
              <p class="text-muted">Scalable back-end architecture and secure APIs.</p>
            </div>
          </div>
          <div class="col-lg-4 col-md-6">
            <div class="card-soft">
              <h3>Performance Optimization</h3>
              <p class="text-muted">Fast loading experiences for better engagement.</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="contact section">
      <div class="container section-title" data-aos="fade-up">
        <h2>Contact</h2>
        <p>Let's connect and discuss your project. This form is ready; add your real contact info later.</p>
      </div>
      <div class="container" data-aos="fade" data-aos-delay="100">
        <div class="row gy-4">
          <div class="col-lg-4">
            <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="200">
              <i class="bi bi-geo-alt flex-shrink-0"></i>
              <div>
                <h3>Location</h3>
                <p>Indonesia</p>
              </div>
            </div>
            <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="300">
              <i class="bi bi-envelope flex-shrink-0"></i>
              <div>
                <h3>Email</h3>
                <p>email@domain.com</p>
              </div>
            </div>
            <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="400">
              <i class="bi bi-telephone flex-shrink-0"></i>
              <div>
                <h3>WhatsApp</h3>
                <p>+62 8xx-xxxx-xxxx</p>
              </div>
            </div>
          </div>
          <div class="col-lg-8">
            <form action="{{ route('contact.submit') }}" method="post" class="php-email-form" data-aos="fade-up" data-aos-delay="200">
              @csrf
              <div class="row gy-4">
                <div class="col-md-6">
                  <input type="text" name="name" class="form-control" placeholder="Your Name" required="">
                </div>
                <div class="col-md-6 ">
                  <input type="email" class="form-control" name="email" placeholder="Your Email" required="">
                </div>
                <div class="col-md-12">
                  <input type="text" class="form-control" name="subject" placeholder="Subject" required="">
                </div>
                <div class="col-md-12">
                  <textarea class="form-control" name="message" rows="6" placeholder="Message" required=""></textarea>
                </div>
                <div class="col-md-12 text-center">
                  <div class="loading">Loading</div>
                  <div class="error-message"></div>
                  <div class="sent-message">Your message has been sent. Thank you!</div>
                  <button type="submit">Send Message</button>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>
    </section>

  </main>

  <footer id="footer" class="footer position-relative">
    <div class="container">
      <h3 class="sitename">Reyhan Yoga Pratama</h3>
      <p>Web developer focused on elegant, fast, and reliable digital experiences.</p>
      <div class="social-links d-flex justify-content-center">
        <a href=""><i class="bi bi-instagram"></i></a>
        <a href=""><i class="bi bi-linkedin"></i></a>
        <a href=""><i class="bi bi-github"></i></a>
      </div>
      <div class="container">
        <div class="copyright">
          <span>Copyright</span> <strong class="px-1 sitename">Reyhan</strong> <span>All Rights Reserved</span>
        </div>
      </div>
    </div>
  </footer>

  <!-- Scroll Top -->
  <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Vendor JS Files -->
  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets/vendor/php-email-form/validate.js"></script>
  <script src="assets/vendor/aos/aos.js"></script>
  <script src="assets/vendor/typed.js/typed.umd.js"></script>
  <script src="assets/vendor/purecounter/purecounter_vanilla.js"></script>
  <script src="assets/vendor/waypoints/noframework.waypoints.js"></script>
  <script src="assets/vendor/glightbox/js/glightbox.min.js"></script>
  <script src="assets/vendor/imagesloaded/imagesloaded.pkgd.min.js"></script>
  <script src="assets/vendor/isotope-layout/isotope.pkgd.min.js"></script>
  <script src="assets/vendor/swiper/swiper-bundle.min.js"></script>

  <!-- Main JS File -->
  <script src="assets/js/main.js"></script>

</body>

</html>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <base href="{{ url('/') }}/">
  <title>Project Details | Reyhan Yoga Pratama</title>
  <meta content="Project details page." name="description">

  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Manrope:wght@300;400;500;600;700&display=swap" rel="stylesheet">

  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/vendor/aos/aos.css" rel="stylesheet">
  <link href="assets/css/main.css" rel="stylesheet">

  <style>
    body { font-family: 'Manrope', sans-serif; background: var(--background-color); color: var(--default-color); }
    h1, h2, h3 { font-family: 'Playfair Display', serif; }
    .card-soft { background: var(--surface-color); border: 1px solid var(--line-color); border-radius: 16px; padding: 24px; box-shadow: 0 14px 30px rgba(38,30,20,0.06); }
  </style>
</head>

<body class="portfolio-details-page">
  <header id="header" class="header d-flex flex-column justify-content-center">
    <i class="header-toggle d-xl-none bi bi-list"></i>
    <nav id="navmenu" class="navmenu">
      <ul>
        <li><a href="{{ route('home') }}#hero"><i class="bi bi-house navicon"></i><span>Home</span></a></li>
        <li><a href="{{ route('home') }}#projects"><i class="bi bi-grid navicon"></i><span>Projects</span></a></li>
        <li><a href="{{ route('home') }}#contact"><i class="bi bi-envelope navicon"></i><span>Contact</span></a></li>
      </ul>
    </nav>
  </header>

  <main class="main">
    <div class="page-title" data-aos="fade">
      <div class="container">
        <nav class="breadcrumbs">
          <ol>
            <li><a href="{{ route('home') }}">Home</a></li>
            <li class="current">Project Details</li>
          </ol>
        </nav>
        <h1>Project Details</h1>
      </div>
    </div>

    <section class="section">
      <div class="container" data-aos="fade-up">
        <div class="row gy-4">
          <div class="col-lg-7">
            <div class="card-soft">
              <h2>Elegant Business Landing Page</h2>
              <p>This is a placeholder project page. You can replace the content with real project screenshots and descriptions.</p>
              <p>Key focus: speed, clarity, conversion-friendly sections, and elegant typography.</p>
            </div>
          </div>
          <div class="col-lg-5">
            <div class="card-soft">
              <h3>Project Info</h3>
              <ul class="list-unstyled mb-0">
                <li><strong>Category:</strong> Web Development</li>
                <li><strong>Stack:</strong> HTML, CSS, JavaScript, Laravel</li>
                <li><strong>Status:</strong> Placeholder</li>
                <li><strong>URL:</strong> <a href="#">example.com</a></li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </section>
  </main>

  <footer id="footer" class="footer position-relative">
    <div class="container">
      <p class="mb-0">Reyhan Yoga Pratama</p>
    </div>
  </footer>

  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets/vendor/aos/aos.js"></script>
  <script src="assets/js/main.js"></script>
</body>

</html>

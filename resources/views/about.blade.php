<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title> Hardware Hive </title>

  @vite(['resources/js/app.js', 'resources/css/styles.css'])

</head>
<body>
    
  <!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="#">Hardware Hive</a>

    <!-- Toggler -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
      aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-btn" href="/">Home</a></li>
        <li class="nav-item"><a class="nav-btn" href="/products">Products</a></li>
        <li class="nav-item"><a class="nav-btn active" href="">About</a></li>
        <li class="nav-item"><a class="nav-btn" href="/contact">Contact</a></li>
        <li class="nav-item"><a class="nav-btn" href="/cart">🛒 Cart</a></li>
        <li class="nav-item"><a class="nav-btn" href="#" data-bs-toggle="modal" data-bs-target="#loginModal">Login</a></li>
    </div>
  </div>
</nav>


  <!-- HERO -->
<label class="hero-section">
  <div class="hero-overlay">
    <h1>About Us</h1>
    <p>Information about us and our company.</p>
  </div>
</label>
<div class="navbar navbar-expand-lg navbar-dark bg-dark" style="height: 50px;"> </div>
  <!-- Main Content -->
  <section class="about-section container border border-2 rounded p-4 my-5 shadow border border-secondary">
    <div class="row g-4">
      <div class="col-md-6">
        <h2 class="mb-4">Our Story</h2>
        <p>At Hardware Hive, we are passionate about providing top-quality computer components and accessories to PC builders and tech enthusiasts. Our journey began with a simple mission: to make high-performance hardware accessible to everyone.</p>
        <p>We believe that building your own PC should be an exciting and rewarding experience. That's why we carefully curate our product selection to include only the best brands and latest technologies.</p>
      </div>
      <div class="col-md-6">
        <h2 class="mb-4">Why Choose Us?</h2>
        <ul>
          <li><strong>Quality Products:</strong> We source our products from trusted manufacturers to ensure reliability and performance.</li>
          <li><strong>Expert Advice:</strong> Our team of knowledgeable staff is always ready to assist you in finding the perfect components for your build.</li>
          <li><strong>Competitive Prices:</strong> We strive to offer competitive pricing without compromising on quality.</li>
          <li><strong>Customer Satisfaction:</strong> Your satisfaction is our priority. We are committed to providing excellent customer service and support.</li>
        </ul>
      </div>
    </div>
  </section>

  <div class="navbar navbar-expand-lg navbar-dark bg-dark" style="height: 50px;"> </div>
  <!-- Meet the Team Section -->
<section class="py-5">
  <div class="container">
    <h2 class="text-center mb-4">Meet the Team</h2>
    <div class="row align-items-center">
      
      <!-- Team Members -->
      <div class="col-md-4">
        <div class="card p-3 shadow-sm">
          <div class="d-flex align-items-center mb-3">
            <img src="/images/jhondrei.jpg" class="rounded-circle me-3" width="60" height="60" alt="Jhondrei">
            <div>
              <h5 class="mb-0">Jhondrei</h5>
              <small>Founder</small>
            </div>
          </div>
        </div>
      </div>

      <!-- Text + Image -->
      <div class="col-md-8">
        <h4>About Our Store</h4>
        <p>
          At Tech-Shop, we are passionate about providing the best computer parts
          and accessories for builders and gamers. Our team ensures high quality,
          affordability, and excellent customer service.
        </p>
        <img src="/images/about.webp" class="about-img" alt="Store">
      </div>

    </div>
  </div>
</section>


  <!-- FOOTER -->
  <footer class="bg-dark text-white text-center py-3">
    <p class="mb-0">© 2025 Tech-Shop | Designed for PC Builders</p>
  </footer>

  <!-- LOGIN MODAL -->
  <div class="modal fade" id="loginModal" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="loginModalLabel">Login</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form id="login-form" novalidate>
            <div class="mb-3">
              <label for="login-email" class="form-label">Email</label>
              <input type="email" class="form-control" id="login-email" placeholder="you@email.com" required>
            </div>
            <div class="mb-3">
              <label for="login-password" class="form-label">Password</label>
              <input type="password" class="form-control" id="login-password" placeholder="••••••••" required>
                <div id="login-invalid-feedback" class="invalid-feedback" style="display: none;">
                  Invalid email or password.
                </div>
            </div>
            <div class="d-grid">
              <button type="submit" class="btn btn-primary">Login</button>
            </div>
          </form>
        </div>
        <div class="modal-footer justify-content-center">
          <small>
            No account yet?
            <a href="#" id="openSignup" class="text-decoration-none text-primary" data-bs-toggle="modal" data-bs-target="#signupModal">Sign up here</a>
          </small>
        </div>
      </div>
    </div>
  </div>

  <!-- SIGN UP MODAL -->
  <div class="modal fade" id="signupModal" tabindex="-1" aria-labelledby="signupModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="signupModalLabel">Sign Up</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="text-center mb-3">
            <small>
              Already have an account?
              <a href="#" id="openLogin" class="text-decoration-none text-primary" data-bs-toggle="modal" data-bs-target="#loginModal">Login here</a>
            </small>
          </div>
          <form id="signup-form" novalidate>
            <div class="mb-3">
              <label for="signup-name" class="form-label">Full Name</label>
              <input type="text" class="form-control" placeholder="Full Name"id="signup-name" required>
              <div class="invalid-feedback">Please enter your name.</div>
            </div>
            <div class="mb-3">
              <label for="signup-email" class="form-label">Email</label>
              <input type="email" class="form-control" placeholder="you@gmail.com" id="signup-email" required>
              <div class="invalid-feedback">Please enter a valid email.</div>
            </div>
            <div class="mb-3">
              <label for="signup-address" class="form-label">Address</label>
              <input type="text" class="form-control" placeholder="Location" id="signup-address" required>
              <div class="invalid-feedback">Please enter your address.</div>
            </div>
            <div class="mb-3">
              <label for="signup-contact" class="form-label">Contact Number</label>
              <input type="tel" class="form-control" placeholder="0949835****" id="signup-contact" pattern="\\d+" required>
              <div class="invalid-feedback">Please enter a valid contact number (6–19 digits).</div>
            </div>
            <div class="mb-3">
              <label for="signup-password" class="form-label">Password</label>
              <input type="password" class="form-control" placeholder="••••••••" id="signup-password" required>
              <div class="invalid-feedback">Please enter your password.</div>
            </div>
            <div class="mb-3">
              <label for="signup-confirm" class="form-label">Retype Password</label>
              <input type="password" class="form-control" placeholder="••••••••" id="signup-confirm" required>
              <div class="invalid-feedback">Passwords do not match.</div>
            </div>
            <div class="d-grid">
              <button type="submit" class="btn btn-success">Create Account</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</body>
</html>

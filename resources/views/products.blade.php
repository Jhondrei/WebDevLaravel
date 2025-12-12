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

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
      aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-btn" href="/">Home</a></li>
        <li class="nav-item"><a class="nav-btn active" href="">Products</a></li>
        <li class="nav-item"><a class="nav-btn" href="/about">About</a></li>
        <li class="nav-item"><a class="nav-btn" href="/contact">Contact</a></li>
        <li class="nav-item"><a class="nav-btn" href="/cart">🛒 Cart</a></li>
        <li class="nav-item"><a class="nav-btn" href="#" data-bs-toggle="modal" data-bs-target="#loginModal">Login</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- HERO -->
<label class="hero-section products">
  <div class="hero-overlay">
    <h1>Products</h1>
    <p>Browse any products you are interested in!</p>
  </div>
</label>
<div class="navbar navbar-expand-lg navbar-dark bg-dark" style="height: 50px;"> </div>

  <!-- PRODUCTS -->
  <section class="py-5">
    <div class="container">
      <h2 class="text-center mb-4">Product Categories</h2>
      <div class="row g-4">
        <div class="col-md-4 col-lg-2 offset-lg-1 ">
          <div class="card h-100 text-center shadow-sm border border-secondary">
            <div class="card-body">
              <img src="/images/cpuicon.png" class="icon">
              <h5 class="card-title">Processors (CPU)</h5>
            </div>
          </div>
        </div>
        <div class="col-md-4 col-lg-2">
          <div class="card h-100 text-center shadow-sm border border-secondary">
            <div class="card-body">
              <img src="/images/gpuicon.png" class="icon">
              <h5 class="card-title">Graphics Cards (GPU)</h5>
            </div>
          </div>
        </div>
        <div class="col-md-4 col-lg-2">
          <div class="card h-100 text-center shadow-sm border border-secondary">
            <div class="card-body">
              <img src="/images/moboicon.png" class="icon">
              <h5 class="card-title">Motherboards</h5>
            </div>
          </div>
        </div>
        <div class="col-md-4 col-lg-2">
          <div class="card h-100 text-center shadow-sm border border-secondary">
            <div class="card-body">
              <img src="/images/ramicon.png" class="icon">
              <h5 class="card-title">Memory (RAM)</h5>
            </div>
          </div>
        </div>
        <div class="col-md-4 col-lg-2">
          <div class="card h-100 text-center shadow-sm border border-secondary">
            <div class="card-body">
              <img src="/images/ssdicon.png" class="icon">
              <h5 class="card-title">Storage (SSD/HDD)</h5>
            </div>
          </div>
        </div>
      </div>
    </div>
    <section class="py-5">
    <div class="container small">
      <div class="row g-4">
        <div class="col-md-6 col-lg-3">
          <div class="card h-100 text-center shadow-sm border border-secondary">
            <div class="card-body">
              <img src="/images/psuicon.png" class="icon">
              <h5 class="card-title">Power Supplies (PSU)</h5>
            </div>
          </div>
        </div>
        <div class="col-md-6 col-lg-3">
          <div class="card h-100 text-center shadow-sm border border-secondary">
            <div class="card-body">
              <img src="/images/caseicon.png" class="icon">
              <h5 class="card-title">Computer Cases</h5>
            </div>
          </div>
        </div>
        <div class="col-md-6 col-lg-3">
          <div class="card h-100 text-center shadow-sm border border-secondary">
            <div class="card-body">
              <img src="/images/coolericon.png" class="icon">
              <h5 class="card-title">CPU Cooler</h5>
            </div>
          </div>
        </div>
        <div class="col-md-6 col-lg-3">
          <div class="card h-100 text-center shadow-sm border border-secondary">
            <img src="/images/pcicon.png" class="icon">
            <div class="card-body">
              <h5 class="card-title">Prebuilt PC</h5>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
      <div class="container">
      <h2 class="text-center mb-4">Top Products</h2>
      <div class="row g-4">
        <div class="col-md-4">
          <div class="card h-100 border border-secondary">
            <img src= "/images/prepc.jpg" class="card-img-top product-img" alt="Product 1">
            <div class="card-body">
              <h5 class="card-title">Ryzen 7 7800X3D + RTX 5070</h5>
              <p class="card-text">$1,499.00</p>
              <a href="#" class="btn btn-primary w-100">Add to Cart</a>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card h-100 border border-secondary">
            <img src= "/images/7500f.png" class="card-img-top product-img" alt="Product 2">
            <div class="card-body">
              <h5 class="card-title">Ryzen 5 7500f</h5>
              <p class="card-text">$199.00</p>
              <a href="#" class="btn btn-primary w-100">Add to Cart</a>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card h-100 border border-secondary">
            <img src="/images/6600.png" class="card-img-top product-img" alt="Product 3">
            <div class="card-body">
              <h5 class="card-title">RX 6600 8GB</h5>
              <p class="card-text">$199.00</p>
              <a href="#" class="btn btn-primary w-100">Add to Cart</a>
            </div>
          </div>
        </div>
        <h2 class="text-center mb-4">More Products</h2>
        <div class="row g-4">
        <div class="col-md-4">
          <div class="card h-100 border border-secondary">
            <img src="/images/cpu.webp" class="card-img-top product-img" alt="Product 4">
            <div class="card-body">
              <h5 class="card-title">Ryzen 5 5600G</h5>
              <p class="card-text">$99.00</p>
              <a href="#" class="btn btn-primary w-100">Add to Cart</a>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card h-100 border border-secondary">
            <img src= "/images/ssd.png" class="card-img-top product-img" alt="Product 5">
            <div class="card-body">
              <h5 class="card-title">Samsung NVMe SSD 980</h5>
              <p class="card-text">$49.00</p>
              <a href="#" class="btn btn-primary w-100">Add to Cart</a>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card h-100 border border-secondary">
            <img src="/images/mobo.png" class="card-img-top product-img" alt="Product 6">
            <div class="card-body">
              <h5 class="card-title">MSI A320-M Pro</h5>
              <p class="card-text">$39.00</p>
              <a href="#" class="btn btn-primary w-100">Add to Cart</a>
            </div>
          </div>
        </div>
      </div>
      <div class="row g-4">
        <div class="col-md-4">
          <div class="card h-100 border border-secondary">
            <img src="/images/pccase.webp" class="card-img-top product-img" alt="Product 7">
            <div class="card-body">
              <h5 class="card-title">Deepcool PC Case</h5>
              <p class="card-text">$49.00</p>
              <a href="#" class="btn btn-primary w-100">Add to Cart</a>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card h-100 border border-secondary">
            <img src= "/images/ram.png" class="card-img-top product-img" alt="Product 8">
            <div class="card-body">
              <h5 class="card-title">Kingston Fury DDR5 RAM</h5>
              <p class="card-text">$99.00</p>
              <a href="#" class="btn btn-primary w-100">Add to Cart</a>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card h-100 border border-secondary">
            <img src="/images/psu.png" class="card-img-top product-img" alt="Product 9">
            <div class="card-body">
              <h5 class="card-title">MSI MAG A650GF</h5>
              <p class="card-text">$99.00</p>
              <a href="#" class="btn btn-primary w-100">Add to Cart</a>
            </div>
          </div>
        </div>
      </div>
      <div class="row g-4">
        <div class="col-md-4">
          <div class="card h-100 border border-secondary">
            <img src="/images/9060xt.png" class="card-img-top product-img" alt="Product 10">
            <div class="card-body">
              <h5 class="card-title">AMD 9060XT 16GB</h5>
              <p class="card-text">$449.00</p>
              <a href="#" class="btn btn-primary w-100">Add to Cart</a>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card h-100 border border-secondary">
            <img src= "/images/cpufan.webp" class="card-img-top product-img" alt="Product 11">
            <div class="card-body">
              <h5 class="card-title">Deepcool CPU Cooler</h5>
              <p class="card-text">$29.00</p>
              <a href="#" class="btn btn-primary w-100">Add to Cart</a>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card h-100 border border-secondary">
            <img src="/images/lianli.png" class="card-img-top product-img" alt="Product 12">
            <div class="card-body">
              <h5 class="card-title">LANCOOL 216 PC Case</h5>
              <p class="card-text">$99.00</p>
              <a href="#" class="btn btn-primary w-100">Add to Cart</a>
            </div>
          </div>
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

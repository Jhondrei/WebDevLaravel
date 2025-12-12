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
        <li class="nav-item"><a class="nav-btn active" href="">Home</a></li>
        <li class="nav-item"><a class="nav-btn" href="/products">Products</a></li>
        <li class="nav-item"><a class="nav-btn" href="/about">About</a></li>
        <li class="nav-item"><a class="nav-btn" href="/contact">Contact</a></li>
        <li class="nav-item"><a class="nav-btn" href="/cart">🛒 Cart</a></li>
        <li class="nav-item"><a class="nav-btn" href="#" data-bs-toggle="modal" data-bs-target="#loginModal">Login</a></li>
      </ul>
    </div>
  </div>
</nav>

</body>

  <!-- HERO -->
<label class="hero-section">
  
  <div class="hero-overlay">
  <a href="Products.html" style="text-decoration: none; color: white;">
    <h1>Welcome to Hardware Hive</h1>
    <p>Discover premium products for your computer needs</p>
  </a>
  </div>
</label>


  <!-- PRODUCTS -->
  <div class="navbar navbar-expand-lg navbar-dark bg-dark" style="height: 50px;"> </div>
  <section class="py-5">
    <div class="container">
      <h2 class="text-center mb-4">Featured Products</h2>
      <div class="row g-4">
        <div class="col-md-4  mb-4">
          <div class="card h-100 border border-secondary">
            <img src="/images/pccase.webp" class="card-img-top product-img" alt="Product 1">
            <div class="card-body">
              <h5 class="card-title">Deepcool Case</h5>
              <p class="card-text">$49.00</p>
              <a href="#" class="btn btn-primary w-100">Add to Cart</a>
            </div>
          </div>
        </div>
        <div class="col-md-4 mb-4">
          <div class="card h-100 border border-secondary">
            <img src= "/images/cpufan.webp" class="card-img-top product-img" alt="Product 2">
            <div class="card-body">
              <h5 class="card-title">Deepcool CPU Cooler</h5>
              <p class="card-text">$29.00</p>
              <a href="#" class="btn btn-primary w-100">Add to Cart</a>
            </div>
          </div>
        </div>
        <div class="col-md-4 mb-4">
          <div class="card h-100 border border-secondary">
            <img src="/images/6600.png" class="card-img-top product-img" alt="Product 3">
            <div class="card-body">
              <h5 class="card-title">RX 6600 8GB</h5>
              <p class="card-text">$199.00</p>
              <a href="#" class="btn btn-primary w-100">Add to Cart</a>
            </div>
          </div>
        </div>
      </div>
      <div class="row g-4">
        <div class="col-md-4 mb-4">
          <div class="card h-100 border border-secondary">
            <img src="/images/cpu.webp" class="card-img-top product-img" alt="Product 4">
            <div class="card-body">
              <h5 class="card-title">Ryzen 5 5600G</h5>
              <p class="card-text">$99.00</p>
              <a href="#" class="btn btn-primary w-100">Add to Cart</a>
            </div>
          </div>
        </div>
        <div class="col-md-4 mb-4">
          <div class="card h-100 border border-secondary">
            <img src= "/images/ssd.png" class="card-img-top product-img" alt="Product 5">
            <div class="card-body">
              <h5 class="card-title">Samsung NVMe SSD 980</h5>
              <p class="card-text">$49.00</p>
              <a href="#" class="btn btn-primary w-100">Add to Cart</a>
            </div>
          </div>
        </div>
        <div class="col-md-4 mb-4">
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
        <div class="col-md-4 mb-4">
          <div class="card h-100 border border-secondary">
            <img src="/images/7500f.png" class="card-img-top product-img" alt="Product 7">
            <div class="card-body">
              <h5 class="card-title">Ryzen 5 7500f with stock cooler</h5>
              <p class="card-text">$199.00</p>
              <a href="#" class="btn btn-primary w-100">Add to Cart</a>
            </div>
          </div>
        </div>
        <div class="col-md-4 mb-4">
          <div class="card h-100 border border-secondary">
            <img src= "/images/ram.png" class="card-img-top product-img" alt="Product 8">
            <div class="card-body">
              <h5 class="card-title">Kingston Fury DDR5 RAM</h5>
              <p class="card-text">$99.00</p>
              <a href="#" class="btn btn-primary w-100">Add to Cart</a>
            </div>
          </div>
        </div>
        <div class="col-md-4 mb-4">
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

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Cart - Hardware Hive</title>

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
        <li class="nav-item"><a class="nav-btn" href="/products">Products</a></li>
        <li class="nav-item"><a class="nav-btn" href="/about">About</a></li>
        <li class="nav-item"><a class="nav-btn" href="/contact">Contact</a></li>
        <li class="nav-item"><a class="nav-btn active" href="/cart">🛒 Cart <span class="badge bg-danger" id="cart-count">3</span></a></li>
        <li class="nav-item"><a class="nav-btn" href="#" data-bs-toggle="modal" data-bs-target="#loginModal">Login</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- HERO -->
<label class="hero-section cart">
  <div class="hero-overlay">
    <h1>Your Shopping Cart</h1>
    <p>Review your items and proceed to checkout</p>
  </div>
</label>
<div class="navbar navbar-expand-lg navbar-dark bg-dark" style="height: 50px;"> </div>

  <!-- CART CONTENT -->
  <section class="py-5">
    <div class="container">
      <div class="row">
        <!-- Cart Items -->
        <div class="col-lg-8">
          <div class="d-flex justify-content-between align-items-center mb-4">
            <h3>Cart Items (3)</h3>
            <button class="btn btn-outline-danger btn-sm" onclick="clearCart()">
              Clear Cart
            </button>
          </div>

          <!-- Cart Items List -->
          <div class="cart-items">
            <!-- Item 1 -->
            <div class="card mb-3 cart-item border border-secondary">
              <div class="row g-0">
                <div class="col-md-3">
                  <img src="/images/prepc.jpg" class="img-fluid rounded-start" alt="Ryzen 7 7800X3D + RTX 5070">
                </div>
                <div class="col-md-9">
                  <div class="card-body">
                    <div class="d-flex justify-content-between">
                      <div>
                        <h5 class="card-title">Ryzen 7 7800X3D + RTX 5070</h5>
                        <p class="text-muted mb-2">High-performance gaming PC</p>
                        <p class="text-success fw-bold">$1,499.00</p>
                      </div>
                      <button class="remove-btn" onclick="removeItem(1)">×</button>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mt-3">
                      <div class="quantity-controls">
                        <button class="btn btn-outline-secondary quantity-btn" onclick="updateQuantity(1, -1)">-</button>
                        <input type="text" class="form-control quantity-input" id="qty-1" value="1" readonly>
                        <button class="btn btn-outline-secondary quantity-btn" onclick="updateQuantity(1, 1)">+</button>
                      </div>
                      <div>
                        <h5 class="mb-0">$1,499.00</h5>
                        <small class="text-muted">Total</small>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Item 2 -->
            <div class="card mb-3 cart-item border border-secondary">
              <div class="row g-0">
                <div class="col-md-3">
                  <img src="/images/ram.png" class="img-fluid rounded-start" alt="Kingston Fury DDR5 RAM">
                </div>
                <div class="col-md-9">
                  <div class="card-body">
                    <div class="d-flex justify-content-between">
                      <div>
                        <h5 class="card-title">Kingston Fury DDR5 RAM</h5>
                        <p class="text-muted mb-2">32GB DDR5 6000MHz</p>
                        <p class="text-success fw-bold">$99.00</p>
                      </div>
                      <button class="remove-btn" onclick="removeItem(2)">×</button>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mt-3">
                      <div class="quantity-controls">
                        <button class="btn btn-outline-secondary quantity-btn" onclick="updateQuantity(2, -1)">-</button>
                        <input type="text" class="form-control quantity-input" id="qty-2" value="2" readonly>
                        <button class="btn btn-outline-secondary quantity-btn" onclick="updateQuantity(2, 1)">+</button>
                      </div>
                      <div>
                        <h5 class="mb-0">$198.00</h5>
                        <small class="text-muted">Total</small>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Item 3 -->
            <div class="card mb-3 cart-item border border-secondary">
              <div class="row g-0">
                <div class="col-md-3">
                  <img src="/images/ssd.png" class="img-fluid rounded-start" alt="Samsung NVMe SSD 980">
                </div>
                <div class="col-md-9">
                  <div class="card-body">
                    <div class="d-flex justify-content-between">
                      <div>
                        <h5 class="card-title">Samsung NVMe SSD 980</h5>
                        <p class="text-muted mb-2">1TB NVMe SSD</p>
                        <p class="text-success fw-bold">$49.00</p>
                      </div>
                      <button class="remove-btn" onclick="removeItem(3)">×</button>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mt-3">
                      <div class="quantity-controls">
                        <button class="btn btn-outline-secondary quantity-btn" onclick="updateQuantity(3, -1)">-</button>
                        <input type="text" class="form-control quantity-input" id="qty-3" value="1" readonly>
                        <button class="btn btn-outline-secondary quantity-btn" onclick="updateQuantity(3, 1)">+</button>
                      </div>
                      <div>
                        <h5 class="mb-0">$49.00</h5>
                        <small class="text-muted">Total</small>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Continue Shopping Button -->
          <div class="text-center mt-4">
            <a href="/products" class="btn btn-outline-primary">
              ← Continue Shopping
            </a>
          </div>
        </div>

        <!-- Order Summary -->
        <div class="col-lg-4">
          <div class="card summary-card border border-secondary">
            <div class="card-header bg-dark text-white">
              <h5 class="mb-0">Order Summary</h5>
            </div>
            <div class="card-body">
              <div class="d-flex justify-content-between mb-2">
                <span>Subtotal (3 items)</span>
                <span id="subtotal">$1,746.00</span>
              </div>
              <div class="d-flex justify-content-between mb-2">
                <span>Shipping</span>
                <span class="text-success">$0.00</span>
              </div>
              <div class="d-flex justify-content-between mb-2">
                <span>Tax</span>
                <span>$104.76</span>
              </div>
              <hr>
              <div class="d-flex justify-content-between mb-3">
                <h5>Total</h5>
                <h5 id="total-amount">$1,850.76</h5>
              </div>
              
              <!-- Shipping Info -->
              <div class="mb-4">
                <h6 class="mb-3">Shipping Information</h6>
                <div class="form-check mb-2">
                  <input class="form-check-input" type="radio" name="shipping" id="standard" checked>
                  <label class="form-check-label" for="standard">
                    Standard Shipping (5-7 days) - $0.00
                  </label>
                </div>
                <div class="form-check mb-2">
                  <input class="form-check-input" type="radio" name="shipping" id="express">
                  <label class="form-check-label" for="express">
                    Express Shipping (2-3 days) - $15.00
                  </label>
                </div>
                <div class="form-check">
                  <input class="form-check-input" type="radio" name="shipping" id="overnight">
                  <label class="form-check-label" for="overnight">
                    Overnight Shipping - $30.00
                  </label>
                </div>
              </div>

              <!-- Checkout Button -->
              <button class="btn btn-primary w-100 btn-lg mb-3" onclick="checkout()">
                Proceed to Checkout
              </button>
              
              <!-- Payment Methods -->
              <div class="text-center">
                <small class="text-muted">We accept</small>
                <div class="mt-2">
                  <span class="badge bg-light text-dark me-2">💳 Visa</span>
                  <span class="badge bg-light text-dark me-2">💳 Mastercard</span>
                  <span class="badge bg-light text-dark">📱 GCash</span>
                </div>
              </div>
            </div>
          </div>

          <!-- Promo Code -->
          <div class="card mt-3 border border-secondary">
            <div class="card-body">
              <h6 class="card-title">Promo Code</h6>
              <div class="input-group">
                <input type="text" class="form-control" placeholder="Enter promo code" id="promo-code">
                <button class="btn btn-outline-success" type="button" onclick="applyPromo()">Apply</button>
              </div>
              <small class="text-muted">Try: <span class="text-primary" style="cursor: pointer;" onclick="document.getElementById('promo-code').value = 'WELCOME10'">WELCOME10</span> for 10% off</small>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- FOOTER -->
  <footer class="bg-dark text-white text-center py-3">
    <p class="mb-0">© 2025 Hardware Hive | Designed for PC Builders</p>
  </footer>

  <<!-- LOGIN MODAL -->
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

</body>
</html>
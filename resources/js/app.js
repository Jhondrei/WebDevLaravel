import 'bootstrap/dist/css/bootstrap.min.css';
import 'bootstrap/dist/js/bootstrap.bundle.min.js';
import './bootstrap';

import { createInertiaApp } from '@inertiajs/vue3';
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';
import { createApp, h } from 'vue';
import { ZiggyVue } from '../../vendor/tightenco/ziggy';

const appName = import.meta.env.VITE_APP_NAME || 'Laravel';

createInertiaApp({
    title: (title) => `${title} - ${appName}`,
    resolve: (name) =>
        resolvePageComponent(
            `./Pages/${name}.vue`,
            import.meta.glob('./Pages/**/*.vue')
        ),
    setup({ el, App, props, plugin }) {
        return createApp({ render: () => h(App, props) })
            .use(plugin)
            .use(ZiggyVue)
            .mount(el);
    },
    progress: {
        color: '#4B5563',
    },
});

document.addEventListener("DOMContentLoaded", () => {
  const toggler = document.querySelector(".navbar-toggler");
  const collapse = document.querySelector(".navbar .collapse");

  if (toggler && collapse) {
    toggler.addEventListener("click", () => {
      collapse.classList.toggle("show");
    });
  }
});

// --- MAIN SCRIPT ---
document.addEventListener("DOMContentLoaded", () => {

  const fieldValidators = {
    'checkout-email': validateEmail,
  };

  const savedCart = localStorage.getItem("cart");
  const cart = savedCart ? JSON.parse(savedCart) : [];

  setupLoginForm();
  setupSignupForm();
  setupContactForm();


  function goToPage(pageName) {
    const routes = {
      home: "/",
      products: "/products",
      about: "/about",
      contact: "/contact",
      cart: "/cart"
    };

    attachProductEventListeners();
    attachOverviewModalListeners();
  }

 

  function attachOverviewModalListeners() {
    // Remove previous listeners to avoid duplicates
    document.querySelectorAll(".overview-btn").forEach(btn => {
      btn.onclick = null;
      btn.addEventListener("click", e => {
        e.preventDefault();
        const productId = btn.getAttribute("data-product-id");
        const data = productData[productId];
        if (!data) return;

        
        // Show modal
        if (window.bootstrap && window.bootstrap.Modal) {
          const modal = bootstrap.Modal.getOrCreateInstance(overviewModal);
          modal.show();
        }
      });
    });

    // Add to Cart from Overview Modal
    if (overviewAddToCart) {
      overviewAddToCart.onclick = () => {
        if (!currentOverviewProductId) return;
        const data = productData[currentOverviewProductId];
        if (!data) return;
        const existing = cart.find(item => item.name === data.name);
        if (existing) {
          existing.qty += 1;
        } else {
          cart.push({ name: data.name, price: data.price, img: data.images[0], qty: 1 });
        }
        renderCart();
        goToPage("cart");

        if (window.bootstrap && window.bootstrap.Modal) {
          const modal = bootstrap.Modal.getInstance(overviewModal);
          if (modal) modal.hide();
        }
      };
    }
  }
  
  function setupLoginForm() {
    const $form = $('#login-form');
    const $email = $('#login-email');
    const $password = $('#login-password');
    const $invalid = $('#login-invalid-feedback');

    restrictToEmail($email);

    $email.on('input blur', () => validateField($email, validateEmail));
    $password.on('input blur', () => validateField($password, validateNotEmpty));

    $form.on('submit', function (e) {
      e.preventDefault();
      const emailOk = validateField($email, validateEmail);
      const passOk = validateField($password, validateNotEmpty);

      if (!emailOk || !passOk) {
        $invalid.show();
        $email.addClass('is-invalid');
        $password.addClass('is-invalid');
        return;
      }

      $invalid.hide();
      console.log('Login success:', { email: $email.val(), password: $password.val() });
      bootstrap.Modal.getInstance(document.getElementById('loginModal'))?.hide();
    });
  }

  function setupSignupForm() {
    const $form = $('#signup-form');
    const $name = $('#signup-name');
    const $email = $('#signup-email');
    const $address = $('#signup-address');
    const $contact = $('#signup-contact');
    const $password = $('#signup-password');
    const $confirm = $('#signup-confirm');

    restrictToEmail($email);

    restrictToDigits($contact);

    $name.on('input blur', () => validateField($name, validateTextInput, 30));
    $email.on('input blur', () => validateField($email, validateEmail));
    $address.on('input blur', () => validateField($address, validateTextInput, 50));
    $contact.on('input blur', () => validateField($contact, validateContact));
    $password.on('input blur', () => {validateField($password, validateNotEmpty), validateField($confirm, val => val === $.trim($password.val()) && val.length > 0)});
    $confirm.on('input blur', () =>
      validateField($confirm, val => val === $.trim($password.val()) && val.length > 0)
    );

    $form.on('submit', function (e) {
      e.preventDefault();

      const valid =
        validateField($name, validateTextInput, 30) &&
        validateField($email, validateEmail) &&
        validateField($address, validateTextInput, 50) &&
        validateField($contact, validateContact) &&
        validateField($password, validateNotEmpty) &&
        validateField($confirm, val => val === $.trim($password.val()) && val.length > 0);

      if (!valid) return;

      console.log('Signup success:', {
        name: $name.val(),
        email: $email.val(),
        address: $address.val(),
        contact: $contact.val(),
        password: $password.val()
      });
      bootstrap.Modal.getInstance(document.getElementById('signupModal'))?.hide();
    });
  }

  function setupContactForm() {
    const $form = $('#contact-form');
    const $name = $('#contact-name');
    const $email = $('#contact-email');
    const $message = $('#contact-message');
    const $success = $('#contact-success');

    if (!$form.length) return;

    restrictToEmail($email);

    $name.on('input blur', () => {
      const val = $name.val();
      const $feedback = $('#name-feedback');
      if (val.trim().length === 0) {
        $feedback.text('Please enter your name.');
        $name.addClass('is-invalid');
      } else if (val.trim().length > 31) {
        $feedback.text('Name must be less than or equal to 30 characters.');
        $name.addClass('is-invalid');
      } else if (!validateTextInput($name.val())) {
        $feedback.text('Please enter your name.');
        $name.addClass('is-invalid');
        valid = false;
      } else {
        $name.removeClass('is-invalid');
      }
    });

    $email.on('input blur', () => {
      if (validateEmail($email.val())) {
        $email.removeClass('is-invalid');
      } else {
        $email.addClass('is-invalid');
      }
    });

    $message.on('input blur', () => {
      const val = $message.val();
      const $feedback = $('#message-feedback');
      if (val.trim().length === 0) {
        $feedback.text('Please enter your message.');
        $message.addClass('is-invalid');
      } else if (val.trim().length >= 1000) {
        $feedback.text('Message must be less than 1,000 characters.');
        $message.addClass('is-invalid');
      } else if (!validateTextInput($message.val())) {
        $feedback.text('Please enter your message.');
        $message.addClass('is-invalid');
        valid = false;
      } else {
        $message.removeClass('is-invalid');
      }
    });

    $form.on('submit', function (e) {
      e.preventDefault();
      let valid = true;

      if (!validateTextInput($name.val())) {
        $name.addClass('is-invalid');
        valid = false;
      } else {
        $name.removeClass('is-invalid');
      }

      if (!validateEmail($email.val())) {
        $email.addClass('is-invalid');
        valid = false;
      } else {
        $email.removeClass('is-invalid');
      }

      if (!validateTextInput($message.val())) {
        $message.addClass('is-invalid');
        valid = false;
      } else {
        $message.removeClass('is-invalid');
      }

      if (!valid) return;

      // Success
      showAlert("Your message has been sent!", "success");
      $success.removeClass('d-none');

      $form[0].reset();
      $name.removeClass('is-invalid');
      $email.removeClass('is-invalid');
      $message.removeClass('is-invalid');

      setTimeout(() => {
        $success.addClass('d-none');
      }, 3000);
    });
  }
  //clears modal inputs
  function resetModalForm(modalSelector) {
    const $modal = $(modalSelector);

    // When modal is fully hidden
    $modal.on('hidden.bs.modal', function () {
      const $form = $modal.find('form');
      $form.trigger('reset'); // clear all values

      // remove invalid classes
      $form.find('.is-invalid').removeClass('is-invalid');

      // hide any shared error feedbacks like login
      $form.find('.invalid-feedback').hide();
    });
  }

  /*
  dont change validation funcs :D nakalimutan ko jquery validation but works mostly the same
  will refactor nalang later
  */

  function restrictToDigits($el) {
    $el.on('keypress', e => {
      if (!/[0-9]/.test(String.fromCharCode(e.which))) e.preventDefault();
    });
  }

  function restrictToEmail($el) {
    $el.on('keypress', e => {
      const char = String.fromCharCode(e.which);
      const val = $el.val();
      if (!/[a-zA-Z0-9._@-]/.test(char) || (char === '@' && val.includes('@'))) {
        e.preventDefault();
      }
    });
  }

  function validateField($field, validator, ...args) {
    const value = $.trim($field.val());
    const isValid = validator(value, ...args);
    $field.toggleClass('is-invalid', !isValid);
    return isValid;
  }

  function validateTextInput(value, maxLength = 1000) {
    const trimmed = value.trim();
    if (!trimmed) return false;
    if (!/[a-zA-Z0-9]/.test(trimmed)) return false;
    if (trimmed.length > maxLength) return false;
    return true;
  }

  function validateNotEmpty(value) {
    return value.trim().length > 0;
  }

  function validateEmail(email) {
    if (typeof email !== 'string') return false;
    const s = email.trim();

    const parts = s.split('@');
    if (parts.length !== 2) return false;

    const [local, domain] = parts;
    if (!local || !domain) return false;

    // must start and end with alphanumeric, allowed chars in middle are . _ -
    if (!/^[A-Za-z0-9](?:[A-Za-z0-9._-]*[A-Za-z0-9])?$/.test(local)) return false;

    if (!/^[A-Za-z0-9.-]+\.[A-Za-z]{2,3}$/.test(domain)) return false;

    const labels = domain.split('.');
    for (const label of labels) {
      if (label.length === 0) return false;            
      if (!/[A-Za-z0-9]/.test(label)) return false;   
      if (/^-|-$/.test(label)) return false;          
    }

    return true;
  }
});

// Cart functionality
let cart = [
    { id: 1, name: 'Ryzen 7 7800X3D + RTX 5070', price: 1499.00, quantity: 1, image: '/images/prepc.jpg' },
    { id: 2, name: 'Kingston Fury DDR5 RAM', price: 99.00, quantity: 2, image: '/images/ram.png' },
    { id: 3, name: 'Samsung NVMe SSD 980', price: 49.00, quantity: 1, image: '/images/ssd.png' }
];

function updateCartCount() {
    const totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);
    document.getElementById('cart-count').textContent = totalItems;
    updateTotals();
}

function updateQuantity(itemId, change) {
    const item = cart.find(i => i.id === itemId);
    if (item) {
    item.quantity += change;
    if (item.quantity < 1) item.quantity = 1;
    
    // Update input
    document.getElementById(`qty-${itemId}`).value = item.quantity;
    
    // Update item total
    const itemCard = document.querySelector(`[onclick*="removeItem(${itemId})"]`).closest('.cart-item');
    const totalElement = itemCard.querySelector('.card-body .d-flex:last-child h5');
    totalElement.textContent = `$${(item.price * item.quantity).toFixed(2)}`;
    
    updateCartCount();
    }
}

function removeItem(itemId) {
    if (confirm('Remove this item from cart?')) {
    cart = cart.filter(item => item.id !== itemId);
    const itemElement = document.querySelector(`[onclick*="removeItem(${itemId})"]`).closest('.cart-item');
    itemElement.remove();
    updateCartCount();
    
    // If cart is empty, show empty message
    if (cart.length === 0) {
        showEmptyCart();
    }
    }
}

function clearCart() {
    if (confirm('Are you sure you want to clear your cart?')) {
    cart = [];
    document.querySelector('.cart-items').innerHTML = '';
    updateCartCount();
    showEmptyCart();
    }
}

function showEmptyCart() {
    const cartItemsDiv = document.querySelector('.cart-items');
    cartItemsDiv.innerHTML = `
    <div class="empty-cart">
        <div class="empty-cart-icon">🛒</div>
        <h3>Your cart is empty</h3>
        <p class="text-muted mb-4">Add some products to get started!</p>
        <a href="/products" class="btn btn-primary">Browse Products</a>
    </div>
    `;
    document.querySelector('.d-flex.justify-content-between.mb-4').style.display = 'none';
    document.getElementById('subtotal').textContent = '$0.00';
    document.getElementById('total-amount').textContent = '$0.00';
}

function updateTotals() {
    let subtotal = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
    const tax = subtotal * 0.06; // 6% tax
    const total = subtotal + tax;
    
    document.getElementById('subtotal').textContent = `$${subtotal.toFixed(2)}`;
    document.getElementById('total-amount').textContent = `$${total.toFixed(2)}`;
}

function applyPromo() {
    const promoCode = document.getElementById('promo-code').value.toUpperCase();
    const totalElement = document.getElementById('total-amount');
    let total = parseFloat(totalElement.textContent.replace('$', ''));
    
    if (promoCode === 'WELCOME10') {
    const discount = total * 0.10;
    total -= discount;
    totalElement.innerHTML = `<span class="text-decoration-line-through text-muted">$${(total + discount).toFixed(2)}</span> <span class="text-danger">$${total.toFixed(2)}</span>`;
    alert(`Promo code applied! You saved $${discount.toFixed(2)}`);
    } else if (promoCode) {
    alert('Invalid promo code');
    }
}

function checkout() {
    if (cart.length === 0) {
    alert('Your cart is empty!');
    return;
    }
    
    // In a real app, this would redirect to checkout page
    const total = document.getElementById('total-amount').textContent;
    if (confirm(`Proceed to checkout? Total: ${total}\n\nThis is a demo page. In a real application, you would be redirected to payment processing.`)) {
    alert('Checkout functionality would be implemented here!\n\nIn a real app, you would:\n1. Collect shipping info\n2. Process payment\n3. Create order\n4. Send confirmation');
    }
}

// Initialize cart
updateCartCount();
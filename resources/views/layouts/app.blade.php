<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title', 'Crafts by Onele | Luxury Handmade Candles &amp; Gifting — Gauteng, South Africa')</title>
<meta name="description" content="Crafts by Onele creates beautifully handcrafted luxury candles in Gauteng, South Africa. Explore our candle collections, custom & corporate gifting, and order directly via WhatsApp.">
<meta name="keywords" content="handmade candles, luxury candles, South Africa, Gauteng, candle gifts, corporate gifting, wedding favours, Crafts by Onele">
<meta property="og:title" content="Crafts by Onele — Luxury Handmade Candles & Gifting">
<meta property="og:description" content="Handcrafted candles designed to bring warmth, elegance and a little luxury into every space. Gauteng, South Africa.">
<meta property="og:type" content="website">
<link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Crect width='100' height='100' rx='20' fill='%23171717'/%3E%3Ctext x='50' y='68' font-size='52' text-anchor='middle' fill='%23C5A46D' font-family='Georgia,serif' font-style='italic'%3EO%3C/text%3E%3C/svg%3E">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400;1,500&family=Jost:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/style.css') }}">
<link rel="preload" as="image" href="{{ asset('images/custom_hero.webp') }}" media="(min-width:861px)" fetchpriority="high">
<link rel="preload" as="image" href="{{ asset('images/custom_hero-mobile.webp') }}" media="(max-width:860px)" fetchpriority="high">
</head>
<body>
<a href="#main" class="skip-link">Skip to content</a>

<header class="site-nav" id="siteNav">
  <div class="container">
    <a href="{{ route('home') }}" class="brand" aria-label="Crafts by Onele — Home">
      <span class="brand-mark" aria-hidden="true">O</span>
      <span class="brand-name"><span class="n1">Crafts by Onele</span><span class="n2">Handmade Candles</span></span>
    </a>
    <nav aria-label="Primary">
      <ul class="nav-links">
        <li><a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Home</a></li>
        <li><a href="{{ route('collection') }}" class="{{ request()->routeIs('collection') ? 'active' : '' }}">Our Collection</a></li>
        <li><a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'active' : '' }}">About Us</a></li>
        <li><a href="{{ route('custom') }}" class="{{ request()->routeIs('custom') ? 'active' : '' }}">Custom Orders</a></li>
        <li><a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'active' : '' }}">Contact</a></li>
      </ul>
    </nav>
    <button class="hamburger" id="hamburger" aria-label="Open menu" aria-expanded="false" aria-controls="mobileMenu">
      <span></span><span></span><span></span>
    </button>
  </div>
</header>
<div class="mobile-menu" id="mobileMenu" aria-hidden="true">
  <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Home</a>
  <a href="{{ route('collection') }}" class="{{ request()->routeIs('collection') ? 'active' : '' }}">Our Collection</a>
  <a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'active' : '' }}">About Us</a>
  <a href="{{ route('custom') }}" class="{{ request()->routeIs('custom') ? 'active' : '' }}">Custom Orders</a>
  <a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'active' : '' }}">Contact</a>
  <a class="btn btn-gold" href="#" data-wa="general">Enquire Now</a>
</div>
<main id="main">
    @yield('content')
</main>

<footer class="site-footer">
  <div class="container">
    <div class="footer-top">
      <div class="footer-about">
        <a href="{{ route('home') }}" class="brand" aria-label="Crafts by Onele — Home">
          <span class="brand-mark" aria-hidden="true">O</span>
          <span class="brand-name"><span class="n1">Crafts by Onele</span><span class="n2">Handmade Candles</span></span>
        </a>
        <p>Handcrafted luxury candles made with love in Gauteng, South Africa. Designed to bring warmth, elegance and a little luxury into every space.</p>
        <a class="btn btn-ghost" href="{{ route('collection') }}" style="padding:.7rem 1.4rem;font-size:.68rem">Browse Collection</a>
      </div>
      <nav aria-label="Footer">
        <h4>Explore</h4>
        <ul class="footer-links">
          <li><a href="{{ route('home') }}">Home</a></li>
          <li><a href="{{ route('collection') }}">Our Collection</a></li>
          <li><a href="{{ route('about') }}">About Us</a></li>
          <li><a href="{{ route('custom') }}">Custom Orders</a></li>
          <li><a href="{{ route('contact') }}">Contact</a></li>
        </ul>
      </nav>
      <div>
        <h4>Occasions</h4>
        <ul class="footer-links">
          <li><a href="{{ route('custom') }}">Wedding Favours</a></li>
          <li><a href="{{ route('custom') }}">Corporate Gifting</a></li>
          <li><a href="{{ route('custom') }}">Personalised Orders</a></li>
          <li><a href="{{ route('collection') }}">Shop Candles</a></li>
        </ul>
      </div>
      <div>
        <h4>Get in Touch</h4>
        <ul class="footer-contact">
          <li>
            <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12.04 2a9.9 9.9 0 0 0-8.51 14.9L2 22l5.25-1.38A9.9 9.9 0 1 0 12.04 2Zm5.8 14.06c-.24.68-1.4 1.3-1.93 1.35-.5.05-1.13.07-1.83-.12a16 16 0 0 1-1.66-.6c-2.92-1.26-4.83-4.2-4.98-4.4-.14-.2-1.18-1.57-1.18-3s.75-2.13 1.02-2.42c.26-.29.57-.36.76-.36h.55c.17 0 .41-.07.64.48.24.58.81 1.99.88 2.13.07.15.12.32.02.5-.1.2-.16.32-.31.5l-.46.53c-.15.15-.31.31-.13.6.17.3.77 1.27 1.66 2.06 1.14 1.02 2.1 1.34 2.4 1.49.29.14.46.12.63-.07.17-.2.72-.85.92-1.14.19-.29.38-.24.64-.14.26.09 1.67.78 1.96.93.29.14.48.21.55.34.07.12.07.68-.17 1.35Z"/></svg>
            <a class="wa-inline" href="#" data-wa="general">WhatsApp Us</a>
          </li>
          <li>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>
            <a href="#" id="footerEmailLink">Email Us</a>
          </li>
          <li>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.2" cy="6.8" r=".9" fill="currentColor" stroke="none"/></svg>
            <a href="https://www.instagram.com/crafts.by.onele/" target="_blank" rel="noopener">@@crafts.by.onele</a>
          </li>
          <li>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M12 21c-3.5-2-7-5.5-7-10a7 7 0 0 1 14 0c0 4.5-3.5 8-7 10Z"/><path d="M12 11a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5Z"/></svg>
            <span>Gauteng, South Africa</span>
          </li>
        </ul>
      </div>
    </div>
    <div class="footer-bottom">
      <span>© <span id="year">2026</span> Crafts by Onele. All rights reserved.</span>
      <span class="serif-italic">Crafted with Love. Designed to Illuminate.</span>
    </div>
  </div>
</footer>

<!-- Product details modal -->
<div class="modal-overlay" id="productModal" role="dialog" aria-modal="true" aria-labelledby="modalTitle">
  <div class="product-modal">
    <button class="modal-close" id="modalClose" aria-label="Close product details">
      <svg viewBox="0 0 24 24" fill="none"><path d="M6 6l12 12M18 6L6 18" stroke="currentColor" stroke-width="2.1" stroke-linecap="round"/></svg>
    </button>
    <div class="modal-gallery">
      <img class="main-img" id="modalMainImg" src="" alt="" decoding="async">
      <div class="thumbs" id="modalThumbs"></div>
    </div>
    <div class="modal-body">
      <span class="product-cat" id="modalCat"></span>
      <h2 id="modalTitle"></h2>
      <div class="modal-price" id="modalPrice"></div>
      <span class="availability" id="modalAvail"></span>
      <p class="modal-desc" id="modalDesc"></p>
      <div id="modalAttrs"></div>
      <div class="attr-block" id="modalSpecsBlock"><h4>Specifications</h4><ul class="spec-list" id="modalSpecs"></ul></div>
      <div class="modal-actions">
        <a class="btn btn-whatsapp" id="modalWaBtn" href="#" target="_blank" rel="noopener">
          <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12.04 2a9.9 9.9 0 0 0-8.51 14.9L2 22l5.25-1.38A9.9 9.9 0 1 0 12.04 2Zm5.8 14.06c-.24.68-1.4 1.3-1.93 1.35-.5.05-1.13.07-1.83-.12a16 16 0 0 1-1.66-.6c-2.92-1.26-4.83-4.2-4.98-4.4-.14-.2-1.18-1.57-1.18-3s.75-2.13 1.02-2.42c.26-.29.57-.36.76-.36h.55c.17 0 .41-.07.64.48.24.58.81 1.99.88 2.13.07.15.12.32.02.5-.1.2-.16.32-.31.5l-.46.53c-.15.15-.31.31-.13.6.17.3.77 1.27 1.66 2.06 1.14 1.02 2.1 1.34 2.4 1.49.29.14.46.12.63-.07.17-.2.72-.85.92-1.14.19-.29.38-.24.64-.14.26.09 1.67.78 1.96.93.29.14.48.21.55.34.07.12.07.68-.17 1.35Z"/></svg>
          Enquire on WhatsApp
        </a>
      </div>
    </div>
  </div>
</div>

<!-- Floating WhatsApp -->
<a class="wa-float" id="waFloat" href="#" aria-label="Chat with Crafts by Onele on WhatsApp" data-wa="general">
  <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12.04 2a9.9 9.9 0 0 0-8.51 14.9L2 22l5.25-1.38A9.9 9.9 0 1 0 12.04 2Zm5.8 14.06c-.24.68-1.4 1.3-1.93 1.35-.5.05-1.13.07-1.83-.12a16 16 0 0 1-1.66-.6c-2.92-1.26-4.83-4.2-4.98-4.4-.14-.2-1.18-1.57-1.18-3s.75-2.13 1.02-2.42c.26-.29.57-.36.76-.36h.55c.17 0 .41-.07.64.48.24.58.81 1.99.88 2.13.07.15.12.32.02.5-.1.2-.16.32-.31.5l-.46.53c-.15.15-.31.31-.13.6.17.3.77 1.27 1.66 2.06 1.14 1.02 2.1 1.34 2.4 1.49.29.14.46.12.63-.07.17-.2.72-.85.92-1.14.19-.29.38-.24.64-.14.26.09 1.67.78 1.96.93.29.14.48.21.55.34.07.12.07.68-.17 1.35Z"/></svg>
</a>

<script>window.PRODUCTS_DATA = @json($products); window.CATEGORIES_DATA = @json($categories);</script>
<script src="{{ asset('js/script.js') }}"></script>
</body>
</html>

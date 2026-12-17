@extends('layouts.app')
@section('title', 'Crafts by Onele | Luxury Handmade Candles & Gifting — Gauteng, South Africa')

@section('content')
  <!-- HERO -->
  <div class="hero" id="hero">
    <div class="hero-bg" id="heroBg"></div>
    <div class="hero-content">
      <span class="hero-eyebrow">Crafts by Onele · Gauteng, South Africa</span>
      <h1>Light Up <em>Your Moments.</em></h1>
      <p>Discover beautifully handcrafted candles designed to bring warmth, elegance and a little luxury into every space, perfect for homes, events & gifting.</p>
    </div>
  </div>

  <!-- BRAND INTRODUCTION -->
  <section class="section">
    <div class="container">
      <div class="intro-split">
        <div class="intro-media reveal">
          <img id="introImg" src="{{ asset(\'images/7f433ed4978c.webp\') }}" alt="Handcrafted candles styled in a warm, elegant interior" loading="lazy" decoding="async">
          <div class="frame-tag"><b>Crafted with Love.</b>Designed to Illuminate.</div>
        </div>
        <div class="intro-body">
          <span class="eyebrow">Our Philosophy</span>
          <h2>More Than Just a Candle.</h2>
          <p>At Crafts by Onele, we believe that the smallest details can create the most beautiful experiences. Our handmade candles bring warmth, elegance and thoughtful craftsmanship to your homes, celebrations and special occasions.</p>
          <p>Every piece is created with patience and intention — from the first pour of wax to the final finish — so that when you light one of our candles, you are not simply burning wax. You are setting a mood, marking a moment and adding a quiet kind of luxury to the everyday.</p>
          <p class="intro-sign">— Onele, Crafts by Onele</p>
          <div class="intro-stats">
            <div><b>100%</b><span>Handcrafted</span></div>
            <div><b>1&nbsp;×</span><span>Made With Care</span></div>
            <div><b>Gauteng</b><span>Made in South Africa</span></div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- FEATURED COLLECTION -->
  <section class="section section-beige">
    <div class="container container-wide">
      <div class="section-head center reveal">
        <span class="eyebrow">Featured Collection</span>
        <h2>Signature Pieces, Made by Hand.</h2>
        <p class="section-lead center">A curated selection from our current range. Each candle is crafted in small batches in Gauteng — explore the full collection for more.</p>
      </div>
      <div class="product-grid" id="featuredGrid">
            @foreach ($featuredProducts as $product)
                @include('partials.product-card', ['product' => $product])
            @endforeach
        </div>
      <div class="grid-cta reveal">
        <a class="btn btn-dark" href="{{ route('collection') }}">View Full Collection</a>
      </div>
    </div>
  </section>

  <!-- WHY CHOOSE US -->
  <section class="section">
    <div class="container">
      <div class="section-head center reveal">
        <span class="eyebrow">Why Choose Us</span>
        <h2>The Difference Is in the Details.</h2>
      </div>
      <div class="feature-grid">
        <div class="feature-card reveal">
          <div class="feature-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M12 21c-3.5-2-7-5.5-7-10a7 7 0 0 1 14 0c0 4.5-3.5 8-7 10Z"/><path d="M12 11a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5Z"/></svg></div>
          <h3>Handmade With Care</h3>
          <p>Every candle is poured, finished and inspected by hand — no two pieces are ever exactly alike.</p>
        </div>
        <div class="feature-card reveal d1">
          <div class="feature-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M12 3l2.2 4.9L19 9.5l-3.6 3.6.7 5.4L12 16l-4.1 2.5.7-5.4L5 9.5l4.8-1.6L12 3Z"/></svg></div>
          <h3>Beautifully Designed</h3>
          <p>Thoughtful shapes, refined finishes and a considered palette — designed to complement any interior.</p>
        </div>
        <div class="feature-card reveal d2">
          <div class="feature-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="8" width="18" height="4" rx="1"/><path d="M5 12v9h14v-9M12 8v13M12 8s-1-3 1-5"/></svg></div>
          <h3>Perfect for Gifting</h3>
          <p>Whether for a birthday, a thank-you or a gesture of love, our candles make unforgettable gifts.</p>
        </div>
        <div class="feature-card reveal d3">
          <div class="feature-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M12 2v4M5 9l2 4H3l2-4Zm14 0l2 4h-4l2-4ZM8 9l2 4H6l2-4Zm8 0l2 4h-4l2-4Z"/><path d="M4 21h16M7 13c0 3 2 5 5 8 3-3 5-5 5-8"/></svg></div>
          <h3>Made for Special Moments</h3>
          <p>From intimate dinners to grand celebrations, our candles are made to make moments memorable.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- CUSTOM & CORPORATE GIFTING -->
  <section class="gifting" id="giftingBg" style="background-image:linear-gradient(rgba(23,23,23,.9),rgba(23,23,23,.82)),url('{{ asset('images/654ceb682682.webp') }}')">
    <div class="container">
      <div class="gift-split">
        <div class="reveal">
          <span class="eyebrow">Custom &amp; Corporate Gifting</span>
          <h2>Make Every Occasion Memorable.</h2>
          <p>From thoughtful individual gifts to elegant event favours and corporate gifting, discover personalised candle experiences designed to leave a lasting impression.</p>
          <ul class="gift-points">
            <li>Wedding &amp; event favours tailored to your theme</li>
            <li>Corporate gifts for clients, teams and partners</li>
            <li>Personalised labels, packaging and bulk orders</li>
          </ul>
          <a class="btn btn-gold" href="{{ route('custom') }}">Discuss Your Custom Order</a>
        </div>
        <div class="gift-media reveal d1">
          <img id="giftImg1" src="{{ asset(\'images/9d1d9a12a0e8.webp\') }}" alt="Elegantly packaged candle gift" loading="lazy" decoding="async">
          <img id="giftImg2" src="{{ asset(\'images/85bc5519c942.webp\') }}" alt="Candle gift set with ribbon" loading="lazy" decoding="async">
          <img id="giftImg3" src="{{ asset(\'images/3ddd0a7fe8f6.webp\') }}" alt="Luxury candle presentation" loading="lazy" decoding="async">
        </div>
      </div>
    </div>
  </section>

  <!-- INSTAGRAM -->
  <section class="section">
    <div class="container">
      <div class="insta-head reveal">
        <span class="eyebrow">Follow Our Journey</span>
        <h2>A Little Inspiration from Our World.</h2>
        <p class="section-lead center">Glimpses of our craft, our newest creations and the moments our candles help to illuminate — shared daily on Instagram.</p>
      </div>
      <div class="insta-grid" id="instaGrid">
            @foreach ($instaImages as $image)
                <a href="https://www.instagram.com/crafts.by.onele/" target="_blank" rel="noopener" class="insta-tile" aria-label="View this photo on Instagram">
                    <img src="{{ asset('images/' . $image) }}" alt="Crafts by Onele candle moment {{ $loop->iteration }}" loading="lazy" decoding="async">
                    <span class="ig-hover"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.2" cy="6.8" r=".9" fill="currentColor" stroke="none"/></svg></span>
                </a>
            @endforeach
        </div>
      <div class="insta-cta reveal">
        <a class="btn btn-dark" href="https://www.instagram.com/crafts.by.onele/" target="_blank" rel="noopener">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.2" cy="6.8" r=".9" fill="currentColor" stroke="none"/></svg>
          Follow @@crafts.by.onele
        </a>
        <p style="font-size:.76rem;color:var(--muted);margin-top:1rem">Photography shown here is representative of our style. Follow us on Instagram for our latest authentic work.</p>
      </div>
    </div>
  </section>

  <!-- HOME CTA BANNER -->
  <section class="cta-banner" id="ctaBannerBg" style="background-image:url('{{ asset('images/3be8027f6964.webp') }}')">
    <div class="container reveal">
      <span class="eyebrow">Ready to Glow?</span>
      <h2>Bring Warmth Into Your Space Today.</h2>
      <p>Browse the collection or message us directly — we would love to help you find (or create) the perfect candle.</p>
      <a class="btn btn-gold" href="{{ route('collection') }}">Explore Our Collection</a>
    </div>
  </section>
@endsection

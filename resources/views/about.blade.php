@extends('layouts.app')
@section('title', 'About Us | Crafts by Onele')

@section('content')
  <header class="page-header" id="aboutHeaderBg" style="background-image:url('{{ asset('images/bbed23743463.webp') }}')">
    <div class="container">
      <span class="eyebrow">About Us</span>
      <h1>Crafted with Passion. Made to Inspire.</h1>
      <p>A small luxury candle studio from Gauteng, South Africa — where patience, beautiful materials and an eye for detail come together.</p>
    </div>
  </header>

  <!-- BRAND STORY -->
  <section class="section">
    <div class="container">
      <div class="story-split">
        <div class="story-media reveal">
          <img id="storyImg" src="{{ asset(\'images/92af85071a5a.webp\') }}" alt="Handcrafted candle making in the Crafts by Onele studio" loading="lazy" decoding="async">
        </div>
        <div class="story-body">
          <span class="eyebrow">Our Story</span>
          <h2>Where It All Begins.</h2>
          <p>Crafts by Onele began with a simple love: the quiet glow of a beautiful candle and the warmth it brings to a room. What started as a passion project in Gauteng has grown into a boutique studio creating handmade candles for homes, celebrations and thoughtful gifts across South Africa.</p>
          <p>We create in small batches, never in a rush. Each candle is poured, cured and finished by hand, and every piece leaves our studio only once we would happily gift it ourselves. That personal standard is, we believe, what makes our work feel different.</p>
          <p class="serif-italic" style="font-size:1.15rem;color:var(--black)">“A candle should do more than burn — it should belong to the moment.”</p>
          <!-- NOTE FOR OWNER: replace the two paragraphs above with your authentic founder story and business history when ready. -->
        </div>
      </div>
    </div>
  </section>

  <!-- CRAFTSMANSHIP -->
  <section class="section section-beige">
    <div class="container">
      <div class="section-head center reveal">
        <span class="eyebrow">Craftsmanship</span>
        <h2>Poured by Hand. Finished With Love.</h2>
        <p class="section-lead center">Our process is deliberately unhurried — measured, melted, poured, cured and finished by hand, one piece at a time.</p>
      </div>
      <div class="values-grid">
        <div class="value-card reveal">
          <span class="num">01</span>
          <h3>Small Batches</h3>
          <p>We craft in small runs so every candle receives individual attention — from the first melt to the final polish.</p>
        </div>
        <div class="value-card reveal d1">
          <span class="num">02</span>
          <h3>Considered Materials</h3>
          <p>We choose waxes, wicks and finishing touches with care, testing each combination for a clean, steady burn.</p>
        </div>
        <div class="value-card reveal d2">
          <span class="num">03</span>
          <h3>Finished by Hand</h3>
          <p>Every surface is smoothed, every detail checked. If it is not beautiful, it does not leave the studio.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- VALUES -->
  <section class="section">
    <div class="container">
      <div class="section-head center reveal">
        <span class="eyebrow">Our Values</span>
        <h2>What We Stand For.</h2>
      </div>
      <div class="values-grid">
        <div class="value-card reveal">
          <span class="num">§</span>
          <h3>Care Above All</h3>
          <p>Care for the craft, care for the customer, care in every detail. It is the thread that runs through everything we make.</p>
        </div>
        <div class="value-card reveal d1">
          <span class="num">§</span>
          <h3>Beauty in Simplicity</h3>
          <p>We believe in quiet luxury — refined colours, clean shapes and pieces that elevate a space without shouting for attention.</p>
        </div>
        <div class="value-card reveal d2">
          <span class="num">§</span>
          <h3>Moments That Matter</h3>
          <p>A candle marks a moment. We craft ours to be part of your celebrations, your quiet evenings and your gifts.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- PHOTOGRAPHY STRIP -->
  <section class="section" style="padding-top:0">
    <div class="container">
      <div class="section-head center reveal">
        <span class="eyebrow">Inside the Studio</span>
        <h2>Product Photography.</h2>
        <p class="section-lead center">A look at our candles in the wild — styled, gifted and glowing.</p>
      </div>
      <div class="gallery-strip" id="aboutGallery">
            @foreach ($galleryImages as $image)
                <img src="{{ asset('images/' . $image) }}" alt="Crafts by Onele product photography {{ $loop->iteration }}" loading="lazy" decoding="async">
            @endforeach
        </div>
    </div>
  </section>

  <!-- CLOSING CTA -->
  <section class="cta-banner" id="aboutCtaBg" style="background-image:url('{{ asset('images/d61a52fd62f8.webp') }}')">
    <div class="container reveal">
      <span class="eyebrow">Join Our World</span>
      <h2>Let Us Make Something Beautiful for You.</h2>
      <p>Explore the collection, or tell us about the occasion you are shopping for — we would love to help.</p>
      <div class="hero-actions" style="justify-content:center">
        <a class="btn btn-gold" href="{{ route('collection') }}">Explore Our Collection</a>
        <a class="btn btn-outline-light" href="#" data-wa="general">Say Hello on WhatsApp</a>
      </div>
    </div>
  </section>
@endsection

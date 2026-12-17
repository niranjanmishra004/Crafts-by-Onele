@extends('layouts.app')
@section('title', 'Our Collection | Crafts by Onele')

@section('content')
  <header class="page-header" id="collectionHeaderBg" style="background-image:url('{{ asset('images/98da5d0f8c36.webp') }}')">
    <div class="container">
      <span class="eyebrow">Our Collection</span>
      <h1>Explore Our Candles</h1>
      <p>Handcrafted in small batches in Gauteng, South Africa. Every piece is made with care and finished by hand.</p>
    </div>
  </header>
  <section class="section" style="padding-top:clamp(2.5rem,5vw,4rem)">
    <div class="container">
      <div class="filter-bar reveal">
        <div class="chips" id="filterChips" role="tablist" aria-label="Filter by category"></div>
        <div class="sort-wrap">
          <label for="sortSelect">Sort by</label>
          <select id="sortSelect" aria-label="Sort products">
            <option value="featured">Featured</option>
            <option value="name-asc">Name · A to Z</option>
            <option value="name-desc">Name · Z to A</option>
            <option value="price-asc">Price · Low to High</option>
            <option value="price-desc">Price · High to Low</option>
          </select>
        </div>
      </div>
      <p class="result-count" id="resultCount" aria-live="polite">Showing {{ count($products) }} pieces</p>
      <div class="product-grid" id="collectionGrid">
            @foreach ($products as $product)
                @include('partials.product-card', ['product' => $product])
            @endforeach
        </div>
      <div class="grid-cta reveal">
        <p style="font-size:.9rem;color:var(--muted);margin-bottom:1.4rem">Looking for something specific — a custom scent, colour or size? We love special requests.</p>
        <a class="btn btn-ghost" href="{{ route('custom') }}">Request a Custom Candle</a>
      </div>
    </div>
  </section>
@endsection

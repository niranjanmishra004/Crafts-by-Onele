@extends('layouts.app')
@section('title', 'Custom Orders | Crafts by Onele')

@section('content')
  <header class="page-header" id="customHeaderBg" style="background-image:url('{{ asset('images/1c9c9b687754.webp') }}')">
    <div class="container">
      <span class="eyebrow">Events &amp; Corporate Gifting</span>
      <h1>Custom Orders &amp; Bulk Enquiries</h1>
      <p>Personalised candle experiences for weddings, events, corporate gifting and every special occasion imaginable.</p>
    </div>
  </header>

  <!-- THREE OCCASIONS -->
  <section class="section">
    <div class="container">
      <div class="occasion-grid">
        <article class="occasion-card reveal">
          <div class="occasion-media"><img id="occImg1" src="{{ asset(\'images/298ec4150c1e.webp\') }}" alt="Candles styled for a wedding celebration" loading="lazy" decoding="async"></div>
          <div class="occasion-body">
            <h3>Wedding &amp; Event Favours</h3>
            <p>Beautiful candle gifting ideas for weddings, celebrations and special occasions — tailored to your theme, palette and budget.</p>
            <a class="btn btn-outline" href="#enquiryForm" data-scroll="enquiryForm">Enquire About Favours</a>
          </div>
        </article>
        <article class="occasion-card reveal d1">
          <div class="occasion-media"><img id="occImg2" src="{{ asset(\'images/21727b672f6e.webp\') }}" alt="Elegant corporate candle gifts" loading="lazy" decoding="async"></div>
          <div class="occasion-body">
            <h3>Corporate Gifting</h3>
            <p>Thoughtful candle gifts for employees, clients and business partners — with options for branded packaging and personalised touches.</p>
            <a class="btn btn-outline" href="#enquiryForm" data-scroll="enquiryForm">Enquire About Corporate Gifts</a>
          </div>
        </article>
        <article class="occasion-card reveal d2">
          <div class="occasion-media"><img id="occImg3" src="{{ asset(\'images/567aa7bf3282.webp\') }}" alt="Personalised candle designs" loading="lazy" decoding="async"></div>
          <div class="occasion-body">
            <h3>Personalised Orders</h3>
            <p>Customised designs, packaging and bulk orders for individuals who want something truly one-of-a-kind for their occasion.</p>
            <a class="btn btn-outline" href="#enquiryForm" data-scroll="enquiryForm" data-preset="custom">Discuss a Personalised Order</a>
          </div>
        </article>
      </div>
    </div>
  </section>

  <!-- ENQUIRY FORM -->
  <section class="section section-beige" id="enquiryForm">
    <div class="container">
      <div class="section-head center reveal">
        <span class="eyebrow">Let&#8217;s Create Together</span>
        <h2>Tell Us About Your Order.</h2>
        <p class="section-lead center">Share a few details and we will get back to you with ideas, options and a quote — usually within one business day.</p>
      </div>
      <div class="form-wrap">
        <aside class="contact-aside reveal">
          <div class="contact-card">
            <div class="cc-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M12 21c-3.5-2-7-5.5-7-10a7 7 0 0 1 14 0c0 4.5-3.5 8-7 10Z"/><circle cx="12" cy="11" r="2.5"/></svg></div>
            <div><h3>Based in Gauteng</h3><p>We create and dispatch our candles from Gauteng, South Africa, and deliver nationwide.</p></div>
          </div>
          <div class="contact-card">
            <div class="cc-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M7 8h10M7 12h6m-8 8 3-3h9a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2H6a2 2 0 0 0-2 2v12l2 2Z"/></svg></div>
            <div><h3>Fast Responses</h3><p>The quickest way to reach us is WhatsApp — send your enquiry below and it lands directly in our chat.</p></div>
          </div>
          <div class="contact-card">
            <div class="cc-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M3 10h18M8 2v4m8-4v4"/></svg></div>
            <div><h3>Event &amp; Bulk Orders</h3><p>For large orders we recommend enquiring 4–6 weeks before your event date so we can craft everything beautifully.</p></div>
          </div>
        </aside>
        <form class="form-card reveal d1" id="customForm" novalidate>
          <div class="form-grid">
            <div class="field"><label for="cf-name">Full Name <span>*</span></label><input id="cf-name" name="name" type="text" required autocomplete="name" placeholder="Your name"></div>
            <div class="field"><label for="cf-email">Email Address <span>*</span></label><input id="cf-email" name="email" type="email" required autocomplete="email" placeholder="you@example.com"></div>
            <div class="field"><label for="cf-phone">Phone Number</label><input id="cf-phone" name="phone" type="tel" autocomplete="tel" placeholder="+27 82 000 0000"></div>
            <div class="field"><label for="cf-type">Type of Enquiry <span>*</span></label>
              <select id="cf-type" name="type" required>
                <option value="">Select an enquiry type</option>
                <option>Wedding &amp; Event Favours</option>
                <option>Corporate Gifting</option>
                <option>Personalised / Custom Order</option>
                <option>Bulk Order</option>
                <option>Other</option>
              </select>
            </div>
            <div class="field"><label for="cf-qty">Estimated Quantity</label>
              <select id="cf-qty" name="qty">
                <option value="">Select a range</option>
                <option>1–10</option><option>11–50</option><option>51–100</option><option>101–250</option><option>250+</option>
              </select>
            </div>
            <div class="field"><label for="cf-date">Event Date (optional)</label><input id="cf-date" name="date" type="date"></div>
            <div class="field full"><label for="cf-message">Message <span>*</span></label><textarea id="cf-message" name="message" required placeholder="Tell us about your occasion, theme, colours, fragrances, budget or anything else that would help us create the perfect candles for you..."></textarea></div>
          </div>
          <div style="display:flex;gap:.9rem;flex-wrap:wrap;margin-top:1.6rem">
            <button type="submit" class="btn btn-whatsapp" style="flex:1;min-width:200px">
              <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12.04 2a9.9 9.9 0 0 0-8.51 14.9L2 22l5.25-1.38A9.9 9.9 0 1 0 12.04 2Zm5.8 14.06c-.24.68-1.4 1.3-1.93 1.35-.5.05-1.13.07-1.83-.12a16 16 0 0 1-1.66-.6c-2.92-1.26-4.83-4.2-4.98-4.4-.14-.2-1.18-1.57-1.18-3s.75-2.13 1.02-2.42c.26-.29.57-.36.76-.36h.55c.17 0 .41-.07.64.48.24.58.81 1.99.88 2.13.07.15.12.32.02.5-.1.2-.16.32-.31.5l-.46.53c-.15.15-.31.31-.13.6.17.3.77 1.27 1.66 2.06 1.14 1.02 2.1 1.34 2.4 1.49.29.14.46.12.63-.07.17-.2.72-.85.92-1.14.19-.29.38-.24.64-.14.26.09 1.67.78 1.96.93.29.14.48.21.55.34.07.12.07.68-.17 1.35Z"/></svg>
              Send Enquiry via WhatsApp
            </button>
            <button type="button" class="btn btn-outline" id="customEmailBtn" style="flex:1;min-width:160px">Send via Email Instead</button>
          </div>
          <p class="form-note">Your enquiry opens WhatsApp with your message pre-filled — nothing is sent until you press send.</p>
          <div class="form-success" id="customSuccess" role="status">Thank you! Your enquiry has been prepared. If your WhatsApp or email app did not open automatically, please use the “Enquire Now” button or the details on our Contact page.</div>
        </form>
      </div>
    </div>
  </section>
@endsection

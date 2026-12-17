@extends('layouts.app')
@section('title', 'Contact | Crafts by Onele')

@section('content')
  <header class="page-header" id="contactHeaderBg" style="background-image:url('{{ asset('images/74e08d95d13e.webp') }}')">
    <div class="container">
      <span class="eyebrow">Contact</span>
      <h1>We&#8217;d Love to Hear From You.</h1>
      <p>Questions about a product, a custom order or a collaboration? Reach out — we reply as quickly as we can.</p>
    </div>
  </header>

  <section class="section" style="padding-top:clamp(2.5rem,5vw,4rem)">
    <div class="container">
      <div class="form-wrap">
        <aside class="contact-aside">
          <div class="contact-card">
            <div class="cc-icon"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M12.04 2a9.9 9.9 0 0 0-8.51 14.9L2 22l5.25-1.38A9.9 9.9 0 1 0 12.04 2Zm5.8 14.06c-.24.68-1.4 1.3-1.93 1.35-.5.05-1.13.07-1.83-.12a16 16 0 0 1-1.66-.6c-2.92-1.26-4.83-4.2-4.98-4.4-.14-.2-1.18-1.57-1.18-3s.75-2.13 1.02-2.42c.26-.29.57-.36.76-.36h.55c.17 0 .41-.07.64.48.24.58.81 1.99.88 2.13.07.15.12.32.02.5-.1.2-.16.32-.31.5l-.46.53c-.15.15-.31.31-.13.6.17.3.77 1.27 1.66 2.06 1.14 1.02 2.1 1.34 2.4 1.49.29.14.46.12.63-.07.17-.2.72-.85.92-1.14.19-.29.38-.24.64-.14.26.09 1.67.78 1.96.93.29.14.48.21.55.34.07.12.07.68-.17 1.35Z"/></svg></div>
            <div><h3>WhatsApp</h3><p>The fastest way to reach us. <a href="#" data-wa="general">Message us on WhatsApp</a> — we usually reply within a few hours.</p></div>
          </div>
          <div class="contact-card">
            <div class="cc-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg></div>
            <div><h3>Email</h3><p><a id="contactEmailLink" href="#">Click here to email us</a><br><small style="color:var(--muted)">Our email address can be configured in seconds — see note below.</small></p></div>
          </div>
          <div class="contact-card">
            <div class="cc-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.2" cy="6.8" r=".9" fill="currentColor" stroke="none"/></svg></div>
            <div><h3>Instagram</h3><p>See our latest creations and behind-the-scenes moments. <a href="https://www.instagram.com/crafts.by.onele/" target="_blank" rel="noopener">@@crafts.by.onele</a></p></div>
          </div>
          <div class="contact-card">
            <div class="cc-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M12 21c-3.5-2-7-5.5-7-10a7 7 0 0 1 14 0c0 4.5-3.5 8-7 10Z"/><path d="M12 11a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5Z"/></svg></div>
            <div><h3>Location</h3><p>Crafts by Onele is based in <strong>Gauteng, South Africa</strong>. We create locally and deliver nationwide.</p></div>
          </div>
        </aside>

        <form class="form-card" id="contactForm" novalidate>
          <h3 style="margin-bottom:1.6rem">Send an Enquiry</h3>
          <div class="form-grid">
            <div class="field"><label for="ct-name">Full Name <span>*</span></label><input id="ct-name" name="name" type="text" required autocomplete="name" placeholder="Your name"></div>
            <div class="field"><label for="ct-email">Email Address <span>*</span></label><input id="ct-email" name="email" type="email" required autocomplete="email" placeholder="you@example.com"></div>
            <div class="field"><label for="ct-phone">Phone Number</label><input id="ct-phone" name="phone" type="tel" autocomplete="tel" placeholder="+27 82 000 0000"></div>
            <div class="field"><label for="ct-subject">Subject <span>*</span></label>
              <select id="ct-subject" name="subject" required>
                <option value="">Select a subject</option>
                <option>Product Enquiry</option>
                <option>Custom / Personalised Order</option>
                <option>Corporate Gifting</option>
                <option>Wedding &amp; Event Favours</option>
                <option>Wholesale / Stockist</option>
                <option>Other</option>
              </select>
            </div>
            <div class="field full"><label for="ct-message">Message <span>*</span></label><textarea id="ct-message" name="message" required placeholder="How can we help?"></textarea></div>
          </div>
          <div style="display:flex;gap:.9rem;flex-wrap:wrap;margin-top:1.6rem">
            <button type="submit" class="btn btn-whatsapp" style="flex:1;min-width:200px">
              <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12.04 2a9.9 9.9 0 0 0-8.51 14.9L2 22l5.25-1.38A9.9 9.9 0 1 0 12.04 2Zm5.8 14.06c-.24.68-1.4 1.3-1.93 1.35-.5.05-1.13.07-1.83-.12a16 16 0 0 1-1.66-.6c-2.92-1.26-4.83-4.2-4.98-4.4-.14-.2-1.18-1.57-1.18-3s.75-2.13 1.02-2.42c.26-.29.57-.36.76-.36h.55c.17 0 .41-.07.64.48.24.58.81 1.99.88 2.13.07.15.12.32.02.5-.1.2-.16.32-.31.5l-.46.53c-.15.15-.31.31-.13.6.17.3.77 1.27 1.66 2.06 1.14 1.02 2.1 1.34 2.4 1.49.29.14.46.12.63-.07.17-.2.72-.85.92-1.14.19-.29.38-.24.64-.14.26.09 1.67.78 1.96.93.29.14.48.21.55.34.07.12.07.68-.17 1.35Z"/></svg>
              Send via WhatsApp
            </button>
            <button type="button" class="btn btn-outline" id="contactEmailBtn" style="flex:1;min-width:160px">Send via Email Instead</button>
          </div>
          <p class="form-note">Prefer email? Your message opens in your email app, pre-filled and ready to send.</p>
          <div class="form-success" id="contactSuccess" role="status">Thank you! Your enquiry has been prepared. If your WhatsApp or email app did not open automatically, please use the contact details on this page.</div>
        </form>
      </div>
    </div>
  </section>
@endsection

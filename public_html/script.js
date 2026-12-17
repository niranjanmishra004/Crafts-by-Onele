/* ============================================================
   CRAFTS BY ONELE — SITE SCRIPT
   ------------------------------------------------------------
   OWNER CONFIGURATION — edit the CONFIG block below to update
   your WhatsApp number, email, product data & messages.
   ============================================================ */
const CONFIG = {
  /* Your WhatsApp number in international format, digits only, no '+'.
     >>> REPLACE '27XXXXXXXXX' with the real business number <<< */
  whatsappNumber: "27XXXXXXXXX",
  /* Business email for enquiries. >>> Replace with the real address <<< */
  email: "hello@craftsbyonele.co.za",
  instagram: "https://www.instagram.com/crafts.by.onele/",
  location: "Gauteng, South Africa",
  currency: "R"
};

/* Pre-filled WhatsApp messages for common enquiries */
const WA_MESSAGES = {
  general:  "Hello Crafts by Onele! I found your website and I'd love to know more about your candles.",
  corporate:"Hello Crafts by Onele! I'm interested in your corporate gifting options. Could you please share more details about pricing and personalisation?",
  wedding:  "Hello Crafts by Onele! I'm planning an event and I'd love to hear more about your wedding & event favours.",
  custom:   "Hello Crafts by Onele! I'd like to enquire about a personalised / custom candle order. Could you please share more details?"
};

/* Build a WhatsApp click-to-chat URL */
function waLink(msg){ return "https://wa.me/" + CONFIG.whatsappNumber + "?text=" + encodeURIComponent(msg); }

/* ============================================================
   PRODUCT DATA — sample catalogue (all prices are placeholders)
   The owner can edit names, images, descriptions, prices,
   categories and availability here. Images are curated stock
   photography used as editable placeholders until the brand's
   own photos are supplied.
   ============================================================ */
const CDN = "https://z-cdn.chatglm.cn/image-search-mcp/images-ppt/";

const PRODUCTS = [
  {
    id: "amber-jar",
    name: "The Amber Jar",
    category: "Scented Candles",
    price: 0, /* sample price — replace with verified price */
    priceNote: "Price on enquiry",
    tag: "Bestseller",
    featured: 2,
    images: [CDN+"35a6f55e4f80.jpg", CDN+"7cd0b713da97.jpg", CDN+"e25fe11e2463.jpg"],
    short: "A warm, glowing classic in amber glass — hand-poured for slow, even burn evenings.",
    description: "Our signature scented candle in a warm amber glass jar. Hand-poured in small batches and finished with a natural lid, it fills a room with soft fragrance and golden light. A beautiful starting point for anyone new to Crafts by Onele, and an effortless gift for almost any occasion.",
    sizes: ["Medium", "Large"],
    fragrances: ["Vanilla & Amber", "Sandalwood", "Fresh Linen"],
    colours: ["Amber Glass"],
    specs: [["Hand-poured", "Yes"], ["Finish", "Matte amber glass"], ["Best for", "Living areas & gifting"]],
    availability: "Available"
  },
  {
    id: "ivory-pillars",
    name: "Ivory Pillar Trio",
    category: "Decorative Candles",
    price: 0,
    priceNote: "Price on enquiry",
    tag: "New",
    featured: 1,
    images: [CDN+"0926eddac715.png", CDN+"6ae60c4fd975.jpg", CDN+"f47dc6097365.jpg"],
    short: "Three sculptural ivory pillars that turn any mantel or tablescape into a still life.",
    description: "A set of three hand-finished ivory pillar candles in graduated heights. Minimal, sculptural and endlessly versatile — styled together on a mantel, a dinner table or a console. Their clean silhouette and soft colour make them one of our most photographed pieces.",
    sizes: ["Set of 3 — graduated heights"],
    colours: ["Ivory", "Soft Beige"],
    specs: [["Hand-finished", "Yes"], ["Style", "Minimal / sculptural"], ["Best for", "Mantels & tablescapes"]],
    availability: "Available"
  },
  {
    id: "taper-elegance",
    name: "Celebration Tapers",
    category: "Decorative Candles",
    price: 0,
    priceNote: "Price on enquiry",
    featured: 3,
    images: [CDN+"57ebe2173188.jpg", CDN+"e590a9c2c94a.jpg", CDN+"8001d797f399.jpg"],
    short: "Slender hand-dipped tapers that add instant elegance to dinners and celebrations.",
    description: "Our hand-dipped taper candles bring instant elegance to the dinner table. Their slender profile and steady flame make every meal feel like an occasion. Choose them for intimate dinners, celebratory lunches and layering with our pillar pieces.",
    sizes: ["Standard", "Long"],
    colours: ["Ivory", "Champagne", "Matte Black"],
    specs: [["Hand-dipped", "Yes"], ["Profile", "Slender taper"], ["Best for", "Dinner tables & events"]],
    availability: "Available"
  },
  {
    id: "gift-box",
    name: "The Gifting Box",
    category: "Luxury Candle Gifts",
    price: 0,
    priceNote: "Price on enquiry",
    tag: "Gift Ready",
    featured: 4,
    images: [CDN+"9d1d9a12a0e8.jpg", CDN+"a73bc64ee821.jpg", CDN+"3ddd0a7fe8f6.jpg"],
    short: "A ready-to-gift candle presented in elegant packaging — no wrapping required.",
    description: "Our signature gift: a handcrafted candle presented in elegant, gift-ready packaging finished with ribbon. Ideal for birthdays, thank-yous, housewarmings and thinking-of-you moments — beautiful enough to give exactly as it is.",
    sizes: ["Single gift box", "Duo gift set"],
    fragrances: ["Vanilla & Amber", "Rose & Oud"],
    colours: ["Ivory", "Champagne Gold"],
    specs: [["Packaging", "Luxury gift box with ribbon"], ["Card note", "Personal note available on request"], ["Best for", "Birthdays & thank-yous"]],
    availability: "Available"
  },
  {
    id: "luxury-gold",
    name: "Gold Accent Vessel",
    category: "Scented Candles",
    price: 0,
    priceNote: "Price on enquiry",
    images: [CDN+"a9196e7ded72.jpg", CDN+"71150189b58f.jpg", CDN+"b8748fd76642.jpg"],
    short: "A refined vessel with delicate gold accents — quiet luxury for your space.",
    description: "For those who love a touch of gold: a hand-poured candle in a refined vessel with delicate metallic accents. It glows beautifully by day as a decorative object and by night as a warm source of light. A favourite for main living spaces and primary bedrooms.",
    sizes: ["Medium", "Large"],
    fragrances: ["Sandalwood", "Vanilla & Amber"],
    colours: ["Champagne Gold", "Ivory"],
    specs: [["Hand-poured", "Yes"], ["Accent", "Gold detail"], ["Best for", "Living areas & primary bedrooms"]],
    availability: "Available"
  },
  {
    id: "event-classic",
    name: "The Event Classic",
    category: "Event Candles",
    price: 0,
    priceNote: "Price on enquiry",
    tag: "Bulk Available",
    images: [CDN+"298ec4150c1e.jpeg", CDN+"e6ccd09b9948.jpg", CDN+"d61a52fd62f8.jpg"],
    short: "Our most-loved event candle — beautiful at weddings, available in bulk.",
    description: "The candle our event clients reach for most. Elegant, affordable at scale and beautiful en masse — lining aisles, adorning guest tables or lighting long banquet settings. Bulk pricing and theme-matched colours are available for weddings and events.",
    sizes: ["Standard", "Bulk event packs"],
    colours: ["Ivory", "Soft Beige", "Custom event colours on request"],
    specs: [["Bulk orders", "Yes — quantities to suit your guest count"], ["Custom colours", "Available on request"], ["Best for", "Weddings & events"]],
    availability: "Available"
  },
  {
    id: "corporate-set",
    name: "Corporate Gift Set",
    category: "Corporate Gifts",
    price: 0,
    priceNote: "Price on enquiry",
    tag: "Corporate",
    images: [CDN+"3ddd0a7fe8f6.jpg", CDN+"21727b672f6e.jpg", CDN+"00185dad15f2.jpg"],
    short: "Elevate your client and team gifting with handcrafted candles and branded packaging.",
    description: "A considered corporate gift that people actually keep. Handcrafted candles presented in premium packaging, with options for branded sleeves, personalised labels and company colours. Perfect for client appreciation, team milestones and end-of-year gifting.",
    sizes: ["Single set", "Team packs (10+)", "Client packs (50+)"],
    fragrances: ["Vanilla & Amber", "Sandalwood", "Unscented"],
    specs: [["Branding", "Personalised labels & sleeves available"], ["MOQ", "From 10 units"], ["Lead time", "Allow 2–4 weeks for branded orders"], ["Best for", "Clients, teams & partners"]],
    availability: "Available"
  },
  {
    id: "seasonal-blush",
    name: "Seasonal Rose Edition",
    category: "Seasonal Collections",
    price: 0,
    priceNote: "Price on enquiry",
    tag: "Limited",
    images: [CDN+"a73bc64ee821.jpg", CDN+"a9c73cfcd596.png", CDN+"a9196e7ded72.jpg"],
    short: "A limited seasonal edition in soft romantic tones — only while it lasts.",
    description: "Our seasonal collection changes with the year — soft romantic tones for spring and summer celebrations, deeper richer hues for winter warmth. Each edition is made in limited quantities and, once it's gone, it's gone. Ask us what's currently in season.",
    sizes: ["Limited edition sizes"],
    fragrances: ["Rose & Oud", "Seasonal rotation"],
    colours: ["Seasonal palette"],
    specs: [["Edition", "Limited seasonal release"], ["Availability", "While stocks last"], ["Best for", "Collectors & seasonal gifting"]],
    availability: "Limited — enquire for current seasonal range"
  }
];

const CATEGORIES = ["All", "Scented Candles", "Decorative Candles", "Luxury Candle Gifts", "Event Candles", "Corporate Gifts", "Seasonal Collections"];
/* NOTE: Categories are editable suggestions — adjust to match the real catalogue. */

/* ---------- helpers ---------- */
const $  = (s, c) => (c || document).querySelector(s);
const $$ = (s, c) => Array.from((c || document).querySelectorAll(s));
const fmtPrice = p => p > 0 ? CONFIG.currency + p.toLocaleString("en-ZA") : null;

function priceHTML(p, note){
  const v = fmtPrice(p);
  return v ? v : '<span class="serif-italic" style="font-size:1.05rem;color:var(--amber)">Price on enquiry</span>';
}

/* Product WhatsApp message — personalised per product */
function productWaMessage(p){
  return "Hello Crafts by Onele! I'm interested in your " + p.name + " (" + p.category + "). Could you please share more details about the product, pricing and availability?";
}

/* ---------- product card ---------- */
function productCard(p){
  const el = document.createElement("article");
  el.className = "product-card reveal";
  el.innerHTML = `
    <div class="product-media">
      ${p.tag ? '<span class="product-tag' + (p.tag === "Bestseller" || p.tag === "New" ? ' gold' : '') + '">' + p.tag + '</span>' : ''}
      <img src="${p.images[0]}" alt="${p.name} — handcrafted candle by Crafts by Onele" loading="lazy">
      <div class="product-quick"><button class="btn" type="button" data-open-product="${p.id}">View Details</button></div>
    </div>
    <div class="product-info">
      <span class="product-cat">${p.category}</span>
      <h3>${p.name}</h3>
      <p class="product-desc">${p.short}</p>
      <div class="product-meta">
        <span class="product-price">${priceHTML(p.price)}</span>
        <button class="view-details" type="button" data-open-product="${p.id}">View Details <span aria-hidden="true">→</span></button>
      </div>
    </div>`;
  return el;
}

/* ---------- render grids ---------- */
function renderFeatured(){
  const grid = $("#featuredGrid");
  grid.innerHTML = "";
  PRODUCTS.filter(p => p.featured).sort((a,b) => a.featured - b.featured).forEach(p => grid.appendChild(productCard(p)));
}
function renderCollection(){
  const grid = $("#collectionGrid");
  const activeCat = ($("#filterChips .chip.active") || {}).dataset ? $("#filterChips .chip.active").dataset.cat : "All";
  const sort = $("#sortSelect").value;
  let list = PRODUCTS.filter(p => activeCat === "All" || p.category === activeCat);
  if (sort === "name-asc")  list.sort((a,b) => a.name.localeCompare(b.name));
  if (sort === "name-desc") list.sort((a,b) => b.name.localeCompare(a.name));
  if (sort === "price-asc") list.sort((a,b) => (a.price||9e9) - (b.price||9e9));
  if (sort === "price-desc")list.sort((a,b) => (b.price||0) - (a.price||0));
  grid.innerHTML = "";
  list.forEach(p => grid.appendChild(productCard(p)));
  $("#resultCount").textContent = list.length === 0
    ? ""
    : "Showing " + list.length + (list.length === 1 ? " piece" : " pieces") + (activeCat === "All" ? "" : " in " + activeCat);
  if (list.length === 0){
    const e = document.createElement("div");
    e.className = "empty-state";
    e.innerHTML = '<span class="serif-italic">Nothing here just yet.</span>This collection is resting. Try another category, or ask us about a custom piece.';
    grid.appendChild(e);
  }
  observeReveals(grid);
}
function renderFilters(){
  const bar = $("#filterChips");
  bar.innerHTML = "";
  CATEGORIES.forEach(c => {
    const b = document.createElement("button");
    b.className = "chip" + (c === "All" ? " active" : "");
    b.textContent = c; b.dataset.cat = c; b.type = "button";
    b.setAttribute("role", "tab");
    b.addEventListener("click", () => { $$(".chip", bar).forEach(x => x.classList.remove("active")); b.classList.add("active"); renderCollection(); });
    bar.appendChild(b);
  });
}

/* ---------- product modal ---------- */
let lastFocus = null;
function openProduct(id){
  const p = PRODUCTS.find(x => x.id === id);
  if (!p) return;
  lastFocus = document.activeElement;
  $("#modalCat").textContent = p.category + (p.tag ? " · " + p.tag : "");
  $("#modalTitle").textContent = p.name;
  $("#modalPrice").innerHTML = priceHTML(p.price) + '<small>' + (p.price > 0 ? 'Tax included · Nationwide delivery available' : 'Message us for current pricing — we reply quickly on WhatsApp') + '</small>';
  $("#modalAvail").textContent = p.availability || "Available";
  $("#modalAvail").className = "availability" + (/limited/i.test(p.availability||"") ? " low" : "");
  $("#modalDesc").textContent = p.description;
  /* gallery */
  const main = $("#modalMainImg");
  main.src = p.images[0];
  main.alt = p.name + " — Crafts by Onele";
  const thumbs = $("#modalThumbs");
  thumbs.innerHTML = "";
  if (p.images.length > 1){
    p.images.forEach((src,i) => {
      const t = document.createElement("img");
      t.src = src; t.alt = p.name + " — view " + (i+1);
      t.className = i === 0 ? "active" : ""; t.loading = "lazy";
      t.addEventListener("click", () => { main.style.opacity = 0; setTimeout(() => { main.src = src; main.style.opacity = 1; }, 220); $$("img", thumbs).forEach(x => x.classList.remove("active")); t.classList.add("active"); });
      thumbs.appendChild(t);
    });
  }
  /* attributes — only confirmed ones shown */
  const attrs = $("#modalAttrs");
  attrs.innerHTML = "";
  [["Available Sizes", p.sizes], ["Available Fragrances", p.fragrances], ["Available Colours", p.colours]].forEach(pair => {
    const label = pair[0], arr = pair[1];
    if (!arr || !arr.length) return;
    const d = document.createElement("div");
    d.className = "attr-block";
    d.innerHTML = "<h4>" + label + "</h4><div class='attr-values'>" + arr.map(v => "<span class='attr-pill'>" + v + "</span>").join("") + "</div>";
    attrs.appendChild(d);
  });
  /* specs */
  const specs = $("#modalSpecs");
  specs.innerHTML = (p.specs||[]).map(pair => "<li>" + pair[0] + "<b>" + pair[1] + "</b></li>").join("");
  $("#modalSpecsBlock").style.display = (p.specs||[]).length ? "" : "none";
  /* WhatsApp CTA */
  $("#modalWaBtn").href = waLink(productWaMessage(p));
  $("#modalBackBtn").onclick = () => { closeProduct(); location.hash = "#/collection"; };
  const overlay = $("#productModal");
  overlay.classList.add("open");
  document.body.style.overflow = "hidden";
  $("#modalClose").focus();
}
function closeProduct(){
  $("#productModal").classList.remove("open");
  document.body.style.overflow = "";
  if (lastFocus) lastFocus.focus();
}
$("#modalClose").addEventListener("click", closeProduct);
$("#productModal").addEventListener("click", e => { if (e.target === e.currentTarget) closeProduct(); });
document.addEventListener("keydown", e => { if (e.key === "Escape" && $("#productModal").classList.contains("open")) closeProduct(); });

/* ---------- WhatsApp wiring ---------- */
function wireWhatsApp(){
  $$("[data-wa]").forEach(el => {
    const key = el.dataset.wa;
    const msg = WA_MESSAGES[key] || WA_MESSAGES.general;
    el.href = waLink(msg);
    el.target = "_blank";
    el.rel = "noopener";
  });
  const mail = "mailto:" + CONFIG.email + "?subject=" + encodeURIComponent("Enquiry — Crafts by Onele");
  $("#footerEmailLink").href = mail;
  $("#contactEmailLink").href = mail;
  $("#contactEmailLink").textContent = CONFIG.email;
}
document.addEventListener("click", e => {
  const open = e.target.closest("[data-open-product]");
  if (open) { e.preventDefault(); openProduct(open.dataset.openProduct); }
});

/* ---------- forms ---------- */
function serializeForm(f){
  return Object.fromEntries(new FormData(f).entries());
}
function formToMessage(d, kind){
  const lines = [];
  if (kind === "custom"){
    lines.push("Hello Crafts by Onele! I'd like to make a custom order enquiry.");
    lines.push("");
    lines.push("Name: " + d.name);
    lines.push("Email: " + d.email);
    if (d.phone) lines.push("Phone: " + d.phone);
    lines.push("Enquiry Type: " + d.type);
    if (d.qty) lines.push("Estimated Quantity: " + d.qty);
    if (d.date) lines.push("Event Date: " + d.date);
    lines.push("Message: " + d.message);
  } else {
    lines.push("Hello Crafts by Onele!");
    lines.push("");
    lines.push("Name: " + d.name);
    lines.push("Email: " + d.email);
    if (d.phone) lines.push("Phone: " + d.phone);
    if (d.subject) lines.push("Subject: " + d.subject);
    lines.push("Message: " + d.message);
  }
  return lines.join("\n");
}
function validateForm(f){
  let ok = true;
  $$("input, select, textarea", f).forEach(i => {
    const bad = i.required && !i.value.trim();
    i.style.borderBottomColor = bad ? "#B3403A" : "";
    if (bad) ok = false;
  });
  return ok;
}
function wireForm(formId, successId, kind, emailBtnId){
  const f = $(formId);
  if (!f) return;
  f.addEventListener("submit", e => {
    e.preventDefault();
    if (!validateForm(f)) { $(successId).classList.remove("show"); return; }
    const d = serializeForm(f);
    window.open(waLink(formToMessage(d, kind)), "_blank", "noopener");
    $(successId).classList.add("show");
  });
  const eb = $(emailBtnId);
  if (eb) eb.addEventListener("click", () => {
    if (!validateForm(f)) { $(successId).classList.remove("show"); return; }
    const d = serializeForm(f);
    const body = encodeURIComponent(formToMessage(d, kind));
    window.location.href = "mailto:" + CONFIG.email + "?subject=" + encodeURIComponent("Website Enquiry — Crafts by Onele") + "&body=" + body;
    $(successId).classList.add("show");
  });
}
wireForm("#customForm", "#customSuccess", "custom", "#customEmailBtn");
wireForm("#contactForm", "#contactSuccess", "contact", "#contactEmailBtn");

/* ---------- images per section ---------- */
const IMG = {
  hero:      CDN+"ddaa084d6107.jpg",
  intro:     CDN+"7f433ed4978c.jpg",
  gift1:     CDN+"9d1d9a12a0e8.jpg",
  gift2:     CDN+"85bc5519c942.jpg",
  gift3:     CDN+"3ddd0a7fe8f6.jpg",
  giftingBg: CDN+"654ceb682682.jpg",
  ctaBg:     CDN+"3be8027f6964.jpg",
  story:     CDN+"92af85071a5a.jpg",
  aboutCta:  CDN+"d61a52fd62f8.jpg",
  occ1:      CDN+"298ec4150c1e.jpeg",
  occ2:      CDN+"21727b672f6e.jpg",
  occ3:      CDN+"567aa7bf3282.jpg",
  collectionHeader: CDN+"98da5d0f8c36.jpg",
  aboutHeader:      CDN+"bbed23743463.jpg",
  customHeader:     CDN+"1c9c9b687754.jpg",
  contactHeader:    CDN+"74e08d95d13e.jpg",
  insta: [
    CDN+"6add6a15fef9.jpg", CDN+"2b38870e3f0f.png", CDN+"117dddd1305f.png", CDN+"b76dbdaed56a.jpg",
    CDN+"b8748fd76642.jpg", CDN+"847dd1bba235.jpeg"
  ],
  aboutGallery: [
    CDN+"567aa7bf3282.jpg", CDN+"8a0231035895.jpg", CDN+"e3f7cce4c969.jpg", CDN+"8001d797f399.jpg"
  ]
};
function applyImages(){
  $("#heroBg").style.backgroundImage = "url('" + IMG.hero + "')";
  $("#introImg").src = IMG.intro;
  $("#giftImg1").src = IMG.gift1; $("#giftImg2").src = IMG.gift2; $("#giftImg3").src = IMG.gift3;
  $("#giftingBg").style.backgroundImage = "linear-gradient(rgba(23,23,23,.9),rgba(23,23,23,.82)), url('" + IMG.giftingBg + "')";
  $("#ctaBannerBg").style.backgroundImage = "url('" + IMG.ctaBg + "')";
  $("#storyImg").src = IMG.story;
  $("#aboutCtaBg").style.backgroundImage = "url('" + IMG.aboutCta + "')";
  $("#occImg1").src = IMG.occ1; $("#occImg2").src = IMG.occ2; $("#occImg3").src = IMG.occ3;
  $("#collectionHeaderBg").style.backgroundImage = "url('" + IMG.collectionHeader + "')";
  $("#aboutHeaderBg").style.backgroundImage = "url('" + IMG.aboutHeader + "')";
  $("#customHeaderBg").style.backgroundImage = "url('" + IMG.customHeader + "')";
  $("#contactHeaderBg").style.backgroundImage = "url('" + IMG.contactHeader + "')";
  const ig = $("#instaGrid");
  ig.innerHTML = "";
  IMG.insta.forEach((src,i) => {
    const a = document.createElement("a");
    a.href = CONFIG.instagram; a.target = "_blank"; a.rel = "noopener";
    a.className = "insta-tile"; a.setAttribute("aria-label", "View this photo on Instagram");
    a.innerHTML = "<img src='" + src + "' alt='Crafts by Onele candle moment " + (i+1) + "' loading='lazy'><span class='ig-hover'><svg viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='1.6'><rect x='3' y='3' width='18' height='18' rx='5'/><circle cx='12' cy='12' r='4'/><circle cx='17.2' cy='6.8' r='.9' fill='currentColor' stroke='none'/></svg></span>";
    ig.appendChild(a);
  });
  const ag = $("#aboutGallery");
  ag.innerHTML = "";
  IMG.aboutGallery.forEach((src,i) => {
    const im = document.createElement("img");
    im.src = src; im.alt = "Crafts by Onele product photography " + (i+1); im.loading = "lazy";
    ag.appendChild(im);
  });
}

/* ---------- scroll reveal ---------- */
let io;
function observeReveals(root){
  if (!io){
    io = new IntersectionObserver(entries => {
      entries.forEach(en => { if (en.isIntersecting){ en.target.classList.add("visible"); io.unobserve(en.target); } });
    }, {threshold:.12, rootMargin:"0px 0px -40px 0px"});
  }
  $$(".reveal:not(.visible)", root || document).forEach(el => io.observe(el));
}

/* ---------- nav / routing ---------- */
const ROUTES = { "":"home", "/":"home", "/collection":"collection", "/about":"about", "/custom-orders":"custom", "/contact":"contact" };
function route(){
  const hash = location.hash.replace(/^#/, "");
  const page = ROUTES[hash] || "home";
  $$(".page").forEach(p => p.classList.remove("active"));
  $("#page-" + page).classList.add("active");
  $$("[data-route]").forEach(a => a.classList.toggle("active", a.dataset.route === page));
  const isHome = page === "home";
  $("#siteNav").classList.toggle("scrolled", !isHome);
  try { window.scrollTo({top:0, behavior:"instant"}); } catch(err){ window.scrollTo(0,0); }
  observeReveals($("#page-" + page));
  closeProduct();
  document.body.classList.remove("menu-open");
  $("#hamburger").setAttribute("aria-expanded", "false");
  $("#mobileMenu").setAttribute("aria-hidden", "true");
}
window.addEventListener("hashchange", route);

/* scroll state on home */
window.addEventListener("scroll", () => {
  if ($("#page-home").classList.contains("active")){
    $("#siteNav").classList.toggle("scrolled", window.scrollY > 40);
  }
}, {passive:true});

/* mobile menu */
const ham = $("#hamburger");
ham.addEventListener("click", () => {
  const open = document.body.classList.toggle("menu-open");
  ham.setAttribute("aria-expanded", String(open));
  $("#mobileMenu").setAttribute("aria-hidden", String(!open));
});
$$("#mobileMenu a").forEach(a => a.addEventListener("click", () => {
  document.body.classList.remove("menu-open");
  ham.setAttribute("aria-expanded", "false");
}));

/* data-scroll buttons (occasion cards → enquiry form) */
$$("[data-scroll]").forEach(b => b.addEventListener("click", e => {
  e.preventDefault();
  const t = $("#" + b.dataset.scroll);
  if (t) t.scrollIntoView({behavior:"smooth", block:"start"});
}));

/* year */
$("#year").textContent = new Date().getFullYear();

/* sorting */
$("#sortSelect").addEventListener("change", renderCollection);

/* ---------- init ---------- */
renderFeatured();
renderFilters();
renderCollection();
wireWhatsApp();
applyImages();
observeReveals(document);
route();

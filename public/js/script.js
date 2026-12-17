const CONFIG = {
  whatsappNumber: "27XXXXXXXXX",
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

const PRODUCTS = window.PRODUCTS_DATA || [];
const CATEGORIES = window.CATEGORIES_DATA || ["All"];

/* ---------- helpers ---------- */
const $  = (s, c) => (c || document).querySelector(s);
const $$ = (s, c) => Array.from((c || document).querySelectorAll(s));
const fmtPrice = p => p > 0 ? CONFIG.currency + p.toLocaleString("en-ZA") : null;

function priceHTML(p, note){
  const v = fmtPrice(p);
  return v ? v : '<span class="serif-italic" style="font-size:1.12rem;font-weight:500;color:var(--amber)">Price on enquiry</span>';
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
      <img src="${p.images[0]}" alt="${p.name} — handcrafted candle by Crafts by Onele" loading="lazy" decoding="async">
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
function renderCollection(){
  const grid = $("#collectionGrid");
  if (!grid || !$("#sortSelect")) return;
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
  if (!bar) return;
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
      t.className = i === 0 ? "active" : ""; t.loading = "lazy"; t.decoding = "async";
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
  if ($("#footerEmailLink")) $("#footerEmailLink").href = mail;
  const contactMail = $("#contactEmailLink");
  if (contactMail) { contactMail.href = mail; contactMail.textContent = CONFIG.email; }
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

/* ---------- nav (Laravel routes = real pages) ---------- */
window.addEventListener("scroll", () => {
  if (document.querySelector(".hero")) {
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
$("#sortSelect")?.addEventListener("change", renderCollection);

/* ---------- init ---------- */
renderFilters();
wireWhatsApp();
observeReveals(document);
if (!document.querySelector(".hero")) $("#siteNav")?.classList.add("scrolled");

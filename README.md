# Crafts by Onele

Luxury handmade candles & gifting — a static website for **Crafts by Onele**,
a handmade candle studio in Gauteng, South Africa. The site showcases the
candle collection, custom & corporate gifting, and lets visitors enquire or
order directly via WhatsApp / the enquiry form.

There is no build step and no dependencies: one HTML file, one CSS file,
one JavaScript file, plus images.

## Project structure

```
.
├── manage.py            # Local dev server (Python standard library only)
├── vercel.json          # Vercel deployment config (serves public_html/)
├── README.md            # This file
└── public_html/         # Everything that is deployed / served
    ├── index.html       # Page markup (all pages, hash-routed SPA)
    ├── style.css        # All styles (design system, layout, components)
    ├── script.js        # All behaviour (routing, products, modal, forms)
    └── images/          # Local images
```

Only the contents of `public_html/` are served — both locally (via
`manage.py`) and on Vercel (via `vercel.json`).

## Run locally

Requires Python 3 only — no `pip install`, no build step.

```bash
python manage.py                 # http://localhost:8000 (opens your browser)
python manage.py --port 3000     # custom port
python manage.py --no-open       # don't auto-open the browser
python manage.py --host 0.0.0.0  # listen on all interfaces (e.g. for testing on a phone)
python manage.py --help          # all options
```

Stop the server with `Ctrl+C`.

> `python3 manage.py ...` works too, on systems where `python` points to
> Python 2 or is not available.

## Deploy on Vercel

`vercel.json` at the repo root is already configured for this static site:

- No framework, install, or build command (`null` — there is nothing to build)
- `outputDirectory` is set to `public_html`, so Vercel serves that folder
- Clean URLs, long-lived caching for `/images/`, and basic security headers

Deploy either way:

**From the dashboard**

1. Push this folder to a Git repo (GitHub/GitLab/Bitbucket).
2. In [Vercel](https://vercel.com), **Add New → Project** and import the repo.
3. Leave the settings as-is (Vercel reads `vercel.json`); Root Directory = repo root.
4. Deploy. Every push to the production branch then redeploys automatically.

**From the CLI**

```bash
npx vercel        # preview deployment
npx vercel --prod # production deployment
```

## Deploy anywhere else (shared hosting / cPanel)

Upload the **contents** of `public_html/` (i.e. `index.html`, `style.css`,
`script.js`, and `images/`) to the web root (`public_html/`, `www/`, or
`htdocs/` depending on the host).
`manage.py`, `vercel.json`, and this README are not needed on the server.

## Editing the site

| What | Where |
| --- | --- |
| Page markup | `public_html/index.html` (`<body>` sections) |
| All styling | `public_html/style.css` |
| Business details (WhatsApp number, email, Instagram, location) | `CONFIG` object at the top of `public_html/script.js` (`whatsappNumber`, `email`, …) |
| Products (name, price, images, sizes, fragrances, colours, availability) | `PRODUCTS` array in `script.js`, under the “PRODUCT DATA” comment |
| Product categories / filters | `CATEGORIES` array in `script.js` |
| Pre-filled WhatsApp messages | `WA_MESSAGES` in `script.js` |

> ⚠️ **Before going live:** replace the placeholder WhatsApp number
> (`27XXXXXXXXX` in `CONFIG.whatsappNumber`) with the real business number
> (country code + number, digits only, e.g. `27721234567`), and confirm the
> email address. Product prices are placeholders — they currently show
> “Price on enquiry”.

Local images should go in `public_html/images/` and be referenced as
`images/<filename>` (they are cached for a year on Vercel — use a new
filename when replacing an image so visitors get the new one).

## Pages

The site is a single-page app with hash routing, so all page markup lives in
`index.html` (with behaviour in `script.js`) and loads instantly with no
server rewrites:

- **Home** (`#/`) — hero, philosophy, featured collection, why choose us,
  custom & corporate gifting, Instagram strip
- **Our Collection** (`#/collection`) — filterable/sortable product grid with
  a product detail modal
- **About Us** (`#/about`) — brand story, craftsmanship, values, gallery
- **Custom Orders** (`#/custom-orders`) — wedding favours, corporate gifting,
  personalised orders + enquiry form
- **Contact** (`#/contact`) — contact details + enquiry form

## Notes

- Fonts (Cormorant Garamond & Jost) are loaded from Google Fonts.
- All imagery is self-hosted under `public_html/images/` as optimized WebP
  (resized + compressed for fast loading; the hero also has a separate
  cropped mobile version, `custom_hero-mobile.webp`). Product photography is
  still placeholder imagery — swap in the brand's own photos (as `.webp`,
  referenced from the `PRODUCTS` / `IMG` data in `script.js`) when ready.
  If `custom_hero.png` is replaced, regenerate `custom_hero.webp` and
  `custom_hero-mobile.webp` from it.
- No analytics, cookies, or tracking are included.
# Crafts-by-Onele

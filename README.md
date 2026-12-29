# Purwa Engg Works — website (v2 design)

Static HTML/CSS/JS. No build step.

## Run in VS Code
1. Open this folder in VS Code.
2. Install the **Live Server** extension.
3. Right-click `index.html` → **Open with Live Server**.

## Structure
- index.html, about.html, gallery.html, contact.html
- products/index.html + one page per product line
- css/style.css — all styles (colours/fonts in `:root`)
- js/main.js — menu, header shadow, scroll animations, showcase filter, forms
- archive copy of the previous green/cream design is not included in this folder

## Adding photos
Put images in `images/` and replace each placeholder:
`<div class="img-ph" data-label="..."></div>` → `<img src="images/your-photo.jpg" alt="...">`
(on product pages use `../images/...`). Images automatically fill their frame.

## To do
- Replace phone, address and email placeholders.
- Connect forms to a backend (see the end of js/main.js).
- Contact page: replace the map placeholder with a Google Maps <iframe>.

## SEO (added)
Every page has: unique title (≤60 chars) + meta description (≤160), canonical URL, robots, Open Graph + Twitter cards, and a JSON-LD @graph:
- All pages: WebSite, Organization (GeneralContractor/LocalBusiness), WebPage type, BreadcrumbList
- about.html: AboutPage + HowTo (4-step process)
- products/index.html: CollectionPage + OfferCatalog of the 4 lines
- products/*.html: Service with OfferCatalog of sub-products (Builder Line min. order ₹1,00,000 as PriceSpecification)
- contact.html: ContactPage
Also: sitemap.xml, robots.txt, images/og-cover.png (1200×630 share image), aria labels on image placeholders.

### Before going live
- Phone (+91 97624 43711) and address (Pimpri-Chinchwad, Maharashtra 411017) are filled in. Replace `https://www.purwaenggworks.com/` with your real domain if different.
- Optionally add `"geo": {"@type":"GeoCoordinates","latitude":..,"longitude":..}` and `"openingHours"` to the Organization JSON-LD.
- When adding real photos use descriptive alt text, e.g. `alt="Industrial steel shed fabricated by Purwa Engg Works in [City]"`, and `loading="lazy"` for images below the hero.
- Submit sitemap.xml in Google Search Console; test pages at https://search.google.com/test/rich-results

## Photos (added)
Stock photos are free Unsplash images (Unsplash License — free for commercial use, no attribution required), loaded from images.unsplash.com.
Replace them with your own project photos when available: download/put files in images/ and change the src of each <img data-photo>. Keep the descriptive alt text.

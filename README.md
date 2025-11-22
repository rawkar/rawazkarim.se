# Rawaz Portfolio Theme - Innehållsguide

Ett modernt WordPress-tema för portfolio och webbutveckling, optimerat för SEO och prestanda.

## SEO-tips för blogginlägg

### 1. Rubriker

- Använd H1 för artikelns huvudrubrik (sätts automatiskt)
- Använd H2 för huvudavsnitt
- Använd H3 för underavsnitt
- Håll rubriker mellan 30-60 tecken för bästa SEO

### 2. Bilder

- Lägg ALLTID till alt-text (beskriver bilden för sökmotorer)
- Använd beskrivande filnamn (ex: "webbdesign-tips.jpg" istället för "IMG_1234.jpg")
- Komprimera bilder innan uppladdning (rekommenderat: TinyPNG)
- Rekommenderad bredd: 1200px för featured images
- Featured images bör vara minst 1200x630px för optimal social delning

### 3. Innehåll

- Skriv minst 300 ord per artikel för bra SEO
- Använd fokusord naturligt i texten
- Första stycket bör sammanfatta artikeln
- Länka till relaterade artiklar internt
- Lägg till kategorier och taggar
- Använd excerpt för bättre kontroll över förhandsvisning

### 4. Featured Image

- ALLA blogginlägg bör ha en featured image
- Storlek: minst 1200x630px (optimalt för social delning)
- Format: JPG för foton, PNG för grafik
- Alt-text är obligatoriskt för SEO

### 5. Parallax Background Images

**KRITISKT för parallax-effekt:**

- **Hero-bakgrund**: 1920x2000px (högre än bred!)
  - Måste vara högre än viewport för att parallax ska fungera
  - Komprimera till under 300KB
  - Använd portrait/vertikal orientering

- **CTA-bakgrund**: 1920x1600-1800px
  - Högre än bred för parallax-rörelse
  - Komprimera till under 300KB

- **Om mig-bild**: 800x800px (kvadratisk)
  - Komprimera till under 150KB

**Tips för att hitta höga bilder:**
- Unsplash.com - Filtrera på "Portrait" orientering
- Sök: "workspace portrait", "technology vertical"
- Ladda ner i storlek: Large (minst 1920px bredd)

**Komprimera bilder:**
- Använd TinyPNG.com eller TinyJPG.com
- Mål: < 300KB för bakgrundsbilder
- Kvalitet: 80-85%

## Anpassa temats innehåll

### Via WordPress Customizer (Utseende > Anpassa):

**Hero Section:**
- Hero-bild
- Huvudrubrik
- Underrubrik
- CTA-text och länk

**About Section:**
- About-bild

**CTA Section:**
- CTA-bakgrundsbild

**Kontaktinformation:**
- E-postadress
- Telefonnummer

**Google Analytics:**
- GA4 Measurement ID (t.ex. G-XXXXXXXXXX)

### Portfolio Cases:

Gå till "Portfolio" i admin-menyn:

1. Lägg till nytt case
2. Fyll i:
   - **Titel** (företagsnamn/projektnamn)
   - **Beskrivning** (kort beskrivning av projektet)
   - **Featured Image** (skärmdump av webbplatsen)
   - **Case URL** (länk till live-sajten - visas i iframe-modal)
   - **Klientnamn**
   - **Projekttyp** (Ny webbplats, Ombyggnad, Underhåll)
   - **Tech stack** (t.ex. "WordPress, PHP, CSS")
   - **År** (projektets år)

### Menyer:

**Huvudmeny** (Utseende > Menyer):
- Hem
- Tjänster
- Portfolio
- Blogg
- Kontakt

**Sidfotsmeny:**
- Integritetspolicy (skapa denna sida)
- Användarvillkor (om tillämpligt)

## Temats funktioner

### SEO-optimering

- Automatiska meta-beskrivningar
- Open Graph-taggar för social delning
- Twitter Card-stöd
- Schema.org structured data (JSON-LD)
- Breadcrumbs för navigering
- XML Sitemap-stöd (WordPress native)

### Prestanda

- Lazy loading för bilder
- Optimerad JavaScript (parallax endast på desktop)
- Tämd scroll-hantering
- Minimal WordPress-bloat
- GPU-accelererad parallax-effekter

### Tillgänglighet

- Skip-to-content-länk
- ARIA-labels på interaktiva element
- Semantisk HTML
- Keyboard-navigation
- Screen reader-stöd

### Säkerhet

- XML-RPC inaktiverad
- WordPress-version dold
- Säker input-sanering
- Nonce-verifiering för formulär

## Tips för bättre prestanda

1. **Installera caching-plugin** (ex: WP Super Cache, W3 Total Cache)
2. **Använd CDN för bilder** (ex: Cloudflare)
3. **Håll WordPress uppdaterad**
4. **Ta bort oanvända plugins**
5. **Optimera databas regelbundet**
6. **Komprimera bilder** innan uppladdning
7. **Använd featured images** för alla inlägg

## Struktur och filer

```
/wp-content/themes/rawazkarim.se/
├── style.css (tema-metadata)
├── functions.php (huvudfunktioner)
├── header.php
├── footer.php
├── index.php
├── front-page.php (startsida)
├── page.php (sidor)
├── single.php (blogginlägg)
├── archive.php (bloggarkiv)
├── search.php (sökresultat)
├── 404.php (fel-sida)
├── /assets/
│   ├── /css/main.css (alla stilar)
│   ├── /js/
│   │   ├── main.js (huvudfunktioner)
│   │   └── parallax.js (parallax-effekter)
│   └── /images/
├── /template-parts/
│   ├── hero-section.php
│   ├── about-section.php
│   ├── services-section.php
│   ├── portfolio-section.php
│   ├── blog-section.php
│   └── cta-section.php
└── /inc/
    ├── theme-setup.php (tema-inställningar)
    ├── custom-post-types.php (portfolio CPT)
    └── seo-functions.php (SEO-funktioner)
```

## Support och dokumentation

För frågor eller support, kontakta Rawaz Karim.

## Version

**Version:** 1.0.0  
**Senast uppdaterad:** 2024  
**WordPress:** Kräver 5.0+  
**PHP:** Kräver 7.4+

## Licens

GNU General Public License v2 or later


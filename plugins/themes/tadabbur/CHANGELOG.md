# Changelog

## 2.2.0 — 2026-11-28
- **Slideshow** on the home page (option `slideshow`, on by default).
  - Slides, in order: manual slides (`slides`: `image-or-video|title|link|caption`), then the current issue cover, then announcements that have an image. At most 8.
  - Supports images, YouTube (a privacy-friendly `youtube-nocookie` embed that loads only on click) and mp4/webm.
  - Controls: prev/next, dots, pause, swipe and arrow keys. Autoplay pauses on hover, focus or a hidden tab, and is off with reduced motion.
  - When the slideshow is shown, the hero cover is hidden so the cover is not shown twice.
  - A playing YouTube slide is unloaded when another slide is selected, so playback stops (no audio over the next slide).
- **Policies hub.** Create a Static Page at `policyHubPath` (default `policies`). The theme appends all policies to it, grouped (`policyHub`: `# Group | Group EN`, then one static-page path per line). Each policy's text can be expanded inline. A diacritic-insensitive Arabic/English instant search is included, and `#p-<path>` deep links open a policy directly.
  - **Every policy keeps its own URL.** The hub links to the original pages, so URLs registered with DOAJ and other bodies are unchanged. Only the navigation menu gets shorter.
- **ISSN numbers in the top bar** link to their ISSN Portal records. "Open Access" links to the licence.
- **Home indicators (review of 2026-11-28):**
  - The definitions are corrected and documented in `docs/ar/METRICS.md`:
    - acceptance counts `ACCEPT` only, with `SKIP_EXTERNAL_REVIEW` no longer counted, and reverts are honoured;
    - "first decision" means the first substantive decision, not "send to review" or a recommendation;
    - the window is by submission date;
    - only peer-reviewed sections (`meta_reviewed=1`) are counted;
    - a true median is used, with a minimum of 10.
  - Acceptance rate and decision time are now **hidden by default** behind the new option `editorialStats`. When they are shown, a method note appears under them.
  - The "published articles" label becomes "peer-reviewed articles published".
- Mobile guard: images, iframes, videos and tables inside page content never overflow the screen. Wide tables scroll inside their own box.

## 2.1.0 — 2026-11-26
Includes everything listed under 2.0.2 below. 2.0.2 was never released on its own.

### International standards
- **Crossmark (Crossref).** New option, off by default. When it is on and the article has a DOI:
  - the official Crossmark button is shown in the article details;
  - `<meta name="dc.identifier" content="doi:…">` and the official `widget.js` are added to the article page only.

  Turn it on only after Crossmark is set up with Crossref and the Crossmark metadata is deposited.
- **Classification & Indexing panel.** A prominent block on the home page, right below the facts card. It contains:
  - an optional highlighted classification badge (for example Arcif Q2) and a note;
  - a grid of indexing services with optional logos.

  The `indexing` option now accepts `Name|URL|LogoURL`. URLs are limited to http(s) and relative paths.

### Interactivity and devices
- News ticker with the latest announcements at the top of the home page. It pauses on hover or focus, is optional, and is static when the user prefers reduced motion.
- Animated counters for the home metrics, reveal-on-scroll for home sections, and a back-to-top button. All of these respect `prefers-reduced-motion`.
- Article page: a "Copy article link" button, plus a native Share button where the Web Share API exists.
- **Responsive backend (OJS 3.5 dashboard, settings, Tadabbur Tools).** Below 960px:
  - the 21rem side menu is stacked and collapsed behind a floating "Menu" button;
  - the content uses the full width;
  - wide tables scroll inside their own box;
  - toolbars wrap.

  This layer is independent of the backend colours option.

### Fixes
- Footer "RSS / Atom" link returned 404, because the gateway path was URL-encoded (`%2F`). It now uses `to_array`.

## 2.0.2 — 2026-11-26
Layout-only release. No colour, font, text or database change.

- Merged the OJT staging patch `tadabbur-theme-fixes.patch` (2026-11-12) unchanged. It was checked byte-for-byte against the theme files running on the OJT staging site.
  1. Home page: the main column uses the full width (no 200px gap).
  2. Highlights box: normal spacing below the facts card.
  3. Home announcements: a clean three-card grid.
  4. Desktop main menu: one row next to the search box.
  5. Mobile user menu: opens on tap or hover only.
  6. Mobile hamburger lines: offsets reset.
  7. Mobile site name and logo: kept inside the header bar.
  8. Footer: the journal's Page Footer replaces the theme link grid when present, so links are not shown twice.
  9. New option **WhatsApp floating button** (`whatsapp`). Empty by default, and the button is hidden when the option is empty.
  10. Creative Commons badge in the Page Footer keeps its 80×28 size.
- Follow-up fixes found while reviewing staging:
  - Hamburger icon centred. The parent theme's `transform: translate(-50%,-50%)` and its bottom border are reset.
  - No stray separator line above the user menu in the mobile top bar.
- Production note: after upgrading, set *Website → Appearance → Theme → WhatsApp floating button* to `966503072333`.

## 2.0.1 — 2026-11-11
- Backend stylesheet cache is now per journal (`cache/tdb-backend-c<contextId>-<hash>.css`); regenerating it for one journal no longer deletes other journals' files.
- Atomic write of the generated stylesheet (temp file + rename).

# Changelog

## 2.3.1 — 2026-12-07
Found by inspecting theme 2.2.0 on the OJT staging site.
- **Slideshow captions were invisible**, and long announcement titles overflowed the slide. Root cause: OJS compiles the theme LESS with **less.php**, which evaluates slash values as division:
  - `grid-area: 1 / 1` became `grid-area: 1`, so the caption was auto-placed in a new 52px grid column outside the clipped frame;
  - `grid-row: 1 / span 2` became `1 span 2` (invalid), which broke the layout of the Indexing panel.
  
  All such values are now escaped with `~"…"`. lessc 4, used in local checks, keeps slashes, which is why earlier checks passed.
- Caption box: given an explicit width, and long titles are clamped to 3 lines (2 on phones).
- Announcement images in the slideshow are shown whole (`contain`) instead of being cropped.
- Verified on the staging home page by injecting the recompiled rules, on desktop (1440px) and phone (390px):
  - the slide grid has one column;
  - every caption is inside the frame;
  - the poster is shown in full.

## 2.3.0 — 2026-12-02
Fixes from the second OJT staging round of 2026-12-02, plus the missing SEO tags verified on production the same day.
- **Backend "Menu" button on phones** (OJT issue 1). `js/backend.js` is loaded in `<head>`, where `document.body` is still `null`, so the script stopped. It now reads `body` only if it exists, and the front-end script has the same guard. Tested on the staging dashboard at 390px with the script run before `<body>` exists: the old file throws OJT's exact error, while the new one shows the button and opens the menu.
- **Policies hub reads custom pages** (OJT issue 2). 29 of the journal's 30 policies are Navigation Menu custom pages (`navigation_menu_items`, type `NMI_TYPE_CUSTOM`). Their title and text are now embedded, as well as Static Pages. The hub page itself can be either a Static Page or a custom page, and every policy keeps its original URL.
- **Crossmark is on by default.** OJT confirmed that its module shows no button with this theme, and that the theme's button opens a correct pop-up. Journals that already saved the option keep their saved value.
- **SEO tags** that OJS 3.5 does not write, verified missing on production on 2026-12-02:
  - a self-referencing `canonical` on public content pages (home, article abstract, issue, archive, about pages, announcements, custom and static pages). It is never written on search, login, account or galley pages, nor on URLs with a query string;
  - `meta description` for articles (from the abstract, at most about 200 characters), issues and announcements. The home page keeps OJS's own `searchDescription`;
  - Open Graph and Twitter card tags, with the article cover, then the issue cover, then the journal thumbnail as the image;
  - `hreflang` is **not** repeated, because OJS already writes `ar`, `en` and `x-default` on every page.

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

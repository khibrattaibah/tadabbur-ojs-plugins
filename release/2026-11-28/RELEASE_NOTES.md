# Release 2026-11-28: tadabburSuite 1.5.1 and Tadabbur Theme 2.2.0

These versions are for the second staging round at OJT. Do not install them on production before that round passes.

| Archive | Product | Replaces |
|---|---|---|
| `tadabburSuite-1.5.1.zip` | plugins.generic / tadabburSuite 1.5.1.0 | 1.5.0 |
| `tadabbur-theme-2.2.0.zip` | plugins.themes / tadabbur 2.2.0.0 | 2.0.1 + OJT patch |

To verify the archives, run `sha256sum -c SHA256SUMS.txt`. The full change lists are in each product's `CHANGELOG.md`.

## tadabburSuite 1.5.1 (fixes OJT observations 1–4)
- `remind` and `sendRemind` apply the board's assignment filter. A Section Editor gets 403 for a submission that is not assigned to them.
- A module's install step runs only when it is pending, checked against its checksum. Saving settings no longer re-runs it.
- Command Center: the actions column is sticky, and rows become cards on phones.
- Readiness: OJS 3.5.0.3 and MariaDB are listed as tested.
- There is no schema change. `tdb_migrations` is still the only table.

## Tadabbur Theme 2.2.0 (includes 2.1.0)
- Includes the OJT layout patch of 2026-11-12 unchanged, and two more mobile header fixes.
- The WhatsApp floating button is a theme option, empty by default. Set it to `966503072333`.
- **Crossmark** option, off by default.
- **Classification & Indexing** panel on the home page.
- News ticker, back-to-top button, animated counters and reveal-on-scroll. All respect reduced-motion settings.
- Article page: "Copy link" and "Share" buttons.
- **Responsive backend** (≤ 960px): a collapsible menu, full-width content, and tables that scroll inside their own box.
- Fix: the footer RSS/Atom link returned 404.
- New in 2.2:
  - home slideshow (issues, announcements with images, manual image/YouTube/mp4 slides);
  - a Policies hub on a static page. Every policy keeps its original URL;
  - ISSN numbers in the top bar link to the ISSN Portal.

## Suggested acceptance tests on staging
1. Upgrade both plugins through *Upload A New Plugin*, then clear the template and data caches.
2. Suite:
   - T01–T10 and ACL1–3 from the first round;
   - a Section Editor opens `/editorialCommand/remind?submissionId=<not assigned>`: expected 403;
   - save the module settings twice: `attempts` must not grow.
3. Theme, on desktop (1440px) and phone (390px), in Arabic and English. Check these pages:
   - home;
   - archive;
   - issue;
   - article;
   - announcements;
   - login;
   - footer, with and without a Page Footer.
4. Theme options:
   - fill `indexing` (one line per service, `Name|URL|LogoURL`), `indexingBadge` and `indexingNote`, then check the home panel;
   - set `whatsapp` and check the floating button.
5. Backend on a phone (390px):
   - dashboard, submissions list, Website settings and Command Center;
   - the "Menu" button opens and closes the side menu;
   - the page never scrolls sideways.
6. Crossmark: please re-enable OJT's own Crossmark module with this theme (as on production). Keep the theme's Crossmark option off, so the button is not shown twice.
7. Slideshow: add 2 manual slides (one image, one YouTube). Check autoplay, pause and swipe on a phone.
8. Policies hub:
   - create a Static Page with the path `policies`;
   - paste the suggested `policyHub` grouping from `docs/ar/THEME_SETUP.md`;
   - check that every policy still opens at its original URL.

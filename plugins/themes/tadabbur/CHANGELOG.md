# Changelog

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

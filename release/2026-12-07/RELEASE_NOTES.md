# Release 2026-12-07: Tadabbur Theme 2.3.1 (+ tadabburSuite 1.5.1, unchanged)

`tadabburSuite-1.5.1.zip` is byte-identical to the archive OJT tested in round 2 (same SHA-256 as `release/2026-11-28/`). Only the theme changes. **2.3.1 replaces 2.3.0**: it also fixes invisible slideshow captions and the Indexing panel layout (less.php slash division). Please install 2.3.1, not 2.3.0.

## Tadabbur Theme 2.3.1 (includes 2.3.0)
- Fixes both round-2 issues:
  - the backend "Menu" button on phones (`document.body` was `null` in `<head>`);
  - the Policies hub now embeds Navigation Menu custom pages, which hold 29 of the 30 policies.
- Crossmark is on by default.
- Adds the SEO tags that OJS 3.5 does not write: a self `canonical`, a `meta description` for articles, issues and announcements, and Open Graph and Twitter tags. `hreflang` and the home description are left to OJS.

The full list is in `plugins/themes/tadabbur/CHANGELOG.md`. Verify the archives with `sha256sum -c SHA256SUMS.txt`.

## Round 3 checks on staging (theme only)
1. The backend "Menu" button at 390px.
2. The Policies hub shows the text of all 30 policies, and every original URL still opens.
3. Slideshow:
   - slides: current issue, an announcement with an image, a manual image, a YouTube video;
   - autoplay, pause and swipe work;
   - a playing video stops when another slide is chosen.
4. View-source on an article, an issue and the home page, in Arabic and English. Each has exactly one `canonical`, the description, the `og:*` and `twitter:*` tags and JSON-LD. There is no duplicate `hreflang`, and no second description on the home page.
5. The Crossmark pop-up on one article.

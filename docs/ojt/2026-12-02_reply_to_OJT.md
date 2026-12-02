Subject: Re: Tadabbur — second staging round results and production fixes

Dear Nijam and Reja,

Thank you both for the thorough second round, for refreshing staging from production, and for the production fixes. Your findings were precise and easy to act on.

**1. Production: what we confirmed independently today (2 December, read-only, from outside the server)**

- `/en`: English article, home and sitemap URLs now return 200 directly with no cookie. The English article page is shown in English. The malformed `Set-Cookie: HttpOnly; Secure` header is gone. Thank you.
- `robots.txt`: CSS/JS are no longer blocked, and both sitemap lines point to the live URLs.
- Article pages: time to first byte is now **1.1–1.4 s** for articles 316, 354, 387 and 28. Before, it was 19–43 s, and over 120 s for article 28. Could you confirm whether Recommend Similar Articles has been disabled on production? If it has not, we would like it disabled there permanently. Your staging measurement (13–37 s with it, about 1 s without it) is clear enough to decide on. We accept losing that block, and the new theme links each article to its issue.
- Sitemap: it still takes about 12.6 s to generate (472 URLs per language), so we look forward to the caching you mentioned.
- PDF: please disregard our filename hypothesis. OJS 3.5 already URL-encodes the download filename (`PKPFileService.php:176-180`). The failure we saw was limited to our own network path, and your successful download settles it. We will also check it in Search Console.

**2. The two theme issues are fixed: Tadabbur Theme 2.3.0**

- **Backend "Menu" button:** your diagnosis was correct. The fix uses your guard `(document.body && document.body.getAttribute('dir'))`, and the front-end script has the same guard. We reproduced the error by running the script inside `<head>` before `<body>` exists on the staging dashboard at 390px. The old file throws exactly the error you reported. The new file shows the button and the menu opens.
- **Policies hub:** it now also reads Navigation Menu custom pages (`navigation_menu_items`, type `NMI_TYPE_CUSTOM`, title and content from `navigation_menu_item_settings`), so all 30 policies show their text. The hub page itself can be a Static Page or a custom page with the path `policies`. Every policy keeps its original URL.
- **Crossmark:** thank you for the clarification. The theme option is now **on by default**, since the pop-up works correctly with it.
- **New in 2.3.0: SEO tags that OJS 3.5 does not write.** We checked production today, and these are missing there:
  - a self-referencing `canonical` on public content pages (never on search, login, account or galley pages, nor on URLs with a query string);
  - a `meta description` for articles (from the abstract), issues and announcements;
  - Open Graph and Twitter card tags.
  `hreflang` is not repeated, because OJS already writes ar, en and x-default.

The archives, checksums and test list are in `release/2026-12-02/` of the repository:
https://github.com/khibrattaibah/tadabbur-ojs-plugins/tree/main/release/2026-12-02
(If the link opens before we merge, the same folder is on the branch `claude/gallant-wozniak-tbv9kj`.) tadabburSuite stays at 1.5.1, which you have already passed.

**3. Short third round on staging (theme 2.3.0 only)**

Could you please upgrade the theme on staging and check the following:
1. The backend "Menu" button on a phone at 390px.
2. The Policies hub showing the text of all 30 policies, and all original policy URLs still opening.
3. The slideshow: current issue, an announcement with an image, one manual image slide and one YouTube slide. Please check autoplay, pause and swipe, and that a playing video stops when you move to another slide.
4. View-source on one article, one issue and the home page, in Arabic and English. Each should have exactly one `canonical`, the description, the `og:*` and `twitter:*` tags and JSON-LD, with no duplicate `hreflang` and no duplicate description on the home page.
5. The Crossmark pop-up on one article.

**4. Production items, for your planning**

- **Failed jobs:**
  - the 35 search-index updates: we suggest rebuilding the search index (`php lib/pkp/tools/rebuildSearchIndex.php`) outside peak hours, then clearing them;
  - the 5 issue notifications: please clear them **without retrying**, so readers do not receive late duplicate emails;
  - the 2 ORCID revocations: please retry them.
- Caching for the sitemap and the generated CSS, and the extra `PHPSESSID` cookie, as you noted.
- **HTTP 504 on 26 November:** thank you for the correction. We understand it was caused by crawler traffic hitting the slow article pages, so the plugin decision should resolve it.
- **DKIM:** the DKIM key is generated in our Google Workspace admin console. Could you tell us who manages the DNS zone for tadabburmag.sa? If it is you, we will send you the TXT record to publish. After that, we suggest moving DMARC from p=none to p=quarantine once the reports look clean.
- **OJS upgrade:** since the `/en` loop is fixed in 3.5.0-6, could you propose an upgrade from 3.5.0-3 to the latest 3.5.0-x, with staging first, in its own maintenance window and separate from our theme installation?

Once round 3 passes, we would like to schedule a single maintenance window for production: a backup first, then tadabburSuite 1.5.1 and Tadabbur Theme 2.3.0, followed by the checks.

Kind regards,
Moustafa Mahmoud
Managing Editor, Tadabbur Journal — Khibrat Taibah for Research and Studies

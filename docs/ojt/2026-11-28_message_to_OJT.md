Subject: Tadabbur — second staging round (tadabburSuite 1.5.1 + Tadabbur Theme 2.2.0), staging refresh, Crossmark, and production issues affecting Google indexing

Dear Nijam Tech IT / OJT Technical Team,

Thank you for the staging report of 12 November and for the theme patch. I reviewed the staging site against your report. The theme files on staging match our repository plus your patch, line for line, and your patch is now included unchanged in the new theme version.

This message covers four points:
A. The new versions for a second staging round.
B. Refreshing staging from production and re-enabling Crossmark.
C. Production issues found in our review (read-only), several of which block Google and Google Scholar.
D. Other requests.

A. New versions, for staging only

Archives, checksums, release notes and suggested acceptance tests are here:
https://github.com/khibrattaibah/tadabbur-ojs-plugins/tree/main/release/2026-11-28

1. tadabburSuite 1.5.1 (addresses your observations 1–4)
   - remind() and sendRemind() now apply the board's assignment filter. A Section Editor gets 403 for a submission that is not assigned to them.
   - A module install step runs only when it is pending (checksum-aware), so "attempts" no longer grows when the settings are saved.
   - Command Center: the actions column is sticky, and rows become cards on phones.
   - Readiness lists OJS 3.5.0.3 and MariaDB as tested.
   - The documentation explains why the suite can already be enabled after upload.
   - There is no schema change.

2. Tadabbur Theme 2.2.0 (replaces 2.0.1 plus your patch)
   - Your patch is included unchanged, plus two extra mobile header fixes. The hamburger lines were still 10px off-centre, and a separator line appeared above the user menu.
   - The WhatsApp button is a theme option. Please set it to 966503072333.
   - A responsive backend at 960px and below: the side menu collapses behind a floating "Menu" button, and wide tables scroll inside their own box. Today, the side menu squeezes the dashboard content to about 50px on a phone.
   - Fixes the footer RSS/Atom link, which returned 404.
   - New, optional features:
     - a home slideshow (current issue, announcements with images, and manual image, YouTube or mp4 slides);
     - a Classification & Indexing panel;
     - a news ticker;
     - a Policies hub. All policies are gathered on one static page with search, and every policy keeps its original URL;
     - ISSN numbers in the top bar link to the ISSN Portal;
     - "Copy link" and "Share" buttons on the article page.
     All motion respects prefers-reduced-motion.

B. Staging refresh and Crossmark

1. Please refresh the staging copy from production before the second round, because new submissions have arrived and earlier submissions have moved forward in the workflow. Please do the following:
   - re-import the database and files;
   - replace the production base URL in the content (navigation menu items, Page Footer, static pages) or point it to staging, so that staging links do not open production;
   - keep the same isolation as before: noindex, mail set to "log", and no outgoing deposits.
   We will also replace the absolute links in our Page Footer and menu with relative links (/tadabburmag/...), so the content works in both environments.

2. Crossmark. We understand that Crossmark is provided by OJT as part of our subscription. Production shows the button through your ojtControlPanel module in the Bootstrap3 article header. On staging with the new theme, the button does not appear. Could you please:
   - re-enable your Crossmark module with the Tadabbur Theme on the new staging copy, and confirm where it is placed on the article page. The theme has its own Crossmark option, but we keep it off to avoid a duplicate button;
   - check the article head. We could not find `<meta name="dc.identifier" content="doi:...">`, which Crossref recommends for the Crossmark button. Only DC.Identifier.DOI is present. Please confirm that the Crossmark pop-up resolves the article correctly.

C. Production issues (measured on 26–28 November; nothing was changed)

Google Search Console reports "LCP longer than 4s (mobile)" for 213–261 URLs every day since 30 August, 231 on 27 November. The worst groups are article pages (4.3–5.8s) and the home page (4.7s). We also measured the following:

1. English URLs redirect forever for any client without cookies, including Googlebot and Google Scholar. For example, GET /tadabburmag/en/article/view/316 returns 302 with Location set to the same URL and sets currentLocale=en. Without a cookie jar, this repeats indefinitely. As a result, the whole English side of the site cannot be indexed. Each response also contains a malformed header, "Set-Cookie: HttpOnly; Secure" (a cookie with no name), and a PHPSESSID cookie next to OJSSID. This is our top priority.

2. Article abstract pages are very slow on the server. Time to first byte was 19–43 seconds for articles 316, 354, 387, 107 and 200, and article 28 did not finish within 120 seconds. Home, issue and archive pages take about 2 seconds, and staging behaves the same way. Could you enable the PHP-FPM slow log on staging (request_slowlog_timeout = 5s) to identify the exact function? Our candidates are:
   - the ojtControlPanel modules: ojtJatsEditor, which embeds about 530KB of rendered JATS in article 316, and ojtPlus;
   - Recommend Similar Articles;
   - the usage-statistics chart;
   - Keyword Cloud;
   - Citation Style Language.
   Google Scholar gives up on slow pages, so this directly affects indexing.

3. PDF downloads (citation_pdf_url). From our network, every /article/download/{id}/{galley} request failed with an upstream "protocol error". This happened over both HTTP/2 and HTTP/1.1 (for example /tadabburmag/article/download/316/196). This may be specific to our network path. One possible cause is a non-ASCII (Arabic) file name in a response header. Please verify that the PDFs download for Googlebot, using URL Inspection in Search Console.

4. robots.txt
   - It disallows /plugins/ and /lib/, which contain the theme's CSS and JS. Google needs these to render the pages.
   - Its Allow and Sitemap lines use /index.php/tadabburmag/..., while the live URLs have no index.php, so every request goes through a redirect.
   - The sitemap takes about 18 seconds to generate.
   Please align robots.txt with the live URLs, and consider caching the sitemap.

5. Caching and weight
   - The compiled theme stylesheet ($$$call$$$/page/page/css?name=bootstrapTheme-united, 136KB) is sent with no-store.
   - JS files have no Cache-Control header.
   - Article pages load MathJax from cdn.jsdelivr.net, D3 v4 (unminified) from d3js.org, and d3-cloud from a GitHub "@master" URL via jsdelivr. The last one is unstable and a security risk. Please tell us which plugin loads it.
   The new theme removes Bootstrap, jQuery UI and the Latin fonts on its side.

6. One HTTP 502 response was seen on production on 26 November. Please check the server log for that time.

D. Other requests

1. Please run the same tests as in the first round on staging with 1.5.1 and 2.2.0. Please add:
   - the remind 403 case for a Section Editor;
   - the backend at a phone width of 390px;
   - the footer with and without a Page Footer;
   - the Policies hub, checking that every existing policy URL still opens unchanged. Several of these URLs are registered with DOAJ and other bodies.
2. The 43 failed jobs. Please tell us what they are and whether they can be retried or cleared.
3. Before stage 2 (reminders and certificates), please enable DKIM in Google Workspace and turn on scheduled tasks or a cron job.
4. AI features. We are planning a reader assistant and a "benefits from this article" button for a later stage. They would be off by default and use one encrypted API key. Could you confirm whether outgoing HTTPS from the journal server to an AI provider's API is allowed, and whether queued jobs can run for indexing?
5. Please keep staging access open until the second round is complete. Once the review is finished, please also rotate the staging credentials that were shared over WhatsApp.

Once the second round passes and items C1–C3 are resolved, we would like to agree on a maintenance window for production, following your proposed plan: a full database dump and a files snapshot first, then the suite, then the theme.

Kind regards,
Moustafa Mahmoud
Managing Editor, Tadabbur Journal — Khibrat Taibah for Research and Studies

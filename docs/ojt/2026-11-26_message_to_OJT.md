Subject: Tadabbur — staging review results, tadabburSuite 1.5.1 and Tadabbur Theme 2.1.0 for a second staging round

Dear Nijam Tech IT / OJT Technical Team,

Thank you for the staging report of 12 November and for the patch.

I reviewed the staging site against your report. The theme files on staging match our repository plus your patch, line for line. Your patch is now included unchanged in the new theme version.

New versions for a second staging round

Please install these versions on staging only:

1. tadabburSuite 1.5.1 (replaces 1.5.0). It addresses your observations 1–4:
   - remind() and sendRemind() now apply the same assignment filter as the board. A Section Editor gets HTTP 403 for a submission that is not assigned to them.
   - A module install step runs only when it is pending (checksum-aware). Saving the settings no longer re-runs editorialCommand/install, so "attempts" stays constant.
   - Command Center: the "Open" column is sticky, and rows become cards on phones.
   - The Readiness page lists OJS 3.5.0.3 and MariaDB as tested.
   - The installation document now explains that the suite can already be enabled after upload, because enabled=1 remains from version 1.2.
   - There is no schema change. tdb_migrations is still the only table.

2. Tadabbur Theme 2.1.0 (replaces 2.0.1 plus your patch):
   - Your patch is included unchanged.
   - Two extra mobile header fixes. The hamburger lines were still 10px off-centre, because the parent theme also sets transform: translate(-50%,-50%) and a white bottom border on the span. A separator line also appeared above the user menu.
   - The WhatsApp button is a theme option and is empty by default. Please set it to 966503072333.
   - A responsive layer for the OJS 3.5 backend at 960px and below. The side menu collapses behind a floating "Menu" button, the content uses the full width, and wide tables scroll inside their own box. Today the side menu squeezes the dashboard content to about 50px on a phone.
   - The footer RSS/Atom link returned 404, because the gateway path was URL-encoded (%2F). This is fixed.
   - New, optional features: a Classification & Indexing panel on the home page, a news ticker of the latest announcements, a back-to-top button, animated counters, and "Copy link" and "Share" buttons on the article page. All motion respects prefers-reduced-motion.
   - A Crossmark option, off by default (see request 2 below).

Archives, checksums, release notes and suggested acceptance tests are in the repository, in the folder release/2026-11-26/:
https://github.com/khibrattaibah/tadabbur-ojs-plugins/tree/claude/gallant-wozniak-tbv9kj/release/2026-11-26

Issues found on the site (please review)

1. Article pages are very slow. An article abstract page takes 30–41 seconds before the first byte, on production (tadabburmag.sa) as well as on staging. Home, issue and galley pages take 1–2 seconds. This looks like a plugin that waits on an external service or runs a heavy query. Could you profile it, for example by disabling Recommend Similar Articles, Recommend Articles by Author, Citation Style Language and the usage-statistics display one at a time? This is our highest priority, because it affects readers and Google Scholar crawling.
2. Article pages also load scripts from d3js.org and cdn.jsdelivr.net. Which plugin adds them?
3. On the archive page, public/journals/1/cover_issue_26_ar.jpg returns 404 on staging. Please check whether it is also missing on production.
4. Production returned HTTP 502 once during our review (desktop, 26 November). Please check the server log for that time.

Requests

1. Please run the same tests as in the first round on staging with 1.5.1 and 2.1.0. Please add:
   - the remind 403 case for a Section Editor;
   - the backend at a phone width of 390px;
   - the footer with and without a Page Footer.
2. Crossmark. We would like to enable Crossmark. Could you confirm:
   (a) whether the journal's Crossref membership already includes Crossmark;
   (b) whether the Crossmark policy page (/crossmark) has its own DOI;
   (c) how to include the Crossmark metadata in the DOI deposits from OJS 3.5. As far as we know, the built-in Crossref plugin does not send it by default.
   The theme option stays off until this is in place.
3. The 43 failed jobs. Please tell us what they are, and whether they can be retried or cleared.
4. Before stage 2 (reminders and certificates), please enable DKIM in Google Workspace and turn on scheduled tasks or a cron job.
5. Please keep staging access open until the second round is complete. Once the review is finished, please also rotate the staging credentials that were shared over WhatsApp.

Once the second round passes, we would like to agree on a maintenance window for production, following your proposed plan: a full database dump and a files snapshot first, then the suite, then the theme.

Kind regards,
Moustafa Mahmoud
Managing Editor, Tadabbur Journal — Khibrat Taibah for Research and Studies

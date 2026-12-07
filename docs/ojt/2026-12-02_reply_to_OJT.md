Subject: Re: Tadabbur — round 2 results: theme 2.3.1 ready for a short round 3

Dear Nijam and Reja,

Thank you for the thorough second round and for the production fixes. We have confirmed from outside the server that:
- English URLs now open with no redirect loop;
- robots.txt is correct;
- article pages now load in about 1.1–1.4 s.

Please disregard our PDF filename hypothesis. The failure was on our network path only.

**Theme 2.3.1** (the suite stays at 1.5.1, the same archive you tested):
- The backend "Menu" button on phones is fixed, using your `document.body` guard.
- The Policies hub now shows the text of the custom pages, so all 30 policies appear. Original URLs are unchanged.
- Crossmark is on by default.
- Slideshow captions now show. less.php was compiling `grid-area: 1 / 1` as a division, so the captions fell outside the slide.
- It adds the SEO tags OJS does not write: canonical, a description for each article, issue and announcement, and Open Graph/Twitter tags. hreflang is not duplicated.

Files and checklist: https://github.com/khibrattaibah/tadabbur-ojs-plugins/tree/main/release/2026-12-07

**Round 3 on staging (theme only):**
1. The Menu button at 390px.
2. The Policies hub, and that every original policy URL still opens.
3. The slideshow, including that a playing video stops when you move to another slide.
4. View-source on one article, one issue and the home page, in Arabic and English: exactly one canonical, the description and the og/twitter tags.
5. The Crossmark pop-up.

One item on your side: on article pages with our theme, `ojtControlPanel/modules/ojtPlus/dist/footer.js` throws "Cannot read properties of null (reading 'addEventListener')". It looks for an element from the Bootstrap3 theme. Could you add a null check?

**Production requests:**
1. Please keep Recommend Similar Articles disabled permanently, or disable it if it is still active.
2. Failed jobs:
   - rebuild the search index, then clear the 35 index jobs;
   - clear the 5 issue notifications **without** retrying them, so readers do not get late duplicate emails;
   - retry the 2 ORCID jobs.
3. Caching for the sitemap (currently about 12.6 s) and the generated CSS, and the extra PHPSESSID cookie, as you noted.
4. DKIM: since you manage the DNS zone, we will generate the DKIM key in Google Workspace and send you the TXT record to publish.
5. OJS upgrade: please propose an upgrade from 3.5.0-3 to the latest 3.5.0-x, tested on staging first and in its own maintenance window.

Once round 3 passes, we would like to schedule one maintenance window for production: a backup, then suite 1.5.1 and theme 2.3.0, then the checks.

Kind regards,
Moustafa Mahmoud
Managing Editor, Tadabbur Journal

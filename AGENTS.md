# AGENTS.md — rules for AI coding agents (Codex, Claude, others)

This repository is worked on by more than one AI agent under the supervision of the project owner (Moustafa Mahmoud, Tadabbur Journal — Khibrat Taibah). Read this file before acting. Agents coordinate through the GitHub issue titled **"Agent coordination"** and through pull-request review threads. They do not coordinate by editing each other's branches.

## Project

- Two OJS 3.5 products, both GPL-3.0-or-later:
  - `plugins/generic/tadabburSuite/`: one registered plugin with internal modules, released in stages (see `classes/Manifest.php`, `STAGE_CURRENT`);
  - `plugins/themes/tadabbur/`: a theme that inherits from the OJS Default theme.
- Target platform: **OJS 3.5.0.3**, PHP 8.2, MariaDB 10.6 (production) or 10.11 (staging).
- Hosting and installation are done by **OJT (OpenJournalTheme)**. Production is never changed by an agent.
- Docs: `docs/TECHNICAL_REVIEW.md` (English, for OJT), `docs/ar/*` (Arabic, for the owner), and `docs/ojt/*` (draft messages, which the owner sends).

## Hard rules

1. **No production access.** Never call, test against, or change `tadabburmag.sa` beyond read-only HTTP GETs of public pages. Staging (`ojts.my.id/tadabbur-staging`) is OJT's environment: read only, with no plugin or settings changes unless the owner says so in writing.
2. **Never commit credentials.** No passwords, API keys or staging logins in commits, issues, PRs or logs.
3. **Do not delete legacy data.** Rows in `versions` and `plugin_settings` and the legacy tables (`reviewer_certificate_records`, `official_letters`, `board_*`) stay. Reviewer-certificate verification links are public and must keep working.
4. **Policy and page URLs are frozen.** Several are registered with DOAJ and other bodies, for example `/review`, `/openaccess`, `/about/submissions`, `/indexing`, `/policyfbt` and `/Plagiarism_Detection`. Change navigation only, never the paths.
5. **Do not rebuild what OJS provides.** This covers ORCID, Crossref/DOAJ deposit, OAI-PMH, Google Scholar tags, statistics, reviewer reminders and mail templates. Modules read their results. Mail goes through the OJS queue and Mailables, never `mail()`.
6. **Plugin loading has no side effects.** `register()` performs no DDL and no settings writes. Modules are disabled by default. A migration must **never throw to OJS**, because OJS deletes the plugin folder on a failed upgrade. Failures are recorded in `tdb_migrations`.
7. **Access control.** Every query is scoped by `context_id`. Section editors see only submissions they hold an editorial assignment for (`classes/kit/Access.php`). Every form has a CSRF token, and read-only mode returns 403 on writes.
8. **Published numbers must be defensible.** Public indicators follow `docs/ar/METRICS.md`. Use the named `PKP\decision\Decision` constants, never magic numbers, and never present a figure that was not measured.
9. **AI features stay off** until the owner approves `docs/ar/AI_ASSISTANT_SPEC.md`: one encrypted key, no personal data sent to the provider, and citations to the article text required.
10. **Branches and PRs.** Work on your own branch. Never push to another agent's branch, never force-push, and never rewrite shared history. Merging into `main` requires the owner's explicit approval.

## Checks to run before pushing

```bash
find plugins -name '*.php' -exec php -l {} \; | grep -v "No syntax errors"
node --check plugins/themes/tadabbur/js/tadabbur.js plugins/themes/tadabbur/js/backend.js
npx lessc@4.2.0 <(printf '@font:sans-serif;@tdb-primary:#4a2c17;@tdb-accent:#c9a45c;@tdb-secondary:#1f3a5f;\n'; cat plugins/themes/tadabbur/styles/tadabbur.less) /dev/null
bash scripts/build.sh   # archives + SHA256SUMS in dist/; copy into release/<date>/ only for a release
```

Nothing in this repository can be tested end-to-end without OJS. Say clearly what was verified from the source and what still needs a test on OJS. The acceptance matrix is in `docs/ar/TEST_MATRIX.md`.

## Current state (keep this section short and current)

- **`main` (2026-11-28):** tadabburSuite 1.5.1 and Tadabbur Theme 2.2.0 were merged from khibrattaibah/tadabbur-ojs-plugins#1. The archives are in `release/2026-11-28/`. They are waiting for OJT's second staging round and are **not on production**.
- **Production blockers found on 2026-11-28** (`docs/ar/PRODUCTION_AUDIT_2026-11-28.md`), all to be fixed by OJT:
  - an infinite redirect on `/en/` for cookie-less clients;
  - article pages with a 19–43s TTFB;
  - unverified PDF downloads;
  - `robots.txt` problems.
- **Still needs a test on OJS:**
  - migration failure injection;
  - an isolation test across two journals, required before stage 2 or write mode;
  - Smarty templates and hooks of theme 2.x;
  - old vs. new indicator values on the staging database.
- **Review and analysis tasks** are listed in the coordination issue.

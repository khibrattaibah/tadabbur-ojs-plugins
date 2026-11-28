# Changelog

## 1.5.1 — 2026-11-26
Fixes from the OJT staging report of 2026-11-12. No schema change. The only table is still `tdb_migrations`.

- **Access (OJT obs. 1).** The Editorial Command Center routes `remind` and `sendRemind` now apply the same assignment filter as the board (`visible()` / `Access::filterRows`). A Section Editor gets HTTP 403 for a submission that is not assigned to them. This was already blocked in 1.5.0 by read-only mode, and it is now enforced before write mode can be turned on.
- **Migrations (OJT obs. 3).** A module's install step runs only when it is pending: no ledger row yet, a state other than `ok`, or a changed migration file (checksum). Saving settings no longer re-runs `editorialCommand / install`.
- **Command Center UI (OJT obs. 4).** The actions column ("Open") stays visible on wide tables (sticky inline-end). On phones (≤ 760px) each row is shown as a labelled card.
- **Migration never throws to OJS (review of 2026-11-28).**
  - `ensureLedger()`, `lock()` and `unlock()` were outside the error handling, so a database error there could reach OJS, which then deletes the plugin folder. All three are now caught and reported as migration errors.
  - A concurrent ledger creation is tolerated.
- **Access (review of 2026-11-28).** A Section Editor or Assistant sees only submissions where they hold an **editorial** stage assignment (a user group with role Manager, Sub-editor or Assistant). Before this, an author assignment counted too, so an editor who was also an author could see their own submission's review status.
- **Readiness.** Platform-wide details are shown only to the Site Administrator. These are the `files_dir` and `cache` paths, other journals' leftover settings, queue counts and the journal count. A Journal Manager sees the statuses without them.
- **Readiness.** OJS 3.5.0.3 and MariaDB/MySQL are now listed as tested, following the OJT staging run.
- **Documentation.** The CLI install path runs `getInstallMigration()` through `updateSchema()`, not `install.xml`. The "Run migration" button behaviour and the 15-minute stale lock are described, and so is the downgrade caveat on rollback.
- **Documentation (OJT obs. 2).** The installation step explains that the suite can already be enabled right after upload when `enabled=1` remains from version 1.2, and that this loads no module.

## 1.5.0 — 2026-11-10
- Modules are internal capabilities: no longer registered in PluginRegistry, no own `versions` rows. Fixes "Downgrades are not supported" with leftover rows from former standalone plugins.
- Migration through the standard installer (`install.xml` / `upgrade.xml`) with a ledger table `tdb_migrations`, atomic lock, per-module state; failures are recorded, not thrown.
- Staged release manifest: only stage 1 (core, readiness, read-only Editorial Command Center) is loadable.
- Loading performs no DDL and no settings writes; modules are disabled by default.
- Per-journal branding storage; legacy shared files imported only on explicit request.
- Assignment-scoped visibility in the Command Center; read-only mode blocks reminders/digest (HTTP 403).
- New Readiness check page (Verified / Failed / Not verifiable / Info).

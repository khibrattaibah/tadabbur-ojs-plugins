# Changelog

## 1.5.1 — 2026-11-26
Fixes from the OJT staging report of 2026-11-12. No schema change. The only table is still `tdb_migrations`.

- **Access (OJT obs. 1).** The Editorial Command Center routes `remind` and `sendRemind` now apply the same assignment filter as the board (`visible()` / `Access::filterRows`). A Section Editor gets HTTP 403 for a submission that is not assigned to them. This was already blocked in 1.5.0 by read-only mode, and it is now enforced before write mode can be turned on.
- **Migrations (OJT obs. 3).** A module's install step runs only when it is pending: no ledger row yet, a state other than `ok`, or a changed migration file (checksum). Saving settings no longer re-runs `editorialCommand / install`.
- **Command Center UI (OJT obs. 4).** The actions column ("Open") stays visible on wide tables (sticky inline-end). On phones (≤ 760px) each row is shown as a labelled card.
- **Readiness.** OJS 3.5.0.3 and MariaDB/MySQL are now listed as tested, following the OJT staging run.
- **Documentation (OJT obs. 2).** The installation step explains that the suite can already be enabled right after upload when `enabled=1` remains from version 1.2, and that this loads no module.

## 1.5.0 — 2026-11-10
- Modules are internal capabilities: no longer registered in PluginRegistry, no own `versions` rows. Fixes "Downgrades are not supported" with leftover rows from former standalone plugins.
- Migration through the standard installer (`install.xml` / `upgrade.xml`) with a ledger table `tdb_migrations`, atomic lock, per-module state; failures are recorded, not thrown.
- Staged release manifest: only stage 1 (core, readiness, read-only Editorial Command Center) is loadable.
- Loading performs no DDL and no settings writes; modules are disabled by default.
- Per-journal branding storage; legacy shared files imported only on explicit request.
- Assignment-scoped visibility in the Command Center; read-only mode blocks reminders/digest (HTTP 403).
- New Readiness check page (Verified / Failed / Not verifiable / Info).

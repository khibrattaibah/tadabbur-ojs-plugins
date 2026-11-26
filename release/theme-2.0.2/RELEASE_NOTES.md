# Tadabbur Theme 2.0.2 — release notes (2026-11-26)

This is a layout-only release. It contains the OJT staging patch of 2026-11-12, merged unchanged, plus two small mobile header fixes. The full list is in `plugins/themes/tadabbur/CHANGELOG.md`.

## Install or upgrade on OJS 3.5.0.3

1. Upload `tadabbur-theme-2.0.2.zip` from *Settings → Website → Plugins → Upload A New Plugin*.
2. Open *Website → Appearance → Theme*. Set **WhatsApp floating button** to `966503072333`, then save.
3. Clear the data and template caches from *Administration*.

To roll back, upload 2.0.1 again or switch to the previous theme. The theme does not create any database tables.

Verify the archive with:

```
sha256sum -c SHA256SUMS.txt
```

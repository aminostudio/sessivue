# SessiVue | Safe upgrade of the 1.0.0 review candidate

**Plugin:** SessiVue. **Slug:** `sessivue` (assigned). **Version:** 1.0.0. **Repository:** `aminostudio/sessivue`.

## WordPress.org review

The existing application was submitted November 16, 2026. WordPress.org reviewers requested additional corrections on November 20, 26 and 30. The `sessivue` slug is assigned, but the plugin has **not yet been approved**. Upload revised ZIPs only to this existing submission and respond in the current reviewer email thread.

## Manual LAB upgrade

1. Back up WordPress database and files. Record SessiVue settings, including the optional admin-activity opt-in.
2. Deactivate any older **pre-release** edition before installing the current `sessivue/` plugin. Do not run two copies at once.
3. Upload the reviewed ZIP containing `sessivue/sessivue.php`, then activate SessiVue.
4. Current SessiVue options (`sessivue_settings`) remain intact. Activation does **not** import unrelated historical options or override existing SessiVue preferences.
5. Reload open `wp-admin` pages to replace cached JS/CSS, then test the widget, search and filters, 30/60/120/180-second refresh, roles, and privacy opt-in/off.
6. On Multisite, verify only **network super administrators** see the widget and can refresh shared WordPress sessions. Site administrators and editors must not see network-wide login times, devices or IPs.
7. Native authentication sessions are never destroyed by SessiVue. To roll back, restore the backed-up plugin and settings after deactivation.

## Data ownership and confidentiality

- Site preferences: `sessivue_settings`.
- Per-site activity usermeta: `_sessivue_presence_site_<blog_id>`; retention via `sessivue_daily_cleanup`.
- Old unscoped `_sessivue_presence` is unattributable to a site, so the first upgraded request removes it once network-wide without importing it into the new site-specific metadata. Failed removal is retried.
- Read-only session widget on Multisite is network-super-administrator only; dashboard and AJAX obey identical permissions.
- Runtime identifiers: `SessiVue_Plugin`, `sessivueConfig`, `sessivue_ping`, `sessivue_refresh`, and `class-sessivue.php`.
- No visitor tracking and no external telemetry; admin activity signals are disabled by default.

## Release requirements

PHP 8.0+, WordPress 6.4+, complete GitHub Actions checks including two-blog Multisite, WordPress Plugin Check with zero errors, verified `sessivue-1.0.0.zip` (one `sessivue/` root, no translation catalogs or dev files), manual review and approval workflow. GitHub green does not imply WordPress.org approval.

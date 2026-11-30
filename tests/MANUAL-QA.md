# SessiVue 1.0.0 · Manual WordPress and privacy QA

Automated tests are necessary but do not replace a human review on a backed-up LAB. Never use production accounts for destructive tests.

## Single-site WordPress LAB

1. Verify the plugin folder and entrypoint are `sessivue/sessivue.php`, and the PHP class is `SessiVue_Plugin`.
2. Install the corrected SessiVue ZIP after database backup. Verify settings under `sessivue_settings` persist.
3. With monitoring disabled, native WordPress login sessions should appear as **Session open**, not Active.
4. Explicitly enable admin activity signals, interact in two different authenticated browser sessions, and verify **Active** status, idle threshold and refresh.
5. Check admin/editor permission boundaries, AJAX nonce enforcement, IP redaction, search, sort, reset and compact view.
6. Disable monitoring and ensure site-specific observations are removed without terminating native WordPress sessions.
7. Clear caches and reload old `wp-admin` tabs after replacing the ZIP, since JS and DOM identifiers changed.

## Real WordPress Multisite privacy test

1. Create two blogs with a shared WordPress account. Verify each blog uses separate SessiVue observation metadata.
2. A **local administrator** on a subsite must not see the session widget and must receive HTTP 403 for `sessivue_refresh`, even with a valid nonce.
3. An authorized local editor must likewise have no access to network-wide session details.
4. A **network super administrator** can view the widget and refresh the shared sessions.
5. Check login times, browser/device information and IPs are never leaked to local viewers. Confirm native WordPress session tokens are never changed by the plugin.
6. Verify opt-out, cleanup and personal-data exporter/eraser affect only the current blog's observations.
7. Verify an unattributable pre-upgrade observation is discarded once instead of being attributed to a blog.

## Languages and accessibility

- English is the original source. French and Spanish are delivered through the normal WordPress.org translation-pack mechanism once approved, not bundled in the distribution ZIP.
- Test keyboard focus during refresh, ARIA feedback, browser tab visibility, forced-colors, 200% text zoom, 320/375/450-pixel layouts and screen-reader announcements.

## Release gates

- PHP 8.0/8.2/8.4, WordPress 6.4 and current WordPress, real two-blog Multisite, browser/AJAX/a11y, official Plugin Check.
- ZIP contains only `sessivue/` runtime files; no tests, translation catalogs or old class filenames.
- Reviewer-facing ZIP is uploaded only to the existing WordPress.org SessiVue application after maintainer review.

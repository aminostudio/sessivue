# SessiVue 1.0.0 | WordPress.org release gates

**Status (2026-11-30):** Candidate under WordPress.org review. The assigned slug is `sessivue`. This is **not an approval**.

## Review chronology

- 2026-11-16: submitted initial 1.0.0 ZIP under a pre-release product identity.
- 2026-11-20: reviewer requested naming, public wording, translation and other initial corrections.
- 2026-11-25: first corrected SessiVue package submitted and reviewer slug confirmed as `sessivue`.
- 2026-11-26: reviewer reported a Multisite issue with plugin-only activity metadata; corrected in merged PR #41, with real two-blog testing.
- 2026-11-30: reviewer reported remaining Multisite exposure of native WordPress session details to local administrators. **PR #42**, drafted from `main`, restricts session widget and AJAX refresh to network super administrators and completes the SessiVue runtime naming cleanup. Await full CI.

## Engineering checks

- [x] Renamed active class, runtime file, JS, AJAX actions, selectors and CSS to SessiVue; all publicly shipped runtime names align.
- [x] Restricted network-shared session details to network super administrators on Multisite.
- [x] Preserved site-specific plugin activity records and native WordPress session ownership.
- [x] SessiVue activation preserves only its own existing settings, without importing unrelated pre-release options.
- [ ] All supported PHP smoke suites, WordPress minimum, modern WP browser + AJAX + accessibility, real Multisite test and official Plugin Check green on the **final commit**.
- [ ] Private ZIP `sessivue-1.0.0.zip` built and verified against final source (single `sessivue/` root, no PO/MO/POT or development files).
- [ ] Maintainer reviews the new ZIP before uploading it to the **existing** WordPress.org application.
- [ ] Reply in the same reviewer email thread confirming mitigation of the network session-data exposure.

## Safety

Do not deploy to production, upload to WordPress.org, or claim approval based on CI alone. Preserve existing settings and avoid altering WordPress native authentication tokens. Historical development evidence remains in Git history even when obsolete working-tree documents are retired.

See [upgrade notes](SESSIVUE-MIGRATION.md).

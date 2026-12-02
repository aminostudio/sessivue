# SessiVue 1.0.1 | first WordPress.org update gate

**Status:** prepared in a dedicated release-candidate branch. Not published to WordPress.org. The currently distributed stable version remains 1.0.0 until a tagged SVN release is confirmed.

## Scope

- Patch-version increment in `sessivue.php` (`Version` header and `SESSIVUE_VERSION`).
- `readme.txt` `Stable tag` and 1.0.1 changelog synchronized.
- Public GitHub README and WordPress.org translation-pack wording updated.
- **No PHP behavioral, permission, session-data, settings or JavaScript/CSS changes.**
- Approved language packs are shipped separately by WordPress.org. The distribution ZIP intentionally omits PO/POT/MO files.

## Pre-publication checklist

- [ ] Review the candidate diff and confirm only maintenance metadata/docs changed.
- [ ] GitHub `SessiVue checks` CI green: supported PHP, real WordPress, browser/a11y, Multisite, plugin check, release ZIP preflight.
- [ ] Verify 1.0.1 package's root directory is `sessivue/` and ZIP contains `sessivue.php`, `uninstall.php`, `readme.txt`, `LICENSE`, `includes/`, `assets/`, and no languages/tests/scripts/CI files.
- [ ] On #LAB, update 1.0.0 to an installable 1.0.1 candidate **without uninstalling**; confirm settings, visibility constraints, native sessions, active/idle display, opt-in and AJAX refresh still behave as documented. Verify admin and multisite permissions where relevant.
- [ ] Merge the candidate into `main`; confirm final main CI.
- [ ] Publish a GitHub **stable release** with a numeric tag exactly `1.0.1` (without a `v` prefix); release event runs the already merged SVN deploy workflow using GitHub repository secrets `SVN_USERNAME` and `SVN_PASSWORD`.
- [ ] Inspect the deploy log for a successful SVN commit; check `trunk` and `tags/1.0.1`, then confirm WordPress.org lists 1.0.1 and offers the standard update.
- [ ] Roll out / observe on one controlled installation before accepting the update across the other WordPress sites.

## Release caution

- The GitHub Actions workflow deploys on a **published non-prerelease GitHub Release**, not a merge.
- An SVN commit can trigger review or confirmation mechanisms in WordPress.org before users see the release.
- Do not retry by moving an existing tag or overwrite the 1.0.0 tag.
- The 10up action supports `dry-run`, but dry-run **does not authenticate an SVN commit**; credentials are only fully proven by a successful real publication.
- Never paste SVN secrets into issues, PRs or workflow logs.

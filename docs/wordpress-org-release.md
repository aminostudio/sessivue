# SessiVue: GitHub → WordPress.org

This repository is the development source. WordPress.org distributes stable plugin releases from its **Subversion (SVN)** repository, not directly from GitHub.

## One-time setup (performed by the WordPress.org account owner)

1. Verify that the WordPress.org account is a committer for the existing plugin slug `sessivue` and that the SVN repository exists: https://plugins.svn.wordpress.org/sessivue/
2. Generate an **SVN-specific password** in the WordPress.org account settings. Do not use a WordPress-site Application Password or a GitHub access token.
3. In https://github.com/aminostudio/sessivue/settings/secrets/actions, add the following **repository secrets**:
   - `SVN_USERNAME`: the WordPress.org account username that can commit to `sessivue`.
   - `SVN_PASSWORD`: the WordPress.org SVN-specific password.
   Never commit the credentials to Git or paste them in a chat.
4. Merge the reviewed release workflow into `main`. Do **not** retag or republish `1.0.0`.

## Releasing 1.0.1 and later

1. Merge release changes into `main`; confirm that the normal `SessiVue checks` workflow is green. Complete LAB smoke tests and privacy review first.
2. Update the version header and `SESSIVUE_VERSION` in `sessivue.php`, the `Stable tag` and changelog in `readme.txt`, and any related documentation. All must match the intended numeric tag (e.g. `1.0.1`).
3. From GitHub, create and **publish** a release with a tag exactly matching the version, without a `v` prefix. Do not mark the release as a prerelease.
4. GitHub Actions `Publish SessiVue to WordPress.org` validates the tag, performs the release preflight, builds a strict allowlisted distribution (PHP, assets, includes, readmes, license), and deploys to SVN `trunk` and `tags/<version>` through 10up's WordPress plugin deploy action.
5. Check the Actions logs for success, then verify the WordPress.org stable version and the SVN tag before offering the update to production sites. WordPress.org may delay distribution while it runs release/security processing.

## Important boundaries

- **No automatic production deploy from pushes or pull requests.** Only publishing a non-prerelease GitHub Release can deploy.
- The release ZIP **does not contain** `.po`, `.pot`, or `.mo` catalogs. WordPress.org distributes accepted translation language packs separately.
- The repository's runtime `assets/` directory is part of the plugin distribution. WordPress.org listing banners/icons use SVN's separate top-level `assets/`; do not confuse the two.
- The workflow's `BUILD_DIR` copies only the reviewed distribution allowlist; development tests, docs, scripts, CI files and translation sources are excluded.
- Reinstalling the plugin is **not** necessary for a normal WordPress.org version update. A full uninstall runs `uninstall.php` and removes SessiVue settings and activity metadata. WordPress authentication sessions remain untouched.
- The SVN password is an external account secret: until it is configured, the bridge is *prepared*, not authenticated or deployable.

# Changelog

All notable changes to this project are documented in this file. The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/), and this project follows [Semantic Versioning](https://semver.org/).

## Unreleased

### Fixed

- The Status tab showed "WP_POST_REVISIONS: -1." when `wp-config.php` sets the constant to -1. It now says revisions are unlimited, which is what WordPress does with a negative value.

## [1.0.1] - 2026-12-21

### Fixed

- Settings screen accessibility: each checkbox is now in a fieldset whose screen-reader legend names the setting (it was announced only as "Enabled"), and every control is linked to its description with `aria-describedby`.
- "Disable oEmbed discovery" (on by default) no longer blocks `wp-embed.js`. WordPress shows an embedded post from another WordPress site as a hidden frame that this script reveals, so such embeds were reduced to a plain link. WordPress only loads the script on pages that need it, so other pages do not get heavier.
- "Remove ?ver= from asset URLs" now covers script modules too (WordPress 6.5 and later), such as the Interactivity API files. Their URLs kept the version. `wpct_query_string_exclude` accepts module ids as well.

## [1.0.0] - 2026-12-16

### Added

- Disable emojis on the front end, in embeds and in the dashboard, including the TinyMCE plugin and feed/email conversion.
- Remove oEmbed discovery links and keep `wp-embed.js` off the front end.
- Remove the shortlink tag and header, REST API discovery tag and header, X-Pingback header, RSD link and (optionally) feed links.
- Optional: remove jQuery Migrate on the front end.
- Dequeue dashicons for visitors who are not logged in.
- Opt-in: skip block library CSS on single posts and pages without blocks (classic themes only, skipped when block widgets are active).
- Opt-in: remove `?ver=` from front-end asset URLs, with a cache-busting warning.
- Heartbeat control: disable on the front end, editor only or everywhere, plus a custom interval. Dependent scripts are dequeued with it.
- Limit post revisions through `wp_revisions_to_keep`.
- Disable self-pingbacks, aware of subdirectory installs.
- Settings → Cleanup Toolkit screen with Settings and Status tabs.
- Filters: `wpct_settings`, `wpct_skip_block_css`, `wpct_block_css_handles`, `wpct_query_string_exclude`, `wpct_heartbeat_editor_pages`.
- Uninstall cleanup for single sites and multisite.
- PHPUnit tests for the settings sanitizer, query string stripper, self-pingback filter, heartbeat and revisions rules and uninstall.

[1.0.1]: https://github.com/asimcreative/wp-cleanup-toolkit/releases/tag/v1.0.1
[1.0.0]: https://github.com/asimcreative/wp-cleanup-toolkit/releases/tag/v1.0.0

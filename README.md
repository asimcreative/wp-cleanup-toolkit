# WP Cleanup Toolkit: remove WordPress bloat like emojis, oEmbed, jQuery Migrate and Heartbeat

WP Cleanup Toolkit is a free, open-source WordPress plugin for site owners that switches off the output and background work a site does not need: emoji scripts, oEmbed discovery, jQuery Migrate, dashicons for visitors, head links, chatty Heartbeat requests, unlimited revisions and self-pingbacks. It is built by [Muhammad Asim Saleem](https://www.asimsaleem.dev).

Every cleanup is a toggle, and a status screen shows what is active.

**Install:** download the [latest release](https://github.com/asimcreative/wp-cleanup-toolkit/releases/latest) zip and upload it under **Plugins → Add New → Upload Plugin**, or `git clone https://github.com/asimcreative/wp-cleanup-toolkit.git` into `wp-content/plugins`.

[![CI](https://github.com/asimcreative/wp-cleanup-toolkit/actions/workflows/ci.yml/badge.svg)](https://github.com/asimcreative/wp-cleanup-toolkit/actions/workflows/ci.yml) [![License: GPL v2 or later](https://img.shields.io/badge/license-GPL--2.0--or--later-blue.svg)](LICENSE) [![PHP 7.4+](https://img.shields.io/badge/PHP-7.4%2B-777bb4.svg)](https://www.php.net/) [![WordPress 6.4+](https://img.shields.io/badge/WordPress-6.4%2B-21759b.svg)](https://wordpress.org/)

![Settings, WP Cleanup Toolkit: head and header cleanups (emojis, oEmbed discovery, shortlink, REST API link, X-Pingback, RSD) each with an explanation](docs/screenshot-settings.png)

Most performance checklists for WordPress start with the same dozen `functions.php` snippets. They get copied between sites, half of them target hooks that changed years ago, and nobody remembers which ones are active. This plugin keeps those snippets in one place, uses the hooks current WordPress actually fires, and leaves anything that can change how a page looks switched off until you opt in.

## Features

| Cleanup | Default | What it does |
| --- | --- | --- |
| Disable emojis | On | Removes the emoji detection script and inline styles on the front end, in embeds and in the dashboard, the `wpemoji` TinyMCE plugin and the emoji conversion in feeds and emails. Emojis still render with the visitor's system font. |
| Disable oEmbed discovery | On | Removes the oEmbed discovery `<link>` tags. Embeds in your own posts keep working, including posts from other WordPress sites: `wp-embed.js` still loads on the pages that embed one, and only there. |
| Remove shortlink | On | Removes `<link rel="shortlink">` and the `Link: <...?p=123>; rel=shortlink` header. |
| Remove REST API link | On | Removes the `api.w.org` discovery tag and `Link` header. The REST API itself stays on. |
| Remove X-Pingback header | On | Unsets `X-Pingback` via the `wp_headers` filter. |
| Remove RSD link | On | Removes the Really Simple Discovery link used by old blogging clients. |
| Remove RSS feed links | Off | Removes the feed `<link rel="alternate">` tags. Feeds still exist at `/feed/`. |
| Remove jQuery Migrate | Off | Drops `jquery-migrate` from the `jquery` alias on the front end. The handle stays registered, so code that depends on it explicitly still gets it. |
| Dashicons for logged-in users only | On | Dequeues `dashicons.css` for visitors when the admin bar is not showing. Styles that depend on dashicons still pull it in. |
| Skip block CSS on pages without blocks | Off (opt-in) | Classic themes only. On single posts and pages whose content has no blocks, and only when no block widget is active, dequeues `wp-block-library`, `wp-block-library-theme` and `classic-theme-styles`. |
| Remove `?ver=` from asset URLs | Off (opt-in) | Strips the `ver` argument from front-end script, style and script module URLs. Shown with a warning: it breaks cache busting after updates. |
| Heartbeat location | WordPress default | Disable on the front end, run only on the post editor, or disable everywhere. Queued scripts that depend on Heartbeat are dequeued with it, so nothing is left with a missing dependency. |
| Heartbeat interval | WordPress default | 30, 45, 60, 90 or 120 seconds via `heartbeat_settings`. |
| Post revisions to keep | WordPress default | Any number from 0 to 100 via `wp_revisions_to_keep`. Post types without revision support are left alone. |
| Disable self-pingbacks | On | Removes links to your own site from the `pre_ping` list. Subdirectory installs only drop links inside the site path. |

The **Status** tab lists every cleanup as Active, Check or Inactive and explains site-specific caveats, for example block CSS enabled on a block theme (where nothing is removed), an active block widget, or the `WP_POST_REVISIONS` value from `wp-config.php`.

## Screenshots

![WP Cleanup Toolkit Status tab listing each cleanup as Active or Inactive with details, "8 of 14 cleanups are active"](docs/screenshot-status.png)

Screenshots are from a local test store (WordPress 7.2, WooCommerce 11.3) with sample products and a test order.

## Requirements

- WordPress 6.4 or later
- PHP 7.4 or later (8.x supported)
- No other dependencies. Works on single sites and multisite (settings are per site).

## Installation

1. Download the latest release zip from the [GitHub repository](https://github.com/asimcreative/wp-cleanup-toolkit), or clone it into `wp-content/plugins/wp-cleanup-toolkit`.
2. Upload it via **Plugins → Add New → Upload Plugin** and activate **WP Cleanup Toolkit**.
3. Open **Settings → Cleanup Toolkit**. Safe defaults apply right away; review the opt-in options and the **Status** tab.

```bash
cd wp-content/plugins
git clone https://github.com/asimcreative/wp-cleanup-toolkit.git
```

## Settings reference

Everything is stored in one option, `wpct_settings`, and edited under **Settings → Cleanup Toolkit** (requires `manage_options`).

| Setting | Key | Type | Default |
| --- | --- | --- | --- |
| Disable emojis | `disable_emojis` | bool | `true` |
| Disable oEmbed discovery | `disable_oembed` | bool | `true` |
| Remove shortlink | `remove_shortlink` | bool | `true` |
| Remove REST API link | `remove_rest_link` | bool | `true` |
| Remove X-Pingback header | `remove_pingback_header` | bool | `true` |
| Remove RSD link | `remove_rsd_link` | bool | `true` |
| Remove RSS feed links | `remove_feed_links` | bool | `false` |
| Remove jQuery Migrate | `disable_jquery_migrate` | bool | `false` |
| Dashicons for logged-in users only | `dashicons_logged_out` | bool | `true` |
| Skip block CSS on pages without blocks | `block_css_without_block` | bool | `false` |
| Disable self-pingbacks | `disable_self_pingbacks` | bool | `true` |
| Remove `?ver=` from asset URLs | `remove_query_strings` | bool | `false` |
| Heartbeat location | `heartbeat_location` | `default`, `admin_only`, `editor_only`, `disable` | `default` |
| Heartbeat interval (seconds) | `heartbeat_interval` | `0`, `30`, `45`, `60`, `90`, `120` | `0` (WordPress default) |
| Post revisions to keep | `revisions_limit` | `-1` (WordPress default) or `0`–`100` | `-1` |

## Hooks

| Filter | Arguments | Use it to |
| --- | --- | --- |
| `wpct_settings` | `array $settings` | Force settings from code (e.g. an mu-plugin). The result is sanitized again. |
| `wpct_skip_block_css` | `bool $skip` | Keep block CSS on a page where a shortcode or builder renders blocks the plugin cannot see. |
| `wpct_block_css_handles` | `string[] $handles` | Change which style handles are dequeued on pages without blocks. |
| `wpct_query_string_exclude` | `string[] $handles` | Keep `?ver=` on specific script or style handles, or script module ids such as `@wordpress/interactivity`. |
| `wpct_heartbeat_editor_pages` | `string[] $pages` | Add admin files (default `post.php`, `post-new.php`) where "editor only" keeps Heartbeat running. |

```php
// Keep block styles on the contact page, which uses a form block via shortcode.
add_filter( 'wpct_skip_block_css', function ( $skip ) {
	return is_page( 'contact' ) ? false : $skip;
} );

// Always cap revisions at 5, whatever the settings screen says.
add_filter( 'wpct_settings', function ( $settings ) {
	$settings['revisions_limit'] = 5;
	return $settings;
} );
```

## FAQ

### Is WP Cleanup Toolkit free, and does it collect data?

It is free and open source under GPL-2.0-or-later. It makes no external requests and has no tracking or telemetry.

### Will disabling emojis remove emojis from my posts?

No. Modern browsers and operating systems render emojis natively. The plugin only removes the script that swaps them for images on very old browsers.

### Does "Remove REST API link" disable the REST API?

No. The block editor, WooCommerce and other plugins keep using `/wp-json/`. Only the discovery tag and header go.

### Why does a page look broken after I enabled "Skip block CSS"?

Something on that page renders blocks outside the post content (a shortcode, page builder or template). Either turn the option off or return `false` from `wpct_skip_block_css` for that page. On block themes the option does nothing by design.

### Should I remove query strings?

Usually not. The `?ver=` value is how browsers know to fetch a fresh file after an update. The option exists for the rare proxy or audit tool that needs it, and it is off by default.

### What happens to existing revisions when I set a limit?

They stay until a post is updated. WordPress then trims that post's revisions to the limit. Setting the limit to 0 stops new revisions but does not delete old ones.

### Why does the block editor still send Heartbeat requests every few seconds?

The block editor sets its own short interval to keep post locks fresh. "Editor only" keeps it there on purpose; "Disable everywhere" turns it off, along with post locking.

## Development

```bash
composer install
composer test    # PHPUnit unit tests for the settings sanitizer and pure rule classes
composer phpcs   # WordPress coding standards
```

The rule classes (`Settings`, `QueryString`, `Pingbacks`, `Heartbeat`, `Revisions`) do not call WordPress functions, so they are tested with plain PHPUnit. The hook wiring lives in `Head`, `Assets` and `Behaviour`.

## Changelog

See [CHANGELOG.md](CHANGELOG.md).

## License

GPL-2.0-or-later. See [LICENSE](LICENSE).

---

Developed by [Asim Saleem](https://www.asimsaleem.dev).

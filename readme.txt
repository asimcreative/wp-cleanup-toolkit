=== WP Cleanup Toolkit ===
Contributors: asimcreative
Tags: performance, cleanup, emoji, heartbeat, revisions
Requires at least: 6.4
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.0.1
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Toggleable performance and bloat cleanups: emojis, oEmbed, jQuery Migrate, dashicons, head links, Heartbeat, revisions and self-pingbacks.

== Description ==

WP Cleanup Toolkit replaces the usual pile of performance snippets in functions.php with one settings screen. Each cleanup is independent, safe ones are on by default, and anything that can change how a page renders is off until you opt in.

= Cleanups =

* **Disable emojis** (on): removes the emoji detection script and styles on the front end, in embeds and in the dashboard.
* **Disable oEmbed discovery** (on): removes discovery links. Embeds in your content keep working; wp-embed.js loads only on pages that embed a post from another WordPress site.
* **Remove shortlink** (on), **REST API link** (on), **X-Pingback header** (on), **RSD link** (on).
* **Remove RSS feed links** (off): feeds still work at /feed/.
* **Remove jQuery Migrate** (off): front end only.
* **Dashicons for logged-in users only** (on).
* **Skip block CSS on pages without blocks** (opt-in): classic themes only, single posts and pages without blocks.
* **Remove ?ver= from asset URLs** (opt-in, with a warning about cache busting).
* **Heartbeat control**: disable on the front end, editor only, or everywhere; custom interval from 30 to 120 seconds.
* **Post revisions to keep**: 0 to 100, or the WordPress default.
* **Disable self-pingbacks** (on).

= Status screen =

Settings > Cleanup Toolkit > Status lists every cleanup as Active, Check or Inactive and explains caveats specific to your site, such as a block theme or the WP_POST_REVISIONS value in wp-config.php.

= For developers =

Filters: `wpct_settings`, `wpct_skip_block_css`, `wpct_block_css_handles`, `wpct_query_string_exclude`, `wpct_heartbeat_editor_pages`. See the README on GitHub for examples.

= Privacy =

No external requests, no tracking, no telemetry.

== Installation ==

1. Upload the `wp-cleanup-toolkit` folder to `/wp-content/plugins/`, or install the zip via Plugins > Add New > Upload Plugin.
2. Activate the plugin.
3. Go to Settings > Cleanup Toolkit, review the options and the Status tab.

== Frequently Asked Questions ==

= Is WP Cleanup Toolkit free, and does it collect data? =

It is free and open source under GPL-2.0-or-later. It makes no external requests and has no tracking or telemetry.

= Will disabling emojis remove emojis from my posts? =

No. Modern browsers and operating systems render emojis natively. The plugin only removes the script that swaps them for images on very old browsers.

= Does "Remove REST API link" disable the REST API? =

No. The block editor, WooCommerce and other plugins keep using /wp-json/. Only the discovery tag and header go.

= Why does a page look broken after I enabled "Skip block CSS"? =

Something on that page renders blocks outside the post content (a shortcode, page builder or template). Either turn the option off or return false from wpct_skip_block_css for that page. On block themes the option does nothing by design.

= Should I remove query strings? =

Usually not. The ?ver= value is how browsers know to fetch a fresh file after an update. The option exists for the rare proxy or audit tool that needs it, and it is off by default.

= What happens to existing revisions when I set a limit? =

They stay until a post is updated. WordPress then trims that post's revisions to the limit. Setting the limit to 0 stops new revisions but does not delete old ones.

= Why does the block editor still send Heartbeat requests every few seconds? =

The block editor sets its own short interval to keep post locks fresh. "Editor only" keeps it there on purpose; "Disable everywhere" turns it off, along with post locking.

== Changelog ==

= 1.0.1 =
* Fixed: posts embedded from other WordPress sites show up again when "Disable oEmbed discovery" is on.
* Fixed: "Remove ?ver= from asset URLs" also covers script modules (WordPress 6.5 and later).
* Fixed: settings checkboxes have an accessible name and are linked to their descriptions.

= 1.0.0 =
* Initial release.

== Upgrade Notice ==

= 1.0.1 =
Embedded posts from other WordPress sites show up again with the default settings.

= 1.0.0 =
Initial release.

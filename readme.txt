=== WP Cleanup Toolkit ===
Contributors: asimcreative
Tags: performance, cleanup, emoji, heartbeat, revisions
Requires at least: 6.4
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Toggleable performance and bloat cleanups: emojis, oEmbed, jQuery Migrate, dashicons, head links, Heartbeat, revisions and self-pingbacks.

== Description ==

WP Cleanup Toolkit replaces the usual pile of performance snippets in functions.php with one settings screen. Each cleanup is independent, safe ones are on by default, and anything that can change how a page renders is off until you opt in.

= Cleanups =

* **Disable emojis** (on): removes the emoji detection script and styles on the front end, in embeds and in the dashboard.
* **Disable oEmbed discovery** (on): removes discovery links and wp-embed.js. Embeds in your content keep working.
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

= Will disabling emojis remove emojis from my posts? =

No. Browsers render emojis natively. Only the fallback script for very old browsers is removed.

= Does removing the REST API link disable the REST API? =

No. Only the discovery tag and header are removed.

= A page looks broken after enabling "Skip block CSS". =

Something on that page renders blocks outside the post content. Turn the option off, or return false from the `wpct_skip_block_css` filter for that page.

= Should I remove query strings? =

Usually not. The version string makes browsers download fresh files after updates. The option is off by default.

= What happens to existing revisions when I set a limit? =

They are trimmed to the limit the next time each post is updated. A limit of 0 stops new revisions but keeps existing ones.

== Changelog ==

= 1.0.0 =
* Initial release.

== Upgrade Notice ==

= 1.0.0 =
Initial release.

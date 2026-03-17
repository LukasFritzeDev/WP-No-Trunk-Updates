=== No Trunk Updates ===
Contributors: lukasfritzedev
Tags: updates, plugins, development, local
Requires at least: 6.0
Tested up to: 7.0
Requires PHP: 7.4
Stable tag: trunk
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Disables update offers for plugins that use version "trunk", intended for local WordPress installations and other development workflows.

== Description ==

No Trunk Updates prevents accidental plugin upgrades during development.

When active, it checks installed plugins and removes update metadata for any plugin whose current version is `trunk` (case-insensitive). This keeps those plugins out of the normal WordPress plugin update flow while still allowing update checks for all other plugins. This way, those plugins cannot be accidentally updated in the admin dashboard or through WP-CLI.

== Installation ==

= Install from the WordPress plugin repository =

1. In WordPress admin, go to Plugins > Add Plugin.
2. Search for "No Trunk Updates".
3. Click "Install Now", then activate the plugin.

= Use WP-CLI =

1. Run
   ```
   wp plugin install --activate no-trunk-updates
   ```

= Install from ZIP =

1. Download the plugin file.
2. In WordPress admin, go to Plugins > Add Plugin > Upload Plugin.
3. Choose the ZIP file, click "Install Now", then activate the plugin.

== Frequently Asked Questions ==

= Does this also work for WP-CLI? =

Yes, plugin updates are also prevented when running CLI commands like `wp plugin update --all`.

= Does this disable all plugin updates? =

No. It only suppresses updates for plugins with local version `trunk`.

= Is this meant for production sites? =

No. It is intended for local development environments.

= Does it change plugin versions? =

No. It only filters update transient data.

== Changelog ==

= 1.0.0 =
* Initial release.
* Suppresses update offers for plugins on version `trunk`.

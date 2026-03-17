<?php
/**
 * Plugin Name: No Trunk Updates
 * Plugin URI: https://github.com/LukasFritzeDev/WP-No-Trunk-Updates
 * Description: Disables WordPress update checks for plugins using the local development version "trunk".
 * Version: trunk
 * Author: Lukas Fritze
 * Author URI: https://lukasfritze.dev/
 * License: GPLv2 or later
 */

namespace LukasFritzeDev\NoTrunkUpdates;

if (! defined('ABSPATH')) {
	exit;
}

/**
 * Returns true when a plugin version is exactly "trunk" (case-insensitive).
 *
 * @param mixed $version Plugin version.
 */
function is_trunk_version($version) {
	return is_string($version) && strcasecmp(trim($version), 'trunk') === 0;
}

/**
 * Collects plugin file paths for plugins currently on the local "trunk" version.
 *
 * @return array<int, string>
 */
function get_trunk_plugins() {
	if (! function_exists('get_plugins')) {
		require_once ABSPATH . 'wp-admin/includes/plugin.php';
	}

	$plugins = get_plugins();
	$trunk_plugins = array();

	foreach ($plugins as $plugin_file => $plugin_data) {
		$version = isset($plugin_data['Version']) ? $plugin_data['Version'] : '';

		if (is_trunk_version($version)) {
			$trunk_plugins[] = $plugin_file;
		}
	}

	return $trunk_plugins;
}

/**
 * Removes update data for plugins on the local "trunk" version.
 *
 * @param mixed $transient Update transient payload.
 * @return mixed
 */
function filter_plugin_updates_transient($transient) {
	if (! is_object($transient)) {
		return $transient;
	}

	$trunk_plugins = get_trunk_plugins();

	if (empty($trunk_plugins)) {
		return $transient;
	}

	foreach ($trunk_plugins as $plugin_file) {
		if (isset($transient->response[$plugin_file])) {
			unset($transient->response[$plugin_file]);
		}

		if (isset($transient->no_update[$plugin_file])) {
			unset($transient->no_update[$plugin_file]);
		}
	}

	return $transient;
}

add_filter('pre_set_site_transient_update_plugins', __NAMESPACE__ . '\\filter_plugin_updates_transient', 9999);
add_filter('site_transient_update_plugins', __NAMESPACE__ . '\\filter_plugin_updates_transient', 9999);

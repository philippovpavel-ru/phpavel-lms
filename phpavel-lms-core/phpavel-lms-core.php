<?php

/**
 * Plugin Name: Base LMS Core
 * Description: Base Learning Management System Core
 *
 * Author URI:  https://philippovpavel.ru
 * Author:      Philippov Pavel
 *
 * Text Domain: phpavel-lms-core
 * Domain Path: /languages
 *
 * Requires at least: 7.0
 * Requires PHP: 8.0
 *
 * License:     GPL2
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 *
 * Network:     true
 *
 *
 * Version:     1.0.0
 */

defined( 'ABSPATH' ) || exit;

define( 'PHPAVEL_LMS_CORE_PATH', plugin_dir_path( __FILE__ ) );
define( 'PHPAVEL_LMS_CORE_URL', plugin_dir_url( __FILE__ ) );
define( 'PHPAVEL_LMS_CORE_VERSION', get_plugin_data( __FILE__ )['Version'] );

require_once PHPAVEL_LMS_CORE_PATH . 'includes/class-plugin.php';

PHPavel_LMS_Core_Plugin::instance();
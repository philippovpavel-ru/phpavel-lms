<?php

/**
 * Plugin Name: Base LMS Blocks
 * Description: Base Learning Management System Blocks for Gutenberg
 *
 * Author URI:  https://philippovpavel.ru
 * Author:      Philippov Pavel
 *
 * Text Domain: phpavel-lms-blocks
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
 * Requires Plugins: phpavel-lms-core
 *
 * Version:     1.0.0
 * 
 * @package CreateBlock
 */

defined( 'ABSPATH' ) || exit;

define( 'PHPAVEL_LMS_BLOCKS_PATH', plugin_dir_path( __FILE__ ) );
define( 'PHPAVEL_LMS_BLOCKS_URL', plugin_dir_url( __FILE__ ) );
define( 'PHPAVEL_LMS_BLOCKS_VERSION', get_plugin_data( __FILE__ )['Version'] );

class PHPavel_LMS_Blocks {
	public static function init() {
		add_action( 'init', [ self::class, 'register_blocks' ] );
	}

	public static function register_blocks() {
		wp_register_block_types_from_metadata_collection(
			PHPAVEL_LMS_BLOCKS_PATH . '/build',
			PHPAVEL_LMS_BLOCKS_PATH . '/build/blocks-manifest.php'
		);
	}
}

PHPavel_LMS_Blocks::init();
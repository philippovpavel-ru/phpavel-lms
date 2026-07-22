<?php

defined( 'ABSPATH' ) || exit;

class PHPavel_LMS_Admin_Assets {

	private const SCRIPT_HANDLE = 'phpavel-lms-core-editor';

	private const EDITOR_POST_TYPES = [ 'course', 'section', 'lesson' ];

	public static function init(): void {
		add_action( 'enqueue_block_editor_assets', [ self::class, 'enqueue_editor_assets' ] );
	}

	public static function enqueue_editor_assets(): void {
		$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;

		if ( ! $screen || ! in_array( $screen->post_type, self::EDITOR_POST_TYPES, true ) ) {
			return;
		}

		$asset_file = PHPAVEL_LMS_CORE_PATH . 'build/index.asset.php';

		if ( ! file_exists( $asset_file ) ) {
			return;
		}

		$asset = include $asset_file;

		wp_enqueue_script(
			self::SCRIPT_HANDLE,
			PHPAVEL_LMS_CORE_URL . 'build/index.js',
			$asset['dependencies'],
			$asset['version'],
			true
		);
	}
}

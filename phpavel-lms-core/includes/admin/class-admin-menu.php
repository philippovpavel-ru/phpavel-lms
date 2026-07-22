<?php

defined( 'ABSPATH' ) || exit;

class PHPavel_LMS_Admin_Menu {

	public static function register(): void {
		add_action( 'admin_menu', [ self::class, 'add_menu' ] );
	}

	public static function add_menu(): void {
		add_menu_page(
			__( 'LMS', 'phpavel-lms-core' ),
			__( 'LMS', 'phpavel-lms-core' ),
			'edit_posts',
			PHPavel_LMS_Core_Plugin::menu_slug(),
			[ self::class, 'render_dashboard' ],
			'dashicons-welcome-learn-more',
			25
		);

		remove_submenu_page(
			PHPavel_LMS_Core_Plugin::menu_slug(),
			PHPavel_LMS_Core_Plugin::menu_slug()
		);
	}

	public static function render_dashboard(): void {
		echo '<div class="wrap"><h1>' . esc_html__( 'LMS', 'phpavel-lms-core' ) . '</h1>';
		echo '<p>' . esc_html__( 'Управление курсами, разделами и уроками.', 'phpavel-lms-core' ) . '</p></div>';
	}
}

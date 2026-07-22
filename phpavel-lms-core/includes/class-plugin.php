<?php

defined( 'ABSPATH' ) || exit;

class PHPavel_LMS_Core_Plugin {

	private static ?self $instance = null;

	public static function instance(): self {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}

		return self::$instance;
	}

	private function __construct() {
		$this->includes();
		$this->init_hooks();
	}

	private function includes(): void {
		require_once PHPAVEL_LMS_CORE_PATH . 'includes/cpt/class-course.php';
		require_once PHPAVEL_LMS_CORE_PATH . 'includes/cpt/class-section.php';
		require_once PHPAVEL_LMS_CORE_PATH . 'includes/cpt/class-lesson.php';
		require_once PHPAVEL_LMS_CORE_PATH . 'includes/taxonomy/class-course-taxonomies.php';
		require_once PHPAVEL_LMS_CORE_PATH . 'includes/meta/class-course-meta.php';
		require_once PHPAVEL_LMS_CORE_PATH . 'includes/meta/class-section-meta.php';
		require_once PHPAVEL_LMS_CORE_PATH . 'includes/meta/class-lesson-meta.php';
		require_once PHPAVEL_LMS_CORE_PATH . 'includes/admin/class-admin-menu.php';
		require_once PHPAVEL_LMS_CORE_PATH . 'includes/admin/class-admin-assets.php';
	}

	private function init_hooks(): void {
		add_action( 'init', [ $this, 'register' ], 0 );
		add_action( 'init', [ PHPavel_LMS_Admin_Assets::class, 'init' ] );
	}

	public function register(): void {
		PHPavel_LMS_Admin_Menu::register();
		PHPavel_LMS_Course_CPT::register();
		PHPavel_LMS_Section_CPT::register();
		PHPavel_LMS_Lesson_CPT::register();
		PHPavel_LMS_Course_Taxonomies::register();
		PHPavel_LMS_Course_Meta::register();
		PHPavel_LMS_Section_Meta::register();
		PHPavel_LMS_Lesson_Meta::register();
	}

	public static function menu_slug(): string {
		return 'phpavel-lms';
	}

	public static function meta_auth_callback( $allowed, string $meta_key, $post_id ): bool {
		return current_user_can( 'edit_post', (int) $post_id );
	}
}

<?php

defined( 'ABSPATH' ) || exit;

class PHPavel_LMS_Course_Taxonomies {

	public static function register(): void {
		register_taxonomy(
			'course_category',
			[ 'course' ],
			[
				'labels'            => [
					'name'              => __( 'Рубрики курсов', 'phpavel-lms-core' ),
					'singular_name'     => __( 'Рубрика курса', 'phpavel-lms-core' ),
					'search_items'      => __( 'Искать рубрики', 'phpavel-lms-core' ),
					'all_items'         => __( 'Все рубрики', 'phpavel-lms-core' ),
					'parent_item'       => __( 'Родительская рубрика', 'phpavel-lms-core' ),
					'parent_item_colon' => __( 'Родительская рубрика:', 'phpavel-lms-core' ),
					'edit_item'         => __( 'Редактировать рубрику', 'phpavel-lms-core' ),
					'update_item'       => __( 'Обновить рубрику', 'phpavel-lms-core' ),
					'add_new_item'      => __( 'Добавить рубрику', 'phpavel-lms-core' ),
					'new_item_name'     => __( 'Название рубрики', 'phpavel-lms-core' ),
					'menu_name'         => __( 'Рубрики курсов', 'phpavel-lms-core' ),
				],
				'hierarchical'      => true,
				'public'            => true,
				'show_ui'           => true,
				'show_admin_column' => true,
				'show_in_rest'      => true,
				'show_in_menu'      => PHPavel_LMS_Core_Plugin::menu_slug(),
				'rewrite'           => [ 'slug' => 'course-category' ],
			]
		);

		register_taxonomy(
			'course_tag',
			[ 'course' ],
			[
				'labels'            => [
					'name'                       => __( 'Метки курсов', 'phpavel-lms-core' ),
					'singular_name'              => __( 'Метка курса', 'phpavel-lms-core' ),
					'search_items'               => __( 'Искать метки', 'phpavel-lms-core' ),
					'all_items'                  => __( 'Все метки', 'phpavel-lms-core' ),
					'edit_item'                  => __( 'Редактировать метку', 'phpavel-lms-core' ),
					'update_item'                => __( 'Обновить метку', 'phpavel-lms-core' ),
					'add_new_item'               => __( 'Добавить метку', 'phpavel-lms-core' ),
					'new_item_name'              => __( 'Название метки', 'phpavel-lms-core' ),
					'menu_name'                  => __( 'Метки курсов', 'phpavel-lms-core' ),
					'popular_items'              => __( 'Популярные метки', 'phpavel-lms-core' ),
					'separate_items_with_commas' => __( 'Метки через запятую', 'phpavel-lms-core' ),
					'add_or_remove_items'        => __( 'Добавить или удалить метки', 'phpavel-lms-core' ),
					'choose_from_most_used'      => __( 'Выбрать из часто используемых', 'phpavel-lms-core' ),
				],
				'hierarchical'      => false,
				'public'            => true,
				'show_ui'           => true,
				'show_admin_column' => true,
				'show_in_rest'      => true,
				'show_in_menu'      => PHPavel_LMS_Core_Plugin::menu_slug(),
				'rewrite'           => [ 'slug' => 'course-tag' ],
			]
		);
	}
}

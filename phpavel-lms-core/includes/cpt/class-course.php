<?php

defined( 'ABSPATH' ) || exit;

class PHPavel_LMS_Course_CPT {

	public static function register(): void {
		register_post_type(
			'course',
			[
				'labels'              => [
					'name'               => __( 'Курсы', 'phpavel-lms-core' ),
					'singular_name'      => __( 'Курс', 'phpavel-lms-core' ),
					'add_new'            => __( 'Добавить курс', 'phpavel-lms-core' ),
					'add_new_item'       => __( 'Добавить новый курс', 'phpavel-lms-core' ),
					'edit_item'          => __( 'Редактировать курс', 'phpavel-lms-core' ),
					'new_item'           => __( 'Новый курс', 'phpavel-lms-core' ),
					'view_item'          => __( 'Просмотреть курс', 'phpavel-lms-core' ),
					'search_items'       => __( 'Искать курсы', 'phpavel-lms-core' ),
					'not_found'          => __( 'Курсы не найдены', 'phpavel-lms-core' ),
					'not_found_in_trash' => __( 'В корзине курсов не найдено', 'phpavel-lms-core' ),
					'menu_name'          => __( 'Курсы', 'phpavel-lms-core' ),
				],
				'public'              => true,
				'publicly_queryable'  => true,
				'show_ui'             => true,
				'show_in_menu'        => PHPavel_LMS_Core_Plugin::menu_slug(),
				'show_in_rest'        => true,
				'menu_position'       => 1,
				'has_archive'         => true,
				'rewrite'             => [ 'slug' => 'course' ],
				'supports'            => [ 'title', 'editor', 'author', 'thumbnail' ],
				'capability_type'     => 'post',
				'map_meta_cap'        => true,
			]
		);
	}
}

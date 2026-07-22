<?php

defined( 'ABSPATH' ) || exit;

class PHPavel_LMS_Lesson_CPT {

	public static function register(): void {
		register_post_type(
			'lesson',
			[
				'labels'              => [
					'name'               => __( 'Уроки', 'phpavel-lms-core' ),
					'singular_name'      => __( 'Урок', 'phpavel-lms-core' ),
					'add_new'            => __( 'Добавить урок', 'phpavel-lms-core' ),
					'add_new_item'       => __( 'Добавить новый урок', 'phpavel-lms-core' ),
					'edit_item'          => __( 'Редактировать урок', 'phpavel-lms-core' ),
					'new_item'           => __( 'Новый урок', 'phpavel-lms-core' ),
					'view_item'          => __( 'Просмотреть урок', 'phpavel-lms-core' ),
					'search_items'       => __( 'Искать уроки', 'phpavel-lms-core' ),
					'not_found'          => __( 'Уроки не найдены', 'phpavel-lms-core' ),
					'not_found_in_trash' => __( 'В корзине уроков не найдено', 'phpavel-lms-core' ),
					'menu_name'          => __( 'Уроки', 'phpavel-lms-core' ),
				],
				'public'              => true,
				'publicly_queryable'  => true,
				'show_ui'             => true,
				'show_in_menu'        => PHPavel_LMS_Core_Plugin::menu_slug(),
				'show_in_rest'        => true,
				'menu_position'       => 3,
				'has_archive'         => false,
				'rewrite'             => [ 'slug' => 'lesson' ],
				'supports'            => [ 'title', 'editor', 'thumbnail' ],
				'capability_type'     => 'post',
				'map_meta_cap'        => true,
			]
		);
	}
}

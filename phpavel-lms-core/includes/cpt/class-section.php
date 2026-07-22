<?php

defined( 'ABSPATH' ) || exit;

class PHPavel_LMS_Section_CPT {

	public static function register(): void {
		add_filter( 'use_block_editor_for_post_type', [ self::class, 'enable_block_editor' ], 10, 2 );
		register_post_type(
			'section',
			[
				'labels'              => [
					'name'               => __( 'Разделы', 'phpavel-lms-core' ),
					'singular_name'      => __( 'Раздел', 'phpavel-lms-core' ),
					'add_new'            => __( 'Добавить раздел', 'phpavel-lms-core' ),
					'add_new_item'       => __( 'Добавить новый раздел', 'phpavel-lms-core' ),
					'edit_item'          => __( 'Редактировать раздел', 'phpavel-lms-core' ),
					'new_item'           => __( 'Новый раздел', 'phpavel-lms-core' ),
					'view_item'          => __( 'Просмотреть раздел', 'phpavel-lms-core' ),
					'search_items'       => __( 'Искать разделы', 'phpavel-lms-core' ),
					'not_found'          => __( 'Разделы не найдены', 'phpavel-lms-core' ),
					'not_found_in_trash' => __( 'В корзине разделов не найдено', 'phpavel-lms-core' ),
					'menu_name'          => __( 'Разделы', 'phpavel-lms-core' ),
				],
				'public'              => true,
				'publicly_queryable'  => true,
				'show_ui'             => true,
				'show_in_menu'        => PHPavel_LMS_Core_Plugin::menu_slug(),
				'show_in_rest'        => true,
				'menu_position'       => 2,
				'has_archive'         => false,
				'rewrite'             => [ 'slug' => 'section' ],
				'supports'            => [ 'title', 'excerpt' ],
				'capability_type'     => 'post',
				'map_meta_cap'        => true,
			]
		);
	}

	public static function enable_block_editor( bool $use_block_editor, string $post_type ): bool {
		if ( 'section' === $post_type ) {
			return true;
		}

		return $use_block_editor;
	}
}

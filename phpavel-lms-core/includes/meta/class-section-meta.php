<?php

defined( 'ABSPATH' ) || exit;

class PHPavel_LMS_Section_Meta {

	public const META_KEY = 'phpavel_lms_lesson_ids';

	public static function register(): void {
		register_post_meta(
			'section',
			self::META_KEY,
			[
				'type'              => 'array',
				'single'            => true,
				'default'           => [],
				'show_in_rest'      => [
					'schema' => [
						'type'  => 'array',
						'items' => [
							'type' => 'integer',
						],
					],
				],
				'auth_callback'     => [ PHPavel_LMS_Core_Plugin::class, 'meta_auth_callback' ],
				'sanitize_callback' => [ self::class, 'sanitize' ],
			]
		);
	}

	public static function sanitize( $value ): array {
		if ( ! is_array( $value ) ) {
			return [];
		}

		$ids = array_values(
			array_unique(
				array_filter( array_map( 'absint', $value ) )
			)
		);

		return array_values(
			array_filter(
				$ids,
				static function ( int $id ): bool {
					return $id > 0 && 'lesson' === get_post_type( $id );
				}
			)
		);
	}
}

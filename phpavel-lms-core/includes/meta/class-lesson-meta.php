<?php

defined( 'ABSPATH' ) || exit;

class PHPavel_LMS_Lesson_Meta {

	public const META_DURATION       = 'phpavel_lms_duration';
	public const META_VIDEO_SOURCES  = 'phpavel_lms_video_sources';
	public const META_MATERIALS      = 'phpavel_lms_materials';

	public static function register(): void {
		register_post_meta(
			'lesson',
			self::META_DURATION,
			[
				'type'              => 'integer',
				'single'            => true,
				'default'           => 0,
				'show_in_rest'      => true,
				'auth_callback'     => [ PHPavel_LMS_Core_Plugin::class, 'meta_auth_callback' ],
				'sanitize_callback' => [ self::class, 'sanitize_duration' ],
			]
		);

		register_post_meta(
			'lesson',
			self::META_VIDEO_SOURCES,
			[
				'type'              => 'array',
				'single'            => true,
				'default'           => self::default_video_sources(),
				'show_in_rest'      => [
					'schema' => [
						'type'  => 'array',
						'items' => [
							'type'       => 'object',
							'properties' => [
								'title'  => [ 'type' => 'string' ],
								'iframe' => [ 'type' => 'string' ],
							],
						],
					],
				],
				'auth_callback'     => [ PHPavel_LMS_Core_Plugin::class, 'meta_auth_callback' ],
				'sanitize_callback' => [ self::class, 'sanitize_video_sources' ],
			]
		);

		register_post_meta(
			'lesson',
			self::META_MATERIALS,
			[
				'type'              => 'array',
				'single'            => true,
				'default'           => [],
				'show_in_rest'      => [
					'schema' => [
						'type'  => 'array',
						'items' => [
							'type'       => 'object',
							'properties' => [
								'title'          => [ 'type' => 'string' ],
								'type'           => [
									'type' => 'string',
									'enum' => [ 'external', 'upload' ],
								],
								'url'            => [ 'type' => 'string' ],
								'attachment_id'  => [ 'type' => 'integer' ],
							],
						],
					],
				],
				'auth_callback'     => [ PHPavel_LMS_Core_Plugin::class, 'meta_auth_callback' ],
				'sanitize_callback' => [ self::class, 'sanitize_materials' ],
			]
		);
	}

	public static function default_video_sources(): array {
		return [
			[
				'title'  => 'YouTube',
				'iframe' => '',
			],
			[
				'title'  => 'VK',
				'iframe' => '',
			],
		];
	}

	public static function sanitize_duration( $value ): int {
		return max( 0, absint( $value ) );
	}

	public static function sanitize_video_sources( $value ): array {
		if ( ! is_array( $value ) ) {
			return self::default_video_sources();
		}

		$sanitized = [];

		foreach ( $value as $item ) {
			if ( ! is_array( $item ) ) {
				continue;
			}

			$sanitized[] = [
				'title'  => sanitize_text_field( $item['title'] ?? '' ),
				'iframe' => wp_kses_post( $item['iframe'] ?? '' ),
			];
		}

		return $sanitized;
	}

	public static function sanitize_materials( $value ): array {
		if ( ! is_array( $value ) ) {
			return [];
		}

		$sanitized = [];

		foreach ( $value as $item ) {
			if ( ! is_array( $item ) ) {
				continue;
			}

			$type = in_array( $item['type'] ?? '', [ 'external', 'upload' ], true )
				? $item['type']
				: 'external';

			$title = sanitize_text_field( $item['title'] ?? '' );
			if ( '' === $title ) {
				$title = __( 'Исходники', 'phpavel-lms-core' );
			}

			if ( 'upload' === $type ) {
				$attachment_id = absint( $item['attachment_id'] ?? 0 );
				if ( $attachment_id && 'attachment' !== get_post_type( $attachment_id ) ) {
					$attachment_id = 0;
				}

				$sanitized[] = [
					'title'         => $title,
					'type'          => 'upload',
					'url'           => '',
					'attachment_id' => $attachment_id,
				];
			} else {
				$sanitized[] = [
					'title'         => $title,
					'type'          => 'external',
					'url'           => esc_url_raw( $item['url'] ?? '' ),
					'attachment_id' => 0,
				];
			}
		}

		return $sanitized;
	}
}

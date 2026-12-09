<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/market-data.php';

add_action(
	'after_setup_theme',
	function () {
		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'automatic-feed-links' );
		add_theme_support( 'html5', [ 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ] );
	}
);

add_action(
	'wp_enqueue_scripts',
	function () {
		wp_enqueue_style( 'km-style', get_stylesheet_uri(), [], '2.0.0' );
		wp_enqueue_script( 'km-script', get_theme_file_uri( '/assets/market.js' ), [], '2.0.0', true );
	}
);

add_action(
	'init',
	function () {
		register_post_type(
			'km_vendor',
			[
				'labels'       => [ 'name' => '出店者 / Exhibitors', 'singular_name' => '出店者' ],
				'public'       => true,
				'show_in_rest' => true,
				'supports'     => [ 'title', 'editor', 'thumbnail', 'excerpt' ],
				'menu_icon'    => 'dashicons-store',
				'has_archive'  => false,
				'rewrite'      => [ 'slug' => 'market-vendor' ],
			]
		);

		register_taxonomy(
			'km_category',
			'km_vendor',
			[
				'label'        => '出店ジャンル',
				'public'       => true,
				'show_in_rest' => true,
				'hierarchical' => true,
			]
		);

		register_post_type(
			'km_application',
			[
				'labels'              => [ 'name' => '出店申込 / Applications', 'singular_name' => '出店申込' ],
				'public'              => false,
				'publicly_queryable'  => false,
				'show_ui'             => true,
				'show_in_rest'        => false,
				'exclude_from_search' => true,
				'supports'            => [ 'title', 'editor' ],
				'menu_icon'           => 'dashicons-clipboard',
				'map_meta_cap'        => false,
				'capabilities'        => array_fill_keys(
					[
						'edit_post',
						'read_post',
						'delete_post',
						'edit_posts',
						'edit_others_posts',
						'publish_posts',
						'read_private_posts',
						'delete_posts',
						'delete_private_posts',
						'delete_published_posts',
						'delete_others_posts',
						'edit_private_posts',
						'edit_published_posts',
						'create_posts',
					],
					'manage_options'
				),
			]
		);
	}
);

add_action(
	'after_switch_theme',
	function () {
		if ( ! get_page_by_path( 'exhibitors' ) ) {
			$id = wp_insert_post(
				[
					'post_type'   => 'page',
					'post_status' => 'publish',
					'post_title'  => '出店者一覧',
					'post_name'   => 'exhibitors',
				],
				true
			);

			if ( ! is_wp_error( $id ) && $id ) {
				update_post_meta( $id, '_wp_page_template', 'listofstoreopeners.php' );
			}
		}

		if ( ! get_page_by_path( 'apply' ) ) {
			$id = wp_insert_post(
				[
					'post_type'   => 'page',
					'post_status' => 'publish',
					'post_title'  => '出店お申し込み',
					'post_name'   => 'apply',
				],
				true
			);

			if ( ! is_wp_error( $id ) && $id ) {
				update_post_meta( $id, '_wp_page_template', 'appforcompany.php' );
			}
		}
	}
);

function km_link( $page = 'home' ) {
	if ( 'home' === $page ) {
		return home_url( '/' );
	}

	if ( in_array( $page, [ 'event', 'about', 'privacy' ], true ) ) {
		return home_url( '/' ) . '#' . $page;
	}

	$template = 'directory' === $page ? 'listofstoreopeners.php' : 'appforcompany.php';
	$pages    = get_posts(
		[
			'post_type'      => 'page',
			'post_status'    => 'publish',
			'meta_key'       => '_wp_page_template',
			'meta_value'     => $template,
			'numberposts'    => 1,
		]
	);

	if ( $pages ) {
		return get_permalink( $pages[0] );
	}

	$slug = 'directory' === $page ? 'exhibitors' : 'apply';
	return home_url( '/?km_page=' . $slug );
}

add_filter(
	'query_vars',
	function ( $vars ) {
		$vars[] = 'km_page';
		return $vars;
	}
);

add_filter(
	'template_include',
	function ( $template ) {
		$p = get_query_var( 'km_page' );

		if ( 'exhibitors' === $p ) {
			return __DIR__ . '/listofstoreopeners.php';
		}

		if ( 'apply' === $p ) {
			return __DIR__ . '/appforcompany.php';
		}

		return $template;
	}
);

function km_asset( $name ) {
	return get_theme_file_uri( '/assets/' . $name );
}

function km_setting( $key ) {
	$defaults = km_defaults();
	return get_theme_mod( $key, $defaults[ $key ] ?? '' );
}

function km_demo() {
	return ! get_theme_mod( 'km_live_form', false );
}

function km_vendors() {
	$posts = get_posts(
		[
			'post_type'   => 'km_vendor',
			'post_status' => 'publish',
			'numberposts' => -1,
			'orderby'     => 'title',
			'order'       => 'ASC',
		]
	);

	if ( ! $posts ) {
		return get_theme_mod( 'km_sample_vendors', true ) ? km_samples() : [];
	}

	$out = [];

	foreach ( $posts as $p ) {
		$terms = get_the_terms( $p->ID, 'km_category' );
		$cat   = ( ! is_wp_error( $terms ) && $terms ) ? $terms[0]->name : 'その他';
		$out[] = [
			'name'        => $p->post_title,
			'category'    => $cat,
			'description' => wp_trim_words( wp_strip_all_tags( $p->post_excerpt ?: $p->post_content ), 25 ),
			'image'       => get_the_post_thumbnail_url( $p, 'medium_large' ) ?: km_asset( 'ceramic.svg' ),
			'date'        => km_setting( 'banner_section_2' ),
			'url'         => get_permalink( $p ),
			'sample'      => false,
		];
	}

	return $out;
}

add_action(
	'customize_register',
	function ( $customizer ) {
		$customizer->add_section( 'km_event', [ 'title' => 'Craft Market / 開催情報' ] );

		$labels = [
			'banner_section_1' => '開催年',
			'banner_section_2' => '開催日',
			'banner_section_3' => '開催時間',
			'km_venue'          => '会場',
			'km_address'        => '住所',
			'booth_section_1'   => 'ブースサイズ',
			'booth_section_2'   => '出店日',
			'booth_section_3'   => 'ブース数の上限',
		];

		foreach ( km_defaults() as $key => $value ) {
			$customizer->add_setting(
				$key,
				[
					'default'           => $value,
					'sanitize_callback' => 'sanitize_text_field',
				]
			);
			$customizer->add_control(
				$key,
				[
					'section' => 'km_event',
					'label'   => $labels[ $key ],
					'type'    => 'text',
				]
			);
		}

		$options = [
			'km_sample_vendors' => [ 'サンプル出店者を表示', true ],
			'km_live_form'      => [ '実際の申込受付を有効にする', false ],
		];

		foreach ( $options as $key => $option ) {
			$customizer->add_setting(
				$key,
				[
					'default'           => $option[1],
					'sanitize_callback' => function ( $value ) {
						return (bool) $value;
					},
				]
			);
			$customizer->add_control(
				$key,
				[
					'section' => 'km_event',
					'label'   => $option[0],
					'type'    => 'checkbox',
				]
			);
		}
	}
);

function km_form_token() {
	wp_nonce_field( 'km_apply', 'km_nonce' );
	echo '<input type="hidden" name="action" value="km_apply">';
}

function km_form_action() {
	return admin_url( 'admin-post.php' );
}

function km_form_status() {
	$status = isset( $_GET['km_status'] ) && is_string( $_GET['km_status'] )
		? sanitize_key( wp_unslash( $_GET['km_status'] ) )
		: '';
	return $status;
}

function km_post_field( $key ) {
	return isset( $_POST[ $key ] ) && is_string( $_POST[ $key ] )
		? sanitize_text_field( wp_unslash( $_POST[ $key ] ) )
		: '';
}

function km_application_submit() {
	$finish = function ( $status ) {
		wp_safe_redirect( add_query_arg( 'km_status', $status, km_link( 'apply' ) ) );
		exit;
	};

	if (
		( $_SERVER['REQUEST_METHOD'] ?? '' ) !== 'POST'
		|| km_demo()
		|| ! wp_verify_nonce( km_post_field( 'km_nonce' ), 'km_apply' )
		|| km_post_field( 'website_check' ) !== ''
	) {
		$finish( 'invalid' );
	}

	$name  = km_post_field( 'name' );
	$kana  = km_post_field( 'kana' );
	$email = sanitize_email( km_post_field( 'email' ) );
	$phone = km_post_field( 'phone' );
	$shop  = km_post_field( 'shop' );
	$cat   = km_post_field( 'category' );
	$desc  = isset( $_POST['description'] ) && is_string( $_POST['description']
		) ? sanitize_textarea_field( wp_unslash( $_POST['description'] ) ) : '';

	$size  = km_setting( 'booth_section_1' );
	$date  = km_setting( 'booth_section_2' );
	$max   = max( 1, min( 10, (int) km_setting( 'booth_section_3' ) ) );
	$booths = filter_var(
		km_post_field( 'booths' ),
		FILTER_VALIDATE_INT,
		[ 'options' => [ 'min_range' => 1, 'max_range' => $max ] ]
	);
	$tables = filter_var(
		km_post_field( 'tables' ),
		FILTER_VALIDATE_INT,
		[ 'options' => [ 'min_range' => 0, 'max_range' => 10 ] ]
	);
	$chairs = filter_var(
		km_post_field( 'chairs' ),
		FILTER_VALIDATE_INT,
		[ 'options' => [ 'min_range' => 0, 'max_range' => 10 ] ]
	);

	$length = preg_match_all( '/./us', $desc );
	$site   = km_post_field( 'social' );
	$site   = $site ? esc_url_raw( $site, [ 'http', 'https' ] ) : '';

	if (
		! $name
		|| ! $kana
		|| ! is_email( $email )
		|| ! $shop
		|| ! in_array( $cat, km_categories(), true )
		|| ! $desc
		|| false === $length
		|| $length > 300
		|| false === $booths
		|| false === $tables
		|| false === $chairs
		|| km_post_field( 'consent' ) !== 'yes'
	) {
		$finish( 'invalid' );
	}

	foreach ( [ $name, $kana, $email, $phone, $shop, $site ] as $field ) {
		if ( strlen( $field ) > 600 ) {
			$finish( 'invalid' );
		}
	}

	$limit = 'km_apply_' . hash( 'sha256', strtolower( $email ) );
	if ( get_transient( $limit ) ) {
		$finish( 'wait' );
	}

	$details = [
		'担当者'      => $name,
		'フリガナ'    => $kana,
		'メール'      => $email,
		'電話'        => $phone,
		'出店名'      => $shop,
		'ジャンル'    => $cat,
		'紹介文'      => $desc,
		'SNS / URL' => $site,
		'サイズ'      => $size,
		'出店日'      => $date,
		'ブース数'    => $booths,
		'テーブル'    => $tables,
		'椅子'        => $chairs,
	];

	$lines = [];
	foreach ( $details as $key => $value ) {
		$lines[] = $key . '：' . $value;
	}

	$id = wp_insert_post(
		wp_slash(
			[
				'post_type'    => 'km_application',
				'post_status'  => 'private',
				'post_title'   => '申込：' . $shop,
				'post_content' => implode( "\n", $lines ),
			]
		),
		true
	);

	if ( is_wp_error( $id ) || ! $id ) {
		$finish( 'invalid' );
	}

	set_transient( $limit, 1, 5 * MINUTE_IN_SECONDS );
	$finish( 'sent' );
}

add_action( 'admin_post_km_apply', 'km_application_submit' );
add_action( 'admin_post_nopriv_km_apply', 'km_application_submit' );
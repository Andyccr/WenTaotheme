<?php
/**
 * Customizer options.
 *
 * @package WenTao
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register Customizer settings.
 *
 * @param WP_Customize_Manager $wp_customize Customizer manager.
 */
function wentao_customize_register( $wp_customize ) {
	$wp_customize->add_panel(
		'wentao_theme_options',
		array(
			'title'       => __( 'WenTao 主题选项', 'wentao' ),
			'description' => __( '配置站点副标题、外观、社交链接与显示选项。', 'wentao' ),
			'priority'    => 30,
		)
	);

	/* ---------------------------------------------------------------
	 * Site identity additions.
	 * --------------------------------------------------------------- */
	$wp_customize->add_setting(
		'wentao_subtitle',
		array(
			'default'           => get_bloginfo( 'description' ),
			'sanitize_callback' => 'sanitize_text_field',
			'transport'         => 'refresh',
		)
	);
	$wp_customize->add_control(
		'wentao_subtitle',
		array(
			'label'       => __( '侧栏副标题', 'wentao' ),
			'description' => __( '显示在站点标题下方，例如作者姓名。', 'wentao' ),
			'section'     => 'title_tagline',
			'type'        => 'text',
			'priority'    => 30,
		)
	);

	$wp_customize->add_setting(
		'wentao_footer_text',
		array(
			'default'           => '',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'wentao_footer_text',
		array(
			'label'       => __( '页脚版权文字', 'wentao' ),
			'description' => __( '可使用 {year} 与 {site} 占位符；留空则显示“© 年份 站点名”。', 'wentao' ),
			'section'     => 'title_tagline',
			'type'        => 'text',
			'priority'    => 40,
		)
	);

	/* ---------------------------------------------------------------
	 * Appearance.
	 * --------------------------------------------------------------- */
	$wp_customize->add_section(
		'wentao_appearance',
		array(
			'title'       => __( '外观与显示', 'wentao' ),
			'description' => __( '主题强调色与列表显示选项。', 'wentao' ),
			'panel'       => 'wentao_theme_options',
			'priority'    => 10,
		)
	);

	$wp_customize->add_setting(
		'wentao_accent_color',
		array(
			'default'           => '#1976d2',
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'refresh',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'wentao_accent_color',
			array(
				'label'       => __( '强调色', 'wentao' ),
				'description' => __( '用于链接、悬停与选中状态。默认 #1976d2。', 'wentao' ),
				'section'     => 'wentao_appearance',
			)
		)
	);

	$toggles = array(
		'wentao_show_excerpt'     => array(
			'label'   => __( '在文章列表显示摘要', 'wentao' ),
			'default' => false,
		),
		'wentao_show_featured'    => array(
			'label'   => __( '在文章列表显示特色图片', 'wentao' ),
			'default' => true,
		),
		'wentao_show_reading_time' => array(
			'label'   => __( '显示预计阅读时间', 'wentao' ),
			'default' => true,
		),
		'wentao_enable_toc'       => array(
			'label'   => __( '在文章页生成目录', 'wentao' ),
			'default' => true,
		),
		'wentao_show_languages'   => array(
			'label'   => __( '显示语言切换', 'wentao' ),
			'default' => true,
		),
		'wentao_show_modified'    => array(
			'label'   => __( '显示最后修改时间', 'wentao' ),
			'default' => true,
		),
		'wentao_show_related'     => array(
			'label'   => __( '显示相关文章', 'wentao' ),
			'default' => true,
		),
		'wentao_show_series_box'  => array(
			'label'   => __( '显示系列导航', 'wentao' ),
			'default' => true,
		),
	);

	foreach ( $toggles as $key => $args ) {
		$wp_customize->add_setting(
			$key,
			array(
				'default'           => $args['default'],
				'sanitize_callback' => 'wentao_sanitize_checkbox',
			)
		);
		$wp_customize->add_control(
			$key,
			array(
				'label'   => $args['label'],
				'section' => 'wentao_appearance',
				'type'    => 'checkbox',
			)
		);
	}

	$wp_customize->add_setting(
		'wentao_toc_min',
		array(
			'default'           => 2,
			'sanitize_callback' => 'absint',
		)
	);
	$wp_customize->add_control(
		'wentao_toc_min',
		array(
			'label'       => __( '目录最少标题数', 'wentao' ),
			'description' => __( '文章中二级、三级标题达到该数量时才显示目录。', 'wentao' ),
			'section'     => 'wentao_appearance',
			'type'        => 'number',
			'input_attrs' => array(
				'min' => 1,
				'max' => 20,
			),
		)
	);

	$wp_customize->add_setting(
		'wentao_night_mode',
		array(
			'default'           => 'auto',
			'sanitize_callback' => 'wentao_sanitize_select',
		)
	);
	$wp_customize->add_control(
		'wentao_night_mode',
		array(
			'label'       => __( '默认配色', 'wentao' ),
			'description' => __( '读者仍可通过页面上的按钮手动切换。', 'wentao' ),
			'section'     => 'wentao_appearance',
			'type'        => 'select',
			'choices'     => array(
				'auto'  => __( '自动（跟随系统）', 'wentao' ),
				'light' => __( '浅色', 'wentao' ),
				'dark'  => __( '深色', 'wentao' ),
			),
		)
	);

	$wp_customize->add_setting(
		'wentao_single_hero',
		array(
			'default'           => 'auto',
			'sanitize_callback' => 'wentao_sanitize_select',
		)
	);
	$wp_customize->add_control(
		'wentao_single_hero',
		array(
			'label'       => __( '文章头图样式', 'wentao' ),
			'description' => __( '也可在单篇文章的自定义字段 _wentao_hero 中单独覆盖（cover / text）。', 'wentao' ),
			'section'     => 'wentao_appearance',
			'type'        => 'select',
			'choices'     => array(
				'auto'  => __( '自动（有特色图片时使用封面）', 'wentao' ),
				'cover' => __( '封面大图', 'wentao' ),
				'text'  => __( '纯文字', 'wentao' ),
			),
		)
	);

	/* ---------------------------------------------------------------
	 * Social links.
	 * --------------------------------------------------------------- */
	$wp_customize->add_section(
		'wentao_social',
		array(
			'title'    => __( '社交链接', 'wentao' ),
			'panel'    => 'wentao_theme_options',
			'priority' => 20,
		)
	);

	$social_fields = array(
		'github'    => array( __( 'GitHub 链接', 'wentao' ), 'https://github.com/username' ),
		'twitter'   => array( __( 'X / Twitter 链接', 'wentao' ), 'https://x.com/username' ),
		'telegram'  => array( __( 'Telegram 链接', 'wentao' ), 'https://t.me/username' ),
		'facebook'  => array( __( 'Facebook 链接', 'wentao' ), 'https://facebook.com/username' ),
		'instagram' => array( __( 'Instagram 链接', 'wentao' ), 'https://instagram.com/username' ),
		'linkedin'  => array( __( 'LinkedIn 链接', 'wentao' ), 'https://linkedin.com/in/username' ),
		'weibo'     => array( __( '微博链接', 'wentao' ), 'https://weibo.com/username' ),
	);

	foreach ( $social_fields as $key => $field ) {
		$wp_customize->add_setting(
			'wentao_social_' . $key,
			array(
				'default'           => '',
				'sanitize_callback' => 'esc_url_raw',
			)
		);
		$wp_customize->add_control(
			'wentao_social_' . $key,
			array(
				'label'       => $field[0],
				'description' => sprintf( /* translators: %s: example URL. */ __( '例如 %s；留空则不显示图标。', 'wentao' ), $field[1] ),
				'section'     => 'wentao_social',
				'type'        => 'url',
			)
		);
	}

	$wp_customize->add_setting(
		'wentao_social_email',
		array(
			'default'           => '',
			'sanitize_callback' => 'sanitize_email',
		)
	);
	$wp_customize->add_control(
		'wentao_social_email',
		array(
			'label'   => __( '联系邮箱', 'wentao' ),
			'section' => 'wentao_social',
			'type'    => 'email',
		)
	);

	$wp_customize->add_setting(
		'wentao_show_rss',
		array(
			'default'           => true,
			'sanitize_callback' => 'wentao_sanitize_checkbox',
		)
	);
	$wp_customize->add_control(
		'wentao_show_rss',
		array(
			'label'   => __( '显示 RSS 图标', 'wentao' ),
			'section' => 'wentao_social',
			'type'    => 'checkbox',
		)
	);
}
add_action( 'customize_register', 'wentao_customize_register' );

/**
 * Sanitize checkbox values.
 *
 * @param mixed $value Raw value.
 * @return bool
 */
function wentao_sanitize_checkbox( $value ) {
	return (bool) $value;
}

/**
 * Sanitize select values.
 *
 * @param string               $value   Raw value.
 * @param WP_Customize_Setting $setting Setting object.
 * @return string
 */
function wentao_sanitize_select( $value, $setting ) {
	$value   = sanitize_key( $value );
	$control = $setting->manager->get_control( $setting->id );

	if ( $control && isset( $control->choices ) && array_key_exists( $value, $control->choices ) ) {
		return $value;
	}

	return $setting->default;
}

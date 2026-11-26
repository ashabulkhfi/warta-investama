<?php
/**
 * Warta Investama Theme Functions
 *
 * @package Warta_Investama
 * @version 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'WARTA_VERSION', '1.4.0' );
define( 'WARTA_DIR', get_template_directory() );
define( 'WARTA_URI', get_template_directory_uri() );

/* ==========================================================================
   1. THEME SETUP
   ========================================================================== */
function warta_theme_setup() {
	load_theme_textdomain( 'warta-investama', WARTA_DIR . '/languages' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );

	add_image_size( 'headline', 1200, 600, true );
	add_image_size( 'card-thumb', 400, 250, true );
	add_image_size( 'sidebar-thumb', 100, 70, true );

	register_nav_menus(
		array(
			'primary-menu'  => esc_html__( 'Menu Utama', 'warta-investama' ),
			'footer-menu'   => esc_html__( 'Menu Footer', 'warta-investama' ),
			'category-menu' => esc_html__( 'Kategori', 'warta-investama' ),
		)
	);

	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' )
	);

	add_theme_support(
		'custom-logo',
		array(
			'height'      => 60,
			'width'       => 250,
			'flex-width'  => true,
			'flex-height' => true,
		)
	);

	add_theme_support( 'custom-background', array( 'default-color' => 'F7F8F3' ) );
	add_theme_support( 'customize-selective-refresh-widgets' );

	if ( ! isset( $content_width ) ) {
		$content_width = 720;
	}
}
add_action( 'after_setup_theme', 'warta_theme_setup' );

/* ==========================================================================
   2. ENQUEUE SCRIPTS & STYLES
   ========================================================================== */
function warta_enqueue_assets() {
	wp_enqueue_style(
		'warta-google-fonts',
		'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Poppins:wght@400;500;600;700;800&display=swap',
		array(),
		null
	);

	wp_enqueue_style(
		'warta-fontawesome',
		'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css',
		array(),
		'6.5.1'
	);

	wp_enqueue_style(
		'warta-style',
		get_stylesheet_uri(),
		array( 'warta-google-fonts', 'warta-fontawesome' ),
		WARTA_VERSION
	);

	wp_enqueue_script(
		'warta-main',
		WARTA_URI . '/assets/js/main.js',
		array( 'jquery' ),
		WARTA_VERSION,
		true
	);

	wp_localize_script(
		'warta-main',
		'warta_ajax',
		array(
			'ajax_url' => admin_url( 'admin-ajax.php' ),
			'nonce'    => wp_create_nonce( 'warta_nonce' ),
		)
	);

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'warta_enqueue_assets' );

/* ==========================================================================
   3. WIDGETS
   ========================================================================== */
function warta_widgets_init() {
	register_sidebar(
		array(
			'name'          => esc_html__( 'Sidebar Berita', 'warta-investama' ),
			'id'            => 'sidebar-berita',
			'description'   => esc_html__( 'Tambahkan widget di sidebar halaman berita.', 'warta-investama' ),
			'before_widget' => '<div id="%1$s" class="widget %2$s">',
			'after_widget'  => '</div>',
			'before_title'  => '<h3 class="widget-title">',
			'after_title'   => '</h3>',
		)
	);

	for ( $i = 1; $i <= 4; $i++ ) {
		register_sidebar(
			array(
				'name'          => sprintf( esc_html__( 'Footer %d', 'warta-investama' ), $i ),
				'id'            => 'footer-' . $i,
				'description'   => sprintf( esc_html__( 'Widget area footer kolom %d.', 'warta-investama' ), $i ),
				'before_widget' => '<div id="%1$s" class="widget %2$s">',
				'after_widget'  => '</div>',
				'before_title'  => '<h3 class="footer-widget__title">',
				'after_title'   => '</h3>',
			)
		);
	}
}
add_action( 'widgets_init', 'warta_widgets_init' );

/* ==========================================================================
   4. CUSTOM POST FEATURES / HELPER FUNCTIONS
   ========================================================================== */
function warta_get_reading_time( $post_id = null ) {
	if ( ! $post_id ) {
		$post_id = get_the_ID();
	}
	$content    = get_post_field( 'post_content', $post_id );
	$word_count = str_word_count( wp_strip_all_tags( $content ) );
	$minutes    = max( 1, (int) ceil( $word_count / 200 ) );
	/* translators: %d: number of minutes */
	return sprintf( esc_html__( '%d menit baca', 'warta-investama' ), $minutes );
}

function warta_get_popular_posts( $count = 5 ) {
	$args = array(
		'posts_per_page' => absint( $count ),
		'meta_key'       => 'warta_post_views_count',
		'orderby'        => 'meta_value_num',
		'order'          => 'DESC',
		'post_status'    => 'publish',
	);

	$popular = new WP_Query( $args );
	if ( ! $popular->have_posts() ) {
		$popular = new WP_Query(
			array(
				'posts_per_page' => absint( $count ),
				'orderby'        => 'comment_count',
				'order'          => 'DESC',
				'post_status'    => 'publish',
			)
		);
	}
	return $popular;
}

function warta_get_related_posts( $post_id = null, $count = 4 ) {
	if ( ! $post_id ) {
		$post_id = get_the_ID();
	}
	$categories = wp_get_post_categories( $post_id );
	if ( empty( $categories ) ) {
		return new WP_Query();
	}
	return new WP_Query(
		array(
			'category__in'   => $categories,
			'post__not_in'   => array( $post_id ),
			'posts_per_page' => absint( $count ),
			'orderby'        => 'rand',
			'post_status'    => 'publish',
		)
	);
}

function warta_breadcrumb() {
	if ( is_front_page() ) {
		return;
	}
	echo '<nav class="breadcrumb" aria-label="' . esc_attr__( 'Breadcrumb', 'warta-investama' ) . '">';
	echo '<a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Beranda', 'warta-investama' ) . '</a>';

	if ( is_category() ) {
		echo '<span class="separator"> › </span>';
		echo '<span class="current">' . esc_html( single_cat_title( '', false ) ) . '</span>';
	} elseif ( is_single() ) {
		$categories = get_the_category();
		if ( ! empty( $categories ) ) {
			echo '<span class="separator"> › </span>';
			echo '<a href="' . esc_url( get_category_link( $categories[0]->term_id ) ) . '">' . esc_html( $categories[0]->name ) . '</a>';
		}
		echo '<span class="separator"> › </span>';
		echo '<span class="current">' . esc_html( get_the_title() ) . '</span>';
	} elseif ( is_search() ) {
		echo '<span class="separator"> › </span>';
		echo '<span class="current">' . esc_html__( 'Hasil Pencarian', 'warta-investama' ) . '</span>';
	} elseif ( is_page() ) {
		echo '<span class="separator"> › </span>';
		echo '<span class="current">' . esc_html( get_the_title() ) . '</span>';
	} elseif ( is_tag() ) {
		echo '<span class="separator"> › </span>';
		echo '<span class="current">' . esc_html( single_tag_title( '', false ) ) . '</span>';
	} elseif ( is_404() ) {
		echo '<span class="separator"> › </span>';
		echo '<span class="current">' . esc_html__( '404', 'warta-investama' ) . '</span>';
	}
	echo '</nav>';
}

function warta_social_share_buttons() {
	if ( ! is_single() ) {
		return;
	}
	$url   = urlencode( get_permalink() );
	$title = urlencode( get_the_title() );

	$share_links = array(
		'facebook' => array(
			'url'   => 'https://www.facebook.com/sharer/sharer.php?u=' . $url,
			'icon'  => 'fab fa-facebook-f',
			'label' => 'Facebook',
			'class' => 'social-share__btn--facebook',
		),
		'twitter'  => array(
			'url'   => 'https://twitter.com/intent/tweet?url=' . $url . '&text=' . $title,
			'icon'  => 'fab fa-x-twitter',
			'label' => 'Twitter / X',
			'class' => 'social-share__btn--twitter',
		),
		'whatsapp' => array(
			'url'   => 'https://api.whatsapp.com/send?text=' . $title . '%20' . $url,
			'icon'  => 'fab fa-whatsapp',
			'label' => 'WhatsApp',
			'class' => 'social-share__btn--whatsapp',
		),
		'linkedin' => array(
			'url'   => 'https://www.linkedin.com/sharing/share-offsite/?url=' . $url,
			'icon'  => 'fab fa-linkedin-in',
			'label' => 'LinkedIn',
			'class' => 'social-share__btn--linkedin',
		),
		'telegram' => array(
			'url'   => 'https://t.me/share/url?url=' . $url . '&text=' . $title,
			'icon'  => 'fab fa-telegram-plane',
			'label' => 'Telegram',
			'class' => 'social-share__btn--telegram',
		),
	);

	echo '<div class="social-share">';
	echo '<span class="social-share__label">' . esc_html__( 'Bagikan:', 'warta-investama' ) . '</span>';
	foreach ( $share_links as $data ) {
		printf(
			'<a href="%s" target="_blank" rel="noopener noreferrer" class="social-share__btn %s" aria-label="%s"><i class="%s"></i></a>',
			esc_url( $data['url'] ),
			esc_attr( $data['class'] ),
			esc_attr( $data['label'] ),
			esc_attr( $data['icon'] )
		);
	}
	echo '<button type="button" class="social-share__btn social-share__btn--copy" data-url="' . esc_url( get_permalink() ) . '" aria-label="' . esc_attr__( 'Salin tautan', 'warta-investama' ) . '">';
	echo '<i class="fas fa-link"></i>';
	echo '<span class="tooltip">' . esc_html__( 'Link disalin!', 'warta-investama' ) . '</span>';
	echo '</button>';
	echo '</div>';
}

function warta_get_post_views( $post_id = null ) {
	if ( ! $post_id ) {
		$post_id = get_the_ID();
	}
	$count = get_post_meta( $post_id, 'warta_post_views_count', true );
	return $count ? absint( $count ) : 0;
}

function warta_set_post_views( $post_id = null ) {
	if ( ! $post_id ) {
		$post_id = get_the_ID();
	}
	if ( is_admin() || current_user_can( 'manage_options' ) || is_preview() ) {
		return;
	}
	$count = warta_get_post_views( $post_id );
	update_post_meta( $post_id, 'warta_post_views_count', $count + 1 );
}

function warta_track_post_views() {
	if ( is_single() && ! is_admin() ) {
		warta_set_post_views( get_the_ID() );
	}
}
add_action( 'wp_head', 'warta_track_post_views' );

function warta_get_category_class( $category = null ) {
	if ( ! $category ) {
		$categories = get_the_category();
		if ( empty( $categories ) ) {
			return '';
		}
		$category = $categories[0];
	}

	$slug_map = array(
		'ekonomi'       => 'category-badge--ekonomi',
		'investasi'     => 'category-badge--investasi',
		'bisnis'        => 'category-badge--bisnis',
		'keuangan'      => 'category-badge--keuangan',
		'nasional'      => 'category-badge--nasional',
		'internasional' => 'category-badge--internasional',
		'teknologi'     => 'category-badge--teknologi',
		'opini'         => 'category-badge--opini',
	);

	$slug = is_object( $category ) ? $category->slug : sanitize_title( $category );
	return isset( $slug_map[ $slug ] ) ? $slug_map[ $slug ] : '';
}

/* ==========================================================================
   5. CUSTOMIZER SETTINGS
   ========================================================================== */
function warta_customizer_register( $wp_customize ) {
	$wp_customize->add_section(
		'warta_breaking_news',
		array(
			'title'    => esc_html__( 'Breaking News', 'warta-investama' ),
			'priority' => 30,
		)
	);
	$wp_customize->add_setting(
		'warta_breaking_news_enable',
		array(
			'default'           => false,
			'sanitize_callback' => 'warta_sanitize_checkbox',
		)
	);
	$wp_customize->add_control(
		'warta_breaking_news_enable',
		array(
			'label'   => esc_html__( 'Aktifkan Breaking News', 'warta-investama' ),
			'section' => 'warta_breaking_news',
			'type'    => 'checkbox',
		)
	);
	$wp_customize->add_setting(
		'warta_breaking_news_text',
		array(
			'default'           => '',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'warta_breaking_news_text',
		array(
			'label'       => esc_html__( 'Teks Breaking News', 'warta-investama' ),
			'section'     => 'warta_breaking_news',
			'type'        => 'text',
			'description' => esc_html__( 'Kosongkan untuk menggunakan judul berita terbaru.', 'warta-investama' ),
		)
	);

	$wp_customize->add_section(
		'warta_newsletter',
		array(
			'title'    => esc_html__( 'Newsletter', 'warta-investama' ),
			'priority' => 35,
		)
	);
	$wp_customize->add_setting(
		'warta_newsletter_title',
		array(
			'default'           => 'Dapatkan Berita Terbaru',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'warta_newsletter_title',
		array(
			'label'   => esc_html__( 'Judul Newsletter', 'warta-investama' ),
			'section' => 'warta_newsletter',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'warta_newsletter_desc',
		array(
			'default'           => 'Berlangganan newsletter kami dan dapatkan berita serta analisis terbaru langsung di email Anda.',
			'sanitize_callback' => 'sanitize_textarea_field',
		)
	);
	$wp_customize->add_control(
		'warta_newsletter_desc',
		array(
			'label'   => esc_html__( 'Deskripsi Newsletter', 'warta-investama' ),
			'section' => 'warta_newsletter',
			'type'    => 'textarea',
		)
	);

	$wp_customize->add_section(
		'warta_social',
		array(
			'title'    => esc_html__( 'Media Sosial', 'warta-investama' ),
			'priority' => 40,
		)
	);
	$social_fields = array(
		'facebook'  => 'Facebook',
		'twitter'   => 'Twitter / X',
		'instagram' => 'Instagram',
		'youtube'   => 'YouTube',
		'linkedin'  => 'LinkedIn',
	);
	foreach ( $social_fields as $key => $label ) {
		$wp_customize->add_setting(
			'warta_social_' . $key,
			array(
				'default'           => '',
				'sanitize_callback' => 'esc_url_raw',
			)
		);
		$wp_customize->add_control(
			'warta_social_' . $key,
			array(
				'label'   => sprintf( esc_html__( 'URL %s', 'warta-investama' ), $label ),
				'section' => 'warta_social',
				'type'    => 'url',
			)
		);
	}

	$wp_customize->add_section(
		'warta_footer',
		array(
			'title'    => esc_html__( 'Footer', 'warta-investama' ),
			'priority' => 45,
		)
	);
	$wp_customize->add_setting(
		'warta_footer_desc',
		array(
			'default'           => 'Portal berita dan media online terpercaya yang menyajikan informasi terkini seputar ekonomi, investasi, bisnis, keuangan, teknologi, dan berita nasional.',
			'sanitize_callback' => 'sanitize_textarea_field',
		)
	);
	$wp_customize->add_control(
		'warta_footer_desc',
		array(
			'label'   => esc_html__( 'Deskripsi Footer', 'warta-investama' ),
			'section' => 'warta_footer',
			'type'    => 'textarea',
		)
	);
	$wp_customize->add_setting(
		'warta_footer_address',
		array(
			'default'           => 'Jakarta, Indonesia',
			'sanitize_callback' => 'sanitize_textarea_field',
		)
	);
	$wp_customize->add_control(
		'warta_footer_address',
		array(
			'label'   => esc_html__( 'Alamat Redaksi', 'warta-investama' ),
			'section' => 'warta_footer',
			'type'    => 'textarea',
		)
	);
	$wp_customize->add_setting(
		'warta_footer_email',
		array(
			'default'           => 'redaksi@wartainvestama.id',
			'sanitize_callback' => 'sanitize_email',
		)
	);
	$wp_customize->add_control(
		'warta_footer_email',
		array(
			'label'   => esc_html__( 'Email Redaksi', 'warta-investama' ),
			'section' => 'warta_footer',
			'type'    => 'email',
		)
	);
	$wp_customize->add_setting(
		'warta_footer_phone',
		array(
			'default'           => '+62 21 1234 5678',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'warta_footer_phone',
		array(
			'label'   => esc_html__( 'Telepon Redaksi', 'warta-investama' ),
			'section' => 'warta_footer',
			'type'    => 'text',
		)
	);
}
add_action( 'customize_register', 'warta_customizer_register' );

function warta_sanitize_checkbox( $value ) {
	return ( isset( $value ) && true === $value ) ? true : false;
}

/* ==========================================================================
   6. EXCERPT & AJAX HANDLERS
   ========================================================================== */
add_filter( 'excerpt_length', function() { return 25; } );
add_filter( 'excerpt_more', function() { return '&hellip;'; } );

function warta_newsletter_subscribe() {
	check_ajax_referer( 'warta_nonce', 'nonce' );
	$email = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	if ( empty( $email ) || ! is_email( $email ) ) {
		wp_send_json_error( array( 'message' => esc_html__( 'Mohon masukkan alamat email yang valid.', 'warta-investama' ) ) );
	}
	$subscribers = get_option( 'warta_newsletter_subscribers', array() );
	if ( in_array( $email, $subscribers, true ) ) {
		wp_send_json_error( array( 'message' => esc_html__( 'Email ini sudah terdaftar.', 'warta-investama' ) ) );
	}
	$subscribers[] = $email;
	update_option( 'warta_newsletter_subscribers', $subscribers );
	wp_send_json_success( array( 'message' => esc_html__( 'Terima kasih! Anda berhasil berlangganan newsletter kami.', 'warta-investama' ) ) );
}
add_action( 'wp_ajax_warta_newsletter_subscribe', 'warta_newsletter_subscribe' );
add_action( 'wp_ajax_nopriv_warta_newsletter_subscribe', 'warta_newsletter_subscribe' );

/* ==========================================================================
   7. ADMIN COLUMNS & SVG SPRITE & SEO META
   ========================================================================== */
add_filter( 'manage_posts_columns', function( $columns ) {
	$columns['post_views'] = esc_html__( 'Views', 'warta-investama' );
	return $columns;
} );
add_action( 'manage_posts_custom_column', function( $column, $post_id ) {
	if ( 'post_views' === $column ) {
		echo esc_html( number_format_i18n( warta_get_post_views( $post_id ) ) );
	}
}, 10, 2 );

function warta_svg_icons() {
	?>
	<svg xmlns="http://www.w3.org/2000/svg" style="display:none;">
		<symbol id="icon-facebook" viewBox="0 0 24 24" fill="currentColor"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></symbol>
		<symbol id="icon-twitter" viewBox="0 0 24 24" fill="currentColor"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></symbol>
		<symbol id="icon-instagram" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></symbol>
		<symbol id="icon-youtube" viewBox="0 0 24 24" fill="currentColor"><path d="M23.498 6.186a3.016 3.016 0 00-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 00.502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 002.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 002.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></symbol>
		<symbol id="icon-linkedin" viewBox="0 0 24 24" fill="currentColor"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 01-2.063-2.065 2.064 2.064 0 112.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></symbol>
	</svg>
	<?php
}
add_action( 'wp_footer', 'warta_svg_icons', 100 );

function warta_meta_tags() {
	if ( is_single() || is_page() ) {
		global $post;
		$excerpt = wp_strip_all_tags( get_the_excerpt( $post ) );
		if ( ! empty( $excerpt ) ) {
			echo '<meta name="description" content="' . esc_attr( $excerpt ) . '">' . "\n";
		}
		echo '<meta property="og:title" content="' . esc_attr( get_the_title() ) . '">' . "\n";
		echo '<meta property="og:description" content="' . esc_attr( $excerpt ) . '">' . "\n";
		echo '<meta property="og:type" content="article">' . "\n";
		echo '<meta property="og:url" content="' . esc_url( get_permalink() ) . '">' . "\n";
		if ( has_post_thumbnail() ) {
			echo '<meta property="og:image" content="' . esc_url( get_the_post_thumbnail_url( get_the_ID(), 'headline' ) ) . '">' . "\n";
		}
	} elseif ( is_front_page() ) {
		echo '<meta name="description" content="' . esc_attr( get_bloginfo( 'description' ) ) . '">' . "\n";
		echo '<meta property="og:title" content="' . esc_attr( get_bloginfo( 'name' ) ) . '">' . "\n";
		echo '<meta property="og:type" content="website">' . "\n";
		echo '<meta property="og:url" content="' . esc_url( home_url( '/' ) ) . '">' . "\n";
	}
}
add_action( 'wp_head', 'warta_meta_tags', 1 );

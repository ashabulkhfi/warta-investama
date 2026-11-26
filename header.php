<?php
/**
 * The header template for the Warta Investama theme (Kumparan-inspired clean editorial header).
 *
 * @package Warta_Investama
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<script>
		(function () {
			try {
				var param = new URLSearchParams(window.location.search).get('mode');
				var saved = localStorage.getItem('warta_theme');
				var theme = (param === 'dark' || param === 'light') ? param : ((saved === 'dark') ? 'dark' : 'light');
				document.documentElement.setAttribute('data-theme', theme);
			} catch (e) {
				document.documentElement.setAttribute('data-theme', 'light');
			}
		})();
	</script>
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php
if ( function_exists( 'wp_body_open' ) ) {
	wp_body_open();
}

$warta_fallback_logo = trailingslashit( get_template_directory_uri() ) . 'assets/images/logo-warta-investama.png';
?>

<!-- ============================================================
     SITE HEADER – Clean White Sticky Header with Green Accents
     ============================================================ -->
<header id="masthead" class="site-header" role="banner">

	<!-- Thin Brand Accent Line -->
	<div class="header-accent-line" aria-hidden="true"></div>

	<!-- Row 1: Brand, Search Pill, Actions -->
	<div class="main-header">
		<div class="main-header__inner container">

			<!-- Logo + Site Title & Tagline -->
			<div class="main-header__brand">
				<div class="site-logo">
					<?php if ( has_custom_logo() ) : ?>
						<?php the_custom_logo(); ?>
					<?php else : ?>
						<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="custom-logo-link" rel="home">
							<img src="<?php echo esc_url( $warta_fallback_logo ); ?>"
							     alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>"
							     class="custom-logo" />
						</a>
					<?php endif; ?>
				</div>

				<div class="site-branding">
					<?php if ( is_front_page() && is_home() ) : ?>
						<h1 class="site-title">
							<a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
								<?php echo esc_html( get_bloginfo( 'name' ) ?: 'WARTA INVESTAMA' ); ?>
							</a>
						</h1>
					<?php else : ?>
						<p class="site-title">
							<a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
								<?php echo esc_html( get_bloginfo( 'name' ) ?: 'WARTA INVESTAMA' ); ?>
							</a>
						</p>
					<?php endif; ?>

					<?php
					$warta_description = get_bloginfo( 'description', 'display' );
					if ( empty( $warta_description ) ) {
						$warta_description = 'MEDIA ONLINE';
					}
					?>
					<p class="site-tagline"><?php echo esc_html( $warta_description ); ?></p>
				</div>
			</div><!-- .main-header__brand -->

			<!-- Inline Search Bar (Kumparan-style) -->
			<div class="header-search-bar">
				<form role="search" method="get" class="header-search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
					<svg class="header-search-form__icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
						<circle cx="11" cy="11" r="8"></circle>
						<line x1="21" y1="21" x2="16.65" y2="16.65"></line>
					</svg>
					<input type="search"
					       class="header-search-form__input"
					       placeholder="<?php esc_attr_e( 'Cari berita ekonomi, saham, teknologi...', 'warta-investama' ); ?>"
					       value="<?php echo get_search_query(); ?>"
					       name="s" />
					<button type="submit" class="header-search-form__btn">
						<?php esc_html_e( 'Cari', 'warta-investama' ); ?>
					</button>
				</form>
			</div>

			<!-- Header action buttons -->
			<div class="main-header__actions">
				<span class="header-date-badge">
					<?php echo esc_html( date_i18n( 'j M Y' ) ); ?>
				</span>

				<!-- Dark / Light Mode Toggle (Icon Only) -->
				<button type="button"
				        class="btn-theme-toggle"
				        aria-pressed="false"
				        aria-label="<?php esc_attr_e( 'Pilih mode tampilan terang atau gelap', 'warta-investama' ); ?>"
				        title="<?php esc_attr_e( 'Ganti mode Terang / Gelap', 'warta-investama' ); ?>">
					<span class="theme-toggle__option theme-toggle__option--light" aria-hidden="true">
						<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
							<circle cx="12" cy="12" r="5"></circle>
							<line x1="12" y1="1" x2="12" y2="3"></line>
							<line x1="12" y1="21" x2="12" y2="23"></line>
							<line x1="4.22" y1="4.22" x2="5.64" y2="5.64"></line>
							<line x1="18.36" y1="18.36" x2="19.78" y2="19.78"></line>
							<line x1="1" y1="12" x2="3" y2="12"></line>
							<line x1="21" y1="12" x2="23" y2="12"></line>
							<line x1="4.22" y1="19.78" x2="5.64" y2="18.36"></line>
							<line x1="18.36" y1="5.64" x2="19.78" y2="4.22"></line>
						</svg>
					</span>
					<span class="theme-toggle__option theme-toggle__option--dark" aria-hidden="true">
						<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
							<path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path>
						</svg>
					</span>
				</button>

				<!-- Search toggle (mobile only) -->
				<button type="button"
				        class="btn-search-toggle"
				        aria-expanded="false"
				        aria-controls="search-overlay"
				        aria-label="<?php esc_attr_e( 'Buka pencarian', 'warta-investama' ); ?>">
					<svg class="icon icon--search" width="20" height="20" aria-hidden="true" focusable="false" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
						<circle cx="11" cy="11" r="8"></circle>
						<line x1="21" y1="21" x2="16.65" y2="16.65"></line>
					</svg>
				</button>

				<!-- Mobile menu toggle -->
				<button type="button"
				        class="btn-mobile-menu-toggle"
				        aria-expanded="false"
				        aria-controls="mobile-menu"
				        aria-label="<?php esc_attr_e( 'Buka menu mobile', 'warta-investama' ); ?>">
					<span class="hamburger">
						<span class="hamburger__line"></span>
						<span class="hamburger__line"></span>
						<span class="hamburger__line"></span>
					</span>
				</button>
			</div><!-- .main-header__actions -->

		</div><!-- .main-header__inner -->
	</div><!-- .main-header -->

	<!-- Row 2: Clean White Category Navigation Bar (Kumparan-style) -->
	<div class="sub-header-nav">
		<div class="container">
			<nav id="site-navigation" class="main-navigation" role="navigation"
			     aria-label="<?php esc_attr_e( 'Primary menu', 'warta-investama' ); ?>">
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'primary-menu',
						'menu_id'        => 'primary-menu',
						'menu_class'     => 'primary-menu__list',
						'container'      => false,
						'depth'          => 3,
						'fallback_cb'    => function () {
							echo '<ul id="primary-menu" class="primary-menu__list">';
							$default_items = array(
								__( 'Beranda', 'warta-investama' )       => home_url( '/' ),
								__( 'Nasional', 'warta-investama' )      => home_url( '/category/nasional/' ),
								__( 'Internasional', 'warta-investama' ) => home_url( '/category/internasional/' ),
								__( 'Ekonomi', 'warta-investama' )       => home_url( '/category/ekonomi/' ),
								__( 'Bisnis', 'warta-investama' )        => home_url( '/category/bisnis/' ),
								__( 'Investasi', 'warta-investama' )     => home_url( '/category/investasi/' ),
								__( 'Keuangan', 'warta-investama' )      => home_url( '/category/keuangan/' ),
								__( 'Teknologi', 'warta-investama' )     => home_url( '/category/teknologi/' ),
								__( 'Opini', 'warta-investama' )         => home_url( '/category/opini/' ),
							);
							foreach ( $default_items as $label => $url ) {
								printf(
									'<li class="menu-item"><a href="%s">%s</a></li>',
									esc_url( $url ),
									esc_html( $label )
								);
							}
							echo '</ul>';
						},
					)
				);
				?>
			</nav>
		</div>
	</div>

</header><!-- #masthead -->


<!-- ============================================================
     SEARCH OVERLAY
     ============================================================ -->
<div id="search-overlay" class="search-overlay" role="dialog"
     aria-modal="true"
     aria-label="<?php esc_attr_e( 'Pencarian berita', 'warta-investama' ); ?>"
     aria-hidden="true">

	<div class="search-overlay__inner container">
		<button type="button"
		        class="search-overlay__close"
		        aria-label="<?php esc_attr_e( 'Tutup pencarian', 'warta-investama' ); ?>">
			<svg width="24" height="24" aria-hidden="true" focusable="false" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
				<line x1="18" y1="6" x2="6" y2="18"></line>
				<line x1="6" y1="6" x2="18" y2="18"></line>
			</svg>
		</button>
		<div class="search-overlay__form-wrap">
			<?php get_search_form(); ?>
		</div>
	</div>
</div>


<!-- ============================================================
     BREAKING NEWS BAR (Clean Strip with Green Accent Badge)
     ============================================================ -->
<?php
$warta_breaking_enabled = get_theme_mod( 'warta_breaking_news_enable', false );

if ( $warta_breaking_enabled ) :
	$warta_breaking_text = get_theme_mod( 'warta_breaking_news_text', '' );

	if ( empty( $warta_breaking_text ) ) {
		$warta_latest = get_posts(
			array(
				'numberposts' => 1,
				'post_status' => 'publish',
			)
		);
		if ( ! empty( $warta_latest ) ) {
			$warta_breaking_text = get_the_title( $warta_latest[0] );
		}
	}

	if ( ! empty( $warta_breaking_text ) ) :
	?>
	<div class="breaking-news-bar" role="region" aria-label="<?php esc_attr_e( 'Breaking news', 'warta-investama' ); ?>">
		<div class="breaking-news-bar__inner container">
			<span class="breaking-news-bar__label">
				<span class="breaking-dot" aria-hidden="true"></span>
				<?php esc_html_e( 'TERKINI', 'warta-investama' ); ?>
			</span>
			<div class="breaking-news-bar__track">
				<span class="breaking-news-bar__text">
					<?php echo esc_html( $warta_breaking_text ); ?>
				</span>
			</div>
		</div>
	</div>
	<?php
	endif;
endif;
?>


<!-- ============================================================
     MOBILE OFF-CANVAS MENU
     ============================================================ -->
<div id="mobile-menu" class="mobile-menu" aria-hidden="true" role="dialog"
     aria-modal="true"
     aria-label="<?php esc_attr_e( 'Navigasi mobile', 'warta-investama' ); ?>">

	<div class="mobile-menu__backdrop"></div>

	<div class="mobile-menu__panel">
		<div class="mobile-menu__header">
			<span class="mobile-menu__brand">
				<?php echo esc_html( get_bloginfo( 'name' ) ?: 'WARTA INVESTAMA' ); ?>
			</span>
			<button type="button"
			        class="mobile-menu__close"
			        aria-label="<?php esc_attr_e( 'Tutup menu mobile', 'warta-investama' ); ?>">
				<svg width="24" height="24" aria-hidden="true" focusable="false" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
					<line x1="18" y1="6" x2="6" y2="18"></line>
					<line x1="6" y1="6" x2="18" y2="18"></line>
				</svg>
			</button>
		</div>

		<!-- Mobile Theme Switcher -->
		<div class="mobile-menu__theme-row">
			<span class="mobile-menu__theme-text"><?php esc_html_e( 'Tampilan Tema', 'warta-investama' ); ?></span>
			<button type="button"
			        class="btn-theme-toggle btn-theme-toggle--mobile"
			        aria-pressed="false"
			        aria-label="<?php esc_attr_e( 'Pilih mode tampilan terang atau gelap', 'warta-investama' ); ?>">
				<span class="theme-toggle__option theme-toggle__option--light" aria-hidden="true">
					<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
						<circle cx="12" cy="12" r="5"></circle>
						<line x1="12" y1="1" x2="12" y2="3"></line>
						<line x1="12" y1="21" x2="12" y2="23"></line>
						<line x1="4.22" y1="4.22" x2="5.64" y2="5.64"></line>
						<line x1="18.36" y1="18.36" x2="19.78" y2="19.78"></line>
						<line x1="1" y1="12" x2="3" y2="12"></line>
						<line x1="21" y1="12" x2="23" y2="12"></line>
						<line x1="4.22" y1="19.78" x2="5.64" y2="18.36"></line>
						<line x1="18.36" y1="5.64" x2="19.78" y2="4.22"></line>
					</svg>
				</span>
				<span class="theme-toggle__option theme-toggle__option--dark" aria-hidden="true">
					<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
						<path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path>
					</svg>
				</span>
			</button>
		</div>

		<nav class="mobile-menu__nav" role="navigation"
		     aria-label="<?php esc_attr_e( 'Menu mobile', 'warta-investama' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary-menu',
					'menu_id'        => 'mobile-primary-menu',
					'menu_class'     => 'mobile-menu__list',
					'container'      => false,
					'depth'          => 2,
					'fallback_cb'    => function () {
						echo '<ul id="mobile-primary-menu" class="mobile-menu__list">';
						$mobile_items = array(
							__( 'Beranda', 'warta-investama' )       => home_url( '/' ),
							__( 'Nasional', 'warta-investama' )      => home_url( '/category/nasional/' ),
							__( 'Internasional', 'warta-investama' ) => home_url( '/category/internasional/' ),
							__( 'Ekonomi', 'warta-investama' )       => home_url( '/category/ekonomi/' ),
							__( 'Bisnis', 'warta-investama' )        => home_url( '/category/bisnis/' ),
							__( 'Investasi', 'warta-investama' )     => home_url( '/category/investasi/' ),
							__( 'Keuangan', 'warta-investama' )      => home_url( '/category/keuangan/' ),
							__( 'Teknologi', 'warta-investama' )     => home_url( '/category/teknologi/' ),
							__( 'Opini', 'warta-investama' )         => home_url( '/category/opini/' ),
						);
						foreach ( $mobile_items as $label => $url ) {
							printf(
								'<li class="menu-item"><a href="%s">%s</a></li>',
								esc_url( $url ),
								esc_html( $label )
							);
						}
						echo '</ul>';
					},
				)
			);
			?>
		</nav>
	</div>
</div>


<!-- ============================================================
     MAIN CONTENT WRAPPER
     ============================================================ -->
<div id="page" class="site">
	<div id="content" class="site-content">

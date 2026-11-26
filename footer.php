<?php
/**
 * The footer template for Warta Investama theme.
 *
 * @package Warta_Investama
 */

$warta_fallback_logo = trailingslashit( get_template_directory_uri() ) . 'assets/images/logo-warta-investama.png';
?>
	</div><!-- #content .site-content -->
</div><!-- #page .site -->

<!-- ============================================================
     SITE FOOTER
     ============================================================ -->
<footer id="colophon" class="site-footer" role="contentinfo">

	<div class="footer-main">
		<div class="container">
			<div class="footer-grid">

				<!-- Column 1: Brand & Description -->
				<div class="footer-brand">
					<div class="footer-brand__head">
						<div class="footer-brand__logo-img">
							<?php if ( has_custom_logo() ) : ?>
								<?php the_custom_logo(); ?>
							<?php else : ?>
								<a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
									<img src="<?php echo esc_url( $warta_fallback_logo ); ?>"
									     alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" />
								</a>
							<?php endif; ?>
						</div>
						<div>
							<div class="footer-brand__logo">
								<?php echo esc_html( get_bloginfo( 'name' ) ?: 'WARTA INVESTAMA' ); ?>
							</div>
							<div class="footer-brand__tagline">
								<?php echo esc_html( get_bloginfo( 'description' ) ?: 'MEDIA ONLINE' ); ?>
							</div>
						</div>
					</div>

					<p class="footer-brand__desc">
						<?php
						$footer_desc = get_theme_mod(
							'warta_footer_desc',
							esc_html__( 'Portal berita dan media online terpercaya yang menyajikan informasi terkini seputar ekonomi, investasi, bisnis, keuangan, teknologi, dan berita nasional.', 'warta-investama' )
						);
						echo esc_html( $footer_desc );
						?>
					</p>

					<div class="footer-social">
						<?php
						$socials = array(
							'facebook'  => array( 'icon' => 'fab fa-facebook-f', 'label' => 'Facebook' ),
							'twitter'   => array( 'icon' => 'fab fa-x-twitter', 'label' => 'Twitter / X' ),
							'instagram' => array( 'icon' => 'fab fa-instagram', 'label' => 'Instagram' ),
							'youtube'   => array( 'icon' => 'fab fa-youtube', 'label' => 'YouTube' ),
							'linkedin'  => array( 'icon' => 'fab fa-linkedin-in', 'label' => 'LinkedIn' ),
						);

						foreach ( $socials as $key => $data ) :
							$url = get_theme_mod( 'warta_social_' . $key, '#' );
							if ( ! empty( $url ) ) :
								?>
								<a href="<?php echo esc_url( $url ); ?>"
								   target="_blank"
								   rel="noopener noreferrer"
								   aria-label="<?php echo esc_attr( $data['label'] ); ?>">
									<i class="<?php echo esc_attr( $data['icon'] ); ?>"></i>
								</a>
								<?php
							endif;
						endforeach;
						?>
					</div>
				</div>

				<!-- Column 2: Navigasi -->
				<div class="footer-nav">
					<h3 class="footer-widget__title"><?php esc_html_e( 'Navigasi', 'warta-investama' ); ?></h3>
					<?php
					wp_nav_menu(
						array(
							'theme_location' => 'footer-menu',
							'menu_class'     => '',
							'container'      => false,
							'depth'          => 1,
							'fallback_cb'    => function () {
								echo '<ul>';
								$pages = array(
									__( 'Beranda', 'warta-investama' )              => home_url( '/' ),
									__( 'Tentang Kami', 'warta-investama' )          => home_url( '/tentang-kami/' ),
									__( 'Redaksi', 'warta-investama' )              => home_url( '/redaksi/' ),
									__( 'Pedoman Media Siber', 'warta-investama' )   => home_url( '/pedoman-media-siber/' ),
									__( 'Kode Etik Jurnalistik', 'warta-investama' ) => home_url( '/kode-etik-jurnalistik/' ),
									__( 'Karir', 'warta-investama' )                => home_url( '/karir/' ),
								);
								foreach ( $pages as $label => $url ) {
									printf( '<li><a href="%s">%s</a></li>', esc_url( $url ), esc_html( $label ) );
								}
								echo '</ul>';
							},
						)
					);
					?>
				</div>

				<!-- Column 3: Kategori -->
				<div class="footer-nav">
					<h3 class="footer-widget__title"><?php esc_html_e( 'Kategori', 'warta-investama' ); ?></h3>
					<ul>
						<?php
						$categories = array( 'Nasional', 'Ekonomi', 'Bisnis', 'Investasi', 'Keuangan', 'Teknologi', 'Opini' );
						foreach ( $categories as $cat_name ) :
							$cat     = get_category_by_slug( sanitize_title( $cat_name ) );
							$cat_url = $cat ? get_category_link( $cat->term_id ) : home_url( '/category/' . sanitize_title( $cat_name ) . '/' );
							?>
							<li><a href="<?php echo esc_url( $cat_url ); ?>"><?php echo esc_html( $cat_name ); ?></a></li>
						<?php endforeach; ?>
					</ul>
				</div>

				<!-- Column 4: Kontak Redaksi -->
				<div class="footer-contact">
					<h3 class="footer-widget__title"><?php esc_html_e( 'Kontak Redaksi', 'warta-investama' ); ?></h3>

					<?php
					$address = get_theme_mod( 'warta_footer_address', 'Jakarta, Indonesia' );
					$email   = get_theme_mod( 'warta_footer_email', 'redaksi@wartainvestama.id' );
					$phone   = get_theme_mod( 'warta_footer_phone', '+62 21 1234 5678' );
					?>

					<?php if ( ! empty( $address ) ) : ?>
						<p>
							<span class="contact-icon"><i class="fas fa-map-marker-alt"></i></span>
							<span><?php echo esc_html( $address ); ?></span>
						</p>
					<?php endif; ?>

					<?php if ( ! empty( $email ) ) : ?>
						<p>
							<span class="contact-icon"><i class="fas fa-envelope"></i></span>
							<a href="mailto:<?php echo esc_attr( $email ); ?>">
								<?php echo esc_html( $email ); ?>
							</a>
						</p>
					<?php endif; ?>

					<?php if ( ! empty( $phone ) ) : ?>
						<p>
							<span class="contact-icon"><i class="fas fa-phone-alt"></i></span>
							<a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $phone ) ); ?>">
								<?php echo esc_html( $phone ); ?>
							</a>
						</p>
					<?php endif; ?>
				</div>

			</div><!-- .footer-grid -->
		</div><!-- .container -->
	</div><!-- .footer-main -->

	<!-- Footer Bottom -->
	<div class="footer-bottom">
		<div class="container">
			<div class="footer-bottom__inner">
				<div class="footer-bottom__copyright">
					&copy; <?php echo esc_html( date_i18n( 'Y' ) ); ?> <?php echo esc_html( get_bloginfo( 'name' ) ?: 'WARTA INVESTAMA' ); ?>.
					<?php esc_html_e( 'Seluruh hak cipta dilindungi undang-undang.', 'warta-investama' ); ?>
				</div>

				<div class="footer-bottom__links">
					<a href="<?php echo esc_url( home_url( '/kebijakan-privasi/' ) ); ?>">
						<?php esc_html_e( 'Kebijakan Privasi', 'warta-investama' ); ?>
					</a>
					<a href="<?php echo esc_url( home_url( '/syarat-ketentuan/' ) ); ?>">
						<?php esc_html_e( 'Syarat & Ketentuan', 'warta-investama' ); ?>
					</a>
					<a href="<?php echo esc_url( home_url( '/disclaimer/' ) ); ?>">
						<?php esc_html_e( 'Disclaimer', 'warta-investama' ); ?>
					</a>
				</div>
			</div>
		</div>
	</div><!-- .footer-bottom -->

</footer><!-- #colophon -->

<!-- Back to Top Button -->
<button type="button" class="back-to-top" aria-label="<?php esc_attr_e( 'Kembali ke atas', 'warta-investama' ); ?>">
	<i class="fas fa-chevron-up"></i>
</button>

<?php wp_footer(); ?>
</body>
</html>

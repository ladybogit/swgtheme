	</main><!-- #primary -->
	<footer id="footer" class="footer no-animation" style="position: fixed !important; bottom: 0 !important; left: 0 !important; width: 100vw !important; transform: none !important; animation: none !important; transition: none !important;">
		<div class="container">
			<nav class="footer-navigation" role="navigation" aria-label="<?php esc_attr_e( 'Footer Menu', 'swgtheme' ); ?>">
				<?php
				wp_nav_menu( array(
					'theme_location' => 'footer-menu',
					'menu_class'     => 'footer-menu',
					'container'      => false,
					'depth'          => 1,
					'fallback_cb'    => false,
				) );
				?>
			</nav>
			<div class="site-info" style="display: none !important;">
				<?php
				$footer_copyright = get_option( 'swgtheme_footer_copyright', '' );
				if ( ! empty( $footer_copyright ) ) {
					echo esc_html( $footer_copyright );
				} else {
					printf( esc_html__( '&copy; %s Lords of the Outer Rim. All rights reserved.', 'swgtheme' ), esc_html( date_i18n( 'Y' ) ) );
				}
				
				$footer_links = get_option( 'swgtheme_footer_links', '' );
				if ( ! empty( $footer_links ) ) {
					$links = explode( "\n", $footer_links );
					echo ' | ';
					foreach ( $links as $index => $link ) {
						$parts = explode( '|', $link );
						if ( count( $parts ) === 2 ) {
							$text = trim( $parts[0] );
							$url = trim( $parts[1] );
							if ( $index > 0 ) echo ' | ';
							echo '<a href="' . esc_url( $url ) . '">' . esc_html( $text ) . '</a>';
						}
					}
				}
				?>
			</div>
		</div>
	</footer>
</div><!-- #page -->
<?php wp_footer(); ?>
</body>
</html>
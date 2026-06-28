	<footer class="site-footer" role="contentinfo">
		<div class="container">

			<div class="footer-grid">

				<!-- Brand column -->
				<div class="footer-brand">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="site-logo site-logo--footer" rel="home" aria-label="<?php bloginfo( 'name' ); ?> — <?php esc_attr_e( 'Go to homepage', 'bellman-ng' ); ?>">
						<?php
						$logo_path = BELLMAN_DIR . '/assets/images/logo.svg';
						if ( file_exists( $logo_path ) ) {
							// phpcs:ignore WordPress.Security.EscapeOutput — SVG file is theme-controlled
							echo file_get_contents( $logo_path );
						}
						?>
					</a>
					<p class="footer-brand__tagline">
						<?php echo esc_html( get_bloginfo( 'description' ) ?: __( 'Breaking stories. Building understanding.', 'bellman-ng' ) ); ?>
					</p>
				</div>

				<!-- Sections nav -->
				<nav class="footer-nav" aria-label="<?php esc_attr_e( 'Footer sections', 'bellman-ng' ); ?>">
					<h3 class="footer-nav__heading"><?php esc_html_e( 'Sections', 'bellman-ng' ); ?></h3>
					<?php
					wp_nav_menu( [
						'theme_location' => 'footer',
						'menu_class'     => 'footer-nav__list',
						'container'      => false,
						'depth'          => 1,
						'fallback_cb'    => function() {
							echo '<ul class="footer-nav__list">';
							$cats = get_categories( [ 'number' => 6, 'hide_empty' => true ] );
							foreach ( $cats as $cat ) {
								printf(
									'<li><a href="%s">%s</a></li>',
									esc_url( get_category_link( $cat->term_id ) ),
									esc_html( $cat->name )
								);
							}
							echo '</ul>';
						},
					] );
					?>
				</nav>

				<!-- About column -->
				<div class="footer-nav">
					<h3 class="footer-nav__heading"><?php esc_html_e( 'About', 'bellman-ng' ); ?></h3>
					<ul class="footer-nav__list">
						<li><a href="<?php echo esc_url( home_url( '/about' ) ); ?>"><?php esc_html_e( 'About Us', 'bellman-ng' ); ?></a></li>
						<li><a href="<?php echo esc_url( home_url( '/editorial-policy' ) ); ?>"><?php esc_html_e( 'Editorial Policy', 'bellman-ng' ); ?></a></li>
						<li><a href="<?php echo esc_url( home_url( '/advertise' ) ); ?>"><?php esc_html_e( 'Advertise', 'bellman-ng' ); ?></a></li>
						<li><a href="<?php echo esc_url( home_url( '/contact' ) ); ?>"><?php esc_html_e( 'Contact', 'bellman-ng' ); ?></a></li>
						<li><a href="<?php echo esc_url( home_url( '/careers' ) ); ?>"><?php esc_html_e( 'Careers', 'bellman-ng' ); ?></a></li>
					</ul>
				</div>

				<!-- Legal column -->
				<div class="footer-nav">
					<h3 class="footer-nav__heading"><?php esc_html_e( 'Legal', 'bellman-ng' ); ?></h3>
					<ul class="footer-nav__list">
						<li><a href="<?php echo esc_url( home_url( '/privacy-policy' ) ); ?>"><?php esc_html_e( 'Privacy Policy', 'bellman-ng' ); ?></a></li>
						<li><a href="<?php echo esc_url( home_url( '/terms' ) ); ?>"><?php esc_html_e( 'Terms of Use', 'bellman-ng' ); ?></a></li>
						<li><a href="<?php echo esc_url( home_url( '/cookie-policy' ) ); ?>"><?php esc_html_e( 'Cookie Policy', 'bellman-ng' ); ?></a></li>
						<li><a href="<?php echo esc_url( home_url( '/corrections' ) ); ?>"><?php esc_html_e( 'Corrections', 'bellman-ng' ); ?></a></li>
					</ul>
				</div>

			</div><!-- .footer-grid -->

			<div class="footer-bottom">
				<p class="footer-bottom__copy">
					&copy; <?php echo esc_html( date( 'Y' ) ); ?>
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php bloginfo( 'name' ); ?></a>.
					<?php esc_html_e( 'All rights reserved.', 'bellman-ng' ); ?>
				</p>

				<!-- Social links -->
				<div class="footer-social">
					<a href="#" rel="noopener noreferrer" target="_blank" aria-label="Twitter / X">
						<svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-4.714-6.231-5.401 6.231H2.742l7.727-8.843L1.254 2.25H8.08l4.261 5.636 5.902-5.636zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
					</a>
					<a href="#" rel="noopener noreferrer" target="_blank" aria-label="Facebook">
						<svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
					</a>
					<a href="#" rel="noopener noreferrer" target="_blank" aria-label="Instagram">
						<svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
					</a>
					<a href="#" rel="noopener noreferrer" target="_blank" aria-label="YouTube">
						<svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
					</a>
				</div>
			</div>

		</div>
	</footer>

</div><!-- #page -->

<?php wp_footer(); ?>
</body>
</html>

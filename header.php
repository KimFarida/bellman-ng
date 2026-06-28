<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<!-- Apply saved theme before CSS loads to prevent flash -->
	<script>(function(){var t=localStorage.getItem('bellman-theme');if(t)document.documentElement.setAttribute('data-theme',t);}());</script>
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link" href="#main-content"><?php esc_html_e( 'Skip to main content', 'bellman-ng' ); ?></a>

<div id="page">

	<header class="site-header" role="banner">

		<?php get_template_part( 'template-parts/breaking-news' ); ?>

		<!-- Masthead: logo left, utility controls right -->
		<div class="site-masthead">
			<div class="container site-masthead__inner">

				<!-- Logo — left anchor, first thing eyes land on -->
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="site-logo" rel="home" aria-label="<?php bloginfo( 'name' ); ?> — <?php esc_attr_e( 'Go to homepage', 'bellman-ng' ); ?>">
					<?php
					$logo_path = BELLMAN_DIR . '/assets/images/logo.svg';
					if ( file_exists( $logo_path ) ) {
						// phpcs:ignore WordPress.Security.EscapeOutput — SVG file is theme-controlled
						echo file_get_contents( $logo_path );
					} else {
						echo '<span class="site-title">' . esc_html( get_bloginfo( 'name' ) ) . '</span>';
					}
					?>
				</a>

				<!-- Right: date (secondary) + utility controls -->
				<div class="site-masthead__right">
					<time class="site-masthead__date" datetime="<?php echo esc_attr( date( 'Y-m-d' ) ); ?>">
						<?php echo esc_html( date_i18n( 'l, F j, Y' ) ); ?>
					</time>

					<!-- Thin divider -->
					<span class="site-masthead__divider" aria-hidden="true"></span>

					<!-- Dark mode toggle -->
					<button
						class="theme-toggle"
						id="theme-toggle"
						aria-label="<?php esc_attr_e( 'Switch to dark mode', 'bellman-ng' ); ?>"
					>
						<!-- Moon: shown in light mode -->
						<svg class="theme-toggle__icon theme-toggle__icon--moon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
						<!-- Sun: shown in dark mode -->
						<svg class="theme-toggle__icon theme-toggle__icon--sun" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="display:none"><circle cx="12" cy="12" r="5"/><line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/><line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/></svg>
					</button>

					<button
						class="search-toggle"
						aria-controls="site-search"
						aria-expanded="false"
						aria-label="<?php esc_attr_e( 'Toggle search', 'bellman-ng' ); ?>"
					>
						<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
							<circle cx="11" cy="11" r="8"/>
							<line x1="21" y1="21" x2="16.65" y2="16.65"/>
						</svg>
					</button>
				</div>

			</div>

			<!-- Search form (revealed by JS) -->
			<div id="site-search" class="search-form container" role="search" aria-label="<?php esc_attr_e( 'Site search', 'bellman-ng' ); ?>">
				<?php get_search_form(); ?>
			</div>
		</div>

		<!-- Primary navigation -->
		<nav class="site-nav" id="site-navigation" aria-label="<?php esc_attr_e( 'Primary', 'bellman-ng' ); ?>">
			<div class="container site-nav__inner">

				<div class="site-nav__menu-wrapper">
					<?php
					wp_nav_menu( [
						'theme_location' => 'primary',
						'menu_class'     => 'site-nav__menu',
						'container'      => false,
						'fallback_cb'    => 'bellman_nav_fallback',
					] );
					?>
				</div>

				<!-- MENU drawer trigger — always visible, Guardian-style -->
				<button
					class="nav-menu-btn"
					id="nav-menu-btn"
					aria-controls="nav-drawer"
					aria-expanded="false"
					aria-label="<?php esc_attr_e( 'Open all sections', 'bellman-ng' ); ?>"
				>
					<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" aria-hidden="true">
						<line x1="3" y1="6"  x2="21" y2="6"/>
						<line x1="3" y1="12" x2="21" y2="12"/>
						<line x1="3" y1="18" x2="21" y2="18"/>
					</svg>
					<span><?php esc_html_e( 'MENU', 'bellman-ng' ); ?></span>
				</button>

			</div>

			<!-- All-sections drawer -->
			<div class="nav-drawer" id="nav-drawer" aria-hidden="true">
				<div class="container nav-drawer__inner">
					<p class="nav-drawer__label"><?php esc_html_e( 'All Sections', 'bellman-ng' ); ?></p>
					<ul class="nav-drawer__list">
						<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'bellman-ng' ); ?></a></li>
						<?php
						$all_cats = get_categories( [ 'hide_empty' => true, 'orderby' => 'name', 'order' => 'ASC' ] );
						foreach ( $all_cats as $cat ) :
						?>
							<li><a href="<?php echo esc_url( get_category_link( $cat->term_id ) ); ?>"><?php echo esc_html( $cat->name ); ?></a></li>
						<?php endforeach; ?>
					</ul>
				</div>
			</div>

		</nav>

	</header><!-- .site-header -->

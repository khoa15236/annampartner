<!DOCTYPE html>
<html <?php language_attributes(); ?> data-theme="<?php echo esc_attr( annam_get_saved_theme() ); ?>">
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta name="description" content="<?php bloginfo('description'); ?>">
	<script>
	/* ── ANNAM LANGUAGE MANAGER ─────────────────────────────────────────────
	 * Manages the VN/EN button. Calls the real doGTranslate() from the
	 * GTranslate plugin. Because that script loads asynchronously, we poll
	 * every 200 ms until the function is available, then fire the translation.
	 * UI feedback (active state, sliding highlight) is applied instantly.
	 * ─────────────────────────────────────────────────────────────────────── */
	(function () {
		window.annamLang = {
			_pending : null,
			_timer   : null,

			setLang: function (langPair) {
				var targetLang = langPair.split('|')[1];
				var langCode   = (targetLang === 'vi') ? 'vn' : 'en';

				/* 1. Update UI immediately */
				var buttons = document.querySelectorAll('.lang-btn');
				buttons.forEach(function (btn) {
					btn.classList.toggle('active', btn.getAttribute('data-lang') === langCode);
				});
				var hl  = document.getElementById('lang-highlight');
				var act = document.querySelector('.lang-btn.active');
				if (hl && act) {
					hl.style.width     = act.offsetWidth + 'px';
					hl.style.transform = 'translateX(' + act.offsetLeft + 'px)';
				}

				/* 2. Persist choice in cookie */
				document.cookie = 'annam_lang=' + langCode + '; path=/; max-age=31536000; SameSite=Lax';

				/* 3. Queue translation call — will retry until plugin is ready */
				this._pending = langPair;
				if (this._timer) clearInterval(this._timer);
				this._timer = setInterval(function () {
					if (typeof doGTranslate === 'function') {
						clearInterval(window.annamLang._timer);
						window.annamLang._timer = null;
						doGTranslate(window.annamLang._pending);
						window.annamLang._pending = null;
					}
				}, 200);
			}
		};
	}());
	</script>
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<?php if ( is_front_page() ) : ?>
<!-- Loading Page (front page only — other pages skip this to avoid extra delay) -->
<div class="loading-page" id="loading-page">
	<div class="loading-content">
		<div class="loading-logo">
			<svg width="80" height="80" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
				<path d="M50 10 L90 30 L90 70 L50 90 L10 70 L10 30 Z" stroke="url(#loadingGradient)" stroke-width="2" fill="none" class="loading-hexagon"/>
				<path d="M50 10 L90 30 L90 70 L50 90 L10 70 L10 30 Z" stroke="url(#loadingGradient)" stroke-width="1" fill="none" class="loading-hexagon loading-hexagon-outer"/>
				<defs>
					<linearGradient id="loadingGradient" x1="0%" y1="0%" x2="100%" y2="100%">
						<stop offset="0%" style="stop-color:#b8922a"/>
						<stop offset="100%" style="stop-color:#e8d676"/>
					</linearGradient>
				</defs>
			</svg>
		</div>
		<div class="loading-text">ANNAM PARTNERS</div>
		<div class="loading-tagline">FROM VISION TO VALUE</div>
		<div class="loading-bar">
			<div class="loading-progress" id="loading-progress"></div>
		</div>
		<div class="loading-percent" id="loading-percent">0%</div>
	</div>
</div>
<?php endif; ?>

<!-- Scroll Progress Bar -->
<div class="scroll-progress" id="scroll-progress"></div>

<!-- ──────────────────────────────────────────────────────────────
     SITE HEADER
 ────────────────────────────────────────────────────────────── -->
<header class="site-header" id="site-header">
	<div class="container header-inner">

		<!-- ▌Logo -->
		<a href="<?php echo esc_url( home_url('/') ); ?>" class="header-logo" rel="home">
			<?php if ( has_custom_logo() ) : ?>
				<?php the_custom_logo(); ?>
			<?php else : ?>
				<img src="<?php echo esc_url( get_template_directory_uri() . '/image/logo.svg' ); ?>"
				     alt="<?php bloginfo('name'); ?>"
				     width="40" height="40" loading="eager">
				<div class="logo-wordmark notranslate">
					<div class="logo-name">Annam Partners</div>
					<div class="logo-tag">From Vision to Value</div>
				</div>
			<?php endif; ?>
		</a>

		<!-- ▌Primary Navigation (desktop) -->
		<nav class="header-nav" role="navigation" aria-label="Primary">
			<?php
			// The header is intentionally curated rather than driven by whatever
			// happens to be assigned to the "primary" menu location in wp-admin.
			// With 11 published pages, a flat WP menu crams the header full-width
			// and forces the hamburger to appear even on desktop — so instead we
			// always group the 4 secondary pages into 2 dropdowns, keeping the
			// header to a clean 7 top-level items at every screen size.
			global $annam_nav_pages;
			$annam_nav_pages = array(
				array(
					'path'  => '/',
					'label' => 'Trang chủ',
				),
				array(
					'path'     => '/gioi-thieu',
					'label'    => 'Giới thiệu',
					'children' => array(
						array( 'path' => '/lanh-dao', 'label' => 'Ban lãnh đạo' ),
						array( 'path' => '/quy-trinh', 'label' => 'Quy trình' ),
					),
				),
				array(
					'path'  => '/dich-vu',
					'label' => 'Dịch vụ',
				),
				array(
					'path'  => '/nang-luc',
					'label' => 'Năng lực',
				),
				array(
					'path'     => '/du-an',
					'label'    => 'Dự án',
					'children' => array(
						array( 'path' => '/thanh-tuu', 'label' => 'Thành tựu' ),
						array( 'path' => '/thu-vien', 'label' => 'Thư viện' ),
					),
				),
				array(
					'path'  => '/blog',
					'label' => 'Blog',
				),
				array(
					'path'  => '/lien-he',
					'label' => 'Liên hệ',
				),
			);

			$current_path = trailingslashit( parse_url( get_permalink(), PHP_URL_PATH ) );

			echo '<ul class="nav-list"><span class="nav-indicator" id="nav-indicator"></span>';
			foreach ( $annam_nav_pages as $page ) {
				$has_children = ! empty( $page['children'] );
				$is_current   = $current_path === trailingslashit( $page['path'] );

				if ( ! $is_current && $has_children ) {
					foreach ( $page['children'] as $child ) {
						if ( $current_path === trailingslashit( $child['path'] ) ) {
							$is_current = true;
							break;
						}
					}
				}

				$li_class = trim( ( $is_current ? 'current-menu-item ' : '' ) . ( $has_children ? 'has-dropdown' : '' ) );

				printf( '<li class="%s">', esc_attr( $li_class ) );
				printf( '<a href="%s">%s', esc_url( home_url( $page['path'] ) ), esc_html( $page['label'] ) );
				if ( $has_children ) {
					echo '<svg class="dropdown-caret" width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 9l6 6 6-6"/></svg>';
				}
				echo '</a>';

				if ( $has_children ) {
					echo '<ul class="sub-menu">';
					foreach ( $page['children'] as $child ) {
						printf(
							'<li><a href="%s">%s</a></li>',
							esc_url( home_url( $child['path'] ) ),
							esc_html( $child['label'] )
						);
					}
					echo '</ul>';
				}
				echo '</li>';
			}
			echo '</ul>';
			?>
		</nav>

		<!-- ▌Header Actions -->
		<div class="header-actions">

			<!-- Dark / Light toggle -->
			<button id="btn-theme" class="btn-theme" aria-label="Toggle theme" title="Chuyển giao diện">
				<!-- Sun (shown in dark mode) -->
				<svg class="icon-sun" viewBox="0 0 24 24" aria-hidden="true">
					<path d="M12 16a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm0 2a1 1 0 0 1 1 1v1a1 1 0 1 1-2 0v-1a1 1 0 0 1 1-1Zm0-14a1 1 0 0 1 1 1v1a1 1 0 1 1-2 0V5a1 1 0 0 1 1-1Zm8 7a1 1 0 0 1 0 2h-1a1 1 0 1 1 0-2h1Zm-14 0a1 1 0 0 1 0 2H5a1 1 0 1 1 0-2h1Zm11.07-5.07a1 1 0 0 1 0 1.414l-.707.707a1 1 0 1 1-1.414-1.414l.707-.707a1 1 0 0 1 1.414 0ZM7.05 16.95a1 1 0 0 1 0 1.414l-.707.707a1 1 0 1 1-1.414-1.414l.707-.707a1 1 0 0 1 1.414 0Zm12.314 1.414a1 1 0 0 1-1.414 0l-.707-.707a1 1 0 1 1 1.414-1.414l.707.707a1 1 0 0 1 0 1.414ZM7.757 6.343a1 1 0 0 1-1.414 0l-.707-.707A1 1 0 1 1 7.05 4.222l.707.707a1 1 0 0 1 0 1.414Z"/>
				</svg>
				<!-- Moon (shown in light mode) -->
				<svg class="icon-moon" viewBox="0 0 24 24" aria-hidden="true">
					<path d="M21 12.79A9 9 0 1 1 11.21 3a7 7 0 0 0 9.79 9.79Z"/>
				</svg>
			</button>

			<!-- VN / EN Language switcher -->
			<div class="lang-switcher notranslate" role="group" aria-label="Language">
				<span class="lang-highlight" id="lang-highlight"></span>
				<?php
				/**
				 * GTranslate: call its native doGTranslate() JS function
				 * directly on click instead of relying on the [gt-link]
				 * shortcode being detected server-side.
				 *
				 * doGTranslate('vi|xx') is the same function GTranslate's
				 * own widget links call internally; it swaps the page
				 * language in place via the widget's translate frame —
				 * no full page reload. It requires the GTranslate plugin
				 * to be active.
				 *
				 * Active-state is restored from Google's own "googtrans"
				 * cookie (format "/vi/en") so a page refresh keeps the
				 * correct button highlighted.
				 */
				$current_lang = ( isset( $_COOKIE['googtrans'] ) && strpos( $_COOKIE['googtrans'], '/en' ) !== false ) ? 'en' : 'vn';
				$vn_cls = $current_lang === 'vn' ? 'lang-btn active' : 'lang-btn';
				$en_cls = $current_lang === 'en' ? 'lang-btn active' : 'lang-btn';
				?>
				<button type="button" class="<?php echo esc_attr( $vn_cls ); ?>" data-lang="vn" id="lang-vn" onclick="window.annamLang.setLang('vi|vi')">VN</button>
				<button type="button" class="<?php echo esc_attr( $en_cls ); ?>" data-lang="en" id="lang-en" onclick="window.annamLang.setLang('vi|en')">EN</button>
			</div>

			<!-- Mobile Hamburger -->
			<button class="btn-hamburger" id="btn-hamburger" aria-label="Open menu" aria-expanded="false" aria-controls="mobile-nav">
				<span></span>
				<span></span>
				<span></span>
			</button>
		</div>

	</div><!-- .header-inner -->
</header>

<!-- ──────────────────────────────────────────────────────────────
     MOBILE NAVIGATION DRAWER
 ────────────────────────────────────────────────────────────── -->
<div class="mobile-nav-overlay" id="mobile-nav-overlay" aria-hidden="true"></div>

<nav class="mobile-nav-drawer" id="mobile-nav" aria-label="Mobile navigation" aria-hidden="true">
	<?php
	global $annam_nav_pages;
	foreach ( $annam_nav_pages as $page ) {
		printf(
			'<a href="%s">%s</a>',
			esc_url( home_url( $page['path'] ) ),
			esc_html( $page['label'] )
		);
		if ( ! empty( $page['children'] ) ) {
			foreach ( $page['children'] as $child ) {
				printf(
					'<a href="%s" class="mobile-nav-sub">%s</a>',
					esc_url( home_url( $child['path'] ) ),
					esc_html( $child['label'] )
				);
			}
		}
	}
	?>

	<div class="mobile-nav-actions">
		<a href="<?php echo esc_url( home_url('/lien-he') ); ?>" class="cta-btn primary" style="font-size:0.7rem; padding:11px 22px;">
			<?php echo esc_html( annam_t('Liên hệ ngay') ); ?>
		</a>
	</div>
</nav>

<main id="main" class="site-main" style="padding-top: 76px; min-height: 80vh;">

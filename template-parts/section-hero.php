<?php
/**
 * Theme Hero Section Template Part
 *
 * @package Annam_Partners
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

$page_id = get_queried_object_id();
?>

<section class="hero-section">
	<!-- Premium Animated Background Layers -->
	<div class="hero-aurora-bg"></div>
	<div class="hero-gradient-mesh"></div>
	<div class="hero-noise-texture"></div>
	
	<!-- Floating Glowing Orbs -->
	<div class="hero-orb hero-orb-1"></div>
	<div class="hero-orb hero-orb-2"></div>
	<div class="hero-orb hero-orb-3"></div>
	
	<!-- Subtle Particles -->
	<div class="hero-particles"></div>
	
	<!-- Banner Slider -->
	<!-- NOTE: replace these Unsplash placeholder photos with real Annam Partners photography before launch -->
	<div class="hero-banner-slider">
		<div class="banner-slide active">
			<div class="banner-slide-bg" style="background-image: url('https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80');"></div>
		</div>
		<div class="banner-slide">
			<div class="banner-slide-bg" style="background-image: url('https://images.unsplash.com/photo-1460925895917-afdab827c52f?ixlib=rb-4.0.3&auto=format&fit=crop&w=2015&q=80');"></div>
		</div>
		<div class="banner-slide">
			<div class="banner-slide-bg" style="background-image: url('https://images.unsplash.com/photo-1497366216548-37526070297c?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80');"></div>
		</div>
		<div class="banner-slide">
			<div class="banner-slide-bg" style="background-image: url('https://images.unsplash.com/photo-1521737604893-d14cc237f11d?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80');"></div>
		</div>
		<div class="banner-slide">
			<div class="banner-slide-bg" style="background-image: url('https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80');"></div>
		</div>
		<div class="banner-slide">
			<div class="banner-slide-bg" style="background-image: url('https://images.unsplash.com/photo-1441986300917-64674bd600d8?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80');"></div>
		</div>
		<div class="banner-slide">
			<div class="banner-slide-bg" style="background-image: url('https://images.unsplash.com/photo-1449157291145-7efd050a4d0e?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80');"></div>
		</div>
		<div class="banner-slide">
			<div class="banner-slide-bg" style="background-image: url('https://images.unsplash.com/photo-1507679799987-c73779587ccf?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80');"></div>
		</div>

		<!-- Navigation Arrows -->
		<button class="slider-nav slider-prev" aria-label="Previous slide">
			<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 18l-6-6 6-6"/></svg>
		</button>
		<button class="slider-nav slider-next" aria-label="Next slide">
			<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 18l6-6-6-6"/></svg>
		</button>

		<!-- Bullet Indicators (each with an autoplay progress fill) -->
		<div class="slider-dots">
			<button class="slider-dot active" data-slide="0" aria-label="Go to slide 1"><span class="slider-dot-fill"></span></button>
			<button class="slider-dot" data-slide="1" aria-label="Go to slide 2"><span class="slider-dot-fill"></span></button>
			<button class="slider-dot" data-slide="2" aria-label="Go to slide 3"><span class="slider-dot-fill"></span></button>
			<button class="slider-dot" data-slide="3" aria-label="Go to slide 4"><span class="slider-dot-fill"></span></button>
			<button class="slider-dot" data-slide="4" aria-label="Go to slide 5"><span class="slider-dot-fill"></span></button>
			<button class="slider-dot" data-slide="5" aria-label="Go to slide 6"><span class="slider-dot-fill"></span></button>
			<button class="slider-dot" data-slide="6" aria-label="Go to slide 7"><span class="slider-dot-fill"></span></button>
			<button class="slider-dot" data-slide="7" aria-label="Go to slide 8"><span class="slider-dot-fill"></span></button>
		</div>
	</div>
	
	<!-- Enhanced Background with Multiple Layers -->
	<div class="hexagon-bg" style="background-image: url('<?php echo esc_url( get_template_directory_uri() . '/image/hexagon-pattern.svg' ); ?>'); opacity: 0.08;"></div>
	<div class="hero-gradient-overlay"></div>
	
	<div class="container">
		<div class="hero-box">
			<!-- Enhanced Animated AP Logo Graphic -->
			<div class="ap-animate-logo">
				<svg class="ap-logo-graphic" viewBox="0 0 100 100" width="140" height="140">
					<!-- Decorative Circle Background -->
					<circle cx="50" cy="50" r="45" fill="none" stroke="rgba(201, 166, 103, 0.3)" stroke-width="1" />
					<circle cx="50" cy="50" r="38" fill="none" stroke="rgba(201, 166, 103, 0.2)" stroke-width="0.5" />
					
					<!-- Left Wing Group (White Part) -->
					<g class="ap-wing ap-wing-left" style="fill: #FFFFFF;">
						<path d="M 15 20 L 45 20 L 35 60 L 5 60 Z" />
						<path d="M 23 65 L 53 65 L 47 90 L 17 90 Z" opacity="0.85" />
					</g>
					<!-- Right Wing Group (Gold Part) -->
					<g class="ap-wing ap-wing-right" style="fill: #C9A667;">
						<path d="M 50 20 L 80 20 L 90 60 L 60 60 Z" />
						<path d="M 58 65 L 88 65 L 82 90 L 52 90 Z" opacity="0.85" />
					</g>
				</svg>
			</div>

			<!-- Enhanced Typography -->
			<div class="hero-title-wrapper">
				<h1><?php echo esc_html( annam_field( $page_id, 'hero_01', 'ANNAM PARTNERS' ) ); ?></h1>
				<div class="hero-divider"></div>
			</div>
			<p class="hero-tagline"><?php echo esc_html( annam_field( $page_id, 'hero_02', 'FROM VISION TO VALUE' ) ); ?></p>
			
			<div class="btn-group">
				<a href="<?php echo esc_url( home_url( '/lien-he' ) ); ?>" class="cta-btn primary">
					<?php echo esc_html( annam_field( $page_id, 'hero_03', 'Hợp tác ngay' ) ); ?>
					<svg width="12" height="12" viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7" stroke="currentColor" stroke-width="2.5" fill="none" stroke-linecap="round" stroke-linejoin="round"/></svg>
				</a>
				<a href="<?php echo esc_url( home_url( '/dich-vu' ) ); ?>" class="cta-btn ghost">
					<?php echo esc_html( annam_field( $page_id, 'hero_04', 'Tìm hiểu dịch vụ' ) ); ?>
				</a>
			</div>
		</div>
	</div>

	<!-- Scroll Indicator — anchored to the section itself (not the text box)
	     so its vertical position never drifts into the slider dots below -->
	<div class="scroll-indicator">
		<div class="scroll-line"></div>
		<span class="scroll-text"><?php echo esc_html( annam_field( $page_id, 'hero_05', 'Cuộn xuống' ) ); ?></span>
	</div>
</section>

<?php
/**
 * Template Name: Đối Tác (Partners List)
 *
 * @package Annam_Partners
 */

get_header();

$page_id = get_queried_object_id();
?>

<!-- 1. Header Banner -->
<div class="page-banner">
	<!-- Banner Slider -->
	<div class="hero-banner-slider">
		<div class="banner-slide active" style="background-image: url('https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80');"></div>
		<div class="banner-slide" style="background-image: url('https://images.unsplash.com/photo-1460925895917-afdab827c52f?ixlib=rb-4.0.3&auto=format&fit=crop&w=2015&q=80');"></div>
		
		<!-- Navigation Arrows -->
		<button class="slider-nav slider-prev" aria-label="Previous slide">
			<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 18l-6-6 6-6"/></svg>
		</button>
		<button class="slider-nav slider-next" aria-label="Next slide">
			<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 18l6-6-6-6"/></svg>
		</button>
		
		<!-- Bullet Indicators -->
		<div class="slider-dots">
			<button class="slider-dot active" data-slide="0" aria-label="Go to slide 1"></button>
			<button class="slider-dot" data-slide="1" aria-label="Go to slide 2"></button>
		</div>
	</div>
	
	<div class="hexagon-bg" style="background-image: url('<?php echo esc_url( get_template_directory_uri() . '/image/hexagon-pattern.svg' ); ?>');"></div>
	<div class="banner-glow-circle-1"></div>
	<div class="banner-glow-circle-2"></div>
	<div class="container page-banner-container">
		<div class="glass-banner-card fade-up" style="max-width: 600px; padding: 40px;">
			<span class="eyebrow"><?php echo esc_html( annam_field( $page_id, 'doitac_01', 'ĐỒNG HÀNH HIỆU QUẢ' ) ); ?></span>
			<h1 style="margin: 0;"><?php echo esc_html( annam_field( $page_id, 'doitac_02', 'Mạng lưới đối tác' ) ); ?></h1>
		</div>
	</div>
</div>

<!-- 2. Grid listing CPT doi_tac -->
<section class="section-padding" style="background-color: var(--bg-main);">
	<div class="container">
		<div class="section-title-wrap fade-up">
			<span class="eyebrow"><?php echo esc_html( annam_field( $page_id, 'doitac_03', 'LIÊN MINH KHÁCH HÀNG' ) ); ?></span>
			<h2 class="section-title"><?php echo esc_html( annam_field( $page_id, 'doitac_04', 'Doanh nghiệp tiêu biểu' ) ); ?></h2>
			<p class="section-desc">
				<?php echo esc_html( annam_field( $page_id, 'doitac_05', 'Chúng tôi tự hào đồng hành cùng các tập đoàn kinh tế tư nhân, liên bang và các quỹ đầu tư tài chính mạo hiểm lớn vận hành dòng vốn.' ) ); ?>
			</p>
		</div>

		<div class="partner-logo-grid fade-up" style="margin-top: 60px;">
			<?php
			$partner_query = new WP_Query( array(
				'post_type'      => 'doi_tac',
				'posts_per_page' => -1, // List all partners
				'post_status'    => 'publish',
			) );

			if ( $partner_query->have_posts() ) {
				while ( $partner_query->have_posts() ) {
					$partner_query->the_post();
					$link = get_post_meta( get_the_ID(), 'link', true );
					$has_link = ! empty( $link );
					
					echo $has_link ? '<a href="' . esc_url( $link ) . '" class="partner-logo-item" target="_blank" rel="noopener noreferrer">' : '<div class="partner-logo-item">';
					
					if ( has_post_thumbnail() ) {
						the_post_thumbnail( 'thumbnail' );
					} else {
						echo '<span style="font-family: var(--font-eyebrow); font-size: 0.75rem; font-weight:700; color:var(--text-muted);">' . get_the_title() . '</span>';
					}

					echo $has_link ? '</a>' : '</div>';
				}
				wp_reset_postdata();
			} else {
				// Fallback layout grid
				for ( $i = 1; $i <= 10; $i ++ ) {
					?>
					<div class="partner-logo-item fade-up">
						<span style="font-family: var(--font-eyebrow); font-size: 0.75rem; font-weight:700; color:var(--text-muted); text-transform: uppercase;">PARTNER CLIENT 0<?php echo $i; ?></span>
					</div>
					<?php
				}
			}
			?>
		</div>
	</div>
</section>

<!-- 3. CTA Option -->
<?php get_template_part( 'template-parts/section-cta' ); ?>

<?php
get_footer();

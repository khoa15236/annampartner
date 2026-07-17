<?php
/**
 * Template Name: Lãnh Đạo (Leadership)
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
		<div class="banner-slide active" style="background-image: url('https://images.unsplash.com/photo-1560472354-b33ff0c44a43?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80');"></div>
		<div class="banner-slide" style="background-image: url('https://images.unsplash.com/photo-1554224155-8d04cb21cd6c?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80');"></div>
		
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
			<span class="eyebrow"><?php echo esc_html( annam_field( $page_id, 'lanhdao_01', 'ĐỘI NGŨ CHUYÊN GIA' ) ); ?></span>
			<h1 style="margin: 0;"><?php echo esc_html( annam_field( $page_id, 'lanhdao_02', 'Ban điều hành' ) ); ?></h1>
		</div>
	</div>
</div>

<!-- 2. Hierarchical Grid Section -->
<section class="section-padding" style="background-color: var(--bg-main);">
	<div class="container">
		<div class="section-title-wrap fade-up">
			<span class="eyebrow"><?php echo esc_html( annam_field( $page_id, 'lanhdao_03', 'BAN LÃNH ĐẠO' ) ); ?></span>
			<h2 class="section-title"><?php echo esc_html( annam_field( $page_id, 'lanhdao_04', 'Kiến tạo bởi tinh hoa điều hành' ) ); ?></h2>
			<p class="section-desc">
				<?php echo esc_html( annam_field( $page_id, 'lanhdao_05', 'Hội tụ các bộ óc tài chính và quản trị dày dặn kinh nghiệm thực tế xúc tiến liên kết đầu tư.' ) ); ?>
			</p>
		</div>

		<div class="leadership-staggered">
			<?php
			// Query leaders from Custom Post Type ordered by hierarchy weight (thu_tu)
			$leadership_query = new WP_Query( array(
				'post_type'      => 'lanh_dao',
				'post_status'    => 'publish',
				'meta_key'       => 'thu_tu',
				'orderby'        => 'meta_value_num',
				'order'          => 'ASC',
				'posts_per_page' => -1,
			) );

			$chairmen  = array();
			$directors = array();

			if ( $leadership_query->have_posts() ) {
				while ( $leadership_query->have_posts() ) {
					$leadership_query->the_post();
					$thu_tu = (int) get_post_meta( get_the_ID(), 'thu_tu', true );
					if ( 1 === $thu_tu ) {
						$chairmen[] = get_post();
					} else {
						$directors[] = get_post();
					}
				}
				wp_reset_postdata();
				
				// Output Chairman Spot (Centered row)
				if ( ! empty( $chairmen ) ) {
					echo '<div class="leader-row-top">';
					foreach ( $chairmen as $chair_post ) {
						setup_postdata( $GLOBALS['post'] =& $chair_post );
						get_template_part( 'template-parts/section-leadership-card', null, array( 'type' => 'chairman' ) );
					}
					echo '</div>';
				}

				// Output subordinate Directors (Staggered grid)
				if ( ! empty( $directors ) ) {
					echo '<div class="leader-row-bottom">';
					foreach ( $directors as $dir_post ) {
						setup_postdata( $GLOBALS['post'] =& $dir_post );
						get_template_part( 'template-parts/section-leadership-card' );
					}
					echo '</div>';
				}
				wp_reset_postdata();

			} else {
				// Mockup fallback: 1 Chairman and 2 Directors for visual preview
				?>
				<!-- Centered Top Chairman -->
				<div class="leader-row-top">
					<div class="leader-card chairman fade-up">
						<div class="leader-thumb-wrapper">
							<div class="leader-inner-border">
								<img class="leader-img" src="https://images.unsplash.com/photo-1560250097-0b93528c311a?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="<?php echo esc_attr( annam_field( $page_id, 'lanhdao_06', 'Lê Hoàng Hải' ) ); ?>" style="height: 480px; object-fit: cover;" />
								<div class="leader-slide-reveal">
									<h5 class="reveal-title"><?php echo esc_html( annam_field( $page_id, 'lanhdao_07', 'Kinh nghiệm' ) ); ?></h5>
									<p class="reveal-desc"><?php echo esc_html( annam_field( $page_id, 'lanhdao_08', 'Hơn 22 năm hoạt động chuyên sâu trong lĩnh vực đầu tư tài chính mạo hiểm, sáp nhập tài sản quốc gia tại thị trường Châu Á Thái Bình Dương.' ) ); ?></p>
									<h5 class="reveal-title"><?php echo esc_html( annam_field( $page_id, 'lanhdao_09', 'Thành tựu' ) ); ?></h5>
									<p class="reveal-desc" style="margin-bottom: 0;"><?php echo esc_html( annam_field( $page_id, 'lanhdao_10', 'Xúc tiến thành công dòng tài sản quốc gia vượt mốc 1.2 tỷ USD.' ) ); ?></p>
								</div>
							</div>
						</div>
						<div class="leader-bio">
							<h3 class="leader-name"><?php echo esc_html( annam_field( $page_id, 'lanhdao_11', 'Lê Hoàng Hải' ) ); ?></h3>
							<p class="leader-role"><?php echo esc_html( annam_field( $page_id, 'lanhdao_12', 'Chủ tịch HĐQT & Sáng lập' ) ); ?></p>
						</div>
					</div>
				</div>

				<!-- Staggered Subordinates -->
				<div class="leader-row-bottom">
					<!-- Director 1 -->
					<div class="leader-card fade-up">
						<div class="leader-thumb-wrapper">
							<div class="leader-inner-border">
								<img class="leader-img" src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="<?php echo esc_attr( annam_field( $page_id, 'lanhdao_13', 'Đặng Quốc Anh' ) ); ?>" style="height: 380px; object-fit: cover;" />
								<div class="leader-slide-reveal">
									<h5 class="reveal-title"><?php echo esc_html( annam_field( $page_id, 'lanhdao_14', 'Kinh nghiệm' ) ); ?></h5>
									<p class="reveal-desc"><?php echo esc_html( annam_field( $page_id, 'lanhdao_15', 'Nguyên Trưởng bộ phận cấu trúc vốn của quỹ HSBC Đông Nam Á, 15 năm làm việc tại Singapore và Hong Kong.' ) ); ?></p>
								</div>
							</div>
						</div>
						<div class="leader-bio">
							<h3 class="leader-name"><?php echo esc_html( annam_field( $page_id, 'lanhdao_16', 'Đặng Quốc Anh' ) ); ?></h3>
							<p class="leader-role"><?php echo esc_html( annam_field( $page_id, 'lanhdao_17', 'Giám đốc Điều hành vốn' ) ); ?></p>
						</div>
					</div>

					<!-- Director 2 -->
					<div class="leader-card fade-up">
						<div class="leader-thumb-wrapper">
							<div class="leader-inner-border">
								<img class="leader-img" src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="<?php echo esc_attr( annam_field( $page_id, 'lanhdao_18', 'Nguyễn Hương Giang' ) ); ?>" style="height: 380px; object-fit: cover;" />
								<div class="leader-slide-reveal">
									<h5 class="reveal-title"><?php echo esc_html( annam_field( $page_id, 'lanhdao_19', 'Kinh nghiệm' ) ); ?></h5>
									<p class="reveal-desc"><?php echo esc_html( annam_field( $page_id, 'lanhdao_20', 'Chuyên gia phân tích tài sản sáp nhập độc lập, thẩm định giao dịch bất động sản thương mại cao cấp với tổng giá trị xúc tiến vượt 300 triệu USD.' ) ); ?></p>
								</div>
							</div>
						</div>
						<div class="leader-bio">
							<h3 class="leader-name"><?php echo esc_html( annam_field( $page_id, 'lanhdao_21', 'Nguyễn Hương Giang' ) ); ?></h3>
							<p class="leader-role"><?php echo esc_html( annam_field( $page_id, 'lanhdao_22', 'Giám đốc M&A & Pháp lý' ) ); ?></p>
						</div>
					</div>
				</div>
				<?php
			}
			?>
		</div>
	</div>
</section>

<!-- 3. CTA Option -->
<?php get_template_part( 'template-parts/section-cta' ); ?>

<?php
get_footer();

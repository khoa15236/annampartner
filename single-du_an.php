<?php
/**
 * Single Project Template
 *
 * @package Annam_Partners
 */

get_header();

while ( have_posts() ) {
	the_post();

	// Fetch custom CPT metadata fields
	$quy_mo = get_post_meta( get_the_ID(), 'quy_mo', true );
	$dia_diem = get_post_meta( get_the_ID(), 'dia_diem', true );
	$vai_tro = get_post_meta( get_the_ID(), 'vai_tro', true );
	$ket_qua = get_post_meta( get_the_ID(), 'ket_qua', true );
	?>
	<article id="project-<?php the_ID(); ?>" <?php post_class(); ?>>
		
		<!-- 1. Luxury Banner -->
		<div class="single-project-hero">
			<div class="hexagon-bg" style="background-image: url('<?php echo esc_url( get_template_directory_uri() . '/image/hexagon-pattern.svg' ); ?>'); opacity: 0.04;"></div>
			<div class="container" style="position: relative; z-index: 5; text-align: center;">
				<span class="eyebrow" style="color: var(--color-gold);"><?php echo esc_html( annam_t( 'HỒ SƠ GIAO DỊCH CHUYÊN BIỆT' ) ); ?></span>
				<h1 style="color: #FFFFFF; font-family: var(--font-display); text-transform: uppercase; letter-spacing: 0.01em; margin-bottom: 20px; font-size: clamp(1.9rem, 5vw, 2.8rem);"><?php the_title(); ?></h1>
			</div>
		</div>

		<!-- 2. Specifications Bar -->
		<div class="container">
			<div class="project-meta-grid fade-up">
				<!-- Scale -->
				<div class="project-meta-box">
					<div class="project-meta-label"><?php echo esc_html( annam_t( 'Quy mô vốn' ) ); ?></div>
					<div class="project-meta-value"><?php echo ! empty( $quy_mo ) ? esc_html( $quy_mo ) : '--'; ?></div>
				</div>
				<!-- Location -->
				<div class="project-meta-box">
					<div class="project-meta-label"><?php echo esc_html( annam_t( 'Địa điểm' ) ); ?></div>
					<div class="project-meta-value"><?php echo ! empty( $dia_diem ) ? esc_html( $dia_diem ) : '--'; ?></div>
				</div>
				<!-- Role -->
				<div class="project-meta-box">
					<div class="project-meta-label"><?php echo esc_html( annam_t( 'Vai trò đại diện' ) ); ?></div>
					<div class="project-meta-value"><?php echo ! empty( $vai_tro ) ? esc_html( $vai_tro ) : '--'; ?></div>
				</div>
				<!-- Result -->
				<div class="project-meta-box">
					<div class="project-meta-label"><?php echo esc_html( annam_t( 'Kết quả thương vụ' ) ); ?></div>
					<div class="project-meta-value" style="font-size: 0.95rem; color: var(--text-main); font-weight: 500; font-family: var(--font-body);">
						<?php echo ! empty( $ket_qua ) ? esc_html( $ket_qua ) : '--'; ?>
					</div>
				</div>
			</div>
		</div>

		<!-- 3. Post Content -->
		<div class="project-content-area" style="background-color: var(--bg-main);">
			<div class="container" style="max-width: 800px; line-height: 1.85;">
				<?php if ( has_post_thumbnail() ) : ?>
					<div class="fade-up" style="margin-bottom: 45px; border-radius: 4px; overflow: hidden; box-shadow: var(--card-shadow); border: 1px solid var(--border-color);">
						<?php the_post_thumbnail( 'large', array( 'style' => 'width: 100%; height: auto;' ) ); ?>
					</div>
				<?php endif; ?>
				
				<div class="entry-content fade-up" style="color: var(--text-main);">
					<h3 style="font-family: var(--font-display); font-size: 1.85rem; text-transform: uppercase; margin-bottom: 20px; color: var(--text-accent);">
						<?php echo esc_html( annam_t( 'Tổng quan dự án & Bối cảnh tư vấn' ) ); ?>
					</h3>
					<?php the_content(); ?>
				</div>
				
				<div class="fade-up" style="margin-top: 60px; border-top: 1px solid var(--border-color); padding-top: 40px; display: flex; flex-wrap: wrap; gap: 16px; justify-content: space-between; align-items: center;">
					<a href="<?php echo esc_url( home_url( '/du-an' ) ); ?>" class="project-card-btn">
						&larr; <?php echo esc_html( annam_t( 'Quay về danh sách' ) ); ?>
					</a>
					<a href="<?php echo esc_url( home_url( '/lien-he' ) ); ?>" class="cta-btn primary" style="padding: 10px 24px;">
						<?php echo esc_html( annam_t( 'Yêu cầu tư vấn tương tự' ) ); ?>
					</a>
				</div>
			</div>
		</div>
	</article>
	<?php
}

get_footer();

<?php
/**
 * Theme CTA Section Template Part
 *
 * @package Annam_Partners
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

$page_id = get_queried_object_id();
?>

<section class="cta-section section-padding fade-up">
	<!-- Background photo: business partnership / deal-signing -->
	<div class="cta-bg-image" style="background-image: url('https://images.unsplash.com/photo-1752159684779-0639174cdfac?ixlib=rb-4.0.3&auto=format&fit=crop&w=2069&q=80');"></div>
	<div class="cta-overlay"></div>

	<!-- Hexagonal pattern vector background -->
	<div class="hexagon-bg" style="background-image: url('<?php echo esc_url( get_template_directory_uri() . '/image/hexagon-pattern.svg' ); ?>'); opacity: 0.06;"></div>
	
	<div class="container">
		<div class="cta-wrap" style="max-width: 800px; margin: 0 auto;">
			<span class="eyebrow" style="color: var(--color-gold-light);"><?php echo esc_html( annam_field( $page_id, 'cta_01', 'HỢP TÁC ĐẦU TƯ BỀN VỮNG' ) ); ?></span>
			<h2 style="color: #FFFFFF; font-family: var(--font-display);"><?php echo esc_html( annam_field( $page_id, 'cta_02', 'Đồng hành cùng ANNAM PARTNERS trên hành trình kiến tạo giá trị' ) ); ?></h2>
			<p>
				<?php echo esc_html( annam_field( $page_id, 'cta_03', 'Chúng tôi cam kết đồng hành lâu dài cùng doanh nghiệp, tối ưu hoá cấu trúc vốn, kết nối các nguồn tài chính và mở rộng tiềm lực liên doanh toàn cầu.' ) ); ?>
			</p>
			
			<div class="btn-group" style="justify-content: center;">
				<a href="<?php echo esc_url( home_url( '/lien-he' ) ); ?>" class="cta-btn primary">
					<?php echo esc_html( annam_field( $page_id, 'cta_04', 'Liên hệ tư vấn' ) ); ?>
					<svg width="12" height="12" viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7" stroke="currentColor" stroke-width="2.5" fill="none" stroke-linecap="round" stroke-linejoin="round"/></svg>
				</a>
				<a href="<?php echo esc_url( home_url( '/gioi-thieu' ) ); ?>" class="cta-btn ghost">
					<?php echo esc_html( annam_field( $page_id, 'cta_05', 'Về chúng tôi' ) ); ?>
				</a>
			</div>
		</div>
	</div>
</section>

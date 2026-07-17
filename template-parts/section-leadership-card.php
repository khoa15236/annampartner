<?php
/**
 * Theme Leadership Card Template Part
 *
 * @package Annam_Partners
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

// Retrieve post meta values
$chuc_vu = get_post_meta( get_the_ID(), 'chuc_vu', true );
$kinh_nghiem = get_post_meta( get_the_ID(), 'kinh_nghiem', true );
$thanh_tuu = get_post_meta( get_the_ID(), 'thanh_tuu', true );
$class_modifier = isset( $args['type'] ) ? $args['type'] : '';

$page_id = get_queried_object_id();
?>

<div class="leader-card <?php echo esc_attr( $class_modifier ); ?> fade-up">
	<!-- Thumbnail Section with border accents -->
	<div class="leader-thumb-wrapper">
		<div class="leader-inner-border">
			<?php 
			if ( has_post_thumbnail() ) {
				the_post_thumbnail( 'large', array( 'class' => 'leader-img' ) );
			} else {
				// Fallback to placeholder image
				?>
				<img class="leader-img" src="https://images.unsplash.com/photo-1560250097-0b93528c311a?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="<?php echo esc_attr( get_the_title() ); ?>" style="height: 380px; object-fit: cover;" />
				<?php
			}
			?>
			
			<!-- Slide-Up Details on Hover -->
			<div class="leader-slide-reveal">
				<?php if ( ! empty( $kinh_nghiem ) ) : ?>
					<h5 class="reveal-title"><?php echo esc_html( annam_field( $page_id, 'leadercard_01', 'Kinh nghiệm' ) ); ?></h5>
					<p class="reveal-desc"><?php echo nl2br( esc_html( $kinh_nghiem ) ); ?></p>
				<?php endif; ?>
				
				<?php if ( ! empty( $thanh_tuu ) ) : ?>
					<h5 class="reveal-title"><?php echo esc_html( annam_field( $page_id, 'leadercard_02', 'Thành tựu' ) ); ?></h5>
					<p class="reveal-desc" style="margin-bottom: 0;"><?php echo nl2br( esc_html( $thanh_tuu ) ); ?></p>
				<?php endif; ?>
			</div>
		</div>
	</div>

	<!-- Name & Role Panel -->
	<div class="leader-bio">
		<h3 class="leader-name"><?php the_title(); ?></h3>
		<p class="leader-role"><?php echo esc_html( $chuc_vu ); ?></p>
	</div>
</div>
